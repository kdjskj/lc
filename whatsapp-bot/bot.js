const { Client, LocalAuth } = require("whatsapp-web.js");
const qrcode = require("qrcode-terminal");
const axios = require("axios");

const client = new Client({
    authStrategy: new LocalAuth(),
    puppeteer: {
        args: [
            "--no-sandbox",
            "--disable-setuid-sandbox"
        ],
    }
});

const LARAVEL_API_URL = "http://localhost:8000/api"; // Altere para a URL da sua API Laravel

client.on("qr", (qr) => {
    qrcode.generate(qr, { small: true });
    console.log("QR RECEIVED", qr);
});

client.on("ready", () => {
    console.log("Client is ready!");
});

client.on("message", async msg => {
    const phoneNumber = msg.from.replace("@c.us", "");
    const messageBody = msg.body;

    try {
        // Verificar se é um novo usuário e se há código de indicação
        const userCheckResponse = await axios.post(`${LARAVEL_API_URL}/whatsapp/check-user`, {
            phone_number: phoneNumber
        });

        if (!userCheckResponse.data.user_exists) {
            // Verificar se a mensagem contém um código de indicação
            const referralCodeMatch = messageBody.match(/REF:([A-Z0-9]{8})/i);
            
            if (referralCodeMatch) {
                const referralCode = referralCodeMatch[1].toUpperCase();
                
                // Criar usuário com indicação
                const createUserResponse = await axios.post(`${LARAVEL_API_URL}/whatsapp/create-user`, {
                    phone_number: phoneNumber,
                    referral_code: referralCode
                });

                if (createUserResponse.data.success) {
                    const welcomeMessage = `🎉 Bem-vindo(a)! Seu cadastro foi criado com sucesso!\n\n`;
                    const referralMessage = `✅ Você foi indicado(a) por: ${createUserResponse.data.referrer_name}\n`;
                    const bonusMessage = `🎁 Você ganhou pontos de bônus por ser indicado!\n\n`;
                    const instructionMessage = `Para fazer seu primeiro pedido, visite nosso site: ${process.env.SITE_URL || 'https://seusite.com'}`;
                    
                    msg.reply(welcomeMessage + referralMessage + bonusMessage + instructionMessage);
                    return;
                }
            } else {
                // Usuário novo sem indicação - solicitar nome para cadastro
                const welcomeMessage = `👋 Olá! Parece que é sua primeira vez aqui.\n\n`;
                const instructionMessage = `Para se cadastrar, por favor me informe seu nome completo.\n`;
                const referralMessage = `💡 Dica: Se você foi indicado por alguém, inclua o código de indicação na mensagem (ex: "João Silva REF:ABC12345")`;
                
                msg.reply(welcomeMessage + instructionMessage + referralMessage);
                return;
            }
        }

        const response = await axios.post(`${LARAVEL_API_URL}/whatsapp/check-keyword`, {
            message: messageBody,
            phone_number: phoneNumber
        });

        const data = response.data;

        if (data.type === "keyword") {
            msg.reply(data.response);
        } else if (data.type === "recent_order") {
            const order = data.order;
            let replyMessage = `Olá! Você tem um pedido recente (#${order.id}) com status: *${order.status}*\n\n`;
            replyMessage += `Detalhes do pedido:\n`;
            replyMessage += `Total: R$ ${parseFloat(order.total_price).toFixed(2).replace(".", ",")}\n`;
            replyMessage += `Método de Pagamento: ${order.payment_method}\n`;
            replyMessage += `Endereço: ${order.customer_address}\n`;
            if (order.neighborhood && order.neighborhood.name) {
                replyMessage += `Bairro: ${order.neighborhood.name}\n`;
            }
            msg.reply(replyMessage);
        } else if (data.type === "user_registration") {
            // Processar cadastro de usuário com nome
            const nameMatch = messageBody.match(/^([A-Za-zÀ-ÿ\s]+)(?:\s+REF:([A-Z0-9]{8}))?$/i);
            
            if (nameMatch) {
                const userName = nameMatch[1].trim();
                const referralCode = nameMatch[2] ? nameMatch[2].toUpperCase() : null;
                
                const createUserResponse = await axios.post(`${LARAVEL_API_URL}/whatsapp/create-user`, {
                    phone_number: phoneNumber,
                    name: userName,
                    referral_code: referralCode
                });

                if (createUserResponse.data.success) {
                    let welcomeMessage = `🎉 Olá ${userName}! Seu cadastro foi criado com sucesso!\n\n`;
                    
                    if (referralCode && createUserResponse.data.referrer_name) {
                        welcomeMessage += `✅ Você foi indicado(a) por: ${createUserResponse.data.referrer_name}\n`;
                        welcomeMessage += `🎁 Você ganhou pontos de bônus por ser indicado!\n\n`;
                    }
                    
                    welcomeMessage += `Para fazer seu primeiro pedido, visite nosso site: ${process.env.SITE_URL || 'https://seusite.com'}`;
                    
                    msg.reply(welcomeMessage);
                } else {
                    msg.reply("Ocorreu um erro ao criar seu cadastro. Por favor, tente novamente.");
                }
            } else {
                msg.reply("Por favor, informe apenas seu nome completo. Se você foi indicado, inclua o código (ex: 'João Silva REF:ABC12345')");
            }
        } else if (data.type === "no_match") {
            // Aqui a IA GLOD API será integrada
            msg.reply("Desculpe, não entendi. Por favor, reformule sua pergunta ou visite nosso site para fazer um pedido.");
        }
    } catch (error) {
        console.error("Error calling Laravel API:", error.message);
        msg.reply("Ocorreu um erro ao processar sua solicitação. Por favor, tente novamente mais tarde.");
    }
});

client.initialize();


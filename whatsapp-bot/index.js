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


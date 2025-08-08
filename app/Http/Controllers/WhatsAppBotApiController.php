<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Keyword;
use App\Models\Order;
use App\Models\Settings;
use App\Models\ConversationLog;

class WhatsAppBotApiController extends Controller
{
    public function sendMessage(Request $request)
    {
        $request->validate([
            'to' => 'required|string',
            'message' => 'required|string',
        ]);

        // Aqui você faria a comunicação com o seu bot Node.js
        // Por enquanto, vamos apenas retornar uma resposta de sucesso
        return response()->json(['status' => 'success', 'message' => 'Message sent to bot for processing']);
    }

    public function checkKeyword(Request $request)
    {
        $request->validate([
            'message' => 'required|string',
            'phone_number' => 'required|string',
        ]);

        $message = strtolower($request->input('message'));
        $phoneNumber = $request->input('phone_number');
        $settings = Settings::first();

        // Bloqueio de palavras ofensivas
        $offensiveWords = ['palavra1', 'palavra2', 'palavra3']; // TODO: Tornar configurável no admin
        foreach ($offensiveWords as $word) {
            if (str_contains($message, $word)) {
                $response = "Sua mensagem contém termos ofensivos e não pode ser processada.";
                ConversationLog::create([
                    'phone_number' => $phoneNumber,
                    'message' => $message,
                    'response' => $response,
                    'type' => 'offensive_word_blocked',
                ]);
                return response()->json(['type' => 'blocked', 'response' => $response]);
            }
        }

        // Limitação de mensagens por dia
        $dailyMessageLimit = $settings->daily_message_limit ?? 50; // TODO: Tornar configurável no admin
        $messagesToday = ConversationLog::where('phone_number', $phoneNumber)
                                        ->whereDate('created_at', today())
                                        ->count();

        if ($messagesToday >= $dailyMessageLimit) {
            $response = "Você atingiu o limite de mensagens diárias. Por favor, tente novamente amanhã.";
            ConversationLog::create([
                'phone_number' => $phoneNumber,
                'message' => $message,
                'response' => $response,
                'type' => 'daily_limit_reached',
            ]);
            return response()->json(['type' => 'blocked', 'response' => $response]);
        }

        // 1. Verificar por palavras-chave no banco de dados
        $keyword = Keyword::where('keyword', $message)->first();
        if ($keyword) {
            ConversationLog::create([
                'phone_number' => $phoneNumber,
                'message' => $message,
                'response' => $keyword->response,
                'type' => 'keyword',
            ]);
            return response()->json(['type' => 'keyword', 'response' => $keyword->response]);
        }

        // 2. Verificar se o cliente tem pedido recente (últimas 24h)
        $recentOrder = Order::where('customer_whatsapp', $phoneNumber)
                            ->where('created_at', '>=', now()->subHours(24))
                            ->latest()
                            ->first();

        if ($recentOrder) {
            $response = "Olá! Você tem um pedido recente (#{$recentOrder->id}) com status: *{$recentOrder->status}*\n\nDetalhes do pedido:\nTotal: R$ " . number_format($recentOrder->total_price, 2, ',', '.') . "\nMétodo de Pagamento: {$recentOrder->payment_method}\nEndereço: {$recentOrder->customer_address}";
            
            ConversationLog::create([
                'phone_number' => $phoneNumber,
                'message' => $message,
                'response' => $response,
                'type' => 'recent_order',
            ]);
            return response()->json(['type' => 'recent_order', 'order' => $recentOrder]);
        }

        // 3. Chamar a IA GLOD API se nenhuma palavra-chave ou pedido recente for encontrado
        $glodResponse = $this->getGlodApiResponse($message, $phoneNumber);
        ConversationLog::create([
            'phone_number' => $phoneNumber,
            'message' => $message,
            'response' => $glodResponse,
            'type' => 'ia_response',
        ]);
        return response()->json(['type' => 'glod_api', 'response' => $glodResponse]);
    }

    private function getGlodApiResponse($message, $phoneNumber)
    {
        $settings = Settings::first();
        $apiKey = $settings->glod_api_key ?? env('GLOD_API_KEY'); // Usar do .env se não configurado no admin
        $prompt = $settings->glod_api_prompt ?? "Você é um assistente virtual de uma lanchonete. Responda de forma amigável e útil. Não aceite pedidos por aqui, direcione sempre para o site.";

        if (!$apiKey) {
            return "Desculpe, a integração com a IA não está configurada. Por favor, entre em contato com o suporte.";
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type' => 'application/json',
            ])->post('https://api.glod.com/v1/chat/completions', [
                'model' => 'gpt-3.5-turbo',
                'messages' => [
                    ['role' => 'system', 'content' => $prompt],
                    ['role' => 'user', 'content' => $message]
                ],
            ]);

            if ($response->successful()) {
                return $response->json('choices.0.message.content');
            } else {
                
                return "Desculpe, não consegui processar sua solicitação no momento. Tente novamente mais tarde.";
            }
        } catch (\Exception $e) {
            return "Ocorreu um erro ao se comunicar com a inteligência artificial. Por favor, tente novamente mais tarde.";
        }
    }
}



<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use App\Models\Keyword;
use App\Models\Order;
use App\Models\Settings;
use App\Models\ConversationLog;
use App\Models\User;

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

    public function checkUser(Request $request)
    {
        $request->validate([
            'phone_number' => 'required|string',
        ]);

        $phoneNumber = $request->input('phone_number');
        $user = User::where('whatsapp', $phoneNumber)->first();

        return response()->json([
            'user_exists' => $user !== null,
            'user' => $user ? [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'referral_code' => $user->referral_code,
            ] : null
        ]);
    }

    public function createUser(Request $request)
    {
        $request->validate([
            'phone_number' => 'required|string',
            'name' => 'nullable|string',
            'referral_code' => 'nullable|string',
        ]);

        $phoneNumber = $request->input('phone_number');
        $name = $request->input('name', 'Usuário WhatsApp');
        $referralCode = $request->input('referral_code');

        // Verificar se o usuário já existe
        $existingUser = User::where('whatsapp', $phoneNumber)->first();
        if ($existingUser) {
            return response()->json([
                'success' => false,
                'message' => 'Usuário já existe'
            ]);
        }

        $referrerId = null;
        $referrerName = null;

        // Verificar código de indicação
        if ($referralCode) {
            $referrer = User::where('referral_code', $referralCode)->first();
            if ($referrer) {
                $referrerId = $referrer->id;
                $referrerName = $referrer->name;
            }
        }

        // Criar usuário
        $user = User::create([
            'name' => $name,
            'email' => $phoneNumber . '@whatsapp.local', // Email temporário
            'whatsapp' => $phoneNumber,
            'password' => bcrypt(Str::random(16)), // Senha aleatória
            'referred_by' => $referrerId,
            'referral_code' => $this->generateUniqueReferralCode(),
            'loyalty_points' => $referrerId ? 10 : 0, // Bônus por ser indicado
        ]);

        // Atualizar estatísticas do indicador
        if ($referrerId) {
            $referrer = User::find($referrerId);
            $referrer->total_referrals = User::where("referred_by", $referrerId)->count();
            $referrer->save();
        }

        return response()->json([
            'success' => true,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'referral_code' => $user->referral_code,
            ],
            'referrer_name' => $referrerName
        ]);
    }

public function checkKeyword(Request $request)
    {
        \Illuminate\Support\Facades\Log::info('checkKeyword: Start');
        $request->validate([
            'message' => 'required|string',
            'phone_number' => 'required|string',
        ]);

        $message = strtolower($request->input('message'));
        $phoneNumber = $request->input('phone_number');
        \Illuminate\Support\Facades\Log::info('checkKeyword: Validated request for ' . $phoneNumber);

        $settings = Settings::first();
        \Illuminate\Support\Facades\Log::info('checkKeyword: Settings loaded');

        // Verificar se é um usuário novo que precisa se cadastrar
        $user = User::where('whatsapp', $phoneNumber)->first();
        \Illuminate\Support\Facades\Log::info('checkKeyword: User check complete');

        if (!$user) {
            \Illuminate\Support\Facades\Log::info('checkKeyword: User not found, checking for registration message');
            // Verificar se a mensagem parece ser um nome (para cadastro)
            if (preg_match('/^[A-Za-zÀ-ÿ\\s]+(?:\\s+REF:[A-Z0-9]{8})?$/i', trim($request->input('message')))) {
                \Illuminate\Support\Facades\Log::info('checkKeyword: Registration message detected');
                return response()->json(['type' => 'user_registration']);
            }
        }

        \Illuminate\Support\Facades\Log::info('checkKeyword: Checking for offensive words');
        // Bloqueio de palavras ofensivas (resiliente quando não há Settings)
        $offensiveWords = [];
        if ($settings && $settings->offensive_words) {
            $decoded = json_decode($settings->offensive_words, true);
            if (is_array($decoded)) {
                $offensiveWords = $decoded;
            }
        }
        if (empty($offensiveWords)) {
            $offensiveWords = ['palavra1', 'palavra2', 'palavra3'];
        }

        foreach ($offensiveWords as $word) {
            if (str_contains($message, $word)) {
                $response = "Sua mensagem contém termos ofensivos e não pode ser processada.";
                ConversationLog::create([
                    'whatsapp_number' => $phoneNumber,
                    'message' => $message,
                    'sender' => 'user',
                ]);
                ConversationLog::create([
                    'whatsapp_number' => $phoneNumber,
                    'message' => $response,
                    'sender' => 'bot',
                ]);
                \Illuminate\Support\Facades\Log::info('checkKeyword: Offensive word found');
                return response()->json(['type' => 'blocked', 'response' => $response]);
            }
        }

        \Illuminate\Support\Facades\Log::info('checkKeyword: Checking daily message limit');
        // Limitação de mensagens por dia (resiliente quando não há Settings)
        $dailyMessageLimit = $settings && $settings->daily_message_limit ? (int) $settings->daily_message_limit : 50;
        $messagesToday = ConversationLog::where('whatsapp_number', $phoneNumber)
                                        ->whereDate('created_at', today())
                                        ->count();

        if ($messagesToday >= $dailyMessageLimit) {
            $response = "Você atingiu o limite de mensagens diárias. Por favor, tente novamente amanhã.";
            ConversationLog::create([
                'whatsapp_number' => $phoneNumber,
                'message' => $message,
                'sender' => 'user',
            ]);
            ConversationLog::create([
                'whatsapp_number' => $phoneNumber,
                'message' => $response,
                'sender' => 'bot',
            ]);
            \Illuminate\Support\Facades\Log::info('checkKeyword: Daily message limit exceeded');
            return response()->json(['type' => 'blocked', 'response' => $response]);
        }

        \Illuminate\Support\Facades\Log::info('checkKeyword: Checking for keyword in database');
        // 1. Verificar por palavras-chave no banco de dados
        $keyword = Keyword::where('keyword', $message)->first();
        if ($keyword) {
            ConversationLog::create([
                'whatsapp_number' => $phoneNumber,
                'message' => $message,
                'sender' => 'user',
            ]);
            ConversationLog::create([
                'whatsapp_number' => $phoneNumber,
                'message' => $keyword->response ?? 'Resposta não configurada',
                'sender' => 'bot',
            ]);
            \Illuminate\Support\Facades\Log::info('checkKeyword: Keyword found');
            return response()->json(['type' => 'keyword', 'response' => $keyword->response ?? 'Resposta não configurada']);
        }

        \Illuminate\Support\Facades\Log::info('checkKeyword: Checking for recent order');
        // 2. Verificar se o cliente tem pedido recente (últimas 24h)
        $recentOrder = Order::where('customer_whatsapp', $phoneNumber)
                            ->where('created_at', '>=', now()->subHours(24))
                            ->with('neighborhood')
                            ->latest()
                            ->first();

        if ($recentOrder) {
            ConversationLog::create([
                'whatsapp_number' => $phoneNumber,
                'message' => $message,
                'sender' => 'user',
            ]);
            \Illuminate\Support\Facades\Log::info('checkKeyword: Recent order found');
            return response()->json(['type' => 'recent_order', 'order' => $recentOrder]);
        }

        \Illuminate\Support\Facades\Log::info('checkKeyword: Calling GLOD API');
        // 3. Chamar a IA GLOD API se nenhuma palavra-chave ou pedido recente for encontrado
        $glodResponse = $this->getGlodApiResponse($message, $phoneNumber);
        ConversationLog::create([
            'whatsapp_number' => $phoneNumber,
            'message' => $message,
            'sender' => 'user',
        ]);
        ConversationLog::create([
            'whatsapp_number' => $phoneNumber,
            'message' => $glodResponse,
            'sender' => 'bot',
        ]);
        \Illuminate\Support\Facades\Log::info('checkKeyword: GLOD API call complete');
        return response()->json(['type' => 'no_match', 'response' => $glodResponse]);
    }

    private function getGlodApiResponse($message, $phoneNumber)
    {
        $settings = Settings::first();
        $apiKey = $settings->glod_api_key ?? env('GLOD_API_KEY');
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

    private function generateUniqueReferralCode()
    {
        do {
            $code = strtoupper(Str::random(8));
        } while (User::where('referral_code', $code)->exists());

        return $code;
    }
}



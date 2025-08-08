<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WhatsAppBotController extends Controller
{
    public function webhook(Request $request)
    {
        // Este controlador não será mais usado para a lógica do bot.
        // A lógica foi movida para WhatsAppBotApiController e o bot Node.js.
        return response('OK', 200);
    }
}



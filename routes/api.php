<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post("/whatsapp/send-message", [App\Http\Controllers\WhatsAppBotApiController::class, "sendMessage"]);
Route::post("/whatsapp/check-keyword", [App\Http\Controllers\WhatsAppBotApiController::class, "checkKeyword"]);
Route::post("/whatsapp/check-user", [App\Http\Controllers\WhatsAppBotApiController::class, "checkUser"]);
Route::post("/whatsapp/create-user", [App\Http\Controllers\WhatsAppBotApiController::class, "createUser"]);



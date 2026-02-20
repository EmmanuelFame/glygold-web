<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// AI (public, stateless + session-enabled for mini-memory)
Route::middleware(['ai.session'])->group(function () {
    Route::get('/ai/health', [\App\Http\Controllers\AiChatController::class, 'health'])->name('ai.health');
    Route::post('/ai/chat', [\App\Http\Controllers\AiChatController::class, 'chat'])
        ->middleware('throttle:30,1')
        ->name('ai.chat');
});

// AI Context (read-only)
Route::get('/ai/public-context', [\App\Http\Controllers\AiContextController::class, 'public'])->name('ai.public_context');
Route::middleware('auth:sanctum')->get('/ai/me-context', [\App\Http\Controllers\AiContextController::class, 'me'])->name('ai.me_context');

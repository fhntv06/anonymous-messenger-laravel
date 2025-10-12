<?php
use App\Http\Controllers\Message\MessageController;

Route::get('/messenger', [MessageController::class, 'index'])->middleware(['auth', 'verified'])->name('messages.index');
Route::get('/messenger/{nickname}', [MessageController::class, 'showMessages'])->middleware(['auth', 'verified'])->name('messages.showMessages');

// API routes
Route::prefix('api')->group(function () {
    Route::post('/messenger/send', [MessageController::class, 'send'])->middleware(['auth', 'verified'])->name('messages.send');
    Route::get('/messenger/{nickname}', [MessageController::class, 'getMessages'])->middleware(['auth', 'verified'])->name('messages.getMessages');
    Route::get('/messenger/{messageId}/download', [MessageController::class, 'downloadFile'])->middleware(['auth', 'verified'])->name('messages.downloadFile');
});

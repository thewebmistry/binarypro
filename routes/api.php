<?php

use App\Http\Controllers\Api\V1\ApiAuthController;
use App\Http\Controllers\Api\V1\ApiEpinController;
use App\Http\Controllers\Api\V1\ApiGenealogyController;
use App\Http\Controllers\Api\V1\ApiMemberController;
use App\Http\Controllers\Api\V1\ApiWalletController;
use App\Http\Controllers\Api\V1\ApiWithdrawalController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // Public API
    Route::post('/auth/login', [ApiAuthController::class, 'login']);
    Route::post('/auth/register', [ApiAuthController::class, 'register']);

    // Authenticated API
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/auth/me', [ApiAuthController::class, 'me']);
        Route::post('/auth/logout', [ApiAuthController::class, 'logout']);

        // Member Dashboard & Statistics
        Route::get('/member/dashboard', [ApiMemberController::class, 'dashboard']);

        // Genealogy
        Route::get('/genealogy/binary-tree', [ApiGenealogyController::class, 'binaryTree']);

        // Wallets
        Route::get('/wallets', [ApiWalletController::class, 'balances']);
        Route::get('/wallets/transactions', [ApiWalletController::class, 'transactions']);
        Route::post('/wallets/transfer', [ApiWalletController::class, 'transfer']);

        // Withdrawals
        Route::get('/withdrawals', [ApiWithdrawalController::class, 'index']);
        Route::post('/withdrawals', [ApiWithdrawalController::class, 'store']);

        // E-PINs
        Route::get('/epins', [ApiEpinController::class, 'index']);
        Route::post('/epins/transfer', [ApiEpinController::class, 'transfer']);
    });
});

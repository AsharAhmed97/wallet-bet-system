<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WalletController;
use App\Http\Controllers\BetController;
use App\Http\Controllers\Admin\MatchSettlementController;

//currently no auth middleware
Route::get('/wallet/balance', [WalletController::class, 'getBalance']); //get user balance
Route::post('/wallet/deposit', [WalletController::class, 'deposit']); //deposit money in user wallet
Route::post('/bets', [BetController::class, 'placeBet']); //place a bet
Route::post('/admin/matches/{id}/settle', [MatchSettlementController::class, 'settleMatch']); // settle a match
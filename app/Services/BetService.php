<?php

namespace App\Services;

use App\Models\Wallet;
use App\Models\User;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use App\Models\Bet;
use Exception;

class BetService
{

    //bet placement
    public function placeBet(int $userId, int $matchId, float $amount)
    {
        return DB::transaction(function () use ($userId, $matchId, $amount) {
            $wallet = Wallet::where('user_id', $userId)->lockForUpdate()->first();

            if ($wallet->balance < $amount) {
                throw new Exception('Insufficient balance');
            }

            $wallet->decrement('balance', $amount);

            $bet = Bet::create([
                'user_id' => $userId,
                'match_id' => $matchId,
                'amount' => $amount,
                'status' => 'pending',
            ]);

            Transaction::create([
                'wallet_id' => $wallet->id,
                'type' => 'debit',
                'amount' => $amount,
                'reason' => 'bet_placed'
            ]);

            return $bet;
        });
    }

}
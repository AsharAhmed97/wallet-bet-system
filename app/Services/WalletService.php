<?php

namespace App\Services;

use App\Models\Wallet;
use App\Models\User;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use Exception;

class WalletService
{

    //to deposit amount in wallet
    public function deposit(int $userId, float $amount)
    {
        return DB::transaction(function () use ($userId, $amount) {
            $wallet = Wallet::where('user_id', $userId)->lockForUpdate()->first();

            $wallet->increment('balance', $amount);

            Transaction::create([
                'wallet_id' => $wallet->id,
                'type' => 'credit',
                'amount' => $amount,
                'reason' => 'deposit',
            ]);

            return $wallet->fresh();
        });
    }
}
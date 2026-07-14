<?php

namespace App\Services;

use App\Models\Bet;
use App\Models\Wallet;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;

class SettlementService
{
    public function settleMatch(int $matchId, float $winningAmount, array $winningUserIds)
    {
        return DB::transaction(function () use ($matchId, $winningAmount, $winningUserIds) {
            $pendingBets = Bet::where('match_id', $matchId)
                ->where('status', 'pending')
                ->lockForUpdate()
                ->get();

            $settled = ['won' => [], 'lost' => []];

            foreach ($pendingBets as $bet) {
                $isWinner = in_array($bet->user_id, $winningUserIds);

                if ($isWinner) {
                    $wallet = Wallet::where('user_id', $bet->user_id)->lockForUpdate()->first();

                    $wallet->increment('balance', $winningAmount);

                    Transaction::create([
                        'wallet_id' => $wallet->id,
                        'type' => 'credit',
                        'amount' => $winningAmount,
                        'reason' => 'bet_won'
                    ]);

                    $bet->update([
                        'status' => 'won',
                        'winning_amount' => $winningAmount,
                    ]);

                    $settled['won'][] = $bet->id;
                } else {
                    $bet->update(['status' => 'lost']);
                    $settled['lost'][] = $bet->id;
                }
            }

            return $settled;
        });
    }
}
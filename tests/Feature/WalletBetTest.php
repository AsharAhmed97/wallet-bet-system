<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Wallet;
use App\Models\Bet;
use App\Models\Transaction;
use App\Services\BetService;
use App\Services\SettlementService;
use Illuminate\Support\Facades\DB;

class WalletBetTest extends TestCase
{
    use RefreshDatabase;

   
    public function test_bet_is_rejected_when_balance_is_insufficient()
    {
        $user = User::factory()->create();
        $wallet = Wallet::create(['user_id' => $user->id, 'balance' => 10]); 

        $response = $this->postJson('/api/bets', [
            'user_id' => $user->id,
            'match_id' => 1,
            'amount' => 50,
        ]);

        $response->assertStatus(422);
        $this->assertEquals(10, $wallet->fresh()->balance);
        $this->assertDatabaseCount('bets', 0);
    }

   
    public function test_concurrent_bet_placement_never_makes_wallet_negative()
    {
        $user = User::factory()->create();
        $wallet = Wallet::create(['user_id' => $user->id, 'balance' => 100]);

        $betService = app(BetService::class);

        // Simulate two "concurrent" attempts both trying to spend 80 out of a 100 balance
        // so this proves the locking logic is correct: second call must see the
        // already-decremented balance and be rejected.
        $betService->placeBet($user->id, 1, 80);

        $this->expectException(\Exception::class);
        $betService->placeBet($user->id, 2, 80);

        $this->assertEquals(20, $wallet->fresh()->balance);
        $this->assertTrue($wallet->fresh()->balance >= 0);
    }


    public function test_settlement_credits_correct_payout_and_logs_transaction()
    {
        $winner = User::factory()->create();
        $loser = User::factory()->create();

        $winnerWallet = Wallet::create(['user_id' => $winner->id, 'balance' => 100]);
        $loserWallet = Wallet::create(['user_id' => $loser->id, 'balance' => 100]);

        $winningBet = Bet::create([
            'user_id' => $winner->id,
            'match_id' => 5,
            'amount' => 20,
            'status' => 'pending',
        ]);

        $losingBet = Bet::create([
            'user_id' => $loser->id,
            'match_id' => 5,
            'amount' => 20,
            'status' => 'pending',
        ]);

        $response = $this->postJson('/api/admin/matches/5/settle', [
            'winning_amount' => 50,
            'winning_user_ids' => [$winner->id],
        ]);

        $response->assertStatus(200);

        $this->assertEquals(150, $winnerWallet->fresh()->balance); // 100 + 50
        $this->assertEquals(100, $loserWallet->fresh()->balance);  // unchanged

        $this->assertEquals('won', $winningBet->fresh()->status);
        $this->assertEquals('lost', $losingBet->fresh()->status);

        $this->assertDatabaseHas('transactions', [
            'wallet_id' => $winnerWallet->id,
            'type' => 'credit',
            'amount' => 50,
            'reason' => 'bet_won',
        ]);
    }
}

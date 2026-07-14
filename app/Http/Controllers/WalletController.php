<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\DepositRequest;
use App\Services\WalletService;
use App\Models\Wallet;

class WalletController extends Controller
{
    private $walletService;

    public function __construct(WalletService $walletService)
    {
        $this->walletService = $walletService;
    }

    //get user balance
    public function getBalance(Request $request)
    {
        $wallet = Wallet::where('user_id', $request->query('user_id'))->firstOrFail(); 

        return response()->json($wallet->balance);
    }

    public function deposit(DepositRequest $request)
    {
        $userId = $request->user_id;
        $amount = $request->input('amount');

        $wallet = $this->walletService->deposit($userId, $amount);

        return response()->json($wallet);
    }
}

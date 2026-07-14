<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\PlaceBetRequest;
use App\Services\BetService;
use Exception;

class BetController extends Controller
{
    private $betService;

    public function __construct(BetService $betService)
    {
        $this->betService = $betService;
    }

    public function placeBet(PlaceBetRequest $request)
    {
        $userId = $request->user_id;
        $matchId = $request->match_id;
        $amount = $request->input('amount');

        try {
            $bet = $this->betService->placeBet($userId, $matchId, $amount);
            return response()->json($bet, 201);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }
}

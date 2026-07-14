<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\SettleMatchRequest;
use App\Services\SettlementService;

class MatchSettlementController extends Controller
{
     private $settlementService;

    public function __construct(SettlementService $settlementService)
    {
        $this->settlementService = $settlementService;
    }

    public function settleMatch(SettleMatchRequest $request, int $id)
    {
        $matchId = $id;
        $winningAmount = $request->input('winning_amount');
        $winningUserIds = $request->input('winning_user_ids');

        $settled = $this->settlementService->settleMatch(
            $matchId,
            $winningAmount,
            $winningUserIds
        );

        return response()->json([
            'match_id' => $matchId,
            'settled' => $settled,
        ]);
    }
}

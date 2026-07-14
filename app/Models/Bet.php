<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bet extends Model
{
    protected $fillable = [
        'user_id',
        'match_id',
        'amount',
        'winning_amount',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

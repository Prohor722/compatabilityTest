<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    protected $fillable = [
        'player1_id',
        'player2_id',
        'questions',
    ];

    public function player1()
    {
        return $this->belongsTo(Player::class, 'player1_id', 'uid');
    }
}

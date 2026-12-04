<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Player;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class GameController extends Controller
{
    public function index()
    {
        //
    }
    
    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function show(Game $player)
    {
        //
    }

    public function edit(Game $player)
    {
        //
    }

    public function update(Request $request, Game $player)
    {
        //
    }

    public function destroy(Game $player)
    {
        //
    }

    public function startGame(Request $request)
    {
        $player1_name = $request->input('player1_name');
        $player2_name = $request->input('player2_name');

        Validator::make($request->all(), [
            'player1_name' => 'required|string|max:24|min:3',
            'player2_name' => 'required|string|max:24|min:3',
        ],
        [
            'player1_name.required' => 'Your name is required',
            'player2_name.required' => 'Your partner\'s name is required',
            'player1_name.min' => 'Your name must be at least 3 characters long.',
            'player2_name.min' => 'Your partner\'s name must be at least 3 characters long.',
        ]
        )->validate();

        $player1_id = uniqid();
        $player2_id = uniqid();

        Player::insert([
            [
                'name' => $player1_name,
                'uid' => $player1_id,
            ],
            [
                'name' => $player2_name,
                'uid' => $player2_id,
            ]
        ]);

        $game = Game::create([
            'player1_id' => $player1_id,
            'player2_id' => $player2_id,
        ]);

        $gameId = $game->toArray()['id'];

        Session::put('gameId', $gameId);
        Session::put('userName', $player1_name);
        Session::put('partnerName', $player2_name);
        Session::put('player_id', $player1_id);
        
        $questions = [
            'Do you like to travel?',
            'Would you put me in your top most priority list?',
            'Do you prefer money over love?',
        ];

        $partnerName = $player2_name;
        $id = 2;
        $player_id = $player1_id;

        // dd($player_id);
        return view('game.user1.step_2', compact('questions', 'partnerName', 'id', 'gameId', 'player_id'));
    }

    public function questionsStore(Request $req) {
        
    }
}

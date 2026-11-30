<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Player;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class GameController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Game $player)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Game $player)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Game $player)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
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
        return redirect()->route('game.step_2', ['gameId' => $gameId]);
    }
}

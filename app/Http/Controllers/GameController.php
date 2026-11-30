<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Player;
use Illuminate\Http\Request;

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

        dd(Player::all()->toArray());
    }
}

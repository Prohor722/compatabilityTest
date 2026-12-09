<?php

namespace App\Http\Controllers;

use App\Models\Question;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    public function addQues(Request $request)
    {
        $validated = $request->validate([
        'question' => 'required|string|max:140',
        'game_id' => 'required|exists:games,id',
        'player_id' => 'required|exists:players,uid',
    ]);

    $question = Question::create($validated);

    return response()->json([
        'success' => true,
        'message' => 'Question added successfully!',
        'question' => $question
    ]);
    }

    public function getQuestionsByGame($gameId)
    {
        $questions = Question::where('game_id', $gameId)->get();

        return response()->json([
            'success' => true,
            'questions' => $questions
        ]);
    }
}

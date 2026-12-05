<?php

namespace App\Http\Controllers;

use App\Models\Question;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    public function addQues(Request $request)
    {
        // $question = new Question();
        // $question->question_text = $request->input('question_text');
        // $question->player_id = $request->input('player_id');
        // $question->game_id = $request->input('game_id');
        // $question->save();

        // return response()->json(['message' => 'Question added successfully']);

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
}

<?php

namespace App\Http\Controllers;

use App\Models\Question;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    public function addQues(Request $request)
    {
        $question = new Question();
        $question->question_text = $request->input('question_text');
        $question->player_id = $request->input('player_id');
        $question->game_id = $request->input('game_id');
        $question->save();

        return response()->json(['message' => 'Question added successfully']);
    }
}

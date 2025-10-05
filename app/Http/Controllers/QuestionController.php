<?php

namespace App\Http\Controllers;
use Tymon\JWTAuth\Facades\JWTAuth;

use Illuminate\Http\Request;
use App\Models\Question;
class QuestionController extends Controller
{
    public function index()
    {
        return Question::with('quiz')->get();
    }
    public function store(Request $request)
    {
        $question = Question::create($request->all());
        return response()->json($question, 201);
    }
    public function show($id)
    {
        return Question::with('quiz')->findOrFail($id);
    }
    public function update(Request $request, $id)
    {
        $question = Question::findOrFail($id);
        $question->update($request->all());
        return response()->json($question);
    }
    public function destroy($id)
    {
        Question::destroy($id);
        return response()->json(['message' => 'Question Deleted']);
    }
}

<?php

namespace App\Http\Controllers;
use Tymon\JWTAuth\Facades\JWTAuth;

use Illuminate\Http\Request;
use App\Models\Answer;
class AnswerController extends Controller
{
    public function index()
    {
        return Answer::with(['question', 'user'])->get();
    }
    public function store(Request $request)
    {
        $answer = Answer::create($request->all());
        return response()->json($answer, 201);
    }
    public function show($id)
    {
        return Answer::with(['question', 'user'])->findOrFail($id);
    }
    public function update(Request $request, $id)
    {
        $answer = Answer::findOrFail($id);
        $answer->update($request->all());
        return response()->json($answer);
    }
    public function destroy($id)
    {
        Answer::destroy($id);
        return response()->json(['message' => 'Answer Deleted']);
    }
}

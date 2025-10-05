<?php

namespace App\Http\Controllers;
use Tymon\JWTAuth\Facades\JWTAuth;

use Illuminate\Http\Request;
use App\Models\History;
class HistoryController extends Controller
{
    public function index()
    {
        return History::with(['submission', 'question'])->get();
    }
    public function store(Request $request)
    {
        $history = History::create($request->all());
        return response()->json($history, 201);
    }
    public function show($id)
    {
        return History::with(['submission', 'question'])->findOrFail($id);
    }
    public function update(Request $request, $id)
    {
        $history = History::findOrFail($id);
        $history->update($request->all());
        return response()->json($history);
    }
    public function destroy($id)
    {
        History::destroy($id);
        return response()->json(['message' => 'History Deleted']);
    }
}

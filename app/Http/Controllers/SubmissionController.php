<?php

namespace App\Http\Controllers;
use Tymon\JWTAuth\Facades\JWTAuth;

use Illuminate\Http\Request;
use App\Models\Submission;
use App\Models\Quiz;
class SubmissionController extends Controller
{
    public function index()
    {
        return Submission::with(['user', 'quiz'])->get();
    }
    public function store(Request $request)
    {
        $submission = Submission::create($request->all());
        return response()->json($submission, 201);
    }
    public function show($id)
    {
        return Submission::with(['user', 'quiz', 'history'])->findOrFail($id);
    }
    public function update(Request $request, $id)
    {
        $submission = Submission::findOrFail($id);
        $submission->update($request->all());
        return response()->json($submission);
    }
    public function destroy($id)
    {
        Submission::destroy($id);
        return response()->json(['message' => 'Submission Deleted']);
    }
    public function submitQuiz(Request $request, Quiz $quiz)
    {
        // Custom logic: Accept answers, calculate score, populate submission/history.

        $user = auth()->user();
        $answers = $request->input('answers'); // Expect array: question_id => submitted_answer
        
        $score = 0;
        $historyData = [];
        
        foreach ($quiz->questions as $question) {
            $userAnswer = $answers[$question->id] ?? null;
            $isCorrect = strtolower(trim($userAnswer)) === strtolower(trim($question->correct_answer));
            if ($isCorrect) $score++;

            $historyData[] = [
                'question_id' => $question->id,
                'user_answer' => $userAnswer,
                'correct' => $isCorrect,
                'marked_at' => now(),
            ];
        }
        
        $submission = Submission::create([
            'user_id' => $user->id,
            'quiz_id' => $quiz->id,
            'total_score' => $score,
            'completed_at' => now(),
            'improvement_tips' => ['review_theory' => 'Focus on key concepts related to questions missed.'],
        ]);
        
        foreach ($historyData as $item) {
            $item['submission_id'] = $submission->id;
            \App\Models\History::create($item);
        }
        
        return response()->json([
            'message' => 'Quiz submitted',
            'score' => $score,
            'tips' => $submission->improvement_tips,
            'submission' => $submission,
        ]);
    }
    public function retryQuiz(Request $request, Quiz $quiz)
    {
        // Custom logic: New submission, reuse quiz/questions.
        $user = auth()->user();

        $newSubmission = Submission::create([
            'user_id' => $user->id,
            'quiz_id' => $quiz->id,
            'total_score' => 0,
            'completed_at' => null,
            'improvement_tips' => null,
        ]);
        
        return response()->json([
            'message' => 'Quiz retry allowed, new submission created',
            'submission_id' => $newSubmission->id,
        ]);
    }
}

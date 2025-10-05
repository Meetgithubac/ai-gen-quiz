<?php

namespace App\Http\Controllers;
use Tymon\JWTAuth\Facades\JWTAuth;

use Illuminate\Http\Request;
use App\Models\Quiz;
use App\Models\Question;
use App\Services\GeminiAIService;

class QuizController extends Controller
{
    public function index()
    {
        return Quiz::with('questions')->get();
    }

    public function store(Request $request)
    {
        $quiz = Quiz::create($request->all());
        return response()->json($quiz);
    }

    public function show($id)
    {
        return Quiz::with('questions')->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $quiz = Quiz::findOrFail($id);
        $quiz->update($request->all());
        return response()->json($quiz);
    }

    public function destroy($id)
    {
        Quiz::destroy($id);
        return response()->json(['message' => 'Quiz deleted']);
    }

    // Example for custom answers endpoint
    public function submitAnswer(Request $request, Quiz $quiz)
    {
        // Accept and process answers, then evaluate.
        // Return score, feedback, etc.


         // Validate request to require answers array with question IDs and selected answers
    $request->validate([
        'answers' => 'required|array',
        'answers.*.question_id' => 'required|integer|exists:questions,id',
        'answers.*.selected_answer' => 'required|string',
    ]);

    $answers = $request->input('answers'); // array of ['question_id' => int, 'selected_answer' => string]

    $totalQuestions = count($answers);
    $correctCount = 0;
    $feedback = [];

    foreach ($answers as $answerData) {
        // Get the question from DB to check the correct answer
        $question = $quiz->questions()->where('id', $answerData['question_id'])->first();

            if (!$question) {
                // Ignore or handle invalid question IDs not in this quiz
                continue;
            }

            $isCorrect = (trim(strtolower($answerData['selected_answer'])) === trim(strtolower($question->correct_answer)));

            if ($isCorrect) {
                $correctCount++;
            }

            // Record the user's answer and correctness for history or submissions
            // Optional: store user answers per question here in DB for review

            $feedback[] = [
                'question_id' => $question->id,
                'question_text' => $question->question_text,
                'selected_answer' => $answerData['selected_answer'],
                'correct_answer' => $question->correct_answer,
                'is_correct' => $isCorrect
            ];
        }

        $scorePercentage = ($totalQuestions > 0) ? round(($correctCount / $totalQuestions) * 100, 2) : 0;

        // Optionally save the quiz submission with score in DB

        return response()->json([
            'score' => $correctCount,
            'total_questions' => $totalQuestions,
            'percentage' => $scorePercentage,
            'feedback' => $feedback,
            'message' => "Quiz submitted successfully"
        ]);
    }


   public function generateAIQuestion(Request $request, GeminiAIService $ai)
{
    $request->validate([
        'topic' => 'required|string',
        'difficulty' => 'required|in:easy,medium,hard',
        'quiz_id' => 'required|integer|exists:quizzes,id'
    ]);

    $aiData = $ai->generateQuizQuestion($request->topic, $request->difficulty);

    // Extract text safely from AI response
    $responseText = $aiData['candidates'][0]['content']['parts'][0]['text'] ?? null;

    if (!$responseText) {
        return response()->json([
            'error' => 'AI did not return expected content',
            'ai_response' => $aiData,
        ], 500);
    }

    // Clean JSON from markdown backticks
    // $cleanJson = preg_replace('/^``````$/i', '', trim($responseText));
    $cleanJson = preg_replace('/^```json\s*|```\s*$/i', '', trim($responseText));

    // Decode JSON
    $parsed = json_decode($cleanJson, true);

    if (!$parsed || !isset($parsed['question'], $parsed['answer'], $parsed['options'])) {
        return response()->json([
            'error' => 'AI returned malformed JSON or missing fields',
            'ai_response' => $responseText,
        ], 500);
    }

    // Save question record
    $question = Question::create([
        'quiz_id' => $request->quiz_id,
        'question_text' => $parsed['question'],
        'type' => 'mcq',
        'correct_answer' => $parsed['answer'],
        'hint' => '',
        'difficulty' => $request->difficulty,
    ]);

    return response()->json([
        'ai_question' => $parsed,
        'question_saved' => $question,
    ]);
}


}

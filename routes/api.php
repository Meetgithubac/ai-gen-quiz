<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;




use App\Http\Controllers\AuthController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\AnswerController;
use App\Http\Controllers\SubmissionController;
use App\Http\Controllers\HistoryController;

Route::prefix('api')->group(function () {
    // Authentication
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::middleware('auth:api')->group(function() {
        Route::get('/profile', [AuthController::class, 'profile']);
        Route::post('/logout', [AuthController::class, 'logout']);
       
        Route::apiResource('quizzes', QuizController::class);
        Route::apiResource('questions', QuestionController::class);
        Route::apiResource('answers', AnswerController::class);
        Route::apiResource('submissions', SubmissionController::class);
        Route::apiResource('history', HistoryController::class);

        Route::post('/quizzes/{quiz}/submit', [SubmissionController::class, 'submitQuiz']);
        Route::post('/quizzes/{quiz}/retry', [SubmissionController::class, 'retryQuiz']);


        Route::post('/quizzes/generate-ai-question', [QuizController::class, 'generateAIQuestion']);

    });
});


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
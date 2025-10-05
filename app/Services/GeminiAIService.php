<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class GeminiAIService
{
    // Use a valid Gemini API model endpoint; update if needed
    private $apiUrl = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent';

    public function generateQuizQuestion($topic, $difficulty)
    {
         $prompt = "Generate one multiple choice question with 4 options and correct answer in JSON format for the topic: \"$topic\" at difficulty level: \"$difficulty\". Return only the JSON, exactly in this format without additional text or explanation: {\"question\": \"...\", \"options\": [\"...\", \"...\", \"...\", \"...\"], \"answer\": \"...\"}";

        $payload = [
            'contents' => [
                [
                    'parts' => [
                        ['text' => $prompt]
                    ]
                ]
            ]
        ];

        $response = Http::withHeaders([
            'x-goog-api-key' => env('GEMINI_API_KEY'),
        ])->post($this->apiUrl, $payload);

        return $response->json();
    
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class RandomNamesController extends Controller
{
    public function generate(Request $request)
    {
        $race = $request->input('race');
        $gender = $request->input('gender');
        $apiKey = env('OPENAI_API_KEY');

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $apiKey,
        ])->post('https://api.openai.com/v1/chat/completions', [
            'model' => "gpt-3.5-turbo",
            'messages' => [
                ["role" => "system", "content" => "You are a Dungeons and Dragons helper, a trusty dm guide"],
                ["role" => "user", "content" => "Give me a random $gender $race name which is on dungeons & dragons I also want you to make a small background story. Do not answer anything else but first , last name and backstory in that form: [firstname][lastname], [backstory]. Try not to make the names so common, make them complex"]
            ],
            'max_tokens' => 200,
            'temperature' => 0.8,
            'top_p' => 1,
            'n' => 1,
        ]);   
        info($response);     
        if ($response->successful()) {
            $responseData = $response->json();
            $name = $responseData['choices'][0]['message']['content'];
        
            return response()->json(['name' => $name]);
        } else {
            return response()->json(['error' => 'Failed to generate name'], 500);
        }
    }
}

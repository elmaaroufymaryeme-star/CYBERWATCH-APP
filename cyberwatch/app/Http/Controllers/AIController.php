<?php

namespace App\Http\Controllers;

use App\Models\Alert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AIController extends Controller
{
    public function ask(Request $request)
    {
        $question = $request->input('question') ?? $request->input('message');

        // SOC context
        $criticalAlerts = Alert::where('severity', 'critical')->where('resolved', false)->count();
        $highAlerts = Alert::where('severity', 'high')->where('resolved', false)->count();

        $context = "Contexte SOC : $criticalAlerts alertes critiques, $highAlerts alertes haute sévérité.";

        $apiKey = env('GROQ_API_KEY');

        if (!$apiKey) {
            return response()->json([
                'answer' => "❌ GROQ_API_KEY manquante dans .env"
            ]);
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => "Bearer $apiKey",
                'Content-Type' => 'application/json',
            ])
            ->timeout(60)
            ->post("https://api.groq.com/openai/v1/chat/completions", [
                "model" => "llama-3.1-8b-instant",

                "messages" => [
                    [
                        "role" => "system",
    "content" =>
        "Tu es un ANALYSTE SOC (cybersécurité).
RÈGLES STRICTES :
- Interdit: salutations (Bonjour, Salut, etc.)
- Interdit: phrases d'introduction
- Réponds DIRECTEMENT
- Style: rapport SOC / SIEM
- Réponse max 5 lignes
- Si attaque: donner définition + impact + solution
- Si question simple: réponse courte technique
- Pas de blabla"
                    ],
                    [
                        "role" => "user",
                    
                        "content" => 
$context . "\nQUESTION: " . $question . "\n\nFORMAT OBLIGATOIRE:\nRéponse directe sans introduction."
                    ]
                ],

                "temperature" => 0.1,
                "max_tokens" => 180
            ]);

            \Log::info('GROQ STATUS: ' . $response->status());
            \Log::info('GROQ BODY: ' . $response->body());

            if ($response->status() === 401) {
                return response()->json([
                    'answer' => "❌ API Key Groq invalide"
                ]);
            }

            if ($response->status() === 429) {
                return response()->json([
                    'answer' => "⏳ Trop de requêtes, réessayez."
                ]);
            }

            $result = $response->json();

            $answer = $result['choices'][0]['message']['content'] ?? null;

            if (!$answer) {
                $answer = "Aucune réponse générée";
            }

            return response()->json([
                'answer' => trim($answer)
            ]);

        } catch (\Exception $e) {
            \Log::error('AI ERROR: ' . $e->getMessage());

            return response()->json([
                'answer' => "❌ Erreur de connexion au service IA."
            ]);
        }
    }
}
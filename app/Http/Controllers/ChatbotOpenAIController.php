<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Faq;

class ChatbotOpenAIController extends Controller
{


    public function reply(Request $request)
{
    try {
        $useLLM = filter_var(env('CHATBOT_USE_OPENAI', true), FILTER_VALIDATE_BOOLEAN);

        $text = trim((string) $request->input('message', ''));
        if ($text === '') {
            return response()->json(['message' => 'Message is empty'], 422);
        }

        // A) Local fuzzy match first
        if ($hit = $this->findFaq($text)) {
    if ($hit['score'] >= 0.50) {   // was 0.60 — even 0.45 is fine if needed
        return response()->json(['type' => 'bot', 'reply' => $hit['answer']]);
    }
}


        // If we don’t want to call OpenAI (avoid 429), escalate
        if (!$useLLM) {
            return response()->json([
                'type'  => 'escalate',
                'reply' => "Je n’ai pas la réponse sûre. Je peux transmettre à l’équipe si vous êtes connecté."
            ]);
        }


            // B) Ask OpenAI with KB (includes aliases)
            $faqs = Faq::select('question','answer','aliases','tags')->latest()->take(30)->get();
            $kb = $faqs->map(function($f){
                $aliases = is_array($f->aliases) ? implode(', ', $f->aliases) : (string) $f->aliases;
                return "Q: {$f->question}\nAliases: {$aliases}\nA: {$f->answer}";
            })->implode("\n\n");

            $payload = [
                'model' => env('OPENAI_MODEL', 'gpt-4o-mini'),
                'temperature' => 0,
                'response_format' => ['type' => 'json_object'],
                'messages' => [
                    [
                        'role' => 'system',
                        'content' =>
                            "Tu es l’assistant 7ERFA. Utilise UNIQUEMENT le KB.\n".
                            "Si rien ne couvre la question: {\"should_escalate\":true,\"answer\":\"\"}.\n".
                            "Sinon: {\"should_escalate\":false,\"answer\":\"<réponse courte>\"}.\n".
                            "JSON strict uniquement."
                    ],
                    [
                        'role' => 'user',
                        'content' => "Question:\n{$text}\n\n--- KB (FAQs) ---\n{$kb}\n-----------------"
                    ],
                ],
            ];

            $api = Http::withToken(env('OPENAI_API_KEY'))
                ->post('https://api.openai.com/v1/chat/completions', $payload);

            if (!$api->ok()) {
                return response()->json(['message' => 'OpenAI error: '.$api->status()], $api->status());
            }

            $raw = data_get($api->json(), 'choices.0.message.content', '{}');
            $out = json_decode($raw, true) ?: ['should_escalate' => true, 'answer' => ''];

            if (!empty($out['should_escalate'])) {
                return response()->json([
                    'type'  => 'escalate',
                    'reply' => "Je n’ai pas la réponse sûre. Je peux transmettre à l’équipe si vous êtes connecté."
                ]);
            }

            return response()->json(['type' => 'bot', 'reply' => (string)($out['answer'] ?? '')]);

        } catch (\Throwable $e) {
            \Log::error('chatbot.reply error', [
                'msg' => $e->getMessage(),
                'line'=> $e->getLine(),
                'file'=> $e->getFile(),
            ]);
            return response()->json(['message' => "Erreur serveur (chatbot). Consultez les logs."], 500);
        }
    }

    /** Strong fuzzy match with normalization + token overlap */
    protected function findFaq(string $text): ?array
    {
        $q = $this->normalize($text);
        $best = null; $bestScore = 0.0;

        foreach (Faq::select('question','answer','aliases','tags')->get() as $f) {
            $hay = $this->normalize(
                ($f->question ?? '') . ' ' .
                (is_array($f->aliases) ? implode(' ', $f->aliases) : (string) $f->aliases) . ' ' .
                ($f->tags ?? '')
            );

            // direct substring → very strong
            if (str_contains($hay, $q) || str_contains($q, $hay)) {
                return ['answer' => $f->answer, 'score' => 0.99];
            }

            similar_text($q, $hay, $pct);
            $simChars = $pct / 100.0;

            $wordsQ = array_values(array_filter(preg_split('/\s+/', $q), fn($w)=>mb_strlen($w)>=3));
            $wordsH = array_values(array_filter(array_unique(preg_split('/\s+/', $hay)), fn($w)=>mb_strlen($w)>=3));
            $overlap = count(array_intersect($wordsQ, $wordsH)) / max(1, count($wordsQ));

            $score = max($simChars, $overlap);
            if ($score > $bestScore) { $bestScore = $score; $best = $f; }
        }

        return $best ? ['answer' => $best->answer, 'score' => $bestScore] : null;
    }

    /** Normalize: lowercase, remove accents & punctuation, collapse spaces */
    protected function normalize(string $s): string
    {
        $s = mb_strtolower($s);
        if (function_exists('transliterator_transliterate')) {
            $s = transliterator_transliterate('Any-Latin; Latin-ASCII', $s);
        } else {
            $s = @iconv('UTF-8', 'ASCII//TRANSLIT', $s) ?: $s;
        }
        $s = preg_replace('/[^\p{L}\p{N}\s]/u', ' ', $s);  // strip punctuation
        $s = preg_replace('/\s+/u', ' ', trim($s));        // collapse spaces
        return$s;
}
}
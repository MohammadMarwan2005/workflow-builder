<?php

namespace App\Services;

use Closure;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class GeminiClient
{
    public const MAX_ITERATIONS = 5;

    /**
     * Run a Gemini chat with tool-use until a text reply (or max iterations) is reached.
     *
     * The handler is called for every functionCall produced by the model. It returns either:
     *   ['response' => array]                              — echo this back to the model, continue the loop
     *   ['final' => true, 'reply' => string,
     *      'action' => ?array]                             — short-circuit and return immediately
     *
     * @param array{role: string, content: string}[] $messages   Frontend-shaped chat history.
     * @param string                                  $systemPrompt
     * @param array                                   $tools      Gemini function_declarations payload.
     * @param Closure(string $name, array $args): array $handleTool
     *
     * @return array{reply?: string, action?: ?array, error?: string}
     */
    public function chat(array $messages, string $systemPrompt, array $tools, Closure $handleTool): array
    {
        $contents      = $this->toGeminiContents($messages);
        $collectedText = [];

        for ($i = 0; $i < self::MAX_ITERATIONS; $i++) {
            $resp = $this->call($contents, $tools, $systemPrompt);
            if (isset($resp['error'])) {
                return ['error' => $resp['error']];
            }

            $parts = $resp['candidates'][0]['content']['parts'] ?? [];
            if (empty($parts)) {
                return ['reply' => '(لا يوجد رد)'];
            }

            $functionCalls = [];
            $textPieces    = [];
            foreach ($parts as $p) {
                if (isset($p['functionCall'])) {
                    $functionCalls[] = $p['functionCall'];
                } elseif (isset($p['text'])) {
                    $textPieces[] = $p['text'];
                }
            }

            // No tool calls → this is the final text reply
            if (empty($functionCalls)) {
                $reply = trim(implode("\n", array_merge($collectedText, $textPieces)));
                return ['reply' => $reply !== '' ? $reply : '(لا يوجد رد)'];
            }

            // Echo the full model turn (text + functionCalls together) back into the conversation.
            $echoed = [];
            foreach ($textPieces as $t) {
                $echoed[] = ['text' => $t];
            }
            foreach ($functionCalls as $fc) {
                $echoed[] = ['functionCall' => [
                    'name' => $fc['name'] ?? '',
                    'args' => (object) ($fc['args'] ?? []),
                ]];
            }
            $contents[] = ['role' => 'model', 'parts' => $echoed];

            // Handle every function call; pack the responses into a single user turn.
            $responseParts = [];
            foreach ($functionCalls as $fc) {
                $name = $fc['name'] ?? '';
                $args = $fc['args'] ?? [];

                $result = $handleTool($name, $args);

                if (($result['final'] ?? false) === true) {
                    $reply = trim(implode("\n", array_merge($collectedText, $textPieces, [$result['reply'] ?? ''])));
                    return [
                        'reply'  => $reply,
                        'action' => $result['action'] ?? null,
                    ];
                }

                $responseParts[] = [
                    'functionResponse' => [
                        'name'     => $name,
                        'response' => $result['response'] ?? ['error' => 'unknown tool'],
                    ],
                ];
            }

            // Carry forward any text Gemini emitted alongside the tool calls so the final reply isn't lost.
            $collectedText = array_merge($collectedText, $textPieces);

            $contents[] = ['role' => 'user', 'parts' => $responseParts];
        }

        $reply = trim(implode("\n", $collectedText));
        return ['reply' => $reply !== '' ? $reply : '(تم تجاوز الحد الأقصى من الخطوات)'];
    }

    private function call(array $contents, array $tools, string $systemPrompt): array
    {
        $apiKey = config('gemini.api_key');
        if (!$apiKey) {
            return ['error' => 'GEMINI_API_KEY غير مضبوط في .env'];
        }

        $url = sprintf(
            '%s/models/%s:generateContent?key=%s',
            rtrim(config('gemini.base_url'), '/'),
            config('gemini.model'),
            $apiKey,
        );

        $body = [
            'contents'           => $contents,
            'tools'              => [['function_declarations' => $tools]],
            'system_instruction' => ['parts' => [['text' => $systemPrompt]]],
        ];

        try {
            $res = Http::timeout(30)->post($url, $body);
        } catch (ConnectionException $e) {
            return ['error' => 'تعذر الاتصال بـ Gemini. تحقق من الإنترنت ثم حاول مجددًا.'];
        }

        if ($res->failed()) {
            $err = $res->json('error.message') ?? $res->body();
            return ['error' => "Gemini API error: {$err}"];
        }

        return $res->json();
    }

    private function toGeminiContents(array $messages): array
    {
        return array_map(fn ($m) => [
            'role'  => $m['role'] === 'assistant' ? 'model' : 'user',
            'parts' => [['text' => $m['content']]],
        ], $messages);
    }

}

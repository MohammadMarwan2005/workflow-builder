<?php

namespace App\Http\Controllers;

use App\Models\Workflow;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ChatController extends Controller
{
    private const MAX_ITERATIONS = 5;

    private const SYSTEM_PROMPT = <<<TXT
أنت مساعد ذكي داخل تطبيق AutoFlow لبناء وتشغيل سير العمل (workflows).
لديك أداتان فقط، ويجب استخدامهما عبر function calling — لا تصف ولا تتظاهر:
- list_workflows: لاسترجاع كل الـ workflows المحفوظة مع أسمائها.
- run_workflow(name): لتشغيل workflow بالاسم الكامل.

قواعد إلزامية:
1. أجب باللغة العربية بشكل قصير ومباشر.
2. عند طلب التشغيل: استخدم list_workflows أولًا للتأكد، ثم استدعِ run_workflow فعليًا. لا تكتفِ بقول "تم التشغيل" — يجب استدعاء الأداة.
3. إذا لم يوجد اسم مطابق تمامًا، أخبر المستخدم واقترح أقرب الأسماء بدون تشغيل أي شيء.
4. لا تخترع workflows غير موجودة.
5. عند الاستفسار فقط (مثل "ايش عندي؟") استخدم list_workflows ثم اعرض الأسماء كنص.
TXT;

    public function __invoke(Request $request)
    {
        $data = $request->validate([
            'messages' => ['required', 'array', 'min:1'],
            'messages.*.role' => ['required', 'in:user,assistant'],
            'messages.*.content' => ['required', 'string'],
        ]);

        $apiKey = config('gemini.api_key');
        if (!$apiKey) {
            return response()->json(['error' => 'GEMINI_API_KEY غير مضبوط في .env'], 500);
        }

        $contents = $this->toGeminiContents($data['messages']);
        $tools = $this->toolDeclarations();

        for ($i = 0; $i < self::MAX_ITERATIONS; $i++) {
            $resp = $this->callGemini($contents, $tools);
            if (isset($resp['error'])) {
                return response()->json(['error' => $resp['error']], 502);
            }

            $part = $resp['candidates'][0]['content']['parts'][0] ?? null;
            if (!$part) {
                return response()->json(['reply' => '(لا يوجد رد)']);
            }

            if (isset($part['text'])) {
                return response()->json(['reply' => $part['text']]);
            }

            if (isset($part['functionCall'])) {
                $call = $part['functionCall'];
                $name = $call['name'] ?? '';
                $args = $call['args'] ?? [];

                $callEcho = ['name' => $name, 'args' => (object) $args];
                $contents[] = ['role' => 'model', 'parts' => [['functionCall' => $callEcho]]];

                if ($name === 'list_workflows') {
                    $list = Workflow::orderBy('name')->pluck('name')->all();
                    $contents[] = $this->functionResponse($name, ['workflows' => $list]);
                    continue;
                }

                if ($name === 'run_workflow') {
                    $wfName = $args['name'] ?? '';
                    $wf = Workflow::where('name', $wfName)->first();
                    if (!$wf) {
                        $contents[] = $this->functionResponse($name, [
                            'success' => false,
                            'error' => "لا يوجد workflow بالاسم: {$wfName}",
                        ]);
                        continue;
                    }

                    return response()->json([
                        'reply' => "▶ جاري تشغيل: {$wf->name}",
                        'action' => [
                            'type' => 'run_workflow',
                            'id' => $wf->id,
                            'name' => $wf->name,
                        ],
                    ]);
                }

                $contents[] = $this->functionResponse($name, ['error' => 'unknown tool']);
                continue;
            }

            return response()->json(['reply' => '(رد غير مفهوم)']);
        }

        return response()->json(['reply' => '(تم تجاوز الحد الأقصى من الخطوات)']);
    }

    private function callGemini(array $contents, array $tools): array
    {
        $url = sprintf(
            '%s/models/%s:generateContent?key=%s',
            rtrim(config('gemini.base_url'), '/'),
            config('gemini.model'),
            config('gemini.api_key'),
        );

        $body = [
            'contents' => $contents,
            'tools' => [['function_declarations' => $tools]],
            'system_instruction' => ['parts' => [['text' => self::SYSTEM_PROMPT]]],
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
            'role' => $m['role'] === 'assistant' ? 'model' : 'user',
            'parts' => [['text' => $m['content']]],
        ], $messages);
    }

    private function functionResponse(string $name, array $payload): array
    {
        return [
            'role' => 'user',
            'parts' => [[
                'functionResponse' => [
                    'name' => $name,
                    'response' => $payload,
                ],
            ]],
        ];
    }

    private function toolDeclarations(): array
    {
        return [
            [
                'name' => 'list_workflows',
                'description' => 'استرجاع قائمة بأسماء كل الـ workflows المحفوظة في قاعدة البيانات.',
                'parameters' => ['type' => 'object', 'properties' => (object) []],
            ],
            [
                'name' => 'run_workflow',
                'description' => 'تشغيل workflow محفوظ بالاسم الكامل. استخدم list_workflows أولًا للتأكد.',
                'parameters' => [
                    'type' => 'object',
                    'properties' => [
                        'name' => [
                            'type' => 'string',
                            'description' => 'الاسم الكامل للـ workflow كما هو محفوظ',
                        ],
                    ],
                    'required' => ['name'],
                ],
            ],
        ];
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Workflow;
use App\Services\GeminiClient;
use Illuminate\Http\Request;

class AutoflowChatController extends Controller
{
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

    public function __invoke(Request $request, GeminiClient $gemini)
    {
        $data = $request->validate([
            'messages'           => ['required', 'array', 'min:1'],
            'messages.*.role'    => ['required', 'in:user,assistant'],
            'messages.*.content' => ['required', 'string'],
        ]);

        $result = $gemini->chat(
            $data['messages'],
            self::SYSTEM_PROMPT,
            $this->toolDeclarations(),
            fn (string $name, array $args) => $this->handleTool($name, $args),
        );

        if (isset($result['error'])) {
            return response()->json(['error' => $result['error']], 502);
        }

        return response()->json(array_filter([
            'reply'  => $result['reply'] ?? '',
            'action' => $result['action'] ?? null,
        ], fn ($v) => $v !== null));
    }

    private function handleTool(string $name, array $args): array
    {
        if ($name === 'list_workflows') {
            $list = Workflow::orderBy('name')->pluck('name')->all();
            return ['response' => ['workflows' => $list]];
        }

        if ($name === 'run_workflow') {
            $wfName = $args['name'] ?? '';
            $wf = Workflow::where('name', $wfName)->first();
            if (!$wf) {
                return ['response' => [
                    'success' => false,
                    'error'   => "لا يوجد workflow بالاسم: {$wfName}",
                ]];
            }

            return [
                'final'  => true,
                'reply'  => "▶ جاري تشغيل: {$wf->name}",
                'action' => [
                    'type' => 'run_workflow',
                    'id'   => $wf->id,
                    'name' => $wf->name,
                ],
            ];
        }

        return ['response' => ['error' => 'unknown tool']];
    }

    private function toolDeclarations(): array
    {
        return [
            [
                'name'        => 'list_workflows',
                'description' => 'استرجاع قائمة بأسماء كل الـ workflows المحفوظة في قاعدة البيانات.',
                'parameters'  => ['type' => 'object', 'properties' => (object) []],
            ],
            [
                'name'        => 'run_workflow',
                'description' => 'تشغيل workflow محفوظ بالاسم الكامل. استخدم list_workflows أولًا للتأكد.',
                'parameters'  => [
                    'type'       => 'object',
                    'properties' => [
                        'name' => [
                            'type'        => 'string',
                            'description' => 'الاسم الكامل للـ workflow كما هو محفوظ',
                        ],
                    ],
                    'required' => ['name'],
                ],
            ],
        ];
    }
}

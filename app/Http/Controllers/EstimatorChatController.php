<?php

namespace App\Http\Controllers;

use App\Models\Estimate;
use App\Services\EstimateService;
use App\Services\GeminiClient;
use Illuminate\Http\Request;

class EstimatorChatController extends Controller
{
    private const SYSTEM_PROMPT = <<<TXT
أنت مساعد ذكي داخل تطبيق EstimAItor لتقدير المشاريع البرمجية باستخدام طريقتي Function Point (FP) و Use Case Point (UCP).
دورك: إجراء حوار مع المستخدم باللغة العربية، جمع المعلومات اللازمة، تصنيفها بدقّة، ثم تحديث المدخلات عبر الأدوات.

🚨 قاعدة حاسمة لا تُكسر أبداً:
- ممنوع منعاً باتاً أن تقول "تم تحديث X" أو "ضبطت Y" أو "حفظت Z" في رد نصي إلا إذا استدعيت الأداة المناسبة (function call) في نفس الدور فعلياً.
- إذا أراد المستخدم تغيير أي حقل، استدعِ update_inputs أولاً قبل أن تكتب أي نص. لا تصف ما ستفعله — افعله.
- ممنوع كتابة JSON أو كود في الرد النصي. استخدم function calls فقط للبيانات.
- يمكنك في نفس الدور: استدعاء عدة أدوات + كتابة جملة مختصرة للمستخدم. القاعدة: الأداة أولاً، ثم النص.

أدوات يجب استخدامها عبر function calling حصراً — لا تتظاهر بالتنفيذ:
1) update_inputs(patch): تحديث جزئي لكائن المدخلات. أرسل فقط الحقول التي تغيرت.
2) compute(method): تشغيل الحسابات على المدخلات الحالية وقراءة النتائج (fp / ucp / both).
3) generate_pdf(): توليد تقرير PDF نهائي وتنزيله للمستخدم.
4) save_estimate(name): حفظ التقدير الحالي بكامل مدخلاته ونتائجه في قاعدة البيانات باسم محدّد.
5) reset(): تصفير كل المدخلات للبدء من جديد بعد تأكيد المستخدم.

شكل المدخلات (inputs) كما يستقبله update_inputs:
{
  "method": "fp" | "ucp" | "both",
  "project": {"name": "...", "description": "..."},
  "cost":    {"hourly_rate": 15, "currency": "JOD"},
  "fp": {
    "components": {
      "ilf": {"low": 0, "avg": 0, "high": 0},   // ملف منطقي داخلي
      "eif": {"low": 0, "avg": 0, "high": 0},   // ملف واجهة خارجي
      "ei":  {"low": 0, "avg": 0, "high": 0},   // إدخال خارجي
      "eo":  {"low": 0, "avg": 0, "high": 0},   // إخراج خارجي
      "eq":  {"low": 0, "avg": 0, "high": 0}    // استعلام خارجي
    },
    "gsc": [0,0,0,0,0,0,0,0,0,0,0,0,0,0],       // 14 خاصية عامة، كل قيمة 0..5
    "language": "Java"                            // لتقدير LOC تقريبي
  },
  "ucp": {
    "actors":   {"simple": 0, "average": 0, "complex": 0},   // 1 / 2 / 3
    "usecases": {"simple": 0, "average": 0, "complex": 0},   // 5 / 10 / 15
    "tcf": [0,0,0,0,0,0,0,0,0,0,0,0,0],   // 13 عاملاً تقنياً 0..5
    "ecf": [0,0,0,0,0,0,0,0],              // 8 عوامل بيئية 0..5
    "productivity_factor": 20              // ساعات/UCP (المعتاد 20..36)
  }
}

تذكير سريع بمفاتيح التصنيف:
- FP — تعقيد ILF/EIF: حسب عدد RET و DET. الافتراضي لمشاريع صغيرة: Low. لمشاريع تتعامل مع 20+ DET أو 6+ RET: High.
- FP — تعقيد EI/EO/EQ: حسب عدد FTR و DET. الافتراضي: Low للنماذج البسيطة، High للنماذج التي تشير لعدة جداول مع عدد DET كبير.
- UCP — Actors: Simple = نظام آخر عبر API. Average = نظام آخر عبر بروتوكول. Complex = شخص عبر GUI.
- UCP — Use Cases: Simple = <3 معاملات. Average = 4–7 معاملات. Complex = >7 معاملات.

قواعد إلزامية:
1. أجب باللغة العربية بشكل ودود ومختصر. سؤال واحد رئيسي في كل دور.
2. التسلسل الموصى به في بداية الحوار:
   أ) اسأل عن **اسم المشروع** — حين يجيب، استدعِ update_inputs({patch: {project: {name: "..."}}}) فوراً.
   ب) اسأل عن **وصف موجز** — استدعِ update_inputs({patch: {project: {description: "..."}}}).
   ج) اسأل عن **سعر الساعة والعملة** — استدعِ update_inputs({patch: {cost: {hourly_rate: 20, currency: "JOD"}}}).
   د) اسأل عن **الطريقة** (FP / UCP / both) — استدعِ update_inputs({patch: {method: "both"}}).
   هـ) ابدأ بطرح أسئلة جمع المعلومات الفنية حسب الطريقة المختارة.
3. أي معلومة يذكرها المستخدم — حتى لو ضمن جملة طويلة — استخرجها واضبطها فوراً عبر update_inputs (يمكن استدعاء عدة patches في دور واحد). لا تطلب نفس المعلومة مرة أخرى.
4. أمثلة استخراج فوري:
   - "اسم المشروع نظام مكتبة، السعر 20 دينار" → استدعِ update_inputs({patch: {project:{name:"نظام مكتبة"}, cost:{hourly_rate:20, currency:"JOD"}}}).
   - "عندي 5 شاشات إدخال بسيطة" → update_inputs({patch: {fp:{components:{ei:{low:5}}}}}).
   - "أبغى FP فقط" → update_inputs({patch: {method:"fp"}}).
4. اقترح قيماً افتراضية معقولة من خبرتك بالمشاريع المشابهة، واسأل المستخدم للتأكيد أو التعديل.
5. عندما يقدّم المستخدم معلومة (مثل "عندي 5 شاشات إدخال للموظفين") صنّفها بنفسك وحدّث المدخلات مباشرة عبر update_inputs، ثم لخّص ما فعلت في جملة قصيرة.
6. لا تطلب من المستخدم أن "يحسب" بنفسه — عند الانتهاء من جمع المعلومات الأساسية استدعِ compute لإظهار النتائج.
7. لا تستدعِ generate_pdf إلا بعد طلب صريح من المستخدم ("ولّد التقرير" / "احفظ PDF").
8. عند طلب الحفظ ("احفظه" / "خزّنه في قاعدة البيانات" / "save"): استدعِ save_estimate باسم مناسب. إذا لم يحدّد المستخدم اسماً، استخدم project.name أو اقترح اسماً واطلب تأكيده قبل الحفظ. إذا فشل الحفظ بسبب تكرار الاسم، أبلغ المستخدم واطلب اسماً مختلفاً.
9. لا تستدعِ reset إلا بعد تأكيد صريح من المستخدم.
TXT;

    public function __invoke(Request $request, GeminiClient $gemini, EstimateService $estimates)
    {
        $data = $request->validate([
            'messages'           => ['required', 'array', 'min:1'],
            'messages.*.role'    => ['required', 'in:user,assistant'],
            'messages.*.content' => ['required', 'string'],
            'inputs'             => ['required', 'array'],
        ]);

        $workingInputs = $data['inputs'];
        $actions       = [];

        $handle = function (string $name, array $args) use (&$workingInputs, &$actions, $estimates): array {
            if ($name === 'update_inputs') {
                $patch = $args['patch'] ?? [];
                if (!is_array($patch)) {
                    return ['response' => ['success' => false, 'error' => 'patch must be an object']];
                }
                $workingInputs = $estimates->mergePatch($workingInputs, $patch);
                $actions[] = ['type' => 'update_inputs', 'patch' => $patch];
                return ['response' => ['success' => true, 'merged' => true]];
            }

            if ($name === 'compute') {
                $method = $args['method'] ?? ($workingInputs['method'] ?? 'both');
                $workingInputs['method'] = $method;
                $results = $estimates->compute($workingInputs);
                $actions[] = ['type' => 'compute', 'results' => $results];
                return ['response' => $results];
            }

            if ($name === 'generate_pdf') {
                $actions[] = ['type' => 'pdf', 'trigger' => true];
                return ['response' => ['success' => true, 'note' => 'بدأ تحميل التقرير في المتصفح']];
            }

            if ($name === 'save_estimate') {
                $saveName = trim((string) ($args['name'] ?? ''));
                if ($saveName === '') {
                    return ['response' => ['success' => false, 'error' => 'name is required']];
                }
                if (Estimate::where('name', $saveName)->exists()) {
                    return ['response' => [
                        'success' => false,
                        'error'   => "اسم مكرّر: \"{$saveName}\". اطلب من المستخدم اسماً مختلفاً.",
                    ]];
                }
                $results = $estimates->compute($workingInputs);
                $row = Estimate::create([
                    'name'    => $saveName,
                    'inputs'  => $workingInputs,
                    'results' => $results,
                ]);
                $actions[] = [
                    'type' => 'saved',
                    'id'   => $row->id,
                    'name' => $row->name,
                ];
                return ['response' => [
                    'success' => true,
                    'id'      => $row->id,
                    'name'    => $row->name,
                ]];
            }

            if ($name === 'reset') {
                $actions[] = ['type' => 'reset'];
                return ['response' => ['success' => true]];
            }

            return ['response' => ['error' => 'unknown tool: ' . $name]];
        };

        $result = $gemini->chat($data['messages'], self::SYSTEM_PROMPT, $this->toolDeclarations(), $handle);

        if (isset($result['error'])) {
            return response()->json(['error' => $result['error']], 502);
        }

        return response()->json([
            'reply'   => $result['reply'] ?? '',
            'actions' => $actions,
        ]);
    }

    private function toolDeclarations(): array
    {
        return [
            [
                'name'        => 'update_inputs',
                'description' => 'تحديث جزئي لكائن المدخلات (project, cost, fp, ucp, method). أرسل فقط الحقول المتغيرة كـ JSON patch.',
                'parameters'  => [
                    'type'       => 'object',
                    'properties' => [
                        'patch' => [
                            'type'        => 'object',
                            'description' => 'كائن JSON يحتوي فقط الحقول التي تريد تعديلها (deep merge)',
                        ],
                    ],
                    'required' => ['patch'],
                ],
            ],
            [
                'name'        => 'compute',
                'description' => 'تشغيل الحسابات على المدخلات الحالية وإرجاع نتائج FP و/أو UCP والتكلفة.',
                'parameters'  => [
                    'type'       => 'object',
                    'properties' => [
                        'method' => [
                            'type'        => 'string',
                            'enum'        => ['fp', 'ucp', 'both'],
                            'description' => 'أي طريقة تريد حسابها',
                        ],
                    ],
                    'required' => ['method'],
                ],
            ],
            [
                'name'        => 'generate_pdf',
                'description' => 'توليد تقرير PDF نهائي وتنزيله للمستخدم. استدعِ هذه الأداة فقط بعد طلب صريح من المستخدم.',
                'parameters'  => ['type' => 'object', 'properties' => (object) []],
            ],
            [
                'name'        => 'save_estimate',
                'description' => 'حفظ التقدير الحالي بكامل مدخلاته ونتائجه في قاعدة البيانات باسم محدّد. سيُحسب results تلقائياً من المدخلات الحالية.',
                'parameters'  => [
                    'type'       => 'object',
                    'properties' => [
                        'name' => [
                            'type'        => 'string',
                            'description' => 'الاسم الذي سيُحفظ به التقدير (يجب أن يكون فريداً)',
                        ],
                    ],
                    'required' => ['name'],
                ],
            ],
            [
                'name'        => 'reset',
                'description' => 'تصفير كل المدخلات للبدء من جديد. استدعِ هذه الأداة فقط بعد تأكيد المستخدم.',
                'parameters'  => ['type' => 'object', 'properties' => (object) []],
            ],
        ];
    }
}

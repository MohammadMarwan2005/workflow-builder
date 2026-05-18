<?php

namespace Database\Seeders;

use App\Models\Workflow;
use Illuminate\Database\Seeder;

class LibraryWorkflowSeeder extends Seeder
{
    public function run(): void
    {
        Workflow::whereIn('name', [
            'استعارة كتاب',
            'إعادة كتاب',
            'إشعارات التأخير',
            'تسجيل عضو جديد',
            'التقرير الشهري',
        ])->delete();

        // ── 1. استعارة كتاب ─────────────────────────────────────────────────────
        // التدفق: سجّل الطلب → تحقق من توفر نسخ → معالجة أو رفض → تأكيد الاستعارة
        Workflow::create([
            'name'  => 'استعارة كتاب',
            'nodes' => [
                ['id'=>'n1a','type'=>'log',       'x'=>70,  'y'=>180, 'data'=>['text'=>'طلب استعارة: مبادئ علم الحاسوب | المستخدم: علي الأحمد']],
                ['id'=>'n1b','type'=>'condition',  'x'=>350, 'y'=>180, 'data'=>['left'=>'5','op'=>'>','right'=>'0']],
                ['id'=>'n1c','type'=>'color',      'x'=>640, 'y'=>60,  'data'=>['text'=>'الكتاب متاح ✓ - جاري معالجة طلب الاستعارة','color'=>'#22c55e']],
                ['id'=>'n1d','type'=>'color',      'x'=>640, 'y'=>320, 'data'=>['text'=>'✗ لا توجد نسخ متاحة حالياً - تم إضافتك لقائمة الانتظار','color'=>'#ef4444']],
                ['id'=>'n1e','type'=>'delay',      'x'=>920, 'y'=>60,  'data'=>['seconds'=>'1.5']],
                ['id'=>'n1f','type'=>'color',      'x'=>1160,'y'=>60,  'data'=>['text'=>'✓ تم تسجيل الاستعارة - موعد الإعادة: 2026-06-01','color'=>'#3b82f6']],
            ],
            'edges' => [
                ['id'=>'e1ab','from'=>'n1a','to'=>'n1b','fromPort'=>'out'],
                ['id'=>'e1bc','from'=>'n1b','to'=>'n1c','fromPort'=>'out-true'],
                ['id'=>'e1bd','from'=>'n1b','to'=>'n1d','fromPort'=>'out-false'],
                ['id'=>'e1ce','from'=>'n1c','to'=>'n1e','fromPort'=>'out'],
                ['id'=>'e1ef','from'=>'n1e','to'=>'n1f','fromPort'=>'out'],
            ],
        ]);

        // ── 2. إعادة كتاب ───────────────────────────────────────────────────────
        // التدفق: سجّل الإعادة → انتظر المعالجة → تحقق من التأخر → غرامة أو تأكيد → تحديث الحالة
        Workflow::create([
            'name'  => 'إعادة كتاب',
            'nodes' => [
                ['id'=>'n2a','type'=>'log',       'x'=>70,  'y'=>200, 'data'=>['text'=>'استلام إعادة: تحليل الخوارزميات | المستخدم: سارة الزيد']],
                ['id'=>'n2b','type'=>'delay',      'x'=>340, 'y'=>200, 'data'=>['seconds'=>'1']],
                ['id'=>'n2c','type'=>'condition',  'x'=>600, 'y'=>200, 'data'=>['left'=>'18','op'=>'>','right'=>'14']],
                ['id'=>'n2d','type'=>'color',      'x'=>880, 'y'=>80,  'data'=>['text'=>'⚠️ تأخر في الإعادة (18 يوم) - غرامة: 4 دنانير','color'=>'#ef4444']],
                ['id'=>'n2e','type'=>'color',      'x'=>880, 'y'=>340, 'data'=>['text'=>'✓ تمت الإعادة في الوقت المحدد','color'=>'#22c55e']],
                ['id'=>'n2f','type'=>'log',        'x'=>1160,'y'=>80,  'data'=>['text'=>'تم تحديث حالة الكتاب: متاح للاستعارة']],
            ],
            'edges' => [
                ['id'=>'e2ab','from'=>'n2a','to'=>'n2b','fromPort'=>'out'],
                ['id'=>'e2bc','from'=>'n2b','to'=>'n2c','fromPort'=>'out'],
                ['id'=>'e2cd','from'=>'n2c','to'=>'n2d','fromPort'=>'out-true'],
                ['id'=>'e2ce','from'=>'n2c','to'=>'n2e','fromPort'=>'out-false'],
                ['id'=>'e2df','from'=>'n2d','to'=>'n2f','fromPort'=>'out'],
            ],
        ]);

        // ── 3. إشعارات التأخير ──────────────────────────────────────────────────
        // التدفق: إعلان البدء → كرر 3 مرات (إشعار + انتظر)
        Workflow::create([
            'name'  => 'إشعارات التأخير',
            'nodes' => [
                ['id'=>'n3a','type'=>'log',    'x'=>70,  'y'=>200, 'data'=>['text'=>'بدء إشعارات التأخير اليومي | 3 مستخدمين متأخرين']],
                ['id'=>'n3b','type'=>'repeat', 'x'=>340, 'y'=>200, 'data'=>['times'=>'3']],
                ['id'=>'n3c','type'=>'color',  'x'=>620, 'y'=>200, 'data'=>['text'=>'⚠️ تنبيه: كتابك متأخر عن الإعادة - الرجاء التسليم فوراً','color'=>'#f59e0b']],
                ['id'=>'n3d','type'=>'delay',  'x'=>900, 'y'=>200, 'data'=>['seconds'=>'0.5']],
            ],
            'edges' => [
                ['id'=>'e3ab','from'=>'n3a','to'=>'n3b','fromPort'=>'out'],
                ['id'=>'e3bc','from'=>'n3b','to'=>'n3c','fromPort'=>'out'],
                ['id'=>'e3cd','from'=>'n3c','to'=>'n3d','fromPort'=>'out'],
            ],
        ]);

        // ── 4. تسجيل عضو جديد ───────────────────────────────────────────────────
        // التدفق: سجّل الطلب → معالجة → تحقق العمر → قبول مع الصلاحيات أو رفض
        Workflow::create([
            'name'  => 'تسجيل عضو جديد',
            'nodes' => [
                ['id'=>'n4a','type'=>'log',       'x'=>70,  'y'=>200, 'data'=>['text'=>'طلب تسجيل عضو جديد: محمد عبدالله الخالد']],
                ['id'=>'n4b','type'=>'delay',      'x'=>340, 'y'=>200, 'data'=>['seconds'=>'1.5']],
                ['id'=>'n4c','type'=>'condition',  'x'=>600, 'y'=>200, 'data'=>['left'=>'21','op'=>'>','right'=>'18']],
                ['id'=>'n4d','type'=>'color',      'x'=>880, 'y'=>80,  'data'=>['text'=>'✓ تم إنشاء حساب العضوية بنجاح','color'=>'#22c55e']],
                ['id'=>'n4e','type'=>'color',      'x'=>1160,'y'=>80,  'data'=>['text'=>'الصلاحيات: استعارة 5 كتب | مدة الاستعارة: 14 يوم','color'=>'#3b82f6']],
                ['id'=>'n4f','type'=>'color',      'x'=>880, 'y'=>340, 'data'=>['text'=>'✗ العمر دون 18 - يلزم موافقة ولي الأمر','color'=>'#ef4444']],
            ],
            'edges' => [
                ['id'=>'e4ab','from'=>'n4a','to'=>'n4b','fromPort'=>'out'],
                ['id'=>'e4bc','from'=>'n4b','to'=>'n4c','fromPort'=>'out'],
                ['id'=>'e4cd','from'=>'n4c','to'=>'n4d','fromPort'=>'out-true'],
                ['id'=>'e4cf','from'=>'n4c','to'=>'n4f','fromPort'=>'out-false'],
                ['id'=>'e4de','from'=>'n4d','to'=>'n4e','fromPort'=>'out'],
            ],
        ]);

        // ── 5. التقرير الشهري ────────────────────────────────────────────────────
        // التدفق: عنوان → إحصائيات متسلسلة → ختام
        Workflow::create([
            'name'  => 'التقرير الشهري',
            'nodes' => [
                ['id'=>'n5a','type'=>'log',   'x'=>70,  'y'=>200, 'data'=>['text'=>'تقرير المكتبة - مايو 2026']],
                ['id'=>'n5b','type'=>'color', 'x'=>340, 'y'=>200, 'data'=>['text'=>'الكتب المستعارة هذا الشهر: 127 كتاب','color'=>'#06b6d4']],
                ['id'=>'n5c','type'=>'color', 'x'=>620, 'y'=>200, 'data'=>['text'=>'الأعضاء النشطين: 43 عضو','color'=>'#a855f7']],
                ['id'=>'n5d','type'=>'color', 'x'=>900, 'y'=>200, 'data'=>['text'=>'⚠️ الكتب المتأخرة: 8 كتب - غرامات مستحقة: 32 دينار','color'=>'#f59e0b']],
                ['id'=>'n5e','type'=>'color', 'x'=>1180,'y'=>200, 'data'=>['text'=>'✓ تم حفظ التقرير الشهري بنجاح','color'=>'#22c55e']],
            ],
            'edges' => [
                ['id'=>'e5ab','from'=>'n5a','to'=>'n5b','fromPort'=>'out'],
                ['id'=>'e5bc','from'=>'n5b','to'=>'n5c','fromPort'=>'out'],
                ['id'=>'e5cd','from'=>'n5c','to'=>'n5d','fromPort'=>'out'],
                ['id'=>'e5de','from'=>'n5d','to'=>'n5e','fromPort'=>'out'],
            ],
        ]);
    }
}

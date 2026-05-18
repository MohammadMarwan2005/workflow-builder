<?php

namespace Database\Seeders;

use App\Models\Estimate;
use App\Services\EstimateService;
use Illuminate\Database\Seeder;

class LibraryEstimateSeeder extends Seeder
{
    public function run(EstimateService $svc): void
    {
        Estimate::whereIn('name', [
            'نظام إدارة المكتبة',
            'تطبيق موبايل للمكتبة',
        ])->delete();

        // ── 1. نظام إدارة المكتبة — both FP + UCP ──────────────────────────────
        // ILF: كتب (avg), أعضاء (avg), استعارات (low), فئات (low)           = low:2 avg:2
        // EIF: API كتب ISBN (low), نظام بريد إلكتروني (avg)                 = low:1 avg:1
        // EI:  إضافة/تعديل/حذف كتاب (low×3), تسجيل عضو (avg),
        //       استعارة كتاب (avg), إعادة كتاب (avg), دفع غرامة (low)       = low:4 avg:3
        // EO:  تقرير استعارات (avg), قائمة المتأخرين (avg), كشف عضو (low)   = low:1 avg:2
        // EQ:  بحث كتب (avg), توفر كتاب (low), سجل عضو (low), إحصائيات (avg)= low:2 avg:2
        // GSC متوسطة لنظام ويب داخلي غير موزّع
        $libraryInputs = [
            'method'  => 'both',
            'project' => [
                'name'        => 'نظام إدارة المكتبة',
                'description' => 'نظام ويب لإدارة كتب المكتبة والأعضاء والاستعارات والغرامات',
            ],
            'cost' => ['hourly_rate' => 20, 'currency' => 'JOD'],
            'fp'   => [
                'components' => [
                    'ilf' => ['low' => 2, 'avg' => 2, 'high' => 0],
                    'eif' => ['low' => 1, 'avg' => 1, 'high' => 0],
                    'ei'  => ['low' => 4, 'avg' => 3, 'high' => 0],
                    'eo'  => ['low' => 1, 'avg' => 2, 'high' => 0],
                    'eq'  => ['low' => 2, 'avg' => 2, 'high' => 0],
                ],
                // GSC: communications=3, distributed=1, performance=2, config=1,
                //      transactions=2, online-entry=4, user-efficiency=3, online-update=3,
                //      complex=2, reuse=2, install=3, operation=3, multi-site=1, change=3
                'gsc'      => [3, 1, 2, 1, 2, 4, 3, 3, 2, 2, 3, 3, 1, 3],
                'language' => 'Java',
            ],
            'ucp' => [
                // Actors: نظام بريد (simple), مدير+مكتبي+عضو ويب (complex×3)
                'actors'   => ['simple' => 1, 'average' => 0, 'complex' => 3],
                // UCs simple(<3): دخول, خروج, عرض المستعارة
                // UCs avg(4-7):   بحث, إدارة فئات, تقارير, إدارة أعضاء
                // UCs complex(>7): استعارة, إعادة, إدارة مخزون
                'usecases' => ['simple' => 3, 'average' => 4, 'complex' => 3],
                // TCF: distributed=1, perf=2, ux=4, complex-proc=2, reuse=3,
                //       install=3, usability=4, portability=2, modifiability=3,
                //       concurrency=1, security=3, 3rd-party=2, training=2
                'tcf' => [1, 2, 4, 2, 3, 3, 4, 2, 3, 1, 3, 2, 2],
                // ECF: familiarity=4, app-exp=4, oo-exp=4, analyst=4,
                //       motivation=5, req-stability=4, part-time=0, lang-difficulty=1
                'ecf'                  => [4, 4, 4, 4, 5, 4, 0, 1],
                'productivity_factor'  => 20,
            ],
        ];

        Estimate::create([
            'name'    => 'نظام إدارة المكتبة',
            'inputs'  => $libraryInputs,
            'results' => $svc->compute($libraryInputs),
        ]);

        // ── 2. تطبيق موبايل للمكتبة — UCP فقط ─────────────────────────────────
        // أبسط: طالب عبر موبايل + API المكتبة
        $mobileInputs = [
            'method'  => 'ucp',
            'project' => [
                'name'        => 'تطبيق موبايل للمكتبة',
                'description' => 'تطبيق Flutter للطلاب: تصفح، بحث، حجز، واستعراض السجل',
            ],
            'cost' => ['hourly_rate' => 25, 'currency' => 'JOD'],
            'fp'   => [
                'components' => ['ilf'=>['low'=>0,'avg'=>0,'high'=>0],'eif'=>['low'=>0,'avg'=>0,'high'=>0],
                                 'ei'=>['low'=>0,'avg'=>0,'high'=>0],'eo'=>['low'=>0,'avg'=>0,'high'=>0],
                                 'eq'=>['low'=>0,'avg'=>0,'high'=>0]],
                'gsc'      => array_fill(0, 14, 0),
                'language' => null,
            ],
            'ucp' => [
                // Actors: API المكتبة (simple), طالب على موبايل (complex)
                'actors'   => ['simple' => 1, 'average' => 0, 'complex' => 1],
                // UCs simple: دخول, بحث سريع, عرض تفاصيل, ملف المستخدم
                // UCs avg:    تصفح الكتالوج, سجل الاستعارات, حجز كتاب
                // UCs complex: مسح باركود + استعارة
                'usecases' => ['simple' => 4, 'average' => 3, 'complex' => 1],
                // TCF: distributed=0, perf=3, ux=4, complex=1, reuse=2,
                //       install=4, usability=4, portability=3, modifiability=2,
                //       concurrency=1, security=4, 3rd-party=0, training=3
                'tcf' => [0, 3, 4, 1, 2, 4, 4, 3, 2, 1, 4, 0, 3],
                // ECF: familiarity=3, app-exp=3, oo-exp=4, analyst=3,
                //       motivation=4, req-stability=4, part-time=1, lang-difficulty=2
                'ecf'                 => [3, 3, 4, 3, 4, 4, 1, 2],
                'productivity_factor' => 20,
            ],
        ];

        Estimate::create([
            'name'    => 'تطبيق موبايل للمكتبة',
            'inputs'  => $mobileInputs,
            'results' => $svc->compute($mobileInputs),
        ]);
    }
}

@php
    $fmt   = fn ($n, $d = 2) => $n === null ? '—' : number_format((float) $n, $d);
    $int   = fn ($n) => $n === null ? '—' : number_format((int) $n);
    $money = fn ($n) => $n === null ? '—' : number_format((float) $n, 2) . ' ' . ($results['cost']['currency'] ?? 'JOD');

    $method      = $inputs['method'] ?? 'both';
    $methodLabel = ['fp' => 'Function Points', 'ucp' => 'Use Case Points', 'both' => 'FP و UCP معاً'][$method] ?? $method;

    $projectName = $inputs['project']['name'] ?? '—';
    $projectDesc = $inputs['project']['description'] ?? '';

    $fp     = $results['fp']  ?? null;
    $ucp    = $results['ucp'] ?? null;
    $costFp = $results['cost']['fp']  ?? null;
    $costUc = $results['cost']['ucp'] ?? null;
@endphp
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<style>
  body { font-family: xbriyaz, sans-serif; color: #111; font-size: 10.5pt; line-height: 1.65; }
  h1 { font-size: 20pt; margin: 0; color: #1e3a8a; }
  h2 { font-size: 13pt; color: #1e3a8a; border-bottom: 2px solid #1e3a8a; padding-bottom: 4px; margin: 18px 0 10px; }
  h3 { font-size: 11pt; color: #334155; margin: 12px 0 6px; }
  .meta { color:#64748b; font-size:9pt; margin-top:4px; }
  .hero { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 12px 14px; margin-bottom: 16px; }
  .hero .row { display:flex; justify-content:space-between; margin: 3px 0; }
  .hero .k { color:#64748b; font-size: 9.5pt; }
  .hero .v { font-weight: 600; }
  table { width: 100%; border-collapse: collapse; margin: 6px 0 10px; }
  th, td { border: 1px solid #cbd5e1; padding: 5px 7px; text-align: right; font-size: 9.5pt; }
  th { background: #f1f5f9; font-weight: 700; color: #334155; }
  td.num, th.num { text-align: center; font-family: monospace; }
  tr.total td { background: #eff6ff; font-weight: 700; color: #1e3a8a; }
  .kv { display: flex; justify-content: space-between; padding: 4px 8px; border-bottom: 1px solid #e2e8f0; font-size: 10pt; }
  .kv:last-child { border-bottom: none; }
  .kv .k { color: #64748b; }
  .kv .v { font-weight: 700; color: #111; font-family: monospace; }
  .kv.h .v { color: #16a34a; font-size: 12pt; }
  .summary-card { background: #fef3c7; border: 1px solid #fbbf24; border-radius: 6px; padding: 12px 14px; margin-top: 14px; }
  .summary-card h3 { color: #92400e; margin-top: 0; }
  .grid { display: table; width: 100%; }
  .grid > .col { display: table-cell; width: 50%; vertical-align: top; padding-left: 6px; padding-right: 6px; }
  .badge { display: inline-block; padding: 2px 8px; border-radius: 10px; font-size: 9pt; background: #dbeafe; color: #1e3a8a; }
  .note { font-size: 9pt; color: #64748b; font-style: italic; margin-top: 4px; }
</style>
</head>
<body>

  {{-- ── HEADER ─────────────────────────────────────────────────── --}}
  <h1>تقرير تقدير المشروع البرمجي</h1>
  <div class="meta">EstimAItor — مساعد هندسة البرمجيات الذكي · تاريخ التوليد: {{ $now }}</div>

  {{-- ── SECTION 1: PROJECT INFO ───────────────────────────────── --}}
  <h2>1) معلومات المشروع</h2>
  <div class="hero">
    <div class="row"><span class="k">اسم المشروع</span><span class="v">{{ $projectName }}</span></div>
    <div class="row"><span class="k">طريقة التقدير</span><span class="v"><span class="badge">{{ $methodLabel }}</span></span></div>
    <div class="row"><span class="k">العملة وسعر الساعة</span><span class="v">{{ $fmt($inputs['cost']['hourly_rate'] ?? 0) }} {{ $inputs['cost']['currency'] ?? 'JOD' }}</span></div>
    @if ($projectDesc)
      <div style="margin-top:8px;border-top:1px solid #e2e8f0;padding-top:8px;color:#334155">{{ $projectDesc }}</div>
    @endif
  </div>

  {{-- ── SECTION 2: INPUTS ─────────────────────────────────────── --}}
  <h2>2) المدخلات</h2>

  @if ($fp)
    <h3>أ‌. مكوّنات Function Points</h3>
    <table>
      <thead>
        <tr>
          <th>النوع</th><th class="num">Low</th><th class="num">Avg</th><th class="num">High</th>
          <th class="num">الأوزان (L/A/H)</th><th class="num">المجموع</th>
        </tr>
      </thead>
      <tbody>
        @php
          $fpTypes = [
            'ilf' => ['ILF — ملف منطقي داخلي', [7,10,15]],
            'eif' => ['EIF — ملف واجهة خارجي', [5,7,10]],
            'ei'  => ['EI — إدخال خارجي',     [3,4,6]],
            'eo'  => ['EO — إخراج خارجي',     [4,5,7]],
            'eq'  => ['EQ — استعلام خارجي',   [3,4,6]],
          ];
          $bd = $fp['perTypeBreakdown'] ?? [];
        @endphp
        @foreach ($fpTypes as $key => [$label, $w])
          @php $row = $bd[$key] ?? ['low'=>0,'avg'=>0,'high'=>0,'subtotal'=>0]; @endphp
          <tr>
            <td>{{ $label }}</td>
            <td class="num">{{ $int($row['low']) }}</td>
            <td class="num">{{ $int($row['avg']) }}</td>
            <td class="num">{{ $int($row['high']) }}</td>
            <td class="num">{{ $w[0] }} / {{ $w[1] }} / {{ $w[2] }}</td>
            <td class="num"><strong>{{ $int($row['subtotal']) }}</strong></td>
          </tr>
        @endforeach
        <tr class="total">
          <td colspan="5">UFP — مجموع نقاط الوظيفة غير المعدّلة</td>
          <td class="num">{{ $int($fp['ufp']) }}</td>
        </tr>
      </tbody>
    </table>

    <h3>ب‌. الخصائص العامة للنظام (GSC) — تأثير من 0 إلى 5</h3>
    @php
      $gscLabels = ['Data Communications','Distributed Processing','Performance','Heavily Used Configuration',
        'Transaction Rates','Online Data Entry','End-User Efficiency','Online Update',
        'Complex Processing','Reusability','Installation Ease','Operational Ease',
        'Multiple Sites','Facilitate Change'];
      $gsc = $inputs['fp']['gsc'] ?? array_fill(0, 14, 0);
    @endphp
    <table>
      <thead><tr><th>#</th><th>الخاصية</th><th class="num">التأثير (DI)</th></tr></thead>
      <tbody>
        @foreach ($gscLabels as $i => $lbl)
          <tr>
            <td class="num">{{ $i + 1 }}</td>
            <td>{{ $lbl }}</td>
            <td class="num">{{ $int($gsc[$i] ?? 0) }}</td>
          </tr>
        @endforeach
        <tr class="total">
          <td colspan="2">TDI — مجموع درجات التأثير</td>
          <td class="num">{{ $int($fp['tdi']) }}</td>
        </tr>
      </tbody>
    </table>
  @endif

  @if ($ucp)
    <h3>ج‌. الفاعلون وحالات الاستخدام</h3>
    @php
      $actors   = $inputs['ucp']['actors']   ?? ['simple'=>0,'average'=>0,'complex'=>0];
      $usecases = $inputs['ucp']['usecases'] ?? ['simple'=>0,'average'=>0,'complex'=>0];
    @endphp
    <div class="grid">
      <div class="col">
        <table>
          <thead><tr><th colspan="3">الفاعلون (Actors)</th></tr><tr><th>النوع</th><th class="num">العدد</th><th class="num">الوزن</th></tr></thead>
          <tbody>
            <tr><td>Simple (API)</td><td class="num">{{ $int($actors['simple']) }}</td><td class="num">×1</td></tr>
            <tr><td>Average (بروتوكول)</td><td class="num">{{ $int($actors['average']) }}</td><td class="num">×2</td></tr>
            <tr><td>Complex (GUI/شخص)</td><td class="num">{{ $int($actors['complex']) }}</td><td class="num">×3</td></tr>
            <tr class="total"><td colspan="2">UAW</td><td class="num">{{ $int($ucp['uaw']) }}</td></tr>
          </tbody>
        </table>
      </div>
      <div class="col">
        <table>
          <thead><tr><th colspan="3">حالات الاستخدام (Use Cases)</th></tr><tr><th>النوع</th><th class="num">العدد</th><th class="num">الوزن</th></tr></thead>
          <tbody>
            <tr><td>Simple (&lt;3 معاملات)</td><td class="num">{{ $int($usecases['simple']) }}</td><td class="num">×5</td></tr>
            <tr><td>Average (4–7 معاملات)</td><td class="num">{{ $int($usecases['average']) }}</td><td class="num">×10</td></tr>
            <tr><td>Complex (&gt;7 معاملات)</td><td class="num">{{ $int($usecases['complex']) }}</td><td class="num">×15</td></tr>
            <tr class="total"><td colspan="2">UUCW</td><td class="num">{{ $int($ucp['uucw']) }}</td></tr>
          </tbody>
        </table>
      </div>
    </div>

    <h3>د‌. عوامل التعقيد التقني (TCF) — 13 عاملاً</h3>
    @php
      $tcfLabels = ['Distributed System','Performance','End User Efficiency','Complex Internal Processing',
        'Reusability','Installability','Usability','Portability','Modifiability','Concurrency',
        'Special Security','Direct Third-Party Access','Special User Training'];
      $tcfWeights = [2,1,1,1,1,0.5,0.5,2,1,1,1,1,1];
      $tcfInputs = $inputs['ucp']['tcf'] ?? array_fill(0, 13, 0);
    @endphp
    <table>
      <thead><tr><th>#</th><th>العامل</th><th class="num">الوزن</th><th class="num">التقييم</th><th class="num">القيمة</th></tr></thead>
      <tbody>
        @foreach ($tcfLabels as $i => $lbl)
          @php $r = $tcfInputs[$i] ?? 0; $w = $tcfWeights[$i]; @endphp
          <tr>
            <td class="num">T{{ $i + 1 }}</td>
            <td>{{ $lbl }}</td>
            <td class="num">{{ $w }}</td>
            <td class="num">{{ $int($r) }}</td>
            <td class="num">{{ $fmt($w * $r, 2) }}</td>
          </tr>
        @endforeach
        <tr class="total">
          <td colspan="4">TFactor</td>
          <td class="num">{{ $fmt($ucp['tFactor']) }}</td>
        </tr>
      </tbody>
    </table>

    <h3>ه‌. عوامل البيئة (ECF) — 8 عوامل</h3>
    @php
      $ecfLabels = ['Familiarity with Process','Application Experience','Object-Oriented Experience',
        'Analyst Capability','Team Motivation','Stability of Requirements',
        'Part-Time Workers','Difficult Programming Language'];
      $ecfWeights = [1.5, 0.5, 1, 0.5, 1, 2, -1, -1];
      $ecfInputs = $inputs['ucp']['ecf'] ?? array_fill(0, 8, 0);
    @endphp
    <table>
      <thead><tr><th>#</th><th>العامل</th><th class="num">الوزن</th><th class="num">التقييم</th><th class="num">القيمة</th></tr></thead>
      <tbody>
        @foreach ($ecfLabels as $i => $lbl)
          @php $r = $ecfInputs[$i] ?? 0; $w = $ecfWeights[$i]; @endphp
          <tr>
            <td class="num">E{{ $i + 1 }}</td>
            <td>{{ $lbl }}</td>
            <td class="num">{{ $w }}</td>
            <td class="num">{{ $int($r) }}</td>
            <td class="num">{{ $fmt($w * $r, 2) }}</td>
          </tr>
        @endforeach
        <tr class="total">
          <td colspan="4">EFactor</td>
          <td class="num">{{ $fmt($ucp['eFactor']) }}</td>
        </tr>
      </tbody>
    </table>
  @endif

  {{-- ── SECTION 3: RESULTS ────────────────────────────────────── --}}
  <h2>3) النتائج النهائية</h2>

  <div class="grid">
    @if ($fp)
      <div class="col">
        <div class="hero">
          <h3 style="margin-top:0">📐 Function Points</h3>
          <div class="kv"><span class="k">UFP</span><span class="v">{{ $int($fp['ufp']) }}</span></div>
          <div class="kv"><span class="k">TDI</span><span class="v">{{ $int($fp['tdi']) }}</span></div>
          <div class="kv"><span class="k">VAF = 0.65 + 0.01 × TDI</span><span class="v">{{ $fmt($fp['vaf']) }}</span></div>
          <div class="kv h"><span class="k">FP النهائي</span><span class="v">{{ $fmt($fp['fp']) }}</span></div>
          @if ($fp['loc'] !== null)
            <div class="kv"><span class="k">LOC ({{ $fp['language'] }}) · Backfiring</span><span class="v">{{ $int($fp['loc']) }}</span></div>
          @endif
        </div>
      </div>
    @endif

    @if ($ucp)
      <div class="col">
        <div class="hero">
          <h3 style="margin-top:0">🎯 Use Case Points</h3>
          <div class="kv"><span class="k">UAW + UUCW = UUCP</span><span class="v">{{ $int($ucp['uaw']) }} + {{ $int($ucp['uucw']) }} = {{ $int($ucp['uucp']) }}</span></div>
          <div class="kv"><span class="k">TFactor → TCF</span><span class="v">{{ $fmt($ucp['tFactor']) }} → {{ $fmt($ucp['tcf']) }}</span></div>
          <div class="kv"><span class="k">EFactor → ECF</span><span class="v">{{ $fmt($ucp['eFactor']) }} → {{ $fmt($ucp['ecf']) }}</span></div>
          <div class="kv h"><span class="k">UCP النهائي</span><span class="v">{{ $fmt($ucp['ucp']) }}</span></div>
        </div>
      </div>
    @endif
  </div>

  {{-- ── SECTION 4: EFFORT & COST ──────────────────────────────── --}}
  <h2>4) الجهد والتكلفة</h2>
  <table>
    <thead><tr><th>الطريقة</th><th class="num">الحجم</th><th class="num">معامل التحويل</th><th class="num">الجهد (ساعة)</th><th class="num">التكلفة</th></tr></thead>
    <tbody>
      @if ($fp)
        <tr>
          <td>Function Points</td>
          <td class="num">{{ $fmt($fp['fp']) }} FP</td>
          <td class="num">{{ $fp['hoursPerFp'] }} hr/FP</td>
          <td class="num"><strong>{{ $fmt($fp['effortHours']) }}</strong></td>
          <td class="num"><strong>{{ $money($costFp) }}</strong></td>
        </tr>
      @endif
      @if ($ucp)
        <tr>
          <td>Use Case Points</td>
          <td class="num">{{ $fmt($ucp['ucp']) }} UCP</td>
          <td class="num">{{ $ucp['productivity_factor'] }} hr/UCP</td>
          <td class="num"><strong>{{ $fmt($ucp['effortHours']) }}</strong></td>
          <td class="num"><strong>{{ $money($costUc) }}</strong></td>
        </tr>
      @endif
    </tbody>
  </table>
  @if ($fp)
    <div class="note">* معامل التحويل لـ FP (8 ساعة/FP) قيمة افتراضية اعتيادية لتقدير الجهد من حجم FP — يمكن معايرتها وفق بيانات تاريخية للفريق.</div>
  @endif

  {{-- ── SECTION 5: SUMMARY ────────────────────────────────────── --}}
  <h2>5) الملخص العام</h2>
  <div class="summary-card">
    <h3>خلاصة التقدير</h3>
    <p>
      تم تقدير مشروع <strong>{{ $projectName }}</strong> باستخدام
      @if ($method === 'both')
        طريقتي <strong>Function Point</strong> و <strong>Use Case Point</strong>.
      @elseif ($method === 'fp')
        طريقة <strong>Function Point</strong>.
      @else
        طريقة <strong>Use Case Point</strong>.
      @endif
    </p>
    <ul style="margin: 6px 0 0; padding-right: 18px;">
      @if ($fp)
        <li>
          <strong>FP:</strong> حجم {{ $fmt($fp['fp']) }} نقطة وظيفة، جهد تقديري ≈ <strong>{{ $fmt($fp['effortHours']) }}</strong> ساعة عمل،
          تكلفة ≈ <strong>{{ $money($costFp) }}</strong>.
        </li>
      @endif
      @if ($ucp)
        <li>
          <strong>UCP:</strong> حجم {{ $fmt($ucp['ucp']) }} نقطة حالة استخدام، جهد تقديري ≈ <strong>{{ $fmt($ucp['effortHours']) }}</strong> ساعة عمل،
          تكلفة ≈ <strong>{{ $money($costUc) }}</strong>.
        </li>
      @endif
    </ul>
  </div>

</body>
</html>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Software Engineering AI Assistant</title>
<link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600;700&family=IBM+Plex+Sans+Arabic:wght@300;400;600;700&display=swap" rel="stylesheet"/>
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
:root{
  --bg:#0a0d12;--surface:#111520;--surface2:#161c2a;--surface3:#1e2535;
  --border:#252e42;--border2:#2e3a52;
  --accent:#3b82f6;--green:#22c55e;--amber:#f59e0b;--purple:#a855f7;--cyan:#06b6d4;
  --text:#e2e8f0;--text2:#94a3b8;--text3:#475569;
  --mono:'JetBrains Mono',monospace;--sans:'IBM Plex Sans Arabic',sans-serif;
}
html,body{height:100%}
body{background:var(--bg);color:var(--text);font-family:var(--sans);min-height:100vh;display:flex;flex-direction:column}
body::before{content:'';position:fixed;inset:0;background-image:radial-gradient(circle,var(--border) 1px,transparent 1px);background-size:28px 28px;opacity:.35;pointer-events:none;z-index:0}

.shell{position:relative;z-index:1;flex:1;display:flex;flex-direction:column;max-width:1100px;margin:0 auto;padding:48px 24px;width:100%}

.brand{display:flex;align-items:center;gap:12px;margin-bottom:8px}
.brand-mark{width:42px;height:42px;border-radius:10px;background:linear-gradient(135deg,var(--accent),var(--purple));display:flex;align-items:center;justify-content:center;font-family:var(--mono);font-weight:700;color:#fff;font-size:18px;flex-shrink:0}
.brand-text{display:flex;flex-direction:column;line-height:1.2}
.brand-en{font-family:var(--mono);font-size:12px;color:var(--text2);letter-spacing:.5px}
.brand-ar{font-size:15px;font-weight:700;color:var(--text)}

.hero{margin-top:42px;margin-bottom:36px;max-width:780px}
.hero h1{font-size:36px;font-weight:700;line-height:1.35;margin-bottom:14px}
.hero h1 .grad{background:linear-gradient(135deg,var(--accent),var(--cyan));-webkit-background-clip:text;background-clip:text;color:transparent}
.hero p{color:var(--text2);font-size:16px;line-height:1.85}

.tools{display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:18px;margin-top:8px}
.tool{background:var(--surface);border:1px solid var(--border);border-radius:14px;padding:24px;display:flex;flex-direction:column;gap:14px;transition:all .2s;text-decoration:none;color:inherit;position:relative;overflow:hidden}
.tool::after{content:'';position:absolute;inset:0;border-radius:14px;border:1px solid transparent;pointer-events:none;transition:border-color .2s}
.tool:hover{transform:translateY(-3px);box-shadow:0 18px 40px -20px rgba(0,0,0,.6)}
.tool:hover::after{border-color:var(--accent)}
.tool-head{display:flex;align-items:center;gap:12px}
.tool-icon{width:44px;height:44px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:22px;flex-shrink:0}
.tool-icon.flow{background:rgba(59,130,246,.12);color:var(--accent);border:1px solid rgba(59,130,246,.3)}
.tool-icon.est{background:rgba(34,197,94,.12);color:var(--green);border:1px solid rgba(34,197,94,.3)}
.tool-name-row{display:flex;flex-direction:column;line-height:1.25}
.tool-name{font-size:18px;font-weight:700;font-family:var(--mono);letter-spacing:-.3px}
.tool-tag{font-size:11px;color:var(--text3);font-family:var(--mono);letter-spacing:.5px;margin-top:2px}
.tool-desc{font-size:14px;color:var(--text2);line-height:1.85;flex:1;min-height:60px}
.tool-features{display:flex;flex-wrap:wrap;gap:6px}
.chip{font-size:11px;padding:3px 9px;border-radius:14px;background:var(--surface3);color:var(--text2);border:1px solid var(--border2);font-family:var(--mono)}
.tool-cta{display:flex;align-items:center;justify-content:space-between;margin-top:6px;padding-top:14px;border-top:1px solid var(--border)}
.tool-cta span{font-size:13px;color:var(--text2)}
.tool-cta .arrow{font-size:18px;color:var(--accent);transition:transform .2s}
.tool:hover .tool-cta .arrow{transform:translateX(-6px)}

.footer{margin-top:auto;padding-top:42px;color:var(--text3);font-size:12px;font-family:var(--mono);text-align:center}
</style>
</head>
<body>
<div class="shell">

  <div class="brand">
    <div class="brand-mark">AI</div>
    <div class="brand-text">
      <span class="brand-en">SE AI ASSISTANT</span>
      <span class="brand-ar">مساعد هندسة البرمجيات الذكي</span>
    </div>
  </div>

  <div class="hero">
    <h1>أدوات ذكية تساعدك في <span class="grad">تصميم وتقدير</span> مشاريعك البرمجية</h1>
    <p>مجموعة من الأدوات المدعومة بالذكاء الاصطناعي لطلبة هندسة البرمجيات. اختَر الأداة التي تحتاجها لتبدأ.</p>
  </div>

  <div class="tools">

    <a href="/autoflow" class="tool">
      <div class="tool-head">
        <div class="tool-icon flow">🔁</div>
        <div class="tool-name-row">
          <span class="tool-name">Autoflow</span>
          <span class="tool-tag">WORKFLOW BUILDER</span>
        </div>
      </div>
      <p class="tool-desc">محرّر بصري لبناء سير عمل (workflows) من عُقَد قابلة للسحب والربط، مع شات ذكي يتيح لك تشغيلها بالاسم.</p>
      <div class="tool-features">
        <span class="chip">Drag &amp; Drop</span>
        <span class="chip">Conditions</span>
        <span class="chip">Loops</span>
        <span class="chip">AI Chat</span>
      </div>
      <div class="tool-cta">
        <span>افتح الأداة</span>
        <span class="arrow">←</span>
      </div>
    </a>

    <a href="/estimator" class="tool">
      <div class="tool-head">
        <div class="tool-icon est">📊</div>
        <div class="tool-name-row">
          <span class="tool-name">EstimAItor</span>
          <span class="tool-tag">FP &amp; UCP ESTIMATION</span>
        </div>
      </div>
      <p class="tool-desc">شات بوت يساعدك على تقدير حجم وجهد وتكلفة المشاريع البرمجية باستخدام طريقتي Function Point و Use Case Point، مع توليد تقرير PDF نهائي.</p>
      <div class="tool-features">
        <span class="chip">Function Points</span>
        <span class="chip">Use Case Points</span>
        <span class="chip">PDF Report</span>
        <span class="chip">AI Chat</span>
      </div>
      <div class="tool-cta">
        <span>افتح الأداة</span>
        <span class="arrow">←</span>
      </div>
    </a>

  </div>

  <div class="footer">
    Software Engineering AI Assistant · مشروع عملي هندسة برمجيات 2
  </div>

</div>
</body>
</html>

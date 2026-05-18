<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>EstimAItor — تقدير المشاريع البرمجية</title>
<link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600;700&family=IBM+Plex+Sans+Arabic:wght@300;400;600;700&display=swap" rel="stylesheet"/>
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
:root{
  --bg:#0a0d12;--surface:#111520;--surface2:#161c2a;--surface3:#1e2535;
  --border:#252e42;--border2:#2e3a52;
  --accent:#3b82f6;--green:#22c55e;--amber:#f59e0b;--red:#ef4444;--purple:#a855f7;--cyan:#06b6d4;
  --text:#e2e8f0;--text2:#94a3b8;--text3:#475569;
  --mono:'JetBrains Mono',monospace;--sans:'IBM Plex Sans Arabic',sans-serif;
}
html,body,#root{height:100%;overflow:hidden}
body{background:var(--bg);color:var(--text);font-family:var(--sans);font-size:14px}
#root{display:flex;flex-direction:column}

/* TOPBAR */
.topbar{height:54px;background:var(--surface);border-bottom:1px solid var(--border);display:flex;align-items:center;gap:14px;padding:0 18px;flex-shrink:0;z-index:50}
.back{color:var(--text2);text-decoration:none;font-size:14px;padding:6px 10px;border-radius:6px;border:1px solid var(--border2);transition:all .15s}
.back:hover{color:var(--text);background:var(--surface2);border-color:var(--accent)}
.brand-mark{width:34px;height:34px;border-radius:8px;background:linear-gradient(135deg,var(--accent),var(--purple));display:flex;align-items:center;justify-content:center;font-family:var(--mono);font-weight:700;color:#fff;font-size:14px}
.brand-name{font-family:var(--mono);font-weight:700;font-size:15px;color:var(--text);letter-spacing:-.3px}
.brand-name span{color:var(--text3);font-weight:400}
.method-tabs{display:flex;gap:0;background:var(--surface2);border:1px solid var(--border2);border-radius:8px;overflow:hidden}
.method-tab{padding:7px 14px;font-size:12px;color:var(--text2);cursor:pointer;font-family:var(--mono);font-weight:600;letter-spacing:.5px;border:none;background:transparent;transition:all .15s}
.method-tab:hover{color:var(--text);background:var(--surface3)}
.method-tab.active{background:var(--accent);color:#fff}
.tb-actions{margin-right:auto;display:flex;gap:8px}
.tb-name{padding:7px 12px;background:var(--surface2);border:1px solid var(--border2);border-radius:6px;color:var(--text);font-size:13px;width:240px;outline:none}
.tb-name:focus{border-color:var(--accent)}

/* WORKSPACE — three columns: chat (visual right) | inputs (middle) | results (visual left) */
.workspace{flex:1;display:flex;overflow:hidden}
.chat-col{width:420px;flex-shrink:0;background:var(--surface);border-left:1px solid var(--border);display:flex;flex-direction:column;overflow:hidden}
.inputs-col{flex:1;overflow-y:auto;padding:22px 26px;background:var(--bg);min-width:0}
.results-col{width:340px;flex-shrink:0;border-right:1px solid var(--border);overflow-y:auto;padding:22px 22px 30px;background:var(--surface)}
@media (max-width:1200px){
  .chat-col{width:360px}
  .results-col{width:300px}
}

/* SECTIONS */
.section{background:var(--surface);border:1px solid var(--border);border-radius:10px;margin-bottom:16px;overflow:hidden}
.section-head{padding:11px 16px;background:var(--surface2);border-bottom:1px solid var(--border);display:flex;align-items:center;gap:10px;font-size:13px;font-weight:700;color:var(--text);user-select:none}
.section-icon{width:24px;height:24px;border-radius:6px;display:flex;align-items:center;justify-content:center;font-size:13px;flex-shrink:0}
.section-icon.proj{background:rgba(168,85,247,.15);color:var(--purple)}
.section-icon.cost{background:rgba(245,158,11,.15);color:var(--amber)}
.section-icon.fp  {background:rgba(59,130,246,.15);color:var(--accent)}
.section-icon.ucp {background:rgba(34,197,94,.15);color:var(--green)}
.section-tag{margin-right:auto;font-family:var(--mono);font-size:10px;color:var(--text3);letter-spacing:1px}
.section-body{padding:14px 16px}
.section.collapsed .section-body{display:none}

/* FIELDS */
.field{margin-bottom:10px}
.field:last-child{margin-bottom:0}
.field-row{display:flex;gap:10px;align-items:center}
.field label{font-size:11px;color:var(--text2);display:block;margin-bottom:5px;font-weight:600}
.field input[type=text],.field input[type=number],.field select,.field textarea{
  width:100%;background:var(--surface2);border:1px solid var(--border2);border-radius:6px;
  padding:7px 10px;color:var(--text);font-family:var(--sans);font-size:13px;outline:none;
  transition:border-color .12s
}
.field input:focus,.field select:focus,.field textarea:focus{border-color:var(--accent)}
.field textarea{min-height:60px;resize:vertical;font-family:var(--sans)}

/* Component count table */
.cc-table{width:100%;border-collapse:collapse;font-size:13px}
.cc-table th,.cc-table td{padding:7px 6px;text-align:right}
.cc-table th{font-size:10px;color:var(--text3);font-weight:700;letter-spacing:.8px;text-transform:uppercase;border-bottom:1px solid var(--border2)}
.cc-table td{border-bottom:1px solid var(--border)}
.cc-table tr:last-child td{border-bottom:none}
.cc-type{font-family:var(--mono);font-weight:700;color:var(--accent);font-size:12px}
.cc-help{color:var(--text3);font-size:10px;font-weight:400;margin-right:4px}
.cc-num{width:60px;background:var(--surface2);border:1px solid var(--border2);border-radius:5px;padding:4px 6px;color:var(--text);font-family:var(--mono);font-size:12px;text-align:center;outline:none}
.cc-num:focus{border-color:var(--accent)}
.cc-sub{font-family:var(--mono);font-weight:700;color:var(--green);font-size:13px;text-align:center}

/* Slider row */
.sl{display:flex;align-items:center;gap:10px;padding:6px 0;border-bottom:1px solid var(--border)}
.sl:last-child{border-bottom:none}
.sl-num{font-family:var(--mono);color:var(--text3);font-size:11px;width:24px;text-align:center;flex-shrink:0}
.sl-lbl{flex:1;font-size:12px;color:var(--text2);min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.sl-input{width:130px;flex-shrink:0;direction:ltr}
.sl-val{width:30px;font-family:var(--mono);font-weight:700;color:var(--accent);text-align:center;flex-shrink:0;font-size:13px}
input[type=range]{width:100%;height:4px;-webkit-appearance:none;appearance:none;background:var(--surface3);border-radius:2px;outline:none}
input[type=range]::-webkit-slider-thumb{-webkit-appearance:none;width:14px;height:14px;border-radius:50%;background:var(--accent);cursor:pointer;border:2px solid var(--surface)}
input[type=range]::-moz-range-thumb{width:14px;height:14px;border-radius:50%;background:var(--accent);cursor:pointer;border:2px solid var(--surface);border-width:2px}

/* Two-col grid for actor/uc counts */
.grid2{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.three-row{display:grid;grid-template-columns:1fr 60px 60px 60px;gap:8px;align-items:center;padding:6px 0;border-bottom:1px solid var(--border)}
.three-row:last-child{border-bottom:none}
.three-row .l{font-size:12px;color:var(--text2)}
.three-row .l small{color:var(--text3);font-size:10px;display:block}

/* RESULTS */
.r-card{background:var(--bg);border:1px solid var(--border2);border-radius:10px;margin-bottom:14px;overflow:hidden}
.r-card-head{padding:10px 14px;background:linear-gradient(135deg,var(--surface3),var(--surface2));border-bottom:1px solid var(--border);display:flex;align-items:center;gap:8px;font-size:13px;font-weight:700}
.r-card.fp .r-card-head{border-bottom-color:rgba(59,130,246,.3)}
.r-card.ucp .r-card-head{border-bottom-color:rgba(34,197,94,.3)}
.r-card-body{padding:12px 14px}
.r-row{display:flex;justify-content:space-between;align-items:center;padding:6px 0;border-bottom:1px solid var(--border);font-size:12px}
.r-row:last-child{border-bottom:none}
.r-row .k{color:var(--text2);font-family:var(--mono);font-size:11px;letter-spacing:.5px}
.r-row .v{font-family:var(--mono);font-weight:700;color:var(--text);font-size:13px}
.r-row.headline .v{font-size:16px;color:var(--accent)}
.ucp .r-row.headline .v{color:var(--green)}
.r-row.cost .v{color:var(--amber)}
.empty-r{padding:30px 14px;text-align:center;color:var(--text3);font-size:12px;line-height:1.8}

/* BUTTONS */
.btn{height:36px;padding:0 16px;border-radius:7px;border:none;cursor:pointer;font-family:var(--sans);font-size:13px;font-weight:600;display:inline-flex;align-items:center;justify-content:center;gap:6px;transition:all .15s;white-space:nowrap}
.btn-ghost{background:transparent;color:var(--text2);border:1px solid var(--border2)}
.btn-ghost:hover{background:var(--surface2);color:var(--text)}
.btn-primary{background:linear-gradient(135deg,var(--accent),#2563eb);color:#fff}
.btn-primary:hover{filter:brightness(1.1);transform:translateY(-1px)}
.btn-pdf{background:linear-gradient(135deg,var(--green),#16a34a);color:#fff;width:100%;margin-top:8px}
.btn-pdf:hover{filter:brightness(1.1);transform:translateY(-1px)}
.btn:disabled{opacity:.4;cursor:not-allowed;transform:none}

.actions-row{display:flex;gap:8px;margin-top:12px}
.actions-row .btn{flex:1}

/* CHAT — docked right column */
.chat-head{padding:14px 18px;border-bottom:1px solid var(--border);display:flex;align-items:center;gap:10px;background:linear-gradient(135deg,var(--surface3),var(--surface2));flex-shrink:0}
.chat-head .avatar{width:36px;height:36px;border-radius:9px;background:linear-gradient(135deg,var(--accent),var(--purple));display:flex;align-items:center;justify-content:center;color:#fff;font-size:18px;flex-shrink:0}
.chat-head .who{display:flex;flex-direction:column;line-height:1.25;min-width:0}
.chat-head .who .nm{font-size:13px;font-weight:700}
.chat-head .who .st{font-size:10px;color:var(--green);font-family:var(--mono);letter-spacing:.5px}
.chat-head .who .st .dot{display:inline-block;width:6px;height:6px;border-radius:50%;background:var(--green);margin-left:5px;animation:pulse 1.6s infinite}
.chat-msgs{flex:1;overflow-y:auto;padding:16px;display:flex;flex-direction:column;gap:10px}
.msg{padding:10px 12px;border-radius:10px;max-width:88%;font-size:13px;line-height:1.75;white-space:pre-wrap;word-wrap:break-word}
.msg.user{background:var(--accent);color:#fff;margin-left:auto;border-bottom-right-radius:3px}
.msg.assistant{background:var(--surface2);color:var(--text);border:1px solid var(--border);border-bottom-left-radius:3px}
.msg.action{align-self:flex-start;background:rgba(34,197,94,.08);color:var(--green);border:1px dashed rgba(34,197,94,.4);font-family:var(--mono);font-size:11px;padding:6px 10px;border-radius:6px;max-width:95%}
.msg.error{background:rgba(239,68,68,.1);color:var(--red);border:1px solid var(--red)}
.chat-input-row{padding:12px;border-top:1px solid var(--border);display:flex;gap:8px;background:var(--surface2);flex-shrink:0}
.chat-input{flex:1;background:var(--bg);border:1px solid var(--border2);border-radius:7px;padding:9px 12px;color:var(--text);font-family:var(--sans);font-size:13px;outline:none;resize:none;line-height:1.5;max-height:120px}
.chat-input:focus{border-color:var(--accent)}
.chat-send{width:44px;background:var(--accent);border:none;border-radius:7px;color:#fff;cursor:pointer;font-size:16px;transition:all .15s}
.chat-send:hover:not(:disabled){filter:brightness(1.1)}
.chat-send:disabled{opacity:.5;cursor:not-allowed}
.chat-suggestions{padding:0 12px 10px;display:flex;flex-wrap:wrap;gap:6px;background:var(--surface2);border-top:1px solid var(--border);flex-shrink:0}
.suggestion{padding:5px 10px;background:var(--bg);border:1px solid var(--border2);border-radius:14px;font-size:11px;color:var(--text2);cursor:pointer;transition:all .15s}
.suggestion:hover{border-color:var(--accent);color:var(--text)}

@keyframes pulse{0%,100%{opacity:1;transform:scale(1)}50%{opacity:.4;transform:scale(.8)}}

/* MODAL */
.modal-backdrop{position:fixed;inset:0;background:rgba(0,0,0,.65);z-index:200;display:flex;align-items:center;justify-content:center;animation:fadeIn .15s}
.modal{background:var(--surface);border:1px solid var(--border2);border-radius:12px;min-width:420px;max-width:560px;max-height:80vh;display:flex;flex-direction:column;overflow:hidden}
.modal-h{padding:14px 18px;border-bottom:1px solid var(--border);font-size:14px;font-weight:700}
.modal-b{padding:6px 0;overflow-y:auto;flex:1;min-height:80px;max-height:50vh}
.modal-row{padding:10px 18px;display:flex;align-items:center;gap:10px;cursor:pointer;border-bottom:1px solid var(--border);transition:background .12s}
.modal-row:last-child{border-bottom:none}
.modal-row:hover{background:var(--surface2)}
.modal-row .nm{flex:1;font-size:13px;font-weight:600}
.modal-row .dt{font-size:11px;color:var(--text3);font-family:var(--mono)}
.modal-row .del{padding:4px 8px;background:transparent;border:1px solid var(--red);color:var(--red);border-radius:5px;cursor:pointer;font-size:11px}
.modal-row .del:hover{background:var(--red);color:#fff}
.modal-f{padding:12px 18px;border-top:1px solid var(--border);display:flex;justify-content:flex-end;gap:8px}
.modal-empty{padding:30px 20px;text-align:center;color:var(--text3);font-size:13px}

@keyframes fadeIn{from{opacity:0;transform:translateY(3px)}to{opacity:1;transform:none}}
@keyframes spin{to{transform:rotate(360deg)}}
.spinner{width:14px;height:14px;border:2px solid var(--text3);border-top-color:var(--accent);border-radius:50%;animation:spin .8s linear infinite;display:inline-block}

/* Status pill */
.pill{display:inline-block;padding:2px 8px;border-radius:10px;font-size:10px;font-family:var(--mono);font-weight:700;letter-spacing:.5px}
.pill.live{background:rgba(34,197,94,.15);color:var(--green);border:1px solid rgba(34,197,94,.3)}
.pill.dim{background:var(--surface3);color:var(--text3);border:1px solid var(--border2)}
</style>
</head>
<body>
<div id="root"></div>

<script src="https://unpkg.com/react@18/umd/react.production.min.js" crossorigin></script>
<script src="https://unpkg.com/react-dom@18/umd/react-dom.production.min.js" crossorigin></script>
<script src="https://unpkg.com/@babel/standalone/babel.min.js"></script>

<script type="text/babel" data-presets="react">
@verbatim
const {useState, useEffect, useRef, useMemo, useCallback} = React;

// ── CONSTANTS ────────────────────────────────────────────────────────────────
const API = '/api/estimator';
const SK  = 'estimator_draft_v1';

const GSC_LABELS = [
  'Data Communications','Distributed Processing','Performance','Heavily Used Configuration',
  'Transaction Rates','Online Data Entry','End-User Efficiency','Online Update',
  'Complex Processing','Reusability','Installation Ease','Operational Ease',
  'Multiple Sites','Facilitate Change',
];
const TCF_LABELS = [
  'Distributed System','Performance','End User Efficiency','Complex Internal Processing',
  'Reusability','Installability','Usability','Portability','Modifiability','Concurrency',
  'Special Security','Direct Third-Party Access','Special User Training',
];
const TCF_WEIGHTS = [2,1,1,1,1,0.5,0.5,2,1,1,1,1,1];
const ECF_LABELS = [
  'Familiarity with Process','Application Experience','Object-Oriented Experience',
  'Analyst Capability','Team Motivation','Stability of Requirements',
  'Part-Time Workers','Difficult Programming Language',
];
const ECF_WEIGHTS = [1.5,0.5,1,0.5,1,2,-1,-1];
const LANGUAGES = ['Java','C++','C','JavaScript','SQL','Visual Basic','COBOL','Smalltalk','PowerBuilder','Ada','Assembler','PL/1','SAS','Perl'];
const CURRENCIES = ['JOD','USD','EUR','SAR','EGP','GBP'];

const FP_TYPES = [
  {key:'ilf', label:'ILF', desc:'ملف منطقي داخلي', w:[7,10,15]},
  {key:'eif', label:'EIF', desc:'ملف واجهة خارجي', w:[5,7,10]},
  {key:'ei',  label:'EI',  desc:'إدخال خارجي',     w:[3,4,6]},
  {key:'eo',  label:'EO',  desc:'إخراج خارجي',     w:[4,5,7]},
  {key:'eq',  label:'EQ',  desc:'استعلام خارجي',   w:[3,4,6]},
];

const EMPTY_INPUTS = {
  method: 'both',
  project: {name:'', description:''},
  cost: {hourly_rate:15, currency:'JOD'},
  fp: {
    components: {
      ilf:{low:0,avg:0,high:0}, eif:{low:0,avg:0,high:0},
      ei:{low:0,avg:0,high:0},  eo:{low:0,avg:0,high:0}, eq:{low:0,avg:0,high:0},
    },
    gsc: Array(14).fill(0),
    language: 'Java',
  },
  ucp: {
    actors:   {simple:0, average:0, complex:0},
    usecases: {simple:0, average:0, complex:0},
    tcf: Array(13).fill(0),
    ecf: Array(8).fill(0),
    productivity_factor: 20,
  },
};

// ── HELPERS ──────────────────────────────────────────────────────────────────
const isObj = x => x && typeof x === 'object' && !Array.isArray(x);
function deepMerge(target, patch) {
  if (!isObj(patch)) return patch;
  if (!isObj(target)) target = {};
  const out = {...target};
  for (const k of Object.keys(patch)) {
    out[k] = isObj(patch[k]) ? deepMerge(target[k], patch[k]) : patch[k];
  }
  return out;
}
const debounce = (fn, ms) => {
  let t;
  return (...a) => { clearTimeout(t); t = setTimeout(() => fn(...a), ms); };
};
const loadDraft = () => { try { return JSON.parse(localStorage.getItem(SK)) || null; } catch { return null; }};
const saveDraft = (inputs, currentId, currentName) =>
  localStorage.setItem(SK, JSON.stringify({inputs, currentId, currentName}));

const apiH = {'Content-Type':'application/json','Accept':'application/json'};
const apiList   = ()        => fetch(`${API}/estimates`,        {headers:apiH}).then(r=>r.json());
const apiGet    = (id)      => fetch(`${API}/estimates/${id}`,  {headers:apiH}).then(r=>r.json());
const apiCreate = (p)       => fetch(`${API}/estimates`,        {method:'POST', headers:apiH, body:JSON.stringify(p)}).then(async r=>{const j=await r.json(); return r.ok ? j : Promise.reject(j);});
const apiDelete = (id)      => fetch(`${API}/estimates/${id}`,  {method:'DELETE', headers:apiH});
const apiCompute = (inputs) => fetch(`${API}/compute`, {method:'POST', headers:apiH, body:JSON.stringify({inputs})}).then(r=>r.json());

// ── APP ──────────────────────────────────────────────────────────────────────
function App() {
  const draft = useMemo(loadDraft, []);
  const [inputs, setInputs]   = useState(() => draft?.inputs || EMPTY_INPUTS);
  const [currentId, setCurrentId]     = useState(draft?.currentId || null);
  const [currentName, setCurrentName] = useState(draft?.currentName || '');
  const [results, setResults] = useState(null);
  const [computing, setComputing] = useState(false);
  const [chatLoading, setChatLoading] = useState(false);
  const [msgs, setMsgs] = useState(() => [{
    role: 'assistant',
    content: 'أهلاً! أنا مساعدك في تقدير المشاريع البرمجية بطريقتي FP و UCP.\n\nصف لي مشروعك باختصار (مثلاً: "نظام إدارة مكتبة فيه شاشة لتسجيل الكتب وشاشة لاستعارة، يستخدمه أمين المكتبة والطلاب") وأنا سأطرح عليك الأسئلة المناسبة وأملأ الحقول تلقائياً.',
  }]);
  const [showLoad, setShowLoad]   = useState(false);
  const [savedList, setSavedList] = useState([]);
  const [toast, setToast] = useState(null);

  useEffect(() => { saveDraft(inputs, currentId, currentName); }, [inputs, currentId, currentName]);

  // Debounced compute on every inputs change
  const compute = useCallback(async (ins) => {
    setComputing(true);
    try {
      const r = await apiCompute(ins);
      if (r.error) { setResults(null); console.error(r); }
      else setResults(r);
    } finally { setComputing(false); }
  }, []);

  const debouncedCompute = useMemo(() => debounce(compute, 300), [compute]);
  useEffect(() => { debouncedCompute(inputs); }, [inputs, debouncedCompute]);

  // Toast helper
  const flash = (msg, type='info') => {
    setToast({msg, type});
    setTimeout(() => setToast(null), 2400);
  };

  // Method tab
  const setMethod = (m) => setInputs(ins => ({...ins, method:m}));

  // ── Save / Load ────────────────────────────────────────────────────────────
  const onSave = async () => {
    const name = prompt('اسم التقدير:', currentName || inputs.project.name || '');
    if (!name) return;
    try {
      const fresh = await apiCompute(inputs);
      const saved = await apiCreate({name, inputs, results: fresh});
      setCurrentId(saved.id); setCurrentName(saved.name);
      flash(`تم حفظ "${name}" ✓`);
    } catch (e) {
      flash(e?.message || JSON.stringify(e) || 'فشل الحفظ', 'error');
    }
  };
  const openLoad = async () => {
    try {
      const list = await apiList();
      setSavedList(Array.isArray(list) ? list : []);
      setShowLoad(true);
    } catch (e) { flash('فشل في تحميل القائمة', 'error'); }
  };
  const loadOne = async (id) => {
    try {
      const est = await apiGet(id);
      setInputs(est.inputs || EMPTY_INPUTS);
      setResults(est.results || null);
      setCurrentId(est.id); setCurrentName(est.name);
      setShowLoad(false);
      flash(`تم تحميل "${est.name}" ✓`);
    } catch { flash('فشل في التحميل', 'error'); }
  };
  const deleteOne = async (id, e) => {
    e.stopPropagation();
    if (!confirm('حذف هذا التقدير؟')) return;
    await apiDelete(id);
    setSavedList(savedList.filter(x => x.id !== id));
    if (currentId === id) { setCurrentId(null); setCurrentName(''); }
  };

  // ── PDF ────────────────────────────────────────────────────────────────────
  const downloadPdf = async (inputsOverride) => {
    const inp = inputsOverride ?? inputs;
    flash('جاري توليد التقرير...');
    const res = await fetch(`${API}/pdf`, {method:'POST', headers:apiH, body:JSON.stringify({inputs: inp})});
    if (!res.ok) { flash('فشل في توليد PDF', 'error'); return; }
    const blob = await res.blob();
    const url  = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url; a.download = `estimate-${Date.now()}.pdf`;
    document.body.appendChild(a); a.click(); a.remove();
    URL.revokeObjectURL(url);
  };

  // ── Reset ──────────────────────────────────────────────────────────────────
  const onReset = () => {
    if (!confirm('تصفير كل المدخلات؟')) return;
    setInputs(EMPTY_INPUTS); setResults(null);
    setCurrentId(null); setCurrentName('');
  };

  // ── Chat ───────────────────────────────────────────────────────────────────
  const sendChat = async (text) => {
    if (!text.trim() || chatLoading) return;
    const history = [...msgs.filter(m => m.role === 'user' || m.role === 'assistant'),
                     {role:'user', content:text}];
    setMsgs(m => [...m, {role:'user', content:text}]);
    setChatLoading(true);
    try {
      const res = await fetch(`${API}/chat`, {
        method:'POST', headers:apiH,
        body: JSON.stringify({messages: history, inputs}),
      });
      const data = await res.json();
      if (data.error) {
        setMsgs(m => [...m, {role:'error', content: data.error}]);
        return;
      }
      // Apply actions returned by the bot
      const summaries = [];
      if (Array.isArray(data.actions)) {
        let liveInputs = inputs;
        for (const act of data.actions) {
          if (act.type === 'update_inputs' && act.patch) {
            liveInputs = deepMerge(liveInputs, act.patch);
            setInputs(liveInputs);
            summaries.push('✓ تم تحديث المدخلات');
          } else if (act.type === 'compute') {
            if (act.results) setResults(act.results);
            summaries.push('✓ تم تشغيل الحسابات');
          } else if (act.type === 'reset') {
            liveInputs = EMPTY_INPUTS;
            setInputs(EMPTY_INPUTS); setResults(null);
            setCurrentId(null); setCurrentName('');
            summaries.push('↺ تم تصفير المدخلات');
          } else if (act.type === 'pdf' && act.trigger) {
            downloadPdf(liveInputs);
            summaries.push('📄 يتم تحميل التقرير...');
          } else if (act.type === 'saved') {
            setCurrentId(act.id);
            setCurrentName(act.name);
            summaries.push(`💾 تم الحفظ في قاعدة البيانات باسم "${act.name}"`);
          }
        }
      }
      if (summaries.length) {
        setMsgs(m => [...m, {role:'action', content: summaries.join('  ·  ')}]);
      }
      if (data.reply) {
        setMsgs(m => [...m, {role:'assistant', content: data.reply}]);
      }
    } catch (e) {
      setMsgs(m => [...m, {role:'error', content:'فشل الاتصال بالشات.'}]);
    } finally {
      setChatLoading(false);
    }
  };

  return (
    <>
      <Topbar
        currentName={currentName}
        inputs={inputs}
        setMethod={setMethod}
        onSave={onSave}
        onLoad={openLoad}
        onReset={onReset}
        onNameChange={n => setInputs(ins => ({...ins, project:{...ins.project, name:n}}))}
      />

      <div className="workspace">
        <div className="chat-col">
          <ChatPanel msgs={msgs} onSend={sendChat} loading={chatLoading}/>
        </div>

        <div className="inputs-col">
          <ProjectSection inputs={inputs} setInputs={setInputs}/>
          <CostSection    inputs={inputs} setInputs={setInputs}/>
          {(inputs.method === 'fp' || inputs.method === 'both') && (
            <FPSection inputs={inputs} setInputs={setInputs}/>
          )}
          {(inputs.method === 'ucp' || inputs.method === 'both') && (
            <UCPSection inputs={inputs} setInputs={setInputs}/>
          )}
        </div>

        <div className="results-col">
          <ResultsPanel
            results={results} computing={computing} inputs={inputs}
            onDownloadPdf={downloadPdf}
          />
        </div>
      </div>


      {showLoad && (
        <LoadModal list={savedList} onPick={loadOne} onDelete={deleteOne} onClose={() => setShowLoad(false)}/>
      )}

      {toast && (
        <div style={{position:'fixed',bottom:24,right:24,padding:'10px 16px',
          background: toast.type==='error' ? 'var(--red)' : 'var(--surface2)',
          color: toast.type==='error' ? '#fff' : 'var(--text)',
          border:'1px solid var(--border2)', borderRadius:8, fontSize:13, zIndex:300,
          boxShadow:'0 8px 24px rgba(0,0,0,.4)'}}>
          {toast.msg}
        </div>
      )}
    </>
  );
}

function Topbar({currentName, inputs, setMethod, onSave, onLoad, onReset, onNameChange}) {
  return (
    <div className="topbar">
      <a href="/" className="back">← الرئيسية</a>
      <div className="brand-mark">📊</div>
      <div className="brand-name">EstimAItor<span> · تقدير المشاريع</span></div>
      <div className="method-tabs">
        {[['fp','FP'],['ucp','UCP'],['both','كلاهما']].map(([k,l]) => (
          <button key={k} className={'method-tab' + (inputs.method===k?' active':'')} onClick={()=>setMethod(k)}>{l}</button>
        ))}
      </div>
      <input className="tb-name" placeholder="اسم المشروع..." value={inputs.project.name} onChange={e=>onNameChange(e.target.value)}/>
      {currentName && <span className="pill dim">محفوظ: {currentName}</span>}
      <div className="tb-actions">
        <button className="btn btn-ghost" onClick={onLoad}>📁 تحميل</button>
        <button className="btn btn-ghost" onClick={onSave}>💾 حفظ</button>
        <button className="btn btn-ghost" onClick={onReset}>↺ تصفير</button>
      </div>
    </div>
  );
}

function ProjectSection({inputs, setInputs}) {
  return (
    <div className="section">
      <div className="section-head">
        <div className="section-icon proj">📝</div>
        معلومات المشروع<span className="section-tag">PROJECT</span>
      </div>
      <div className="section-body">
        <div className="field">
          <label>اسم المشروع</label>
          <input type="text" value={inputs.project.name} placeholder="مثال: نظام إدارة مكتبة"
            onChange={e => setInputs(ins => ({...ins, project:{...ins.project, name:e.target.value}}))}/>
        </div>
        <div className="field">
          <label>وصف مختصر</label>
          <textarea value={inputs.project.description} placeholder="وصف موجز للنظام المقترح..."
            onChange={e => setInputs(ins => ({...ins, project:{...ins.project, description:e.target.value}}))}/>
        </div>
      </div>
    </div>
  );
}

function CostSection({inputs, setInputs}) {
  return (
    <div className="section">
      <div className="section-head">
        <div className="section-icon cost">💰</div>
        التكلفة<span className="section-tag">COST</span>
      </div>
      <div className="section-body">
        <div className="field-row">
          <div className="field" style={{flex:2}}>
            <label>سعر الساعة</label>
            <input type="number" min="0" step="0.5" value={inputs.cost.hourly_rate}
              onChange={e => setInputs(ins => ({...ins, cost:{...ins.cost, hourly_rate: parseFloat(e.target.value) || 0}}))}/>
          </div>
          <div className="field" style={{flex:1}}>
            <label>العملة</label>
            <select value={inputs.cost.currency}
              onChange={e => setInputs(ins => ({...ins, cost:{...ins.cost, currency:e.target.value}}))}>
              {CURRENCIES.map(c => <option key={c}>{c}</option>)}
            </select>
          </div>
        </div>
      </div>
    </div>
  );
}

function FPSection({inputs, setInputs}) {
  const setCount = (type, level, n) => setInputs(ins => ({
    ...ins, fp: {...ins.fp,
      components: {...ins.fp.components,
        [type]: {...ins.fp.components[type], [level]: Math.max(0, parseInt(n) || 0)}
      }}
  }));
  const setGsc = (i, v) => setInputs(ins => {
    const g = [...ins.fp.gsc]; g[i] = parseInt(v) || 0;
    return {...ins, fp: {...ins.fp, gsc: g}};
  });
  const setLang = (l) => setInputs(ins => ({...ins, fp: {...ins.fp, language: l}}));

  const sub = (type) => {
    const c = inputs.fp.components[type]; const w = FP_TYPES.find(t=>t.key===type).w;
    return c.low*w[0] + c.avg*w[1] + c.high*w[2];
  };
  const ufp = FP_TYPES.reduce((s,t) => s + sub(t.key), 0);
  const tdi = inputs.fp.gsc.reduce((s,v) => s + v, 0);

  return (
    <div className="section">
      <div className="section-head">
        <div className="section-icon fp">🧮</div>
        Function Point Analysis
        <span className="section-tag">UFP={ufp} · TDI={tdi}</span>
      </div>
      <div className="section-body">

        <div style={{fontSize:11,color:'var(--text3)',marginBottom:8,letterSpacing:.5,textTransform:'uppercase'}}>المكوّنات الخمسة</div>
        <table className="cc-table">
          <thead>
            <tr>
              <th style={{width:'30%'}}>النوع</th>
              <th>Low</th><th>Avg</th><th>High</th>
              <th style={{width:'18%'}}>المجموع</th>
            </tr>
          </thead>
          <tbody>
            {FP_TYPES.map(t => (
              <tr key={t.key}>
                <td><span className="cc-type">{t.label}</span><span className="cc-help">{t.desc}</span></td>
                {['low','avg','high'].map(lvl => (
                  <td key={lvl}><input className="cc-num" type="number" min="0"
                    value={inputs.fp.components[t.key][lvl]}
                    onChange={e => setCount(t.key, lvl, e.target.value)}/></td>
                ))}
                <td className="cc-sub">{sub(t.key)}</td>
              </tr>
            ))}
            <tr style={{background:'var(--surface2)'}}>
              <td colSpan="4" style={{fontWeight:700, color:'var(--text)'}}>UFP — مجموع نقاط الوظيفة غير المعدّلة</td>
              <td className="cc-sub" style={{color:'var(--accent)',fontSize:14}}>{ufp}</td>
            </tr>
          </tbody>
        </table>

        <div style={{fontSize:11,color:'var(--text3)',margin:'18px 0 6px',letterSpacing:.5,textTransform:'uppercase'}}>الخصائص العامة الأربعة عشر (GSC)</div>
        {GSC_LABELS.map((lbl, i) => (
          <div key={i} className="sl">
            <span className="sl-num">{i+1}</span>
            <span className="sl-lbl">{lbl}</span>
            <input type="range" className="sl-input" min="0" max="5" step="1" value={inputs.fp.gsc[i]} onChange={e=>setGsc(i, e.target.value)}/>
            <span className="sl-val">{inputs.fp.gsc[i]}</span>
          </div>
        ))}

        <div style={{fontSize:11,color:'var(--text3)',margin:'16px 0 6px',letterSpacing:.5,textTransform:'uppercase'}}>Backfiring (تحويل إلى LOC)</div>
        <div className="field">
          <label>لغة البرمجة المتوقّعة</label>
          <select value={inputs.fp.language} onChange={e => setLang(e.target.value)}>
            {LANGUAGES.map(l => <option key={l}>{l}</option>)}
          </select>
        </div>

      </div>
    </div>
  );
}

function UCPSection({inputs, setInputs}) {
  const setActor = (k, v) => setInputs(ins => ({
    ...ins, ucp: {...ins.ucp, actors: {...ins.ucp.actors, [k]: Math.max(0, parseInt(v) || 0)}}
  }));
  const setUc = (k, v) => setInputs(ins => ({
    ...ins, ucp: {...ins.ucp, usecases: {...ins.ucp.usecases, [k]: Math.max(0, parseInt(v) || 0)}}
  }));
  const setTcf = (i, v) => setInputs(ins => {
    const a = [...ins.ucp.tcf]; a[i] = parseInt(v) || 0;
    return {...ins, ucp: {...ins.ucp, tcf: a}};
  });
  const setEcf = (i, v) => setInputs(ins => {
    const a = [...ins.ucp.ecf]; a[i] = parseInt(v) || 0;
    return {...ins, ucp: {...ins.ucp, ecf: a}};
  });
  const setPf = (v) => setInputs(ins => ({...ins, ucp: {...ins.ucp, productivity_factor: Math.max(0, parseFloat(v) || 0)}}));

  const uaw  = inputs.ucp.actors.simple*1 + inputs.ucp.actors.average*2 + inputs.ucp.actors.complex*3;
  const uucw = inputs.ucp.usecases.simple*5 + inputs.ucp.usecases.average*10 + inputs.ucp.usecases.complex*15;
  const uucp = uaw + uucw;

  return (
    <div className="section">
      <div className="section-head">
        <div className="section-icon ucp">⚙️</div>
        Use Case Point Analysis
        <span className="section-tag">UUCP={uucp}</span>
      </div>
      <div className="section-body">

        <div style={{fontSize:11,color:'var(--text3)',marginBottom:8,letterSpacing:.5,textTransform:'uppercase'}}>الفاعلون (Actors)</div>
        <div className="three-row">
          <div className="l">النوع<small>الوزن</small></div><div className="l" style={{textAlign:'center'}}>بسيط<small>×1</small></div>
          <div className="l" style={{textAlign:'center'}}>متوسط<small>×2</small></div><div className="l" style={{textAlign:'center'}}>معقّد<small>×3</small></div>
        </div>
        <div className="three-row">
          <div className="l">العدد</div>
          {['simple','average','complex'].map(k => (
            <input key={k} className="cc-num" type="number" min="0" value={inputs.ucp.actors[k]} onChange={e=>setActor(k, e.target.value)}/>
          ))}
        </div>
        <div style={{textAlign:'left',color:'var(--green)',fontFamily:'var(--mono)',fontSize:12,marginTop:6}}>UAW = {uaw}</div>

        <div style={{fontSize:11,color:'var(--text3)',margin:'16px 0 8px',letterSpacing:.5,textTransform:'uppercase'}}>حالات الاستخدام (Use Cases)</div>
        <div className="three-row">
          <div className="l">النوع<small>الوزن</small></div><div className="l" style={{textAlign:'center'}}>بسيط<small>×5</small></div>
          <div className="l" style={{textAlign:'center'}}>متوسط<small>×10</small></div><div className="l" style={{textAlign:'center'}}>معقّد<small>×15</small></div>
        </div>
        <div className="three-row">
          <div className="l">العدد</div>
          {['simple','average','complex'].map(k => (
            <input key={k} className="cc-num" type="number" min="0" value={inputs.ucp.usecases[k]} onChange={e=>setUc(k, e.target.value)}/>
          ))}
        </div>
        <div style={{textAlign:'left',color:'var(--green)',fontFamily:'var(--mono)',fontSize:12,marginTop:6}}>UUCW = {uucw}</div>

        <div style={{fontSize:11,color:'var(--text3)',margin:'18px 0 6px',letterSpacing:.5,textTransform:'uppercase'}}>عوامل التعقيد التقني (TCF) — 13 عاملاً</div>
        {TCF_LABELS.map((lbl, i) => (
          <div key={i} className="sl">
            <span className="sl-num">T{i+1}</span>
            <span className="sl-lbl">{lbl} <small style={{color:'var(--text3)'}}>(w={TCF_WEIGHTS[i]})</small></span>
            <input type="range" className="sl-input" min="0" max="5" step="1" value={inputs.ucp.tcf[i]} onChange={e=>setTcf(i, e.target.value)}/>
            <span className="sl-val">{inputs.ucp.tcf[i]}</span>
          </div>
        ))}

        <div style={{fontSize:11,color:'var(--text3)',margin:'18px 0 6px',letterSpacing:.5,textTransform:'uppercase'}}>عوامل البيئة (ECF) — 8 عوامل</div>
        {ECF_LABELS.map((lbl, i) => (
          <div key={i} className="sl">
            <span className="sl-num">E{i+1}</span>
            <span className="sl-lbl">{lbl} <small style={{color:'var(--text3)'}}>(w={ECF_WEIGHTS[i]})</small></span>
            <input type="range" className="sl-input" min="0" max="5" step="1" value={inputs.ucp.ecf[i]} onChange={e=>setEcf(i, e.target.value)}/>
            <span className="sl-val">{inputs.ucp.ecf[i]}</span>
          </div>
        ))}

        <div style={{margin:'16px 0 0'}}>
          <div className="field">
            <label>عامل الإنتاجية PF (ساعة/UCP) — معتاد بين 20 و 36</label>
            <input type="number" min="0" step="1" value={inputs.ucp.productivity_factor} onChange={e => setPf(e.target.value)}/>
          </div>
        </div>

      </div>
    </div>
  );
}

function ResultsPanel({results, computing, inputs, onDownloadPdf}) {
  if (!results) {
    return <div className="empty-r">{computing ? <span className="spinner"/> : 'ابدأ بإدخال المعطيات على اليمين، وستظهر النتائج هنا فورًا.'}</div>;
  }
  const ccy = results.cost?.currency || 'JOD';
  const fmtMoney = n => n == null ? '—' : `${Number(n).toLocaleString(undefined,{maximumFractionDigits:2})} ${ccy}`;
  const fmt = n => n == null ? '—' : Number(n).toLocaleString(undefined,{maximumFractionDigits:2});

  return (
    <>
      <div style={{display:'flex',alignItems:'center',gap:8,marginBottom:14}}>
        <h3 style={{fontSize:13,fontWeight:700,color:'var(--text)',margin:0}}>النتائج</h3>
        {computing ? <span className="pill live"><span className="spinner" style={{verticalAlign:'middle',marginLeft:4}}/> جاري الحساب</span>
                   : <span className="pill live">● محدّث</span>}
      </div>

      {results.fp && (
        <div className="r-card fp">
          <div className="r-card-head">📐 Function Points</div>
          <div className="r-card-body">
            <div className="r-row"><span className="k">UFP</span><span className="v">{fmt(results.fp.ufp)}</span></div>
            <div className="r-row"><span className="k">TDI</span><span className="v">{fmt(results.fp.tdi)}</span></div>
            <div className="r-row"><span className="k">VAF</span><span className="v">{fmt(results.fp.vaf)}</span></div>
            <div className="r-row headline"><span className="k">FP</span><span className="v">{fmt(results.fp.fp)}</span></div>
            {results.fp.loc != null && <div className="r-row"><span className="k">LOC ({results.fp.language})</span><span className="v">{fmt(results.fp.loc)}</span></div>}
            <div className="r-row"><span className="k">الجهد (ساعة) · {results.fp.hoursPerFp} hr/FP</span><span className="v">{fmt(results.fp.effortHours)}</span></div>
            <div className="r-row cost"><span className="k">التكلفة</span><span className="v">{fmtMoney(results.cost.fp)}</span></div>
          </div>
        </div>
      )}

      {results.ucp && (
        <div className="r-card ucp">
          <div className="r-card-head">🎯 Use Case Points</div>
          <div className="r-card-body">
            <div className="r-row"><span className="k">UAW</span><span className="v">{fmt(results.ucp.uaw)}</span></div>
            <div className="r-row"><span className="k">UUCW</span><span className="v">{fmt(results.ucp.uucw)}</span></div>
            <div className="r-row"><span className="k">UUCP</span><span className="v">{fmt(results.ucp.uucp)}</span></div>
            <div className="r-row"><span className="k">TFactor / TCF</span><span className="v">{fmt(results.ucp.tFactor)} / {fmt(results.ucp.tcf)}</span></div>
            <div className="r-row"><span className="k">EFactor / ECF</span><span className="v">{fmt(results.ucp.eFactor)} / {fmt(results.ucp.ecf)}</span></div>
            <div className="r-row headline"><span className="k">UCP</span><span className="v">{fmt(results.ucp.ucp)}</span></div>
            <div className="r-row"><span className="k">الجهد (ساعة) · {results.ucp.productivity_factor} hr/UCP</span><span className="v">{fmt(results.ucp.effortHours)}</span></div>
            <div className="r-row cost"><span className="k">التكلفة</span><span className="v">{fmtMoney(results.cost.ucp)}</span></div>
          </div>
        </div>
      )}

      <button className="btn btn-pdf" onClick={onDownloadPdf}>📄 تحميل التقرير PDF</button>
    </>
  );
}

const SUGGESTIONS = [
  'صف لي مشروعك',
  'احسب FP و UCP الآن',
  'ولّد التقرير PDF',
  'ابدأ من جديد',
];

function ChatPanel({msgs, onSend, loading}) {
  const [v, setV] = useState('');
  const endRef = useRef(null);
  useEffect(() => { endRef.current?.scrollIntoView({behavior:'smooth'}); }, [msgs, loading]);

  const submit = (text) => {
    const t = (text ?? v).trim();
    if (!t || loading) return;
    setV('');
    onSend(t);
  };
  const onKey = e => { if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); submit(); }};

  return (
    <>
      <div className="chat-head">
        <div className="avatar">🤖</div>
        <div className="who">
          <span className="nm">مساعد EstimAItor</span>
          <span className="st">{loading ? 'يكتب...' : <><span className="dot"/>متّصل</>}</span>
        </div>
      </div>
      <div className="chat-msgs">
        {msgs.map((m, i) => (
          <div key={i} className={'msg ' + m.role}>{m.content}</div>
        ))}
        {loading && <div className="msg assistant"><span className="spinner"/></div>}
        <div ref={endRef}/>
      </div>
      <div className="chat-suggestions">
        {SUGGESTIONS.map(s => (
          <button key={s} className="suggestion" onClick={() => submit(s)} disabled={loading}>{s}</button>
        ))}
      </div>
      <div className="chat-input-row">
        <textarea className="chat-input" rows="2" placeholder="اكتب جوابك أو سؤالك..." value={v} onChange={e=>setV(e.target.value)} onKeyDown={onKey} disabled={loading}/>
        <button className="chat-send" onClick={() => submit()} disabled={loading || !v.trim()}>➤</button>
      </div>
    </>
  );
}

function LoadModal({list, onPick, onDelete, onClose}) {
  return (
    <div className="modal-backdrop" onClick={onClose}>
      <div className="modal" onClick={e=>e.stopPropagation()}>
        <div className="modal-h">📁 التقديرات المحفوظة</div>
        <div className="modal-b">
          {list.length === 0 ? (
            <div className="modal-empty">لا توجد تقديرات محفوظة بعد.</div>
          ) : list.map(item => (
            <div key={item.id} className="modal-row" onClick={() => onPick(item.id)}>
              <span className="nm">{item.name}</span>
              <span className="dt">{new Date(item.updated_at).toLocaleString()}</span>
              <button className="del" onClick={e=>onDelete(item.id, e)}>حذف</button>
            </div>
          ))}
        </div>
        <div className="modal-f">
          <button className="btn btn-ghost" onClick={onClose}>إغلاق</button>
        </div>
      </div>
    </div>
  );
}

ReactDOM.createRoot(document.getElementById('root')).render(<App/>);
@endverbatim
</script>
</body>
</html>

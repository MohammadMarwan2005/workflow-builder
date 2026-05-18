<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>AutoFlow v2 — Node Automation Builder</title>
<link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600;700&family=IBM+Plex+Sans+Arabic:wght@300;400;600;700&display=swap" rel="stylesheet"/>
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
:root{
  --bg:#0a0d12;--surface:#111520;--surface2:#161c2a;--surface3:#1e2535;
  --border:#252e42;--border2:#2e3a52;
  --accent:#3b82f6;--green:#22c55e;--amber:#f59e0b;--red:#ef4444;--purple:#a855f7;--orange:#f97316;--cyan:#06b6d4;
  --text:#e2e8f0;--text2:#94a3b8;--text3:#475569;
  --mono:'JetBrains Mono',monospace;--sans:'IBM Plex Sans Arabic',sans-serif;
  --node-w:210px;
}
html,body,#root{height:100%;overflow:hidden}
body{background:var(--bg);color:var(--text);font-family:var(--sans)}
#root{display:flex;flex-direction:column}

/* TOPBAR */
.topbar{height:52px;background:var(--surface);border-bottom:1px solid var(--border);display:flex;align-items:center;gap:10px;padding:0 16px;flex-shrink:0;z-index:100}
.logo{font-family:var(--mono);font-weight:700;font-size:16px;color:var(--accent);letter-spacing:-.5px}
.logo span{color:var(--text2);font-weight:400}
.logo-ver{font-size:10px;background:var(--surface3);color:var(--cyan);padding:2px 6px;border-radius:4px;font-family:var(--mono);border:1px solid var(--border2)}
.topbar-actions{margin-left:auto;display:flex;gap:8px;align-items:center}
.badge{padding:2px 8px;border-radius:20px;font-size:11px;font-weight:600;font-family:var(--mono);background:var(--surface3);color:var(--text2);border:1px solid var(--border2)}

/* WORKSPACE */
.workspace{flex:1;display:flex;overflow:hidden}
.sidebar{width:230px;background:var(--surface);border-left:1px solid var(--border);display:flex;flex-direction:column;flex-shrink:0;overflow-y:auto}
.sidebar-title{padding:12px 14px 8px;font-size:10px;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:var(--text3);border-bottom:1px solid var(--border)}
.node-item{margin:8px 10px 0;padding:9px 11px;border-radius:8px;cursor:grab;border:1px solid var(--border2);background:var(--surface2);display:flex;align-items:center;gap:9px;transition:all .15s;user-select:none}
.node-item:hover{border-color:var(--accent);background:var(--surface3);transform:translateX(-2px)}
.node-item:active{cursor:grabbing}
.node-icon{width:26px;height:26px;border-radius:6px;display:flex;align-items:center;justify-content:center;font-size:13px;flex-shrink:0}
.node-item-label{font-size:12px;font-weight:700}
.node-item-desc{font-size:10px;color:var(--text3);margin-top:1px}
.sidebar-hint{margin:14px 10px 0;padding:11px;background:var(--surface3);border-radius:8px;border:1px solid var(--border);font-size:11px;color:var(--text2);line-height:1.8}

/* CANVAS */
.canvas-wrap{flex:1;position:relative;overflow:hidden;background:var(--bg)}
.canvas-bg{position:absolute;inset:0;background-image:radial-gradient(circle,var(--border) 1px,transparent 1px);background-size:28px 28px;opacity:.5;pointer-events:none}
.canvas-nodes{position:absolute;inset:0;z-index:2}
.empty-canvas{position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;pointer-events:none;gap:10px}
.empty-canvas .big-icon{font-size:52px;opacity:.12}
.empty-canvas p{color:var(--text3);font-size:14px;text-align:center;line-height:1.8}
.conn-hint{position:absolute;top:12px;left:50%;transform:translateX(-50%);background:var(--surface2);border:1px solid var(--green);padding:5px 14px;border-radius:20px;font-size:12px;color:var(--green);pointer-events:none;z-index:200;white-space:nowrap;animation:fadeIn .2s}

/* NODE */
.node{position:absolute;width:var(--node-w);background:var(--surface2);border:1.5px solid var(--border2);border-radius:10px;cursor:move;user-select:none;transition:border-color .15s,box-shadow .15s,opacity .15s}
.node:hover{box-shadow:0 4px 20px rgba(0,0,0,.4)}
.node.selected{border-color:var(--accent)!important;box-shadow:0 0 0 2px rgba(59,130,246,.25)!important}
.node.running-node{border-color:var(--amber)!important;box-shadow:0 0 12px rgba(245,158,11,.35)!important}
.node.done-node{border-color:var(--green)!important;box-shadow:0 0 8px rgba(34,197,94,.2)!important}
.node.skipped-node{opacity:.4}
.node-header{padding:7px 9px;border-radius:8px 8px 0 0;display:flex;align-items:center;gap:7px;border-bottom:1px solid var(--border)}
.node-badge{font-family:var(--mono);font-size:10px;font-weight:700;padding:2px 7px;border-radius:4px;letter-spacing:.5px;text-transform:uppercase}
.node-title-text{font-size:12px;font-weight:600;color:var(--text);flex:1;min-width:0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.node-status{font-size:13px;flex-shrink:0}
.node-del{width:18px;height:18px;border-radius:4px;border:none;background:transparent;color:var(--text3);cursor:pointer;font-size:15px;display:flex;align-items:center;justify-content:center;transition:all .15s;flex-shrink:0}
.node-del:hover{background:var(--red);color:#fff}
.node-body{padding:8px 10px}
.field{margin-bottom:6px}
.field label{font-size:10px;color:var(--text3);display:block;margin-bottom:3px;text-transform:uppercase;letter-spacing:.8px}
.field input,.field select{width:100%;background:var(--surface);border:1px solid var(--border2);border-radius:5px;padding:5px 7px;color:var(--text);font-family:var(--sans);font-size:12px;outline:none}
.field input:focus,.field select:focus{border-color:var(--accent)}
.field select option{background:var(--surface)}
.color-swatches{display:flex;gap:4px;flex-wrap:wrap;margin-top:3px}
.swatch{width:18px;height:18px;border-radius:4px;cursor:pointer;border:2px solid transparent;transition:transform .1s}
.swatch:hover{transform:scale(1.2)}
.swatch.active{border-color:#fff}

/* PORTS */
.port{position:absolute;width:13px;height:13px;border-radius:50%;background:var(--surface3);border:2px solid var(--border2);cursor:crosshair;transition:all .15s;z-index:10}
.port:hover,.port.hot{background:var(--green);border-color:var(--green);transform:scale(1.35)}
.port-in{left:-7px;top:50%;transform:translateY(-50%)}
.port-in:hover{transform:translateY(-50%) scale(1.35)}
.port-out{right:-7px;top:50%;transform:translateY(-50%)}
.port-out:hover{transform:translateY(-50%) scale(1.35)}
/* condition has 2 out ports */
.port-out-true{right:-7px;top:30%;transform:translateY(-50%)}
.port-out-true:hover{transform:translateY(-50%) scale(1.35)}
.port-out-false{right:-7px;top:70%;transform:translateY(-50%)}
.port-out-false:hover{transform:translateY(-50%) scale(1.35)}

/* OUTPUT */
.output-panel{position:absolute;bottom:0;left:0;right:0;height:190px;background:var(--surface);border-top:1px solid var(--border);display:flex;flex-direction:column;z-index:50;transition:height .2s}
.output-panel.collapsed{height:36px}
.out-header{height:36px;display:flex;align-items:center;gap:8px;padding:0 14px;border-bottom:1px solid var(--border);flex-shrink:0;cursor:pointer;font-size:12px;font-weight:600;color:var(--text2);user-select:none}
.out-header:hover{background:var(--surface2)}
.out-dot{width:7px;height:7px;border-radius:50%;background:var(--text3);flex-shrink:0}
.out-dot.run{background:var(--amber);animation:pulse .7s infinite}
.out-dot.done{background:var(--green)}
.out-body{flex:1;overflow-y:auto;padding:8px 14px;font-family:var(--mono);font-size:12px;line-height:1.9}
.out-line{display:flex;gap:8px;align-items:baseline;animation:fadeIn .15s}
.out-time{color:var(--text3);flex-shrink:0;font-size:10px}

/* BUTTONS */
.btn{height:32px;padding:0 14px;border-radius:7px;border:none;cursor:pointer;font-family:var(--sans);font-size:13px;font-weight:600;display:flex;align-items:center;gap:6px;transition:all .15s;white-space:nowrap}
.btn-ghost{background:transparent;color:var(--text2);border:1px solid var(--border2)}
.btn-ghost:hover{background:var(--surface2);color:var(--text)}
.btn-danger{background:transparent;color:var(--red);border:1px solid var(--border2)}
.btn-danger:hover{background:var(--red);color:#fff}
.btn-run{background:linear-gradient(135deg,var(--green),#16a34a);color:#fff;font-family:var(--mono);font-weight:700}
.btn-run:hover:not(:disabled){filter:brightness(1.1);transform:translateY(-1px)}
.btn:disabled{opacity:.4;cursor:not-allowed}

@keyframes pulse{0%,100%{opacity:1}50%{opacity:.3}}
@keyframes fadeIn{from{opacity:0;transform:translateY(3px)}to{opacity:1;transform:none}}
@keyframes nodeRun{0%{box-shadow:0 0 0 0 rgba(245,158,11,.6)}100%{box-shadow:0 0 0 10px rgba(245,158,11,0)}}

/* MODAL */
.modal-backdrop{position:fixed;inset:0;background:rgba(0,0,0,.65);z-index:300;display:flex;align-items:center;justify-content:center;animation:fadeIn .15s}
.modal{background:var(--surface);border:1px solid var(--border2);border-radius:10px;min-width:420px;max-width:600px;max-height:80vh;display:flex;flex-direction:column}
.modal-header{padding:14px 18px;border-bottom:1px solid var(--border);font-size:14px;font-weight:700;display:flex;align-items:center;gap:8px}
.modal-body{padding:6px 0;overflow-y:auto;flex:1;min-height:80px}
.modal-row{padding:10px 18px;display:flex;align-items:center;gap:10px;cursor:pointer;border-bottom:1px solid var(--border);transition:background .12s}
.modal-row:last-child{border-bottom:none}
.modal-row:hover{background:var(--surface2)}
.modal-row-name{flex:1;font-weight:600;font-size:13px}
.modal-row-time{font-size:10px;color:var(--text3);font-family:var(--mono)}
.modal-row-del{width:24px;height:24px;border-radius:5px;border:none;background:transparent;color:var(--text3);cursor:pointer;font-size:14px;display:flex;align-items:center;justify-content:center}
.modal-row-del:hover{background:var(--red);color:#fff}
.modal-footer{padding:10px 18px;border-top:1px solid var(--border);display:flex;justify-content:flex-end;gap:8px}
.modal-empty{padding:36px;text-align:center;color:var(--text3);font-size:13px}
.modal-input{width:100%;background:var(--surface2);border:1px solid var(--border2);border-radius:6px;padding:8px 10px;color:var(--text);font-family:var(--sans);font-size:13px;outline:none}
.modal-input:focus{border-color:var(--accent)}
.modal-error{color:var(--red);font-size:11px;margin-top:6px}

/* NOTICE */
.notice{position:fixed;top:62px;left:50%;transform:translateX(-50%);background:var(--surface2);padding:7px 16px;border-radius:20px;font-size:12px;font-weight:600;z-index:400;border:1px solid;animation:fadeIn .2s}

/* WORKFLOW BADGE */
.wf-badge{padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700;font-family:var(--mono);background:rgba(34,197,94,.12);color:var(--green);border:1px solid var(--green);max-width:240px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}

/* CHAT */
.chat-fab{position:fixed;bottom:20px;right:20px;width:54px;height:54px;border-radius:50%;background:linear-gradient(135deg,var(--accent),#2563eb);border:none;color:#fff;font-size:24px;cursor:pointer;box-shadow:0 4px 16px rgba(59,130,246,.45);z-index:200;transition:transform .15s;display:flex;align-items:center;justify-content:center}
.chat-fab:hover{transform:scale(1.08)}
.chat-fab-dot{position:absolute;top:6px;right:6px;width:11px;height:11px;border-radius:50%;background:var(--green);border:2px solid var(--surface);animation:pulse 1.2s infinite}
.chat-panel{position:fixed;bottom:20px;right:20px;width:380px;height:540px;background:var(--surface);border:1px solid var(--border2);border-radius:12px;display:flex;flex-direction:column;z-index:200;box-shadow:0 8px 32px rgba(0,0,0,.55);animation:fadeIn .2s;overflow:hidden}
.chat-header{padding:12px 14px;border-bottom:1px solid var(--border);display:flex;align-items:center;gap:8px;font-size:13px;font-weight:700;flex-shrink:0;background:var(--surface2)}
.chat-header-actions{margin-right:auto;display:flex;gap:4px}
.chat-icon-btn{width:28px;height:28px;border-radius:6px;border:none;background:transparent;color:var(--text2);cursor:pointer;font-size:14px;display:flex;align-items:center;justify-content:center;transition:all .15s}
.chat-icon-btn:hover{background:var(--surface3);color:var(--text)}
.chat-messages{flex:1;overflow-y:auto;padding:12px;display:flex;flex-direction:column;gap:8px}
.chat-msg{max-width:85%;padding:8px 12px;border-radius:12px;font-size:13px;line-height:1.65;word-break:break-word;animation:fadeIn .15s;white-space:pre-wrap}
.chat-msg-user{align-self:flex-start;background:var(--accent);color:#fff;border-bottom-right-radius:4px}
.chat-msg-assistant{align-self:flex-end;background:var(--surface3);color:var(--text);border-bottom-left-radius:4px}
.chat-msg-error{align-self:flex-end;background:rgba(239,68,68,.15);color:var(--red);border:1px solid rgba(239,68,68,.3);font-size:12px}
.chat-msg-action{align-self:flex-end;background:rgba(34,197,94,.15);color:var(--green);border:1px solid rgba(34,197,94,.3);font-family:var(--mono);font-size:12px}
.chat-typing{align-self:flex-end;display:flex;gap:4px;padding:11px 14px;background:var(--surface3);border-radius:12px}
.chat-typing span{width:6px;height:6px;border-radius:50%;background:var(--text2);animation:typing 1.2s infinite}
.chat-typing span:nth-child(2){animation-delay:.15s}
.chat-typing span:nth-child(3){animation-delay:.3s}
.chat-empty{margin:auto;text-align:center;color:var(--text3);font-size:12px;padding:24px;line-height:1.9}
.chat-empty code{background:var(--surface3);color:var(--accent);padding:2px 6px;border-radius:4px;font-family:var(--mono);font-size:11px}
.chat-input-wrap{padding:10px;border-top:1px solid var(--border);display:flex;gap:8px;flex-shrink:0;background:var(--surface2)}
.chat-input{flex:1;background:var(--surface);border:1px solid var(--border2);border-radius:8px;padding:8px 12px;color:var(--text);font-family:var(--sans);font-size:13px;outline:none;resize:none;line-height:1.4}
.chat-input:focus{border-color:var(--accent)}
.chat-send{background:var(--accent);color:#fff;border:none;border-radius:8px;padding:0 14px;cursor:pointer;font-weight:700;font-size:13px;transition:filter .15s}
.chat-send:hover:not(:disabled){filter:brightness(1.1)}
.chat-send:disabled{opacity:.4;cursor:not-allowed}

@keyframes typing{0%,80%,100%{transform:scale(.7);opacity:.4}40%{transform:scale(1);opacity:1}}
</style>
</head>
<body><div id="root"></div>
<script src="https://unpkg.com/react@18/umd/react.development.js"></script>
<script src="https://unpkg.com/react-dom@18/umd/react-dom.development.js"></script>
<script src="https://unpkg.com/@babel/standalone/babel.min.js"></script>
<script type="text/babel">
@verbatim
const {useState,useRef,useEffect,useCallback} = React;

// ── CONSTANTS ────────────────────────────────────────────────────────────────
const NW = 210;
const COLORS = ['#ef4444','#f97316','#eab308','#22c55e','#3b82f6','#8b5cf6','#ec4899','#06b6d4','#ffffff'];

const NODE_TYPES = {
  log:       {label:'Log',      icon:'📝', color:'#3b82f6', bg:'rgba(59,130,246,.15)',   desc:'طباعة نص'},
  color:     {label:'Color',    icon:'🎨', color:'#a855f7', bg:'rgba(168,85,247,.15)',    desc:'طباعة بلون'},
  delay:     {label:'Delay',    icon:'⏱️', color:'#f59e0b', bg:'rgba(245,158,11,.15)',    desc:'انتظر X ثانية'},
  condition: {label:'Condition',icon:'❓', color:'#06b6d4', bg:'rgba(6,182,212,.15)',     desc:'شرط: صح أو غلط'},
  repeat:    {label:'Repeat',   icon:'🔁', color:'#f97316', bg:'rgba(249,115,22,.15)',    desc:'كرر N مرة'},
};

const uid = () => Math.random().toString(36).slice(2,9);
const ts  = () => new Date().toLocaleTimeString('en',{hour12:false,hour:'2-digit',minute:'2-digit',second:'2-digit'});
const sleep = ms => new Promise(r=>setTimeout(r,ms));

const DEFAULT_DATA = {
  log:       {text:''},
  color:     {text:'',color:'#3b82f6'},
  delay:     {seconds:'1'},
  condition: {left:'10',op:'>',right:'5'},
  repeat:    {times:'3'},
};

// ── API ──────────────────────────────────────────────────────────────────────
const API = '/api/autoflow';
const apiHeaders = {'Content-Type':'application/json','Accept':'application/json'};
const apiList   = ()        => fetch(`${API}/workflows`,        {headers:apiHeaders}).then(r=>r.json());
const apiGet    = (id)      => fetch(`${API}/workflows/${id}`,  {headers:apiHeaders}).then(r=>r.json());
const apiCreate = (payload) => fetch(`${API}/workflows`,        {method:'POST',  headers:apiHeaders,body:JSON.stringify(payload)}).then(async r=>{const j=await r.json();return r.ok?j:Promise.reject(j)});
const apiUpdate = (id,p)    => fetch(`${API}/workflows/${id}`,  {method:'PUT',   headers:apiHeaders,body:JSON.stringify(p)}).then(async r=>{const j=await r.json();return r.ok?j:Promise.reject(j)});
const apiDelete = (id)      => fetch(`${API}/workflows/${id}`,  {method:'DELETE',headers:apiHeaders});

// ── DRAFT (unsaved canvas state in localStorage) ─────────────────────────────
const SK = 'autoflow_draft_v1';
const loadDraft = () => { try { return JSON.parse(localStorage.getItem(SK))||null; } catch { return null; }};
const saveDraft = (n,e,cw) => localStorage.setItem(SK, JSON.stringify({nodes:n,edges:e,currentWorkflow:cw}));

// ── NODE BODY ─────────────────────────────────────────────────────────────────
function NodeBody({node, onChange}){
  const d = node.data;
  const up = patch => onChange(node.id,{data:{...d,...patch}});
  if(node.type==='log') return (
    <div className="field"><label>النص</label>
      <input value={d.text||''} onChange={e=>up({text:e.target.value})} placeholder="اكتب رسالة..."/>
    </div>
  );
  if(node.type==='color') return (<>
    <div className="field"><label>النص</label>
      <input value={d.text||''} onChange={e=>up({text:e.target.value})} placeholder="نص ملوّن..."/>
    </div>
    <div className="field"><label>اللون</label>
      <div className="color-swatches">
        {COLORS.map(c=><div key={c} className={`swatch${d.color===c?' active':''}`} style={{background:c}} onClick={()=>up({color:c})}/>)}
      </div>
    </div>
  </>);
  if(node.type==='delay') return (
    <div className="field"><label>الانتظار (ثانية)</label>
      <input type="number" min="0.1" max="10" step="0.5" value={d.seconds||'1'} onChange={e=>up({seconds:e.target.value})}/>
    </div>
  );
  if(node.type==='condition') return (<>
    <div className="field"><label>القيمة الأولى</label>
      <input value={d.left||''} onChange={e=>up({left:e.target.value})} placeholder="10"/>
    </div>
    <div className="field"><label>المقارنة</label>
      <select value={d.op||'>'} onChange={e=>up({op:e.target.value})}>
        <option value=">">أكبر من {'>'}</option>
        <option value="<">أصغر من {'<'}</option>
        <option value="==">يساوي ==</option>
        <option value="!=">لا يساوي !=</option>
      </select>
    </div>
    <div className="field"><label>القيمة الثانية</label>
      <input value={d.right||''} onChange={e=>up({right:e.target.value})} placeholder="5"/>
    </div>
    <div style={{display:'flex',gap:6,marginTop:4}}>
      <span style={{fontSize:10,color:'#22c55e',fontFamily:'var(--mono)'}}>● صح → خرج أعلى</span>
    </div>
    <div style={{display:'flex',gap:6}}>
      <span style={{fontSize:10,color:'#ef4444',fontFamily:'var(--mono)'}}>● غلط → خرج أسفل</span>
    </div>
  </>);
  if(node.type==='repeat') return (<>
    <div className="field"><label>عدد التكرارات</label>
      <input type="number" min="1" max="20" value={d.times||'3'} onChange={e=>up({times:e.target.value})}/>
    </div>
    <div style={{fontSize:10,color:'var(--text3)',marginTop:2}}>النودات المتصلة ستتكرر N مرة</div>
  </>);
  return null;
}

// ── FLOW NODE ──────────────────────────────────────────────────────────────────
function FlowNode({node,selected,onSelect,onDelete,onChange,onPortDown,onPortUp,connectingFrom,nodeState}){
  const t = NODE_TYPES[node.type];
  const isCondition = node.type==='condition';
  const stClass = nodeState==='running'?' running-node':nodeState==='done'?' done-node':nodeState==='skipped'?' skipped-node':'';
  const statusIcon = nodeState==='running'?'⏳':nodeState==='done'?'✓':nodeState==='skipped'?'✗':'';

  const onMouseDown = e => {
    if(e.target.closest('.port')||e.target.closest('.node-del')||
       e.target.tagName==='INPUT'||e.target.tagName==='SELECT') return;
    e.preventDefault(); onSelect(node.id);
    const sx=e.clientX-node.x, sy=e.clientY-node.y;
    const mv=ev=>onChange(node.id,{x:ev.clientX-sx,y:ev.clientY-sy});
    const up=()=>{document.removeEventListener('mousemove',mv);document.removeEventListener('mouseup',up)};
    document.addEventListener('mousemove',mv); document.addEventListener('mouseup',up);
  };

  return (
    <div className={`node${selected?' selected':''}${stClass}`} data-node={node.id}
      style={{left:node.x,top:node.y}} onMouseDown={onMouseDown}>
      {/* IN PORT */}
      <div className="port port-in" onMouseDown={e=>{e.stopPropagation();onPortDown(node.id,'in',e)}} onMouseUp={e=>{e.stopPropagation();onPortUp(node.id,'in')}}/>
      {/* OUT PORTS */}
      {isCondition ? (<>
        <div className="port port-out-true" style={{background:'#22c55e',borderColor:'#22c55e'}}
          title="صح (True)" onMouseDown={e=>{e.stopPropagation();onPortDown(node.id,'out-true',e)}} onMouseUp={e=>{e.stopPropagation();onPortUp(node.id,'out-true')}}/>
        <div className="port port-out-false" style={{background:'#ef4444',borderColor:'#ef4444'}}
          title="غلط (False)" onMouseDown={e=>{e.stopPropagation();onPortDown(node.id,'out-false',e)}} onMouseUp={e=>{e.stopPropagation();onPortUp(node.id,'out-false')}}/>
      </>) : (
        <div className="port port-out" onMouseDown={e=>{e.stopPropagation();onPortDown(node.id,'out',e)}} onMouseUp={e=>{e.stopPropagation();onPortUp(node.id,'out')}}/>
      )}
      <div className="node-header">
        <span className="node-badge" style={{background:t.bg,color:t.color}}>{t.label}</span>
        <span className="node-title-text">{t.icon}</span>
        {statusIcon && <span className="node-status" style={{color:nodeState==='done'?'var(--green)':nodeState==='running'?'var(--amber)':'var(--red)'}}>{statusIcon}</span>}
        <button className="node-del" onClick={()=>onDelete(node.id)}>×</button>
      </div>
      <div className="node-body"><NodeBody node={node} onChange={onChange}/></div>
    </div>
  );
}

// ── EDGE SVG ──────────────────────────────────────────────────────────────────
function EdgeLayer({edges,nodes,tempEdge,canvasEl}){
  const [sz,setSz]=useState({w:900,h:600});
  useEffect(()=>{
    if(!canvasEl) return;
    const ob=new ResizeObserver(([e])=>setSz({w:e.contentRect.width,h:e.contentRect.height}));
    ob.observe(canvasEl); setSz({w:canvasEl.offsetWidth,h:canvasEl.offsetHeight});
    return ()=>ob.disconnect();
  },[canvasEl]);

  const nm = Object.fromEntries(nodes.map(n=>[n.id,n]));
  const portOffset = (node,side) => {
    const base = {x:node.x, y:node.y+45};
    if(side==='out'||side==='out-true') return {x:node.x+NW+7, y:node.y+(side==='out-true'?32:45)};
    if(side==='out-false') return {x:node.x+NW+7, y:node.y+62};
    return {x:node.x-7, y:node.y+45};
  };
  const curve=(x1,y1,x2,y2)=>{const dx=Math.abs(x2-x1)*.5;return `M${x1},${y1} C${x1+dx},${y1} ${x2-dx},${y2} ${x2},${y2}`};

  const edgeColor = side => side==='out-true'?'#22c55e':side==='out-false'?'#ef4444':'#3b82f6';

  return (
    <svg style={{position:'absolute',inset:0,pointerEvents:'none',zIndex:1}} width={sz.w} height={sz.h}>
      <defs>
        {['blue','green','red'].map(c=>(
          <marker key={c} id={`arr-${c}`} markerWidth="8" markerHeight="6" refX="7" refY="3" orient="auto">
            <polygon points="0 0,8 3,0 6" fill={c==='blue'?'#3b82f6':c==='green'?'#22c55e':'#ef4444'} opacity=".8"/>
          </marker>
        ))}
      </defs>
      {edges.map(e=>{
        const f=nm[e.from],t=nm[e.to]; if(!f||!t) return null;
        const p1=portOffset(f,e.fromPort||'out'), p2=portOffset(t,'in');
        const col=edgeColor(e.fromPort||'out');
        const mk=e.fromPort==='out-true'?'url(#arr-green)':e.fromPort==='out-false'?'url(#arr-red)':'url(#arr-blue)';
        return (<g key={e.id}>
          <path d={curve(p1.x,p1.y,p2.x,p2.y)} fill="none" stroke={col} strokeWidth="6" opacity=".08"/>
          <path d={curve(p1.x,p1.y,p2.x,p2.y)} fill="none" stroke={col} strokeWidth="1.5" strokeDasharray="5 3" opacity=".75" markerEnd={mk}/>
        </g>);
      })}
      {tempEdge&&<path d={curve(tempEdge.x1,tempEdge.y1,tempEdge.x2,tempEdge.y2)} fill="none" stroke="#22c55e" strokeWidth="1.5" strokeDasharray="6 3" opacity=".9"/>}
    </svg>
  );
}

// ── APP ────────────────────────────────────────────────────────────────────────
function App(){
  const draft = loadDraft();
  const [nodes,setNodes]   = useState(draft?.nodes||[]);
  const [edges,setEdges]   = useState(draft?.edges||[]);
  const [selected,setSel]  = useState(null);
  const [output,setOutput] = useState([]);
  const [running,setRunning] = useState(false);
  const [outOpen,setOutOpen] = useState(true);
  const [connecting,setConn] = useState(null);
  const [tempEdge,setTemp]   = useState(null);
  const [nodeStates,setNS]   = useState({});
  const [dragOver,setDO]     = useState(false);
  const [currentWorkflow,setCW] = useState(draft?.currentWorkflow||null);
  const [workflowList,setWL] = useState([]);
  const [showLoad,setShowLoad] = useState(false);
  const [saveDialog,setSaveDialog] = useState(null); // {name, error} or null
  const [notice,setNotice] = useState(null);         // {msg, color}
  // chat state
  const [chatOpen,setChatOpen] = useState(false);
  const [chatMessages,setChatMessages] = useState([]);
  const [chatLoading,setChatLoading] = useState(false);
  const [chatInput,setChatInput] = useState('');
  const [pendingRun,setPendingRun] = useState(false);
  const canvasRef = useRef(null);
  const chatBodyRef = useRef(null);

  useEffect(()=>saveDraft(nodes,edges,currentWorkflow),[nodes,edges,currentWorkflow]);
  useEffect(()=>{ if(chatBodyRef.current) chatBodyRef.current.scrollTop = chatBodyRef.current.scrollHeight; },[chatMessages,chatLoading]);

  const addNode = (type,x,y) => {
    setNodes(p=>[...p,{id:uid(),type,x,y,data:{...DEFAULT_DATA[type]}}]);
  };

  const deleteNode = id => {
    setNodes(p=>p.filter(n=>n.id!==id));
    setEdges(p=>p.filter(e=>e.from!==id&&e.to!==id));
    if(selected===id) setSel(null);
  };

  const updateNode = (id,patch) => setNodes(p=>p.map(n=>n.id===id?{...n,...patch}:n));

  const findUpstreamLogText = (targetId, edgeList, visited = new Set()) => {
    if(visited.has(targetId)) return null;
    visited.add(targetId);
    const incoming = edgeList.filter(e => e.to === targetId);
    for(const edge of incoming){
      const source = nodes.find(n => n.id === edge.from);
      if(!source) continue;
      if(source.type === 'log') return source.data.text || '';
      const text = findUpstreamLogText(source.id, edgeList, visited);
      if(text !== null) return text;
    }
    return null;
  };

  const syncColorTextFromEdges = (edgeList) => {
    const updates = {};
    nodes.forEach(n => {
      if(n.type !== 'color') return;
      const copiedText = findUpstreamLogText(n.id, edgeList);
      if(copiedText !== null) updates[n.id] = copiedText;
    });
    if(Object.keys(updates).length){
      setNodes(prev=>prev.map(n => n.type==='color' && updates[n.id] !== undefined
        ? {...n, data:{...n.data, text: updates[n.id]}}
        : n));
    }
  };

  // drag from sidebar
  const onSidebarDrag = (e,type) => e.dataTransfer.setData('nodeType',type);
  const onCanvasDrop  = e => {
    e.preventDefault(); setDO(false);
    const type=e.dataTransfer.getData('nodeType'); if(!type) return;
    const r=canvasRef.current.getBoundingClientRect();
    addNode(type,e.clientX-r.left-NW/2,e.clientY-r.top-45);
  };

  // port connection
  const onPortDown = (nodeId,side,e) => {
    if(!side.startsWith('out')) return;
    const node=nodes.find(n=>n.id===nodeId);
    const r=canvasRef.current.getBoundingClientRect();
    const x1=node.x+NW+7, y1=node.y+(side==='out-true'?32:side==='out-false'?62:45);
    setConn({fromId:nodeId,fromPort:side,x1,y1});
    setTemp({x1,y1,x2:e.clientX-r.left,y2:e.clientY-r.top});
  };
  const onPortUp = (nodeId,side) => {
    if(!connecting||!side.startsWith('in')||connecting.fromId===nodeId){setConn(null);setTemp(null);return;}
    const exists=edges.find(e=>e.from===connecting.fromId&&e.to===nodeId&&e.fromPort===connecting.fromPort);
    if(!exists){
      const newEdge = {id:uid(),from:connecting.fromId,to:nodeId,fromPort:connecting.fromPort||'out'};
      const updatedEdges = [...edges, newEdge];
      setEdges(updatedEdges);
      syncColorTextFromEdges(updatedEdges);
    }
    setConn(null);setTemp(null);
  };

  useEffect(()=>{
    if(!connecting) return;
    const mv=e=>{const r=canvasRef.current?.getBoundingClientRect();if(!r)return;setTemp(t=>t?{...t,x2:e.clientX-r.left,y2:e.clientY-r.top}:null)};
    const up=()=>{setConn(null);setTemp(null)};
    window.addEventListener('mousemove',mv); window.addEventListener('mouseup',up);
    return ()=>{window.removeEventListener('mousemove',mv);window.removeEventListener('mouseup',up)};
  },[connecting]);

  // ── RUN ──────────────────────────────────────────────────────────────────────
  const run = async () => {
    if(!nodes.length||running) return;
    setRunning(true); setOutput([]); setNS({}); setOutOpen(true);
    const log=(text,color='#e2e8f0',icon='')=>setOutput(p=>[...p,{id:uid(),text:`${icon?icon+' ':''}${text}`,color,time:ts()}]);
    const setNState=(id,s)=>setNS(p=>({...p,[id]:s}));

    log('▶ بدأ التشغيل','#94a3b8');
    await sleep(300);

    // build adjacency map
    const outEdges = {}; // nodeId → [{to, fromPort}]
    const inDeg = {};
    nodes.forEach(n=>{outEdges[n.id]=[];inDeg[n.id]=0});
    edges.forEach(e=>{outEdges[e.from].push({to:e.to,fromPort:e.fromPort});inDeg[e.to]++});

    // execution via BFS with condition branching
    const nodeMap = Object.fromEntries(nodes.map(n=>[n.id,n]));
    const queue = nodes.filter(n=>inDeg[n.id]===0).map(n=>n.id);
    const visited = new Set();
    const skipped = new Set();

    const execNode = async (nodeId, inputData = null) => {
      if(visited.has(nodeId)||skipped.has(nodeId)) return;
      visited.add(nodeId);
      const node = nodeMap[nodeId];
      if(!node) return;
      setNState(nodeId,'running');
      await sleep(500);

      if(node.type==='log'){
        const text = inputData?.text || node.data.text || '(فارغ)';
        log(text,'#e2e8f0','📝');
        setNState(nodeId,'done');
        for(const {to} of outEdges[nodeId]) await execNode(to, {text});
      }
      else if(node.type==='color'){
        const text = inputData?.text || node.data.text || '(فارغ)';
        const color = node.data.color || '#fff';
        log(text,color,'🎨');
        setNState(nodeId,'done');
        for(const {to} of outEdges[nodeId]) await execNode(to, {text, color});
      }
      else if(node.type==='delay'){
        const sec=parseFloat(node.data.seconds)||1;
        log(`⏱️ انتظار ${sec} ثانية...`,'#f59e0b');
        await sleep(sec*1000);
        log(`✓ انتهى الانتظار`,'#f59e0b');
        setNState(nodeId,'done');
        for(const {to} of outEdges[nodeId]) await execNode(to, inputData);
      }
      else if(node.type==='condition'){
        const L=parseFloat(node.data.left)||0, R=parseFloat(node.data.right)||0, op=node.data.op||'>';
        const result = op==='>'?L>R:op==='<'?L<R:op==='=='?L===R:L!==R;
        const res=result?'صح ✓':'غلط ✗';
        log(`❓ ${L} ${op} ${R} = ${res}`,result?'#22c55e':'#ef4444');
        setNState(nodeId,'done');
        const trueEdges  = outEdges[nodeId].filter(e=>e.fromPort==='out-true');
        const falseEdges = outEdges[nodeId].filter(e=>e.fromPort==='out-false');
        const active  = result ? trueEdges  : falseEdges;
        const passive = result ? falseEdges : trueEdges;
        passive.forEach(e=>{skipped.add(e.to);setNState(e.to,'skipped')});
        for(const {to} of active) await execNode(to, inputData);
      }
      else if(node.type==='repeat'){
        const times=parseInt(node.data.times)||3;
        log(`🔁 سيتكرر ${times} مرات`,'#f97316');
        setNState(nodeId,'done');
        const next = outEdges[nodeId];
        for(let i=1;i<=times;i++){
          log(`🔁 تكرار ${i}/${times}`,'#f97316');
          visited.delete(nodeId);
          for(const {to} of next){
            visited.delete(to);
            setNS(p=>({...p,[to]:undefined}));
            await execNode(to, inputData);
          }
        }
      }
    };

    for(const id of queue) await execNode(id);
    await sleep(200);
    log('✓ انتهى التشغيل بنجاح','#22c55e');
    setRunning(false);
  };

  const clearAll = ()=>{if(window.confirm('مسح كل شي؟')){setNodes([]);setEdges([]);setSel(null);setOutput([]);setNS({});setCW(null)}};

  // ── WORKFLOW HANDLERS ──────────────────────────────────────────────────────
  const showNotice = (msg, color='var(--green)') => {
    setNotice({msg,color});
    setTimeout(()=>setNotice(n=>n&&n.msg===msg?null:n), 2500);
  };

  const handleNew = () => {
    if(nodes.length && !window.confirm('إنشاء workflow جديد؟ (المخطط الحالي لم يُحفظ كـ workflow جديد)')) return;
    setNodes([]); setEdges([]); setCW(null); setSel(null); setOutput([]); setNS({});
  };

  const handleSave = async () => {
    if(!currentWorkflow){ setSaveDialog({name:'',error:null}); return; }
    try {
      await apiUpdate(currentWorkflow.id, {nodes, edges});
      showNotice('تم الحفظ ✓');
    } catch(e){
      showNotice('فشل الحفظ', 'var(--red)'); console.error(e);
    }
  };

  const handleSaveAsConfirm = async (name) => {
    name = (name||'').trim();
    if(!name){ setSaveDialog(d=>({...d,error:'الاسم مطلوب'})); return; }
    try {
      const wf = await apiCreate({name, nodes, edges});
      setCW({id:wf.id, name:wf.name});
      setSaveDialog(null);
      showNotice('تم الحفظ باسم: '+wf.name);
    } catch(e){
      const msg = e?.errors?.name?.[0] || e?.message || 'فشل الحفظ';
      setSaveDialog(d=>({...d,error:msg}));
    }
  };

  const handleOpenLoad = async () => {
    try {
      const list = await apiList();
      setWL(list);
      setShowLoad(true);
    } catch(e){ showNotice('فشل جلب القائمة', 'var(--red)'); }
  };

  const handleLoadOne = async (id) => {
    try {
      const wf = await apiGet(id);
      setNodes(wf.nodes||[]);
      setEdges(wf.edges||[]);
      setCW({id:wf.id, name:wf.name});
      setShowLoad(false); setSel(null); setOutput([]); setNS({});
      showNotice('تم التحميل: '+wf.name);
    } catch(e){ showNotice('فشل التحميل','var(--red)'); }
  };

  const handleDeleteOne = async (id, name) => {
    if(!window.confirm(`حذف "${name}"؟`)) return;
    try {
      await apiDelete(id);
      setWL(p=>p.filter(w=>w.id!==id));
      if(currentWorkflow?.id===id) setCW(null);
      showNotice('تم الحذف');
    } catch(e){ showNotice('فشل الحذف','var(--red)'); }
  };

  // ── CHAT HANDLERS ──────────────────────────────────────────────────────────
  const runWorkflowAction = async (action) => {
    try {
      const wf = await apiGet(action.id);
      setNodes(wf.nodes||[]);
      setEdges(wf.edges||[]);
      setCW({id:wf.id, name:wf.name});
      setSel(null); setOutput([]); setNS({});
      setPendingRun(true);
      setChatMessages(p=>[...p, {role:'action', content:`✓ تم تحميل: ${wf.name}`}]);
    } catch(e){
      setChatMessages(p=>[...p, {role:'error', content:'فشل تحميل الـ workflow'}]);
    }
  };

  const sendChat = async () => {
    const text = chatInput.trim();
    if(!text || chatLoading) return;
    const userMsg = {role:'user', content:text};
    // history sent to API: only role+content, drop UI-only roles (error, action)
    const history = [...chatMessages, userMsg].filter(m=>m.role==='user'||m.role==='assistant');
    setChatMessages(p=>[...p, userMsg]);
    setChatInput('');
    setChatLoading(true);
    try {
      const res = await fetch('/api/autoflow/chat', {
        method:'POST',
        headers:{'Content-Type':'application/json','Accept':'application/json'},
        body: JSON.stringify({messages: history}),
      });
      const data = await res.json();
      if(data.error){
        setChatMessages(p=>[...p, {role:'error', content:data.error}]);
      } else {
        if(data.reply) setChatMessages(p=>[...p, {role:'assistant', content:data.reply}]);
        if(data.action?.type === 'run_workflow') await runWorkflowAction(data.action);
      }
    } catch(e){
      setChatMessages(p=>[...p, {role:'error', content:'فشل الاتصال بالخادم'}]);
    } finally {
      setChatLoading(false);
    }
  };

  // auto-run after a chat action loads a workflow
  useEffect(()=>{
    if(pendingRun && !running && nodes.length){
      setPendingRun(false);
      run();
    }
  },[pendingRun, nodes, running]);

  return (
    <div id="root" style={{display:'flex',flexDirection:'column',height:'100vh'}}>
      <div className="topbar">
        <a href="/" style={{color:'var(--text2)',textDecoration:'none',padding:'5px 9px',borderRadius:6,border:'1px solid var(--border2)',fontSize:13}} title="العودة إلى الصفحة الرئيسية">← الرئيسية</a>
        <span className="logo">Auto<span>Flow</span></span>
        <span className="logo-ver">v2.0</span>
        {currentWorkflow && <span className="wf-badge" title={currentWorkflow.name}>📁 {currentWorkflow.name}</span>}
        <span className="badge">{nodes.length} nodes</span>
        <span className="badge">{edges.length} edges</span>
        <div className="topbar-actions">
          <button className="btn btn-ghost" onClick={handleNew}>➕ جديد</button>
          <button className="btn btn-ghost" onClick={handleOpenLoad}>📂 تحميل</button>
          <button className="btn btn-ghost" onClick={handleSave} disabled={!nodes.length} title={currentWorkflow?'تحديث الـ workflow الحالي':'حفظ كـ workflow جديد'}>💾 حفظ</button>
          <button className="btn btn-ghost" onClick={()=>setSaveDialog({name:currentWorkflow?.name||'',error:null})} disabled={!nodes.length}>💾 حفظ باسم</button>
          <button className="btn btn-danger" onClick={clearAll}>🗑️ مسح</button>
          <button className="btn btn-run" onClick={run} disabled={running||!nodes.length}>
            {running?'⏳ يعمل...':'▶ تشغيل'}
          </button>
        </div>
      </div>

      <div className="workspace">
        {/* CANVAS */}
        <div id="canvas-root" ref={canvasRef} className="canvas-wrap"
          style={{flex:1,paddingBottom:outOpen?190:36,outline:dragOver?'2px dashed #3b82f6':'none'}}
          onDrop={onCanvasDrop} onDragOver={e=>{e.preventDefault();setDO(true)}} onDragLeave={()=>setDO(false)}
          onClick={e=>{if(e.target===canvasRef.current||e.target.className==='canvas-bg'||e.target.className==='canvas-nodes')setSel(null)}}>
          <div className="canvas-bg"/>
          {connecting && <div className="conn-hint">الآن اسحب إلى مدخل نودة أخرى ←</div>}
          <EdgeLayer edges={edges} nodes={nodes} tempEdge={tempEdge} canvasEl={canvasRef.current}/>
          <div className="canvas-nodes">
            {!nodes.length && (
              <div className="empty-canvas">
                <div className="big-icon">⚡</div>
                <p>اسحب نودة من القائمة<br/>أو دبل كليك على أي نودة</p>
              </div>
            )}
            {nodes.map(n=>(
              <FlowNode key={n.id} node={n} selected={selected===n.id}
                onSelect={setSel} onDelete={deleteNode} onChange={updateNode}
                onPortDown={onPortDown} onPortUp={onPortUp}
                connectingFrom={connecting?.fromId===n.id}
                nodeState={nodeStates[n.id]}/>
            ))}
          </div>

          {/* OUTPUT */}
          <div className={`output-panel${outOpen?'':' collapsed'}`}>
            <div className="out-header" onClick={()=>setOutOpen(p=>!p)}>
              <div className={`out-dot${running?' run':output.length?' done':''}`}/>
              <span>Output Console</span>
              <span style={{marginRight:'auto',color:'var(--text3)',fontSize:11}}>{output.length} lines</span>
              <span style={{fontSize:11}}>{outOpen?'▼':'▲'}</span>
            </div>
            {outOpen&&(
              <div className="out-body" id="out-body">
                {!output.length&&<span style={{color:'var(--text3)'}}>اضغط ▶ تشغيل...</span>}
                {output.map(l=>(
                  <div className="out-line" key={l.id}>
                    <span className="out-time">{l.time}</span>
                    <span style={{color:l.color,wordBreak:'break-all'}}>{l.text}</span>
                  </div>
                ))}
              </div>
            )}
          </div>
        </div>

        {/* SIDEBAR */}
        <div className="sidebar">
          <div className="sidebar-title">Node Types</div>
          {Object.entries(NODE_TYPES).map(([type,t])=>(
            <div key={type} className="node-item" draggable
              onDragStart={e=>onSidebarDrag(e,type)}
              onDoubleClick={()=>addNode(type,60+Math.random()*280,60+Math.random()*200)}>
              <div className="node-icon" style={{background:t.bg}}>{t.icon}</div>
              <div>
                <div className="node-item-label" style={{color:t.color}}>{t.label}</div>
                <div className="node-item-desc">{t.desc}</div>
              </div>
            </div>
          ))}
          <div className="sidebar-hint">
            🔵 اسحب نودة للـ Canvas<br/>
            🟢 اسحب ● يمين لربط نودات<br/>
            ❓ Condition له خرجان<br/>
            &nbsp;&nbsp;&nbsp;🟢 صح (أعلى) 🔴 غلط (أسفل)<br/>
            🔁 Repeat يكرر من بعده<br/>
            💾 احفظ باسم لتخزينه
          </div>
        </div>
      </div>

      {/* LOAD MODAL */}
      {showLoad && (
        <div className="modal-backdrop" onClick={()=>setShowLoad(false)}>
          <div className="modal" onClick={e=>e.stopPropagation()}>
            <div className="modal-header">📂 تحميل Workflow</div>
            <div className="modal-body">
              {!workflowList.length ? (
                <div className="modal-empty">لا يوجد workflows محفوظة بعد</div>
              ) : workflowList.map(w => (
                <div key={w.id} className="modal-row" onClick={()=>handleLoadOne(w.id)}>
                  <span className="modal-row-name">📁 {w.name}</span>
                  <span className="modal-row-time">{new Date(w.updated_at).toLocaleString('en-GB',{hour12:false})}</span>
                  <button className="modal-row-del" onClick={e=>{e.stopPropagation();handleDeleteOne(w.id,w.name)}} title="حذف">×</button>
                </div>
              ))}
            </div>
            <div className="modal-footer">
              <button className="btn btn-ghost" onClick={()=>setShowLoad(false)}>إلغاء</button>
            </div>
          </div>
        </div>
      )}

      {/* SAVE-AS DIALOG */}
      {saveDialog && (
        <div className="modal-backdrop" onClick={()=>setSaveDialog(null)}>
          <div className="modal" onClick={e=>e.stopPropagation()} style={{minWidth:380}}>
            <div className="modal-header">💾 حفظ باسم</div>
            <div className="modal-body" style={{padding:'14px 18px'}}>
              <label style={{display:'block',fontSize:11,color:'var(--text3)',marginBottom:6,textTransform:'uppercase',letterSpacing:'.8px'}}>اسم الـ workflow</label>
              <input
                autoFocus
                className="modal-input"
                value={saveDialog.name}
                placeholder="مثال: تنبيه يومي"
                onChange={e=>setSaveDialog(d=>({...d,name:e.target.value,error:null}))}
                onKeyDown={e=>{if(e.key==='Enter')handleSaveAsConfirm(saveDialog.name); if(e.key==='Escape')setSaveDialog(null)}}
              />
              {saveDialog.error && <div className="modal-error">{saveDialog.error}</div>}
            </div>
            <div className="modal-footer">
              <button className="btn btn-ghost" onClick={()=>setSaveDialog(null)}>إلغاء</button>
              <button className="btn btn-run" onClick={()=>handleSaveAsConfirm(saveDialog.name)}>حفظ</button>
            </div>
          </div>
        </div>
      )}

      {/* NOTICE */}
      {notice && (
        <div className="notice" style={{color:notice.color, borderColor:notice.color}}>{notice.msg}</div>
      )}

      {/* CHAT */}
      {!chatOpen && (
        <button className="chat-fab" onClick={()=>setChatOpen(true)} title="افتح المحادثة">
          💬{chatMessages.length>0 && <span className="chat-fab-dot"/>}
        </button>
      )}
      {chatOpen && (
        <div className="chat-panel">
          <div className="chat-header">
            <span>💬 مساعد AutoFlow</span>
            <div className="chat-header-actions">
              {chatMessages.length>0 && <button className="chat-icon-btn" onClick={()=>setChatMessages([])} title="مسح المحادثة">🧹</button>}
              <button className="chat-icon-btn" onClick={()=>setChatOpen(false)} title="إغلاق">✕</button>
            </div>
          </div>
          <div className="chat-messages" ref={chatBodyRef}>
            {!chatMessages.length && (
              <div className="chat-empty">
                مرحباً! اسألني عن الـ workflows<br/>
                أو اطلب تشغيل واحد، مثلاً:<br/><br/>
                <code>"شغل demo-flow"</code><br/>
                <code>"ايش الـ workflows عندي؟"</code>
              </div>
            )}
            {chatMessages.map((m, i) => (
              <div key={i} className={`chat-msg chat-msg-${m.role}`}>{m.content}</div>
            ))}
            {chatLoading && (
              <div className="chat-typing"><span/><span/><span/></div>
            )}
          </div>
          <div className="chat-input-wrap">
            <textarea
              className="chat-input"
              value={chatInput}
              onChange={e=>setChatInput(e.target.value)}
              onKeyDown={e=>{if(e.key==='Enter' && !e.shiftKey){e.preventDefault();sendChat()}}}
              placeholder="اكتب رسالتك..."
              rows="1"
              disabled={chatLoading}
            />
            <button className="chat-send" onClick={sendChat} disabled={chatLoading||!chatInput.trim()}>إرسال</button>
          </div>
        </div>
      )}
    </div>
  );
}

ReactDOM.createRoot(document.getElementById('root')).render(<App/>);
@endverbatim
</script>
</body>
</html>

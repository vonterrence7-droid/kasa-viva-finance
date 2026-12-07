<?php require __DIR__ . '/auth_page.php'; require __DIR__ . '/config.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars(APP_NAME) ?> — Control Financiero</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;800&display=swap" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<style>
  :root{
    --accent:#2563EB; --accent-dark:#1d4ed8; --dark:#0f172a; --dark-2:#1e293b;
    --cream:#F9FAFB; --paper:#ffffff; --text:#1e293b; --text-soft:#64748b;
    --border:#e2e8f0; --success:#16a34a; --success-bg:#f0fdf4; --danger:#dc2626; --danger-bg:#fef2f2;
  }
  *{box-sizing:border-box;}
  body{ margin:0; background:var(--cream); color:var(--text); font-family:'Inter', sans-serif; -webkit-font-smoothing:antialiased; }
  h1,h2,h3{ margin:0; font-weight:800; }

  header.top{ background: linear-gradient(135deg, var(--dark) 0%, var(--dark-2) 100%); color:#fff; padding:20px 28px;
    display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:14px; border-bottom:3px solid var(--accent); }
  header.top .brand{ display:flex; align-items:center; gap:12px; }
  header.top .brand .mark{ width:38px; height:38px; border-radius:8px; background:var(--accent); display:flex; align-items:center;
    justify-content:center; font-weight:800; color:#fff; font-size:16px; }
  header.top h1{ font-size:20px; color:#fff; }
  header.top .sub{ font-size:12px; color:#cbd5e1; margin-top:2px; }
  .userbox{ display:flex; align-items:center; gap:10px; }
  .userbox input{ background:rgba(255,255,255,0.08); border:1px solid rgba(255,255,255,0.25); color:#fff; padding:8px 12px;
    border-radius:6px; font-size:13px; font-family:'Inter',sans-serif; width:160px; }
  .userbox input::placeholder{ color:#94a3b8; }
  .userbox label{ font-size:11px; color:#cbd5e1; text-transform:uppercase; letter-spacing:.04em; }
  .userbox a.logout{ color:#cbd5e1; font-size:12.5px; text-decoration:none; border:1px solid rgba(255,255,255,0.25); padding:8px 12px; border-radius:6px; }
  .userbox a.logout:hover{ color:#fff; border-color:#fff; }

  nav.tabs{ display:flex; gap:4px; padding:0 28px; background:var(--dark-2); overflow-x:auto; }
  nav.tabs button{ background:none; border:none; color:#cbd5e1; padding:14px 18px; font-size:14px; font-weight:500;
    cursor:pointer; border-bottom:3px solid transparent; white-space:nowrap; font-family:'Inter',sans-serif; }
  nav.tabs button.active{ color:var(--accent); border-bottom-color:var(--accent); }
  nav.tabs button:hover{ color:#fff; }

  main{ max-width:1100px; margin:0 auto; padding:28px; }
  .panel{ display:none; } .panel.active{ display:block; }
  .card{ background:var(--paper); border:1px solid var(--border); border-radius:10px; padding:22px; margin-bottom:20px; overflow-x:auto; }
  .card h2{ font-size:18px; margin-bottom:16px; color:var(--dark); }

  .grid{ display:grid; grid-template-columns:repeat(auto-fit, minmax(180px,1fr)); gap:14px; }
  .field{ display:flex; flex-direction:column; gap:5px; }
  .field label{ font-size:11.5px; text-transform:uppercase; letter-spacing:.03em; color:var(--text-soft); font-weight:700; }
  .field input, .field select, .field textarea{ padding:9px 11px; border:1px solid var(--border); border-radius:6px; font-size:14px;
    font-family:'Inter',sans-serif; background:#fdfdfd; color:var(--text); }
  .field textarea{ resize:vertical; min-height:60px; }
  .field input:focus, .field select:focus, .field textarea:focus{ outline:2px solid var(--accent); outline-offset:1px; }

  .actions{ display:flex; gap:10px; margin-top:16px; flex-wrap:wrap; }
  button.btn{ border:none; padding:10px 18px; border-radius:6px; font-size:13.5px; font-weight:700; cursor:pointer; font-family:'Inter',sans-serif; }
  button.btn.primary{ background:var(--accent); color:#fff; }
  button.btn.primary:hover{ background:var(--accent-dark); }
  button.btn.ghost{ background:none; border:1px solid var(--border); color:var(--text); }
  button.btn.ghost:hover{ background:var(--cream); }
  button.btn.danger-outline{ background:none; border:1px solid var(--danger); color:var(--danger); }
  button.btn.small{ padding:6px 12px; font-size:12px; }
  button.btn:disabled{ opacity:.55; cursor:not-allowed; }

  table{ width:100%; border-collapse:collapse; font-size:13.5px; min-width:600px; }
  th{ text-align:left; padding:9px 10px; background:#f1f5f9; color:var(--text-soft); font-size:11px; text-transform:uppercase;
    letter-spacing:.03em; border-bottom:1px solid var(--border); }
  td{ padding:10px; border-bottom:1px solid var(--border); vertical-align:top; }
  tr:hover td{ background:#f8fafc; }
  td.num{ text-align:right; font-variant-numeric:tabular-nums; }
  td.actions-cell{ white-space:nowrap; }
  .tag{ display:inline-block; padding:2px 9px; border-radius:20px; font-size:11px; font-weight:700; }
  .tag.activo{ background:var(--success-bg); color:var(--success); }
  .tag.pausado{ background:#fffbeb; color:#b45309; }
  .tag.finalizado{ background:#f1f5f9; color:var(--text-soft); }

  .empty{ text-align:center; padding:36px 20px; color:var(--text-soft); font-size:14px; }
  .empty strong{ display:block; color:var(--text); font-size:15px; margin-bottom:4px; }

  .kpis{ display:grid; grid-template-columns:repeat(auto-fit, minmax(200px,1fr)); gap:14px; margin-bottom:20px; }
  .kpi{ background:var(--paper); border:1px solid var(--border); border-radius:10px; padding:18px; }
  .kpi .label{ font-size:11px; text-transform:uppercase; letter-spacing:.03em; color:var(--text-soft); font-weight:700; }
  .kpi .value{ font-size:26px; margin-top:6px; color:var(--dark); font-weight:800; }
  .kpi.ingreso .value{ color:var(--success); }
  .kpi.gasto .value{ color:var(--danger); }

  .hint{ font-size:12px; color:var(--text-soft); margin-top:6px; }
  .totals-row td{ font-weight:700; background:#f8fafc; border-top:2px solid var(--border); }
  footer.note{ text-align:center; padding:20px; color:var(--text-soft); font-size:12px; }
  @media (max-width:640px){ header.top{ padding:14px; } main{ padding:14px; } .card{ padding:16px; } table{ font-size:12.5px; min-width:520px; } }
</style>
</head>
<body>

<header class="top">
  <div class="brand">
    <div class="mark"><?= htmlspecialchars(mb_substr(APP_NAME, 0, 2)) ?></div>
    <div>
      <h1><?= htmlspecialchars(APP_NAME) ?></h1>
      <div class="sub">Control Financiero — Proyectos · Gastos · Ingresos</div>
    </div>
  </div>
  <div class="userbox">
    <label for="userName">Registrado por</label>
    <input type="text" id="userName" placeholder="Tu nombre">
    <a class="logout" href="logout.php">Cerrar sesión</a>
  </div>
</header>

<nav class="tabs">
  <button class="tab-btn active" data-tab="proyectos">Proyectos</button>
  <button class="tab-btn" data-tab="gastos">Gastos</button>
  <button class="tab-btn" data-tab="ingresos">Ingresos</button>
  <button class="tab-btn" data-tab="resumen">Resumen y exportar</button>
</nav>

<main>
  <!-- PROYECTOS -->
  <section class="panel active" id="panel-proyectos">
    <div class="card">
      <h2 id="proj-form-title">Nuevo proyecto</h2>
      <div class="grid">
        <div class="field"><label>Nombre del proyecto</label><input id="p-nombre" placeholder="Ej: Sitio web — Cliente X"></div>
        <div class="field"><label>Cliente</label><input id="p-cliente" placeholder="Nombre del cliente"></div>
        <div class="field"><label>Estado</label>
          <select id="p-estado"><option value="Activo">Activo</option><option value="Pausado">Pausado</option><option value="Finalizado">Finalizado</option></select>
        </div>
        <div class="field"><label>Presupuesto estimado</label><input id="p-presupuesto" type="number" placeholder="0"></div>
      </div>
      <div class="actions">
        <button class="btn primary" onclick="saveProjectForm()">Guardar proyecto</button>
        <button class="btn ghost" id="p-cancel-btn" style="display:none" onclick="cancelProjectEdit()">Cancelar edición</button>
      </div>
    </div>
    <div class="card"><h2>Proyectos</h2><div id="projects-table"></div></div>
  </section>

  <!-- GASTOS -->
  <section class="panel" id="panel-gastos">
    <div class="card">
      <h2>Registrar gasto</h2>
      <div class="grid">
        <div class="field"><label>Proyecto</label><select id="g-proyecto"></select></div>
        <div class="field"><label>Proveedor</label><input id="g-proveedor" placeholder="Nombre del proveedor"></div>
        <div class="field"><label>Categoría</label><input id="g-categoria" placeholder="Ej: Materiales, Servicios, Transporte..."></div>
        <div class="field"><label>Monto</label><input id="g-monto" type="number" placeholder="0"></div>
        <div class="field"><label>Fecha</label><input id="g-fecha" type="date"></div>
      </div>
      <div class="field" style="margin-top:14px"><label>Notas</label><textarea id="g-notas" placeholder="Opcional"></textarea></div>
      <div class="actions">
        <button class="btn primary" onclick="saveExpenseForm()">Guardar gasto</button>
        <button class="btn ghost" id="g-cancel-btn" style="display:none" onclick="cancelExpenseEdit()">Cancelar edición</button>
      </div>
    </div>
    <div class="card">
      <h2>Gastos registrados</h2>
      <div class="field" style="max-width:280px; margin-bottom:14px;"><label>Filtrar por proyecto</label><select id="filterProjectGastos" onchange="renderExpensesTable()"></select></div>
      <div id="expenses-table"></div>
    </div>
  </section>

  <!-- INGRESOS -->
  <section class="panel" id="panel-ingresos">
    <div class="card">
      <h2>Registrar ingreso</h2>
      <div class="grid">
        <div class="field"><label>Proyecto</label><select id="i-proyecto" onchange="autofillClienteFromProject()"></select></div>
        <div class="field"><label>Cliente</label><input id="i-cliente" placeholder="Nombre del cliente"></div>
        <div class="field"><label>Monto</label><input id="i-monto" type="number" placeholder="0"></div>
        <div class="field"><label>Fecha</label><input id="i-fecha" type="date"></div>
      </div>
      <div class="field" style="margin-top:14px"><label>Notas</label><textarea id="i-notas" placeholder="Opcional"></textarea></div>
      <div class="actions">
        <button class="btn primary" onclick="saveIncomeForm()">Guardar ingreso</button>
        <button class="btn ghost" id="i-cancel-btn" style="display:none" onclick="cancelIncomeEdit()">Cancelar edición</button>
      </div>
    </div>
    <div class="card">
      <h2>Ingresos registrados</h2>
      <div class="field" style="max-width:280px; margin-bottom:14px;"><label>Filtrar por proyecto</label><select id="filterProjectIngresos" onchange="renderIncomeTable()"></select></div>
      <div id="income-table"></div>
    </div>
  </section>

  <!-- RESUMEN -->
  <section class="panel" id="panel-resumen">
    <div class="kpis" id="kpis"></div>
    <div class="card"><h2>Balance por proyecto</h2><div id="summary-table"></div></div>
    <div class="card">
      <h2>Cierre para el contador</h2>
      <div class="hint" style="margin-bottom:14px;">Genera un Excel con Resumen, Proyectos, Gastos e Ingresos, listo para enviar.</div>
      <div class="actions"><button class="btn primary" onclick="exportExcel()">Exportar a Excel</button></div>
    </div>
  </section>
</main>

<footer class="note">Datos compartidos entre el equipo. Guardado automático en el servidor.</footer>

<script>
let state = { projects: [], expenses: [], income: [] };
let editingProjectId = null, editingExpenseId = null, editingIncomeId = null;

function fmtMoney(n){ if(n===null||n===undefined||n===''||isNaN(n)) return '—'; return '$ ' + Math.round(Number(n)).toLocaleString(); }
function todayStr(){ return new Date().toISOString().slice(0,10); }
function esc(s){ return (s===null||s===undefined) ? '' : String(s).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c])); }

async function apiGet(url){
  const r = await fetch(url);
  if(r.status === 401){ window.location.href = 'login.php'; throw new Error('No autorizado'); }
  return r.json();
}
async function apiPost(url, body){
  const r = await fetch(url, { method:'POST', headers:{'Content-Type':'application/json'}, body: JSON.stringify(body) });
  if(r.status === 401){ window.location.href = 'login.php'; throw new Error('No autorizado'); }
  return r.json();
}
async function apiDelete(url){
  const r = await fetch(url, { method:'DELETE' });
  if(r.status === 401){ window.location.href = 'login.php'; throw new Error('No autorizado'); }
  return r.json();
}

function currentUser(){ const v = document.getElementById('userName').value.trim(); return v || 'Sin nombre'; }
document.getElementById('userName').addEventListener('change', ()=>{
  try{ localStorage.setItem('cf_username', document.getElementById('userName').value.trim()); }catch(e){}
});
try{ const saved = localStorage.getItem('cf_username'); if(saved) document.getElementById('userName').value = saved; }catch(e){}

document.querySelectorAll('.tab-btn').forEach(btn=>{
  btn.addEventListener('click', ()=>{
    document.querySelectorAll('.tab-btn').forEach(b=>b.classList.remove('active'));
    document.querySelectorAll('.panel').forEach(p=>p.classList.remove('active'));
    btn.classList.add('active');
    document.getElementById('panel-' + btn.dataset.tab).classList.add('active');
    if(btn.dataset.tab === 'resumen') renderSummary();
  });
});

async function loadAll(){
  const [projects, expenses, income] = await Promise.all([
    apiGet('api/projects.php'), apiGet('api/expenses.php'), apiGet('api/income.php')
  ]);
  state.projects = (projects||[]).map(p=>({ id:p.id, nombre:p.nombre, cliente:p.cliente, estado:p.estado, presupuesto:p.presupuesto, createdBy:p.created_by, createdAt:p.created_at }));
  state.expenses = (expenses||[]).map(e=>({ id:e.id, projectId:e.project_id, proveedor:e.proveedor, categoria:e.categoria, monto:e.monto, fecha:e.fecha, notas:e.notas, createdBy:e.created_by, createdAt:e.created_at }));
  state.income = (income||[]).map(i=>({ id:i.id, projectId:i.project_id, cliente:i.cliente, monto:i.monto, fecha:i.fecha, notas:i.notas, createdBy:i.created_by, createdAt:i.created_at }));
}

function projectTotals(projectId){
  const gastos = state.expenses.filter(e=>e.projectId===projectId).reduce((s,e)=>s+(Number(e.monto)||0),0);
  const ingresos = state.income.filter(i=>i.projectId===projectId).reduce((s,i)=>s+(Number(i.monto)||0),0);
  return { gastos, ingresos, balance: ingresos - gastos };
}

function renderProjectSelects(){
  const gSel = document.getElementById('g-proyecto');
  const iSel = document.getElementById('i-proyecto');
  const gFilter = document.getElementById('filterProjectGastos');
  const iFilter = document.getElementById('filterProjectIngresos');
  const options = state.projects.map(p => `<option value="${p.id}">${esc(p.nombre)}</option>`).join('');

  { const cur = gSel.value; gSel.innerHTML = '<option value="">— Gastos generales —</option>' + options; gSel.value = cur || ''; }
  { const cur = iSel.value; iSel.innerHTML = options || '<option value="">Crea un proyecto primero</option>'; if(cur) iSel.value = cur; }
  { const cur = gFilter.value; gFilter.innerHTML = '<option value="all">Todos</option><option value="general">Gastos generales</option>' + options; gFilter.value = cur || 'all'; }
  { const cur = iFilter.value; iFilter.innerHTML = '<option value="all">Todos los proyectos</option>' + options; iFilter.value = cur || 'all'; }
}

function renderProjectsTable(){
  const el = document.getElementById('projects-table');
  if(state.projects.length === 0){ el.innerHTML = `<div class="empty"><strong>Aún no hay proyectos</strong>Crea el primero arriba.</div>`; return; }
  let rows = state.projects.map(p=>{
    const t = projectTotals(p.id);
    return `<tr>
      <td>${esc(p.nombre)}</td><td>${esc(p.cliente)}</td>
      <td><span class="tag ${p.estado.toLowerCase()}">${esc(p.estado)}</span></td>
      <td class="num">${fmtMoney(p.presupuesto)}</td>
      <td class="num" style="color:var(--danger)">${fmtMoney(t.gastos)}</td>
      <td class="num" style="color:var(--success)">${fmtMoney(t.ingresos)}</td>
      <td class="num" style="font-weight:700">${fmtMoney(t.balance)}</td>
      <td class="actions-cell">
        <button class="btn ghost small" onclick="editProject('${p.id}')">Editar</button>
        <button class="btn danger-outline small" onclick="deleteProject('${p.id}')">Eliminar</button>
      </td></tr>`;
  }).join('');
  el.innerHTML = `<table><thead><tr><th>Proyecto</th><th>Cliente</th><th>Estado</th><th>Presupuesto</th><th>Gastos</th><th>Ingresos</th><th>Balance</th><th></th></tr></thead><tbody>${rows}</tbody></table>`;
}

async function saveProjectForm(){
  const nombre = document.getElementById('p-nombre').value.trim();
  if(!nombre){ alert('Ponle un nombre al proyecto.'); return; }
  const body = {
    id: editingProjectId || undefined, nombre,
    cliente: document.getElementById('p-cliente').value.trim(),
    estado: document.getElementById('p-estado').value,
    presupuesto: document.getElementById('p-presupuesto').value || null,
    createdBy: currentUser(), createdAt: todayStr(),
  };
  await apiPost('api/projects.php', body);
  editingProjectId = null;
  ['p-nombre','p-cliente','p-presupuesto'].forEach(id=>document.getElementById(id).value='');
  document.getElementById('p-estado').value='Activo';
  document.getElementById('proj-form-title').textContent = 'Nuevo proyecto';
  document.getElementById('p-cancel-btn').style.display='none';
  await loadAll(); renderProjectSelects(); renderProjectsTable();
}
function editProject(id){
  const p = state.projects.find(x=>x.id===id); if(!p) return;
  editingProjectId = id;
  document.getElementById('p-nombre').value = p.nombre;
  document.getElementById('p-cliente').value = p.cliente;
  document.getElementById('p-estado').value = p.estado;
  document.getElementById('p-presupuesto').value = p.presupuesto || '';
  document.getElementById('proj-form-title').textContent = 'Editar proyecto';
  document.getElementById('p-cancel-btn').style.display='inline-block';
  document.querySelector('[data-tab="proyectos"]').click();
  window.scrollTo({top:0, behavior:'smooth'});
}
function cancelProjectEdit(){
  editingProjectId = null;
  ['p-nombre','p-cliente','p-presupuesto'].forEach(id=>document.getElementById(id).value='');
  document.getElementById('p-estado').value='Activo';
  document.getElementById('proj-form-title').textContent = 'Nuevo proyecto';
  document.getElementById('p-cancel-btn').style.display='none';
}
async function deleteProject(id){
  const hasData = state.expenses.some(e=>e.projectId===id) || state.income.some(i=>i.projectId===id);
  const msg = hasData ? 'Este proyecto tiene gastos o ingresos asociados. Si lo eliminas, quedarán sin proyecto asignado. ¿Continuar?' : '¿Eliminar este proyecto?';
  if(!confirm(msg)) return;
  await apiDelete('api/projects.php?id=' + encodeURIComponent(id));
  await loadAll(); renderProjectSelects(); renderProjectsTable(); renderExpensesTable(); renderIncomeTable();
}

function renderExpensesTable(){
  const el = document.getElementById('expenses-table');
  const filter = document.getElementById('filterProjectGastos').value || 'all';
  let list = state.expenses.slice().sort((a,b)=> (b.fecha||'').localeCompare(a.fecha||''));
  if(filter === 'general') list = list.filter(e=>!e.projectId);
  else if(filter !== 'all') list = list.filter(e=>e.projectId===filter);
  if(list.length === 0){ el.innerHTML = `<div class="empty"><strong>No hay gastos registrados</strong>Registra el primero arriba.</div>`; return; }
  const projName = pid => { if(!pid) return 'Gastos generales'; const p = state.projects.find(x=>x.id===pid); return p ? p.nombre : '(sin proyecto)'; };
  let total = 0;
  let rows = list.map(e=>{
    total += Number(e.monto)||0;
    return `<tr>
      <td>${esc(projName(e.projectId))}</td><td>${esc(e.proveedor)}</td><td>${esc(e.categoria)||'—'}</td>
      <td>${esc(e.fecha)||'—'}</td><td class="num" style="font-weight:700">${fmtMoney(e.monto)}</td>
      <td class="actions-cell">
        <button class="btn ghost small" onclick="editExpense('${e.id}')">Editar</button>
        <button class="btn danger-outline small" onclick="deleteExpense('${e.id}')">Eliminar</button>
      </td></tr>`;
  }).join('');
  el.innerHTML = `<table><thead><tr><th>Proyecto</th><th>Proveedor</th><th>Categoría</th><th>Fecha</th><th>Monto</th><th></th></tr></thead><tbody>${rows}
  <tr class="totals-row"><td colspan="4">Total</td><td class="num">${fmtMoney(total)}</td><td></td></tr></tbody></table>`;
}
function clearExpenseForm(){
  ['g-proveedor','g-categoria','g-monto','g-fecha','g-notas'].forEach(id=>document.getElementById(id).value='');
}
async function saveExpenseForm(){
  const projectId = document.getElementById('g-proyecto').value || null;
  const proveedor = document.getElementById('g-proveedor').value.trim();
  if(!proveedor){ alert('Ingresa el nombre del proveedor.'); return; }
  const body = {
    id: editingExpenseId || undefined, projectId, proveedor,
    categoria: document.getElementById('g-categoria').value.trim(),
    monto: Number(document.getElementById('g-monto').value) || 0,
    fecha: document.getElementById('g-fecha').value || todayStr(),
    notas: document.getElementById('g-notas').value.trim(),
    createdBy: currentUser(), createdAt: todayStr(),
  };
  await apiPost('api/expenses.php', body);
  editingExpenseId = null; document.getElementById('g-cancel-btn').style.display='none';
  clearExpenseForm(); await loadAll(); renderExpensesTable(); renderProjectsTable();
}
function editExpense(id){
  const e = state.expenses.find(x=>x.id===id); if(!e) return;
  editingExpenseId = id;
  document.getElementById('g-proyecto').value = e.projectId || '';
  document.getElementById('g-proveedor').value = e.proveedor;
  document.getElementById('g-categoria').value = e.categoria || '';
  document.getElementById('g-monto').value = e.monto || '';
  document.getElementById('g-fecha').value = e.fecha || '';
  document.getElementById('g-notas').value = e.notas || '';
  document.getElementById('g-cancel-btn').style.display='inline-block';
  document.querySelector('[data-tab="gastos"]').click();
  window.scrollTo({top:0, behavior:'smooth'});
}
function cancelExpenseEdit(){ editingExpenseId = null; clearExpenseForm(); document.getElementById('g-cancel-btn').style.display='none'; }
async function deleteExpense(id){
  if(!confirm('¿Eliminar este gasto?')) return;
  await apiDelete('api/expenses.php?id=' + encodeURIComponent(id));
  await loadAll(); renderExpensesTable(); renderProjectsTable();
}

function autofillClienteFromProject(){
  const projectId = document.getElementById('i-proyecto').value;
  const p = state.projects.find(x=>x.id===projectId);
  if(p && p.cliente) document.getElementById('i-cliente').value = p.cliente;
}

function renderIncomeTable(){
  const el = document.getElementById('income-table');
  const filter = document.getElementById('filterProjectIngresos').value || 'all';
  let list = state.income.slice().sort((a,b)=> (b.fecha||'').localeCompare(a.fecha||''));
  if(filter !== 'all') list = list.filter(i=>i.projectId===filter);
  if(list.length === 0){ el.innerHTML = `<div class="empty"><strong>No hay ingresos registrados</strong>Registra el primero arriba.</div>`; return; }
  const projName = pid => { const p = state.projects.find(x=>x.id===pid); return p ? p.nombre : '(sin proyecto)'; };
  let total = 0;
  let rows = list.map(i=>{
    total += Number(i.monto)||0;
    return `<tr><td>${esc(projName(i.projectId))}</td><td>${esc(i.cliente)}</td><td>${esc(i.fecha)||'—'}</td>
      <td class="num" style="font-weight:700">${fmtMoney(i.monto)}</td>
      <td class="actions-cell">
        <button class="btn ghost small" onclick="editIncome('${i.id}')">Editar</button>
        <button class="btn danger-outline small" onclick="deleteIncome('${i.id}')">Eliminar</button>
      </td></tr>`;
  }).join('');
  el.innerHTML = `<table><thead><tr><th>Proyecto</th><th>Cliente</th><th>Fecha</th><th>Monto</th><th></th></tr></thead><tbody>${rows}
  <tr class="totals-row"><td colspan="3">Total</td><td class="num">${fmtMoney(total)}</td><td></td></tr></tbody></table>`;
}
function clearIncomeForm(){ ['i-cliente','i-monto','i-fecha','i-notas'].forEach(id=>document.getElementById(id).value=''); }
async function saveIncomeForm(){
  const projectId = document.getElementById('i-proyecto').value;
  if(!projectId){ alert('Selecciona o crea primero un proyecto.'); return; }
  const cliente = document.getElementById('i-cliente').value.trim();
  if(!cliente){ alert('Ingresa el nombre del cliente.'); return; }
  const monto = Number(document.getElementById('i-monto').value) || 0;
  if(monto <= 0){ alert('Ingresa un monto mayor a cero.'); return; }
  const body = {
    id: editingIncomeId || undefined, projectId, cliente, monto,
    fecha: document.getElementById('i-fecha').value || todayStr(),
    notas: document.getElementById('i-notas').value.trim(),
    createdBy: currentUser(), createdAt: todayStr(),
  };
  await apiPost('api/income.php', body);
  editingIncomeId = null; document.getElementById('i-cancel-btn').style.display='none';
  clearIncomeForm(); await loadAll(); renderIncomeTable(); renderProjectsTable();
}
function editIncome(id){
  const i = state.income.find(x=>x.id===id); if(!i) return;
  editingIncomeId = id;
  document.getElementById('i-proyecto').value = i.projectId;
  document.getElementById('i-cliente').value = i.cliente;
  document.getElementById('i-monto').value = i.monto;
  document.getElementById('i-fecha').value = i.fecha || '';
  document.getElementById('i-notas').value = i.notas || '';
  document.getElementById('i-cancel-btn').style.display='inline-block';
  document.querySelector('[data-tab="ingresos"]').click();
  window.scrollTo({top:0, behavior:'smooth'});
}
function cancelIncomeEdit(){ editingIncomeId = null; clearIncomeForm(); document.getElementById('i-cancel-btn').style.display='none'; }
async function deleteIncome(id){
  if(!confirm('¿Eliminar este ingreso?')) return;
  await apiDelete('api/income.php?id=' + encodeURIComponent(id));
  await loadAll(); renderIncomeTable(); renderProjectsTable();
}

function renderSummary(){
  const totalGastos = state.expenses.reduce((s,e)=>s+(Number(e.monto)||0),0);
  const totalIngresos = state.income.reduce((s,i)=>s+(Number(i.monto)||0),0);
  const balance = totalIngresos - totalGastos;
  document.getElementById('kpis').innerHTML = `
    <div class="kpi ingreso"><div class="label">Total ingresos</div><div class="value">${fmtMoney(totalIngresos)}</div></div>
    <div class="kpi gasto"><div class="label">Total gastos</div><div class="value">${fmtMoney(totalGastos)}</div></div>
    <div class="kpi"><div class="label">Balance</div><div class="value">${fmtMoney(balance)}</div></div>`;
  const el = document.getElementById('summary-table');
  if(state.projects.length === 0){ el.innerHTML = `<div class="empty"><strong>Sin proyectos aún</strong>El balance aparecerá aquí cuando crees proyectos y registres movimientos.</div>`; return; }
  let rows = state.projects.map(p=>{
    const t = projectTotals(p.id);
    return `<tr><td>${esc(p.nombre)}</td><td>${esc(p.cliente)}</td>
      <td><span class="tag ${p.estado.toLowerCase()}">${esc(p.estado)}</span></td>
      <td class="num" style="color:var(--success)">${fmtMoney(t.ingresos)}</td>
      <td class="num" style="color:var(--danger)">${fmtMoney(t.gastos)}</td>
      <td class="num" style="font-weight:700">${fmtMoney(t.balance)}</td></tr>`;
  }).join('');
  el.innerHTML = `<table><thead><tr><th>Proyecto</th><th>Cliente</th><th>Estado</th><th>Ingresos</th><th>Gastos</th><th>Balance</th></tr></thead><tbody>${rows}</tbody></table>`;
}

function exportExcel(){
  const wb = XLSX.utils.book_new();
  const totalGastos = state.expenses.reduce((s,e)=>s+(Number(e.monto)||0),0);
  const totalIngresos = state.income.reduce((s,i)=>s+(Number(i.monto)||0),0);
  const resumenAoa = [
    ['Resumen de cuentas'], ['Generado', new Date().toLocaleDateString()], [],
    ['Total ingresos', totalIngresos], ['Total gastos', totalGastos], ['Balance', totalIngresos - totalGastos], [],
    ['Proyecto','Cliente','Estado','Ingresos','Gastos','Balance']
  ];
  state.projects.forEach(p=>{ const t = projectTotals(p.id); resumenAoa.push([p.nombre, p.cliente, p.estado, t.ingresos, t.gastos, t.balance]); });
  XLSX.utils.book_append_sheet(wb, XLSX.utils.aoa_to_sheet(resumenAoa), 'Resumen');

  const projAoa = [['Nombre','Cliente','Estado','Presupuesto','Creado por','Fecha creación']];
  state.projects.forEach(p=> projAoa.push([p.nombre, p.cliente, p.estado, p.presupuesto || '', p.createdBy || '', p.createdAt || '']));
  XLSX.utils.book_append_sheet(wb, XLSX.utils.aoa_to_sheet(projAoa), 'Proyectos');

  const projName = pid => { if(!pid) return 'Gastos generales'; const p = state.projects.find(x=>x.id===pid); return p ? p.nombre : '(sin proyecto)'; };
  const gastosAoa = [['Proyecto','Proveedor','Categoría','Fecha','Monto','Registrado por','Notas']];
  state.expenses.forEach(e=> gastosAoa.push([projName(e.projectId), e.proveedor, e.categoria||'', e.fecha||'', e.monto||0, e.createdBy||'', e.notas||'']));
  XLSX.utils.book_append_sheet(wb, XLSX.utils.aoa_to_sheet(gastosAoa), 'Gastos');

  const ingresosAoa = [['Proyecto','Cliente','Fecha','Monto','Registrado por','Notas']];
  state.income.forEach(i=> ingresosAoa.push([projName(i.projectId), i.cliente, i.fecha||'', i.monto||0, i.createdBy||'', i.notas||'']));
  XLSX.utils.book_append_sheet(wb, XLSX.utils.aoa_to_sheet(ingresosAoa), 'Ingresos');

  XLSX.writeFile(wb, `Control_Financiero_${todayStr()}.xlsx`);
}

(async function init(){
  await loadAll();
  renderProjectSelects(); renderProjectsTable(); renderExpensesTable(); renderIncomeTable(); renderSummary();
})();
</script>
</body>
</html>

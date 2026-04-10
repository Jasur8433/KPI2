const menuItems = [
  { id: 'dashboard', label: 'Dashboard', icon: '🏠' },
  { id: 'bolimlar', label: "Bo'limlar", icon: '🏢' },
  { id: 'xodimlar', label: 'Xodimlar', icon: '👥' },
  { id: 'topshiriqlar', label: 'Topshiriqlar', icon: '📝' },
  { id: 'kpi', label: 'KPI', icon: '📊' },
  { id: 'davomat', label: 'Davomat', icon: '📅' },
  { id: 'rahbariyat', label: 'Rahbariyat', icon: '🧑‍💼' },
  { id: 'xabarlar', label: 'Xabarlar', icon: '💬' }
];

let state = null;

fetch('/api/data')
  .then((r) => r.json())
  .then((data) => {
    state = data;
    renderMenu();
    renderAll();
  });

function renderMenu() {
  const menu = document.getElementById('menu');
  menu.innerHTML = menuItems
    .map(
      (m) => `<button class="menu-btn ${m.id === 'dashboard' ? 'active' : ''}" data-id="${m.id}"><span class="icon">${m.icon}</span><span>${m.label}</span></button>`
    )
    .join('');

  menu.addEventListener('click', (e) => {
    const btn = e.target.closest('.menu-btn');
    if (!btn) return;
    const id = btn.dataset.id;
    document.querySelectorAll('.menu-btn').forEach((b) => b.classList.toggle('active', b === btn));
    document.querySelectorAll('.page-section').forEach((s) => s.classList.remove('active'));
    document.getElementById(id).classList.add('active');
    document.getElementById('pageTitle').textContent = menuItems.find((x) => x.id === id).label;
  });
}

function renderAll() {
  renderDashboard();
  renderDepartments();
  renderEmployees();
  renderTasks();
  renderKpi();
  renderAttendance();
  renderLeaders();
  renderChat();
}

function renderDashboard() {
  const el = document.getElementById('dashboard');
  const total = state.tasks.length;
  const done = state.tasks.filter((t) => t.status === 'done').length;
  const overdue = state.tasks.filter((t) => t.status === 'overdue').length;
  const l1 = state.tasks.filter((t) => t.kpiPoints >= 10).length;
  const l2 = state.tasks.filter((t) => t.kpiPoints >= 7 && t.kpiPoints < 10).length;
  const l3 = state.tasks.filter((t) => t.kpiPoints < 7).length;

  el.innerHTML = `
    <div class="cards">
      <div class="card stat total"><div>Всего задач</div><div class="value">${total}</div></div>
      <div class="card stat l1"><div>1-уровень KPI</div><div class="value">${l1}</div></div>
      <div class="card stat l2"><div>2-уровень KPI</div><div class="value">${l2}</div></div>
      <div class="card stat l3"><div>3-уровень KPI</div><div class="value">${l3}</div></div>
    </div>
    <div class="kpi-strip">
      <div class="kpi-pill green">Выполненные: ${done}</div>
      <div class="kpi-pill blue">В работе: ${state.tasks.filter((t) => t.status === 'in_progress').length}</div>
      <div class="kpi-pill yellow">Новые: ${state.tasks.filter((t) => t.status === 'new').length}</div>
      <div class="kpi-pill red">Просроченные: ${overdue}</div>
    </div>
    <div class="chart"><canvas id="chart" width="1200" height="260"></canvas></div>
  `;

  drawChart();
}

function drawChart() {
  const canvas = document.getElementById('chart');
  const ctx = canvas.getContext('2d');
  const points = [
    state.tasks.filter((t) => t.status === 'new').length,
    state.tasks.filter((t) => t.status === 'in_progress').length,
    state.tasks.filter((t) => t.status === 'done').length,
    state.tasks.filter((t) => t.status === 'overdue').length
  ];
  const labels = ['Новые', 'В работе', 'Выполнено', 'Просрочено'];
  const colors = ['#64748b', '#2563eb', '#16a34a', '#dc2626'];

  ctx.clearRect(0, 0, canvas.width, canvas.height);
  const barW = 160;
  points.forEach((v, i) => {
    const h = v * 30;
    const x = 120 + i * 250;
    const y = 220 - h;
    ctx.fillStyle = colors[i];
    ctx.fillRect(x, y, barW, h);
    ctx.fillStyle = '#111827';
    ctx.fillText(labels[i], x + 45, 240);
    ctx.fillText(v, x + 75, y - 8);
  });
}

function table(headers, rows) {
  return `<div class="table-wrap"><table><thead><tr>${headers.map((h) => `<th>${h}</th>`).join('')}</tr></thead><tbody>${rows.join('')}</tbody></table></div>`;
}

function renderDepartments() {
  const rows = state.departments.map((d) => `<tr><td>${d.name}</td><td class="actions"><button class="btn edit">✏️</button><button class="btn delete">🗑️</button></td></tr>`);
  document.getElementById('bolimlar').innerHTML = table(['Название отдела', 'Действия'], rows);
}

function kpiColor(v) {
  if (v >= 90) return 'green';
  if (v >= 75) return 'blue';
  if (v >= 60) return 'yellow';
  return 'red';
}

function renderEmployees() {
  const rows = state.employees.map((e) => `<tr><td>${e.name}</td><td>${e.department}</td><td>${e.position}</td><td><span class="badge ${e.status === 'overdue' ? 'overdue' : 'in_progress'}">${e.kpi}</span> <span style="color:${kpiColorText(e.kpi)}">●</span></td><td>${e.status}</td></tr>`);
  document.getElementById('xodimlar').innerHTML = table(['Имя', 'Отдел', 'Должность', 'KPI', 'Статус'], rows);
}

function kpiColorText(v) {
  const map = { green: '#16a34a', blue: '#2563eb', yellow: '#ca8a04', red: '#dc2626' };
  return map[kpiColor(v)];
}

function renderTasks() {
  const rows = state.tasks.map((t) => {
    const emp = state.employees.find((e) => e.id === t.employeeId)?.name || '-';
    return `<tr><td>${t.title}</td><td>${emp}</td><td>${t.deadline}</td><td>${t.priority}</td><td>${t.kpiPoints}</td><td><span class="badge ${t.status}">${t.status}</span></td></tr>`;
  });
  document.getElementById('topshiriqlar').innerHTML = table(['Задача', 'Сотрудник', 'Срок', 'Приоритет', 'Баллы KPI', 'Статус'], rows);
}

function renderKpi() {
  const rows = state.kpis.map((k) => `<tr><td>${k.title}</td><td>${k.points}</td><td>${k.type}</td><td>${k.period}</td><td>${k.position}</td></tr>`);
  document.getElementById('kpi').innerHTML = `
    ${table(['Название', 'Баллы', 'Тип', 'Период', 'Должность'], rows)}
    <div class="cards" style="margin-top:10px;">
      <div class="card">90–100 — отлично</div>
      <div class="card">75–89 — хорошо</div>
      <div class="card">60–74 — средне</div>
      <div class="card">&lt;60 — плохо</div>
    </div>
  `;
}

function renderAttendance() {
  const present = state.employees.filter((e) => e.attendance === 'present').length;
  const absent = state.employees.filter((e) => e.attendance === 'absent').length;
  const vacation = state.employees.filter((e) => e.attendance === 'vacation').length;
  const rows = state.employees.map((e) => `<tr><td>${e.name}</td><td>${e.attendance}</td></tr>`);
  document.getElementById('davomat').innerHTML = `
    <div class="cards">
      <div class="card">Пришел: <strong>${present}</strong></div>
      <div class="card">Не пришел: <strong>${absent}</strong></div>
      <div class="card">В отпуске: <strong>${vacation}</strong></div>
      <div class="card">Всего: <strong>${state.employees.length}</strong></div>
    </div>
    ${table(['Сотрудник', 'Статус'], rows)}
  `;
}

function renderLeaders() {
  const rows = state.leaders.map((l) => `<tr><td>${l.name}</td><td>${l.position}</td><td>${l.phone}</td><td class="actions"><button class="btn edit">✏️</button><button class="btn delete">🗑️</button></td></tr>`);
  document.getElementById('rahbariyat').innerHTML = table(['ФИО', 'Должность', 'Телефон', 'Действия'], rows);
}

function renderChat() {
  const names = state.employees.map((e) => `<div class="list-item">${e.name}</div>`).join('');
  const msgs = state.messages.map((m, i) => `<div class="msg ${i % 2 ? 'me' : 'system'}"><strong>${m.from}:</strong> ${m.text}</div>`).join('');
  document.getElementById('xabarlar').innerHTML = `
    <div class="chat">
      <div class="list">${names}</div>
      <div class="messages">
        ${msgs}
        <div class="msg me"><strong>Задача:</strong> Назначить сотруднику KPI-задачу и отправить уведомление.</div>
      </div>
    </div>
  `;
}

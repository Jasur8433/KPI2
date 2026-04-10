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

const state = {
  departments: [
    { id: 1, name: "Dasturiy vositalarni ishlab chiqish va Axborot xavfsizligi" },
    { id: 2, name: "Raqamli ta'lim texnologiyalarini joriy etish" },
    { id: 3, name: "Texnik qo'llab-quvvatlash va tarmoqlar" }
  ],
  employees: [
    { id: 1, name: 'Sherzod Imomov', department: "Raqamli ta'lim texnologiyalarini joriy etish", position: 'Методист', kpi: 92, status: 'active', attendance: 'present' },
    { id: 2, name: 'Lochin Tovmurodov', department: 'Dasturiy vositalarni ishlab chiqish va Axborot xavfsizligi', position: 'Веб-дизайнер', kpi: 84, status: 'active', attendance: 'vacation' },
    { id: 3, name: 'Yoldosh Otamurodov', department: "Texnik qo'llab-quvvatlash va tarmoqlar", position: 'Системный администратор', kpi: 76, status: 'active', attendance: 'present' },
    { id: 4, name: 'Akbar Ismoilov', department: "Raqamli ta'lim texnologiyalarini joriy etish", position: 'Контент-менеджер', kpi: 67, status: 'busy', attendance: 'absent' },
    { id: 5, name: 'Jamshid Ergashev', department: 'Dasturiy vositalarni ishlab chiqish va Axborot xavfsizligi', position: 'Инженер-программист', kpi: 58, status: 'overdue', attendance: 'present' }
  ],
  kpis: [
    { id: 1, title: 'Uptime платформ', points: 20, type: 'Технический', period: 'Ежемесячно', position: 'Системный администратор' },
    { id: 2, title: 'Скорость закрытия задач', points: 15, type: 'Операционный', period: 'Еженедельно', position: 'Инженер-программист' },
    { id: 3, title: 'Тренинги для преподавателей', points: 10, type: 'Образовательный', period: 'Ежеквартально', position: 'Методист' },
    { id: 4, title: 'Отсутствие ИБ-инцидентов', points: 25, type: 'Безопасность', period: 'Ежемесячно', position: 'ИБ специалист' },
    { id: 5, title: 'Удовлетворенность пользователей', points: 15, type: 'Сервис', period: 'Ежеквартально', position: 'Контент-менеджер' }
  ],
  tasks: [
    { id: 1, title: 'Обновить LMS модуль', employeeId: 5, deadline: '2026-04-12', priority: 'high', kpiPoints: 10, status: 'in_progress' },
    { id: 2, title: 'Провести тренинг для преподавателей', employeeId: 1, deadline: '2026-04-16', priority: 'medium', kpiPoints: 12, status: 'new' },
    { id: 3, title: 'Аудит резервного копирования', employeeId: 3, deadline: '2026-04-09', priority: 'high', kpiPoints: 8, status: 'overdue' },
    { id: 4, title: 'Исправить баг в журнале посещаемости', employeeId: 5, deadline: '2026-04-08', priority: 'high', kpiPoints: 7, status: 'done' },
    { id: 5, title: 'Собрать отчёт KPI за квартал', employeeId: 2, deadline: '2026-04-20', priority: 'medium', kpiPoints: 9, status: 'in_progress' },
    { id: 6, title: 'Добавить пуш-уведомления', employeeId: 4, deadline: '2026-04-22', priority: 'medium', kpiPoints: 11, status: 'new' },
    { id: 7, title: 'Оптимизировать сеть учебных аудиторий', employeeId: 3, deadline: '2026-04-14', priority: 'high', kpiPoints: 10, status: 'in_progress' },
    { id: 8, title: 'Обновить шаблоны курсов', employeeId: 1, deadline: '2026-04-05', priority: 'low', kpiPoints: 6, status: 'done' },
    { id: 9, title: 'Проверка политик ИБ', employeeId: 5, deadline: '2026-04-11', priority: 'high', kpiPoints: 9, status: 'new' },
    { id: 10, title: 'Подготовить страницу FAQ', employeeId: 4, deadline: '2026-04-07', priority: 'low', kpiPoints: 5, status: 'overdue' }
  ],
  leaders: [
    { id: 1, name: 'Subxon Burxonovich Abbasov', position: 'Первый проректор', phone: '+998 90 123 45 67' },
    { id: 2, name: 'Akmal Rustamovich Axatov', position: 'Проректор по международке', phone: '+998 91 234 56 78' },
    { id: 3, name: 'Ismoil Uktamovich Istamov', position: 'Руководитель центра ЦОТ', phone: '+998 93 345 67 89' }
  ],
  messages: [
    { from: 'Lochin Tovmurodov', text: 'Назначьте новую задачу на сегодня.' },
    { from: 'Sherzod Imomov', text: 'Тренинг завершён, отчёт отправлен.' },
    { from: 'Akbar Ismoilov', text: 'Нужны уточнения по KPI-баллам.' }
  ]
};

renderMenu();
renderAll();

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

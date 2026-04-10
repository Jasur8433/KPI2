<?php

declare(strict_types=1);
session_start();
require_once __DIR__ . '/db.php';

$pdo = db();

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: index.php');
    exit;
}

if (!isset($_SESSION['auth'])) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'login') {
        if (($_POST['username'] ?? '') === 'admin' && ($_POST['password'] ?? '') === 'admin') {
            $_SESSION['auth'] = true;
            header('Location: index.php');
            exit;
        }
        $loginError = 'Неверный логин или пароль';
    }
    ?>
    <!doctype html>
    <html lang="ru"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Login KPI</title><link rel="stylesheet" href="styles.css"></head>
    <body class="login-body">
      <form class="login-card" method="post">
        <h2>KPI Login</h2>
        <p>admin / admin</p>
        <?php if (!empty($loginError)): ?><div class="error"><?= htmlspecialchars($loginError) ?></div><?php endif; ?>
        <input type="hidden" name="action" value="login">
        <input name="username" placeholder="Login" required>
        <input type="password" name="password" placeholder="Password" required>
        <button>Войти</button>
      </form>
    </body></html>
    <?php
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    switch ($action) {
        case 'add_department':
            $pdo->prepare('INSERT INTO departments(name) VALUES (?)')->execute([trim($_POST['name'] ?? '')]);
            break;
        case 'delete_department':
            $pdo->prepare('DELETE FROM departments WHERE id=?')->execute([(int)$_POST['id']]);
            break;
        case 'add_leader':
            $pdo->prepare('INSERT INTO leaders(name, position, phone) VALUES (?,?,?)')->execute([$_POST['name'], $_POST['position'], $_POST['phone']]);
            break;
        case 'delete_leader':
            $pdo->prepare('DELETE FROM leaders WHERE id=?')->execute([(int)$_POST['id']]);
            break;
        case 'add_user':
            $pdo->prepare('INSERT INTO users(name, role, department_id, position, phone) VALUES (?,?,?,?,?)')->execute([$_POST['name'], 'employee', (int)$_POST['department_id'], $_POST['position'], $_POST['phone']]);
            break;
        case 'add_task':
            $pdo->prepare('INSERT INTO tasks(title, description, user_id, deadline, status, priority, kpi_points, created_at) VALUES (?,?,?,?,?,?,?,?)')
                ->execute([$_POST['title'], $_POST['description'], (int)$_POST['user_id'], $_POST['deadline'], $_POST['status'], $_POST['priority'], (float)$_POST['kpi_points'], date('Y-m-d H:i:s')]);
            break;
        case 'add_message':
            $pdo->prepare('INSERT INTO messages(task_id, user_id, message, created_at) VALUES (?,?,?,?)')->execute([(int)$_POST['task_id'], (int)$_POST['user_id'], $_POST['message'], date('Y-m-d H:i:s')]);
            break;
        case 'mark_attendance':
            $pdo->prepare('INSERT INTO attendance(user_id, date, status) VALUES (?,?,?)')->execute([(int)$_POST['user_id'], date('Y-m-d'), $_POST['status']]);
            break;
    }
    header('Location: index.php?page=' . urlencode($_GET['page'] ?? 'dashboard'));
    exit;
}

$page = $_GET['page'] ?? 'dashboard';
$dateFilter = $_GET['date'] ?? date('Y-m-d');

$departments = $pdo->query('SELECT * FROM departments ORDER BY id DESC')->fetchAll();
$leaders = $pdo->query('SELECT * FROM leaders ORDER BY id DESC')->fetchAll();
$users = $pdo->query('SELECT u.*, d.name department_name FROM users u LEFT JOIN departments d ON d.id=u.department_id ORDER BY u.id DESC')->fetchAll();
$tasks = $pdo->query('SELECT t.*, u.name user_name FROM tasks t LEFT JOIN users u ON u.id=t.user_id ORDER BY t.id DESC')->fetchAll();
$metrics = $pdo->query('SELECT * FROM kpi_metrics ORDER BY id DESC')->fetchAll();
$attendance = $pdo->query("SELECT a.*, u.name user_name FROM attendance a JOIN users u ON u.id=a.user_id WHERE a.date='" . $dateFilter . "' ORDER BY a.id DESC")->fetchAll();
$messages = $pdo->query('SELECT m.*, u.name user_name FROM messages m JOIN users u ON u.id=m.user_id ORDER BY m.id DESC')->fetchAll();

$taskCount = count($tasks);
$doneCount = count(array_filter($tasks, fn($t) => $t['status'] === 'done'));
$overdueCount = count(array_filter($tasks, fn($t) => $t['status'] === 'overdue'));
$l1 = count(array_filter($tasks, fn($t) => (float)$t['kpi_points'] >= 10));
$l2 = count(array_filter($tasks, fn($t) => (float)$t['kpi_points'] >= 7 && (float)$t['kpi_points'] < 10));
$l3 = count(array_filter($tasks, fn($t) => (float)$t['kpi_points'] < 7));

$employeeKpi = $pdo->query("SELECT u.id, u.name, IFNULL(SUM(r.score),0) total_score
FROM users u LEFT JOIN kpi_results r ON r.user_id=u.id GROUP BY u.id ORDER BY total_score DESC")->fetchAll();

function kpiLabel(float $score): string {
    if ($score >= 90) return 'Отлично';
    if ($score >= 75) return 'Хорошо';
    if ($score >= 60) return 'Удовлетворительно';
    return 'Плохо';
}

?>
<!doctype html>
<html lang="ru">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>KPI Nukus</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="app">
  <aside class="sidebar">
    <div class="logo">K</div><div class="brand">KPI</div>
    <a href="?page=dashboard" class="item <?= $page==='dashboard'?'active':'' ?>">🏠<span>Dashboard</span></a>
    <a href="?page=tasks" class="item <?= $page==='tasks'?'active':'' ?>">📝<span>Topshiriqlar</span></a>
    <a href="?page=employees" class="item <?= $page==='employees'?'active':'' ?>">👥<span>Xodimlar</span></a>
    <a href="?page=attendance" class="item <?= $page==='attendance'?'active':'' ?>">📅<span>Davomat</span></a>
    <a href="?page=leaders" class="item <?= $page==='leaders'?'active':'' ?>">🧑‍💼<span>Rahbariyat</span></a>
    <a href="?page=departments" class="item <?= $page==='departments'?'active':'' ?>">🏢<span>Bo'limlar</span></a>
    <a href="?page=kpi" class="item <?= $page==='kpi'?'active':'' ?>">📊<span>KPI</span></a>
    <a href="?page=reports" class="item <?= $page==='reports'?'active':'' ?>">📈<span>Hisobot</span></a>
    <a href="?page=messages" class="item <?= $page==='messages'?'active':'' ?>">💬<span>Xabarlar</span></a>
    <a href="?logout=1" class="item">🚪<span>Logout</span></a>
  </aside>

  <main class="main">
    <header class="topbar"><h1><?= htmlspecialchars(ucfirst($page)) ?></h1><div class="online">🟢 Onlayn</div></header>

    <?php if ($page === 'dashboard'): ?>
      <div class="cards">
        <div class="card orange"><small>Jami topshiriqlar</small><h3><?= $taskCount ?></h3></div>
        <div class="card pink"><small>1-daraja KPI</small><h3><?= $l1 ?></h3></div>
        <div class="card sand"><small>2-daraja KPI</small><h3><?= $l2 ?></h3></div>
        <div class="card blue"><small>3-daraja KPI</small><h3><?= $l3 ?></h3></div>
      </div>
      <div class="cards mt">
        <div class="block green">Bajarilgan: <?= $doneCount ?></div>
        <div class="block blue">Jarayonda: <?= $taskCount - $doneCount - $overdueCount ?></div>
        <div class="block yellow">Yangi: <?= count(array_filter($tasks, fn($t) => $t['status']==='new')) ?></div>
        <div class="block red">Kechikkan: <?= $overdueCount ?></div>
      </div>
      <div class="panel">
        <h3>Topshiriqlar statistikasi</h3>
        <div class="bars">
          <div style="height: <?= max(20,$doneCount*18) ?>px" class="bar green"></div>
          <div style="height: <?= max(20,($taskCount-$doneCount-$overdueCount)*18) ?>px" class="bar blue"></div>
          <div style="height: <?= max(20,count(array_filter($tasks, fn($t) => $t['status']==='new'))*18) ?>px" class="bar yellow"></div>
          <div style="height: <?= max(20,$overdueCount*18) ?>px" class="bar red"></div>
        </div>
      </div>

    <?php elseif ($page === 'tasks'): ?>
      <div class="panel">
        <form class="inline" method="get"><input type="hidden" name="page" value="tasks"><input type="date" name="date" value="<?= htmlspecialchars($dateFilter) ?>"><button>Фильтр</button></form>
        <div class="table-wrap"><table><tr><th>Задача</th><th>Сотрудник</th><th>Дедлайн</th><th>Статус</th><th>Приоритет</th><th>KPI</th></tr>
          <?php foreach ($tasks as $t): ?>
          <tr><td><?= htmlspecialchars($t['title']) ?></td><td><?= htmlspecialchars($t['user_name'] ?? '-') ?></td><td><?= htmlspecialchars($t['deadline']) ?></td><td><span class="tag <?= $t['status'] ?>"><?= $t['status'] ?></span></td><td><?= htmlspecialchars($t['priority']) ?></td><td><?= htmlspecialchars((string)$t['kpi_points']) ?></td></tr>
          <?php endforeach; ?>
        </table></div>
      </div>
      <div class="chat-grid">
        <div class="panel"><h3>Создать задачу</h3><form method="post" class="form-grid"><input type="hidden" name="action" value="add_task"><input name="title" placeholder="Название" required><input name="description" placeholder="Описание"><select name="user_id"><?php foreach($users as $u): ?><option value="<?= $u['id'] ?>"><?= htmlspecialchars($u['name']) ?></option><?php endforeach; ?></select><input type="date" name="deadline" required><select name="status"><option>new</option><option>in_progress</option><option>done</option><option>overdue</option></select><select name="priority"><option>low</option><option>medium</option><option>high</option></select><input type="number" step="0.1" name="kpi_points" placeholder="KPI баллы"><button>Сохранить</button></form></div>
        <div class="panel"><h3>Чат задач</h3><div class="messages"><?php foreach($messages as $m): ?><div class="msg"><strong><?= htmlspecialchars($m['user_name']) ?>:</strong> <?= htmlspecialchars($m['message']) ?><small><?= htmlspecialchars($m['created_at']) ?></small></div><?php endforeach; ?></div><form method="post" class="inline"><input type="hidden" name="action" value="add_message"><select name="task_id"><?php foreach($tasks as $t): ?><option value="<?= $t['id'] ?>">#<?= $t['id'] ?> <?= htmlspecialchars($t['title']) ?></option><?php endforeach; ?></select><select name="user_id"><?php foreach($users as $u): ?><option value="<?= $u['id'] ?>"><?= htmlspecialchars($u['name']) ?></option><?php endforeach; ?></select><input name="message" placeholder="Сообщение" required><button>Отправить</button></form></div>
      </div>

    <?php elseif ($page === 'employees'): ?>
      <div class="panel"><h3>Сотрудники</h3><div class="table-wrap"><table><tr><th>Имя</th><th>Отдел</th><th>Должность</th><th>Телефон</th><th>KPI</th><th>Рейтинг</th></tr><?php foreach($employeeKpi as $row): $percent=min(100,(float)$row['total_score']); ?><tr><td><?= htmlspecialchars($row['name']) ?></td><td><?php $u = array_values(array_filter($users,fn($x)=>$x['id']==$row['id']))[0] ?? null; echo htmlspecialchars($u['department_name'] ?? '-'); ?></td><td><?= htmlspecialchars($u['position'] ?? '-') ?></td><td><?= htmlspecialchars($u['phone'] ?? '-') ?></td><td><?= round($percent,1) ?>%</td><td><?= htmlspecialchars(kpiLabel($percent)) ?></td></tr><?php endforeach; ?></table></div></div>
      <div class="panel"><h3>Добавить сотрудника</h3><form method="post" class="inline"><input type="hidden" name="action" value="add_user"><input name="name" placeholder="ФИО" required><select name="department_id"><?php foreach($departments as $d): ?><option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['name']) ?></option><?php endforeach; ?></select><input name="position" placeholder="Должность" required><input name="phone" placeholder="Телефон"><button>Добавить</button></form></div>

    <?php elseif ($page === 'attendance'): ?>
      <?php $present=count(array_filter($attendance,fn($a)=>$a['status']==='present')); $absent=count(array_filter($attendance,fn($a)=>$a['status']==='absent')); $vacation=count(array_filter($attendance,fn($a)=>$a['status']==='vacation')); ?>
      <div class="cards"><div class="card blue"><small>Пришел</small><h3><?= $present ?></h3></div><div class="card red"><small>Отсутствует</small><h3><?= $absent ?></h3></div><div class="card sand"><small>В отпуске</small><h3><?= $vacation ?></h3></div></div>
      <div class="panel"><form method="post" class="inline"><input type="hidden" name="action" value="mark_attendance"><select name="user_id"><?php foreach($users as $u): ?><option value="<?= $u['id'] ?>"><?= htmlspecialchars($u['name']) ?></option><?php endforeach; ?></select><select name="status"><option value="present">пришел</option><option value="absent">отсутствует</option><option value="vacation">в отпуске</option></select><button>Отметить</button></form><div class="table-wrap"><table><tr><th>Сотрудник</th><th>Дата</th><th>Статус</th></tr><?php foreach($attendance as $a): ?><tr><td><?= htmlspecialchars($a['user_name']) ?></td><td><?= htmlspecialchars($a['date']) ?></td><td><?= htmlspecialchars($a['status']) ?></td></tr><?php endforeach; ?></table></div></div>

    <?php elseif ($page === 'leaders'): ?>
      <div class="panel"><h3>Rahbariyat</h3><div class="table-wrap"><table><tr><th>ФИО</th><th>Должность</th><th>Телефон</th><th></th></tr><?php foreach($leaders as $l): ?><tr><td><?= htmlspecialchars($l['name']) ?></td><td><?= htmlspecialchars($l['position']) ?></td><td><?= htmlspecialchars($l['phone']) ?></td><td><form method="post" onsubmit="return confirm('Удалить?');"><input type="hidden" name="action" value="delete_leader"><input type="hidden" name="id" value="<?= $l['id'] ?>"><button class="danger">Удалить</button></form></td></tr><?php endforeach; ?></table></div></div>
      <div class="panel"><form method="post" class="inline"><input type="hidden" name="action" value="add_leader"><input name="name" placeholder="ФИО" required><input name="position" placeholder="Должность"><input name="phone" placeholder="Телефон"><button>Добавить</button></form></div>

    <?php elseif ($page === 'departments'): ?>
      <div class="panel"><h3>Bo'limlar</h3><div class="table-wrap"><table><tr><th>Название</th><th></th></tr><?php foreach($departments as $d): ?><tr><td><?= htmlspecialchars($d['name']) ?></td><td><form method="post" onsubmit="return confirm('Удалить отдел?');"><input type="hidden" name="action" value="delete_department"><input type="hidden" name="id" value="<?= $d['id'] ?>"><button class="danger">Удалить</button></form></td></tr><?php endforeach; ?></table></div></div>
      <div class="panel"><form method="post" class="inline"><input type="hidden" name="action" value="add_department"><input name="name" placeholder="Новый отдел" required><button>Добавить</button></form></div>

    <?php elseif ($page === 'kpi'): ?>
      <div class="cards"><div class="card green">90-100% отлично</div><div class="card blue">75-89% хорошо</div><div class="card sand">60-74% удовлетворительно</div><div class="card red">&lt;60% плохо</div></div>
      <div class="panel"><h3>KPI показатели</h3><div class="table-wrap"><table><tr><th>Должность</th><th>Показатель</th><th>Цель</th><th>Вес</th><th>Период</th></tr><?php foreach($metrics as $m): ?><tr><td><?= htmlspecialchars($m['position']) ?></td><td><?= htmlspecialchars($m['name']) ?></td><td><?= htmlspecialchars($m['target']) ?></td><td><?= htmlspecialchars((string)$m['weight']) ?></td><td><?= htmlspecialchars($m['period']) ?></td></tr><?php endforeach; ?></table></div></div>
      <div class="panel"><h3>Формула</h3><p>Общий KPI = сумма баллов / 100 * %</p><p>В интерфейсе KPI считается как накопленная сумма score по сотруднику с ограничением до 100%.</p></div>

    <?php elseif ($page === 'reports'): ?>
      <div class="panel"><h3>Отчёт KPI сотрудников</h3><div class="table-wrap"><table><tr><th>Сотрудник</th><th>KPI %</th><th>Статус</th></tr><?php foreach($employeeKpi as $row): $p=min(100,(float)$row['total_score']); ?><tr><td><?= htmlspecialchars($row['name']) ?></td><td><?= round($p,1) ?>%</td><td><?= htmlspecialchars(kpiLabel($p)) ?></td></tr><?php endforeach; ?></table></div></div>
      <div class="panel"><h3>KPI отделов</h3><div class="table-wrap"><table><tr><th>Отдел</th><th>Средний KPI</th></tr><?php foreach($departments as $d): $avg=(float)$pdo->query("SELECT IFNULL(AVG(score),0) FROM kpi_results r JOIN users u ON u.id=r.user_id WHERE u.department_id=".(int)$d['id'])->fetchColumn(); ?><tr><td><?= htmlspecialchars($d['name']) ?></td><td><?= round(min(100,$avg),1) ?>%</td></tr><?php endforeach; ?></table></div></div>

    <?php elseif ($page === 'messages'): ?>
      <div class="panel"><h3>Xabarlar</h3><div class="messages"><?php foreach($messages as $m): ?><div class="msg"><strong><?= htmlspecialchars($m['user_name']) ?>:</strong> <?= htmlspecialchars($m['message']) ?><small><?= htmlspecialchars($m['created_at']) ?></small></div><?php endforeach; ?></div></div>
    <?php endif; ?>
  </main>
</div>
<a class="fab" href="?page=<?= htmlspecialchars($page) ?>">+</a>
</body>
</html>

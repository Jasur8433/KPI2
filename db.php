<?php

declare(strict_types=1);

function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dir = __DIR__ . '/data';
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }

    $pdo = new PDO('sqlite:' . $dir . '/kpi.sqlite');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    initDatabase($pdo);
    return $pdo;
}

function initDatabase(PDO $pdo): void
{
    $pdo->exec("CREATE TABLE IF NOT EXISTS departments (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        role TEXT NOT NULL,
        department_id INTEGER,
        position TEXT,
        phone TEXT,
        FOREIGN KEY(department_id) REFERENCES departments(id)
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS tasks (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        title TEXT NOT NULL,
        description TEXT,
        user_id INTEGER,
        deadline TEXT,
        status TEXT,
        priority TEXT,
        kpi_points REAL DEFAULT 0,
        created_at TEXT,
        FOREIGN KEY(user_id) REFERENCES users(id)
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS kpi_metrics (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        position TEXT,
        name TEXT,
        target TEXT,
        weight REAL,
        period TEXT
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS kpi_results (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER,
        metric_id INTEGER,
        value REAL,
        score REAL,
        date TEXT,
        FOREIGN KEY(user_id) REFERENCES users(id),
        FOREIGN KEY(metric_id) REFERENCES kpi_metrics(id)
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS attendance (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER,
        date TEXT,
        status TEXT,
        FOREIGN KEY(user_id) REFERENCES users(id)
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS messages (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        task_id INTEGER,
        user_id INTEGER,
        message TEXT,
        created_at TEXT,
        FOREIGN KEY(task_id) REFERENCES tasks(id),
        FOREIGN KEY(user_id) REFERENCES users(id)
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS leaders (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        position TEXT,
        phone TEXT
    )");

    $count = (int)$pdo->query('SELECT COUNT(*) FROM departments')->fetchColumn();
    if ($count === 0) {
        seedData($pdo);
    }
}

function seedData(PDO $pdo): void
{
    $departments = [
        'Dasturiy vositalarni ishlab chiqish va Axborot xavfsizligi bo\'limi',
        'Marketing, media va brending bo\'limi',
        'Raqamli ta\'lim texnologiyalarini joriy etish bo\'limi',
        'Texnik qo\'llab-quvvatlash bo\'limi',
        'Tarmoqlarni boshqarish bo\'limi'
    ];
    $stmt = $pdo->prepare('INSERT INTO departments(name) VALUES (?)');
    foreach ($departments as $d) {
        $stmt->execute([$d]);
    }

    $users = [
        ['Sherzod Imomov', 'employee', 3, 'Методист', '+998901111111'],
        ['Lochin Tovmurodov', 'employee', 1, 'Веб-дизайнер', '+998902222222'],
        ['Yoldosh Otamurodov', 'employee', 5, 'Сетевой администратор', '+998903333333'],
        ['Akbar Ismoilov', 'employee', 2, 'Контент-менеджер', '+998904444444'],
        ['Jamshid Ergashev', 'employee', 1, 'Программист', '+998905555555'],
        ['Javoxir Asatullayev', 'employee', 4, 'Техподдержка', '+998906666666'],
        ['Shahobiddin Fayzullayev', 'employee', 4, 'Техподдержка', '+998907777777'],
        ['Saidmurod Habibullayev', 'employee', 5, 'Сетевой инженер', '+998908888888'],
        ['Lutfulla Narzullayev', 'employee', 3, 'Методист', '+998909999999'],
        ['Axror Hasanov', 'employee', 2, 'SMM специалист', '+998901010101']
    ];
    $stmt = $pdo->prepare('INSERT INTO users(name, role, department_id, position, phone) VALUES (?,?,?,?,?)');
    foreach ($users as $u) {
        $stmt->execute($u);
    }

    $leaders = [
        ['Subxon Burxonovich Abbasov', 'Первый проректор', '+998900000001'],
        ['Akmal Rustamovich Axatov', 'Проректор', '+998900000002'],
        ['Ismoil Uktamovich Istamov', 'Руководитель центра', '+998900000003']
    ];
    $stmt = $pdo->prepare('INSERT INTO leaders(name, position, phone) VALUES (?,?,?)');
    foreach ($leaders as $l) {
        $stmt->execute($l);
    }

    $metrics = [
        ['Программист', 'Разработка ПО', '>= 2 модуля/квартал', 20, 'Квартал'],
        ['Программист', 'Исправление ошибок', '<= 4 часа', 20, 'Ежемесячно'],
        ['Программист', 'Uptime системы', '>= 99%', 20, 'Ежемесячно'],
        ['Программист', 'Качество кода', '>= 4/5', 15, 'Квартал'],
        ['Сетевой администратор', 'Uptime сети', '>= 99.5%', 25, 'Ежемесячно'],
        ['Сетевой администратор', 'Время устранения', '<= 2 часа', 20, 'По событию'],
        ['Техподдержка', 'Время ответа', '<= 2 часа', 25, 'Ежемесячно'],
        ['Техподдержка', 'Закрытие заявок', '>= 80%', 20, 'Ежемесячно'],
        ['ИБ специалист', 'Инциденты', '0 критических', 25, 'Ежемесячно'],
        ['ИБ специалист', 'Резервные копии', '100%', 15, 'Еженедельно']
    ];
    $stmt = $pdo->prepare('INSERT INTO kpi_metrics(position, name, target, weight, period) VALUES (?,?,?,?,?)');
    foreach ($metrics as $m) {
        $stmt->execute($m);
    }

    $tasks = [
        ['Обновить LMS модуль', 'Добавить новый раздел отчётов', 5, '2026-04-20', 'in_progress', 'high', 12],
        ['Провести тренинг', 'Обучение преподавателей', 1, '2026-04-18', 'done', 'medium', 10],
        ['Проверка бэкапов', 'Проверить архивы', 8, '2026-04-11', 'overdue', 'high', 8],
        ['Дизайн лендинга', 'Новый дизайн страницы', 2, '2026-04-22', 'in_progress', 'medium', 9],
        ['Настройка сети', 'Коммутаторы корпуса A', 3, '2026-04-16', 'new', 'high', 11],
        ['Подготовка FAQ', 'Ответы для пользователей', 4, '2026-04-25', 'new', 'low', 6],
        ['Техподдержка аудиторий', 'Ремонт ПК 204', 6, '2026-04-13', 'done', 'medium', 7],
        ['Обновление антивируса', 'Плановое обновление', 8, '2026-04-14', 'in_progress', 'high', 10],
        ['Контент для сайта', 'Новые новости центра', 10, '2026-04-19', 'new', 'medium', 6],
        ['Аудит безопасности', 'Проверка журналов', 5, '2026-04-10', 'overdue', 'high', 12]
    ];
    $stmt = $pdo->prepare('INSERT INTO tasks(title, description, user_id, deadline, status, priority, kpi_points, created_at) VALUES (?,?,?,?,?,?,?,?)');
    foreach ($tasks as $t) {
        $stmt->execute([$t[0], $t[1], $t[2], $t[3], $t[4], $t[5], $t[6], date('Y-m-d H:i:s')]);
    }

    $stmtRes = $pdo->prepare('INSERT INTO kpi_results(user_id, metric_id, value, score, date) VALUES (?,?,?,?,?)');
    for ($u = 1; $u <= 10; $u++) {
        for ($m = 1; $m <= 5; $m++) {
            $score = rand(12, 22);
            $stmtRes->execute([$u, $m, rand(70, 100), $score, date('Y-m-d')]);
        }
    }

    $stmtAtt = $pdo->prepare('INSERT INTO attendance(user_id, date, status) VALUES (?,?,?)');
    for ($u = 1; $u <= 10; $u++) {
        $status = ['present', 'absent', 'vacation'][array_rand(['present', 'absent', 'vacation'])];
        $stmtAtt->execute([$u, date('Y-m-d'), $status]);
    }

    $messages = [
        [1, 1, 'Задача принята, работаю.', date('Y-m-d H:i:s')],
        [1, 5, 'Нужны уточнения по ТЗ.', date('Y-m-d H:i:s')],
        [3, 8, 'Бэкапы требуют проверки.', date('Y-m-d H:i:s')]
    ];
    $stmt = $pdo->prepare('INSERT INTO messages(task_id, user_id, message, created_at) VALUES (?,?,?,?)');
    foreach ($messages as $msg) {
        $stmt->execute($msg);
    }
}

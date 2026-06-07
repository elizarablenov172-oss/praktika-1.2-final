<?php
declare(strict_types=1);
require_once __DIR__ . '/../_db.php';

header('Content-Type: application/json; charset=utf-8');

// Безопасность: не позволяем запускать слишком часто.
session_start();
if (isset($_SESSION['load_test_started_at'])
    && (time() - (int)$_SESSION['load_test_started_at']) < 5) {
    echo json_encode(['ok'=>false, 'error'=>'Подождите 5 секунд между запусками']);
    exit;
}
$_SESSION['load_test_started_at'] = time();

$report = ['ok'=>true, 'steps'=>[], 'pings'=>[], 'totals'=>[]];

$pdo = db();

// === 1. Создаём 10 пользователей в транзакции ===
$pdo->beginTransaction();
try {
    $courses = $pdo->query('SELECT id FROM courses')->fetchAll();
    if (count($courses) < 2) throw new RuntimeException('Нужно минимум 2 курса в БД (init.sql)');
    $course_ids = array_map('intval', array_column($courses, 'id'));

    $stmt_user = $pdo->prepare(
        'INSERT INTO users (name, email, password_hash) VALUES (:n, :e, :h)'
    );
    $stmt_uc = $pdo->prepare(
        'INSERT IGNORE INTO user_courses (user_id, course_id) VALUES (:u, :c)'
    );

    $created = [];
    $batch_id = bin2hex(random_bytes(4));
    for ($i = 1; $i <= 10; $i++) {
        $name  = "load_{$batch_id}_{$i}";
        $email = "load_{$batch_id}_{$i}@bytain.local";
        $stmt_user->execute([
            ':n' => $name,
            ':e' => $email,
            ':h' => password_hash('loadtest123', PASSWORD_BCRYPT),
        ]);
        $uid = (int)$pdo->lastInsertId();
        $created[] = ['id' => $uid, 'name' => $name];

        // 3–4 случайных курса
        shuffle($course_ids);
        $picked = array_slice($course_ids, 0, random_int(3, min(4, count($course_ids))));
        foreach ($picked as $cid) {
            $stmt_uc->execute([':u' => $uid, ':c' => $cid]);
        }
    }
    $pdo->commit();
    $report['steps'][] = [
        'name'  => 'Создание 10 пользователей с курсами',
        'ok'    => true,
        'detail'=> "Создано " . count($created) . " юзеров (batch={$batch_id})",
    ];
} catch (\Throwable $e) {
    $pdo->rollBack();
    $report['ok'] = false;
    $report['steps'][] = ['name'=>'Создание пользователей', 'ok'=>false, 'detail'=>$e->getMessage()];
    echo json_encode($report, JSON_UNESCAPED_UNICODE);
    exit;
}

// === 2. Пингуем 14 страниц + админку с замером ===
$pages = [
    '/'                     => 'Landing',
    '/Task-01/'             => 'Task-01',
    '/Task-02/'             => 'Task-02',
    '/Task-03/'             => 'Task-03',
    '/Task-04/'             => 'Task-04',
    '/Task-05/'             => 'Task-05',
    '/Task-06/'             => 'Task-06',
    '/Task-07/'             => 'Task-07',
    '/Task-08/'             => 'Task-08',
    '/Task-09/'             => 'Task-09',
    '/Task-10/'             => 'Task-10',
    '/Task-11/'             => 'Task-11',
    '/Task-12/'             => 'Task-12',
    '/Task-13/?p=home'      => 'Task-13 home',
    '/Task-14/'             => 'Task-14 self',
];

$base = 'http://localhost';
$ctx  = stream_context_create(['http' => ['timeout' => 5, 'ignore_errors' => true]]);

foreach ($pages as $path => $title) {
    $url = $base . $path;
    $t0 = microtime(true);
    $body = @file_get_contents($url, false, $ctx);
    $ms  = (int)round((microtime(true) - $t0) * 1000);

    $status = 0;
    if (isset($http_response_header[0]) && preg_match('#HTTP/\S+\s+(\d+)#', $http_response_header[0], $m)) {
        $status = (int)$m[1];
    }
    $label = $ms < 100 ? 'отлично' : ($ms < 500 ? 'норм' : 'медленно');

    $report['pings'][] = [
        'url'    => $path,
        'title'  => $title,
        'ms'     => $ms,
        'status' => $status,
        'label'  => $label,
        'ok'     => $status === 200 && $body !== false,
    ];
}

// === 3. Сводка по БД ===
$report['totals'] = [
    'users'        => (int)$pdo->query('SELECT COUNT(*) c FROM users')->fetch()['c'],
    'courses'      => (int)$pdo->query('SELECT COUNT(*) c FROM courses')->fetch()['c'],
    'user_courses' => (int)$pdo->query('SELECT COUNT(*) c FROM user_courses')->fetch()['c'],
];

echo json_encode($report, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

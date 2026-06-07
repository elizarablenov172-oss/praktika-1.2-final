<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/bootstrap.php';

use Medika\Auth;
use Medika\Cart;
use Medika\Csrf;
use Medika\Database;

use function Medika\e;
use function Medika\flash;
use function Medika\input;
use function Medika\json;
use function Medika\price;
use function Medika\redirect;
use function Medika\render;
use function Medika\setting;
use function Medika\view;

$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$uri = '/' . trim($uri, '/');
if ($uri === '/') { $uri = '/'; }
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

$route = $method . ' ' . $uri;

try {
    switch (true) {
        // ============ ГЛАВНАЯ ============
        case $route === 'GET /':
            $slides   = Database::select('SELECT * FROM hero_slides ORDER BY sort_order, id');
            $doctors  = Database::select('SELECT * FROM doctors     ORDER BY sort_order, id');
            $articles = Database::select('SELECT * FROM articles    ORDER BY sort_order, id');
            $services = Database::select('SELECT * FROM services    ORDER BY sort_order, id');
            $partners = Database::select('SELECT * FROM partners    ORDER BY sort_order, id');
            render('home', [
                'route'    => '/',
                'title'    => setting('clinic_name', 'МЕДИКА') . ' — современная поликлиника',
                'slides'   => $slides,
                'doctors'  => $doctors,
                'articles' => $articles,
                'services' => $services,
                'partners' => $partners,
            ]);
            break;

        // ============ КОРЗИНА ============
        case $route === 'GET /cart':
            $snap = Cart::snapshot();
            render('cart', [
                'route' => '/cart',
                'title' => 'Корзина · ' . setting('clinic_name'),
                'rows'  => $snap['rows'],
                'total' => $snap['total'],
            ]);
            break;

        case $route === 'POST /cart/update':
            Csrf::requireValid();
            $serviceId = (int)($_POST['service_id'] ?? 0);
            $qty       = (int)($_POST['qty']        ?? 0);
            Cart::setQty($serviceId, max(0, $qty));
            redirect('/cart');
            break;

        case $route === 'POST /cart/remove':
            Csrf::requireValid();
            $serviceId = (int)($_POST['service_id'] ?? 0);
            Cart::remove($serviceId);
            redirect('/cart');
            break;

        // AJAX: добавить услугу в корзину
        case $route === 'POST /api/cart/add':
            Csrf::requireValid();
            $serviceId = (int)($_POST['service_id'] ?? 0);
            if ($serviceId <= 0) {
                json(['ok' => false, 'error' => 'Не указана услуга'], 400);
            }
            $svc = Database::selectOne('SELECT id, name, price_kopecks FROM services WHERE id = :id', [':id' => $serviceId]);
            if (!$svc) {
                json(['ok' => false, 'error' => 'Услуга не найдена'], 404);
            }
            Cart::add($serviceId, 1);
            json([
                'ok'    => true,
                'count' => Cart::count(),
                'name'  => $svc['name'],
                'price' => price((int)$svc['price_kopecks']),
            ]);
            break;

        // ============ ОФОРМЛЕНИЕ ============
        case $route === 'GET /checkout':
            $snap = Cart::snapshot();
            if (!$snap['rows']) { redirect('/cart'); }
            render('checkout', [
                'route' => '/checkout',
                'title' => 'Оформление записи · ' . setting('clinic_name'),
                'rows'  => $snap['rows'],
                'total' => $snap['total'],
                'user'  => Auth::user(),
            ]);
            break;

        case $route === 'POST /checkout':
            Csrf::requireValid();
            $snap = Cart::snapshot();
            if (!$snap['rows']) { redirect('/cart'); }

            $patientName    = trim((string)($_POST['patient_name']    ?? ''));
            $email          = trim((string)($_POST['email']           ?? ''));
            $phone          = trim((string)($_POST['phone']           ?? ''));
            $preferredDate  = trim((string)($_POST['preferred_date']  ?? ''));

            $errors = [];
            if ($patientName === '') $errors[] = 'Укажите имя пациента.';
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Некорректный email.';
            if (!preg_match('/^[\d\s\+\-\(\)]{6,20}$/', $phone)) $errors[] = 'Некорректный телефон.';
            if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $preferredDate)) $errors[] = 'Выберите дату.';

            if ($errors) {
                render('checkout', [
                    'route'  => '/checkout',
                    'title'  => 'Оформление записи',
                    'rows'   => $snap['rows'],
                    'total'  => $snap['total'],
                    'user'   => Auth::user(),
                    'errors' => $errors,
                    'old'    => $_POST,
                ]);
                break;
            }

            // Транзакция
            $pdo = Database::pdo();
            $pdo->beginTransaction();
            try {
                $userId = Auth::user()['id'] ?? null;
                $stmt = $pdo->prepare(
                    'INSERT INTO bookings (user_id, patient_name, email, phone, preferred_date, total_kopecks, status)
                     VALUES (:uid, :name, :email, :phone, :pd, :total, :status) RETURNING id'
                );
                $stmt->execute([
                    ':uid'    => $userId,
                    ':name'   => $patientName,
                    ':email'  => $email,
                    ':phone'  => $phone,
                    ':pd'     => $preferredDate,
                    ':total'  => $snap['total'],
                    ':status' => 'new',
                ]);
                $bookingId = (int)$stmt->fetchColumn();

                $itemStmt = $pdo->prepare(
                    'INSERT INTO booking_items (booking_id, service_id, service_name, price_kopecks, quantity)
                     VALUES (:bid, :sid, :sname, :price, :qty)'
                );
                foreach ($snap['rows'] as $r) {
                    $itemStmt->execute([
                        ':bid'   => $bookingId,
                        ':sid'   => $r['id'],
                        ':sname' => $r['name'],
                        ':price' => $r['price_kopecks'],
                        ':qty'   => $r['quantity'],
                    ]);
                }
                $pdo->commit();
            } catch (\Throwable $e) {
                $pdo->rollBack();
                error_log('[checkout] ' . $e->getMessage());
                flash('Не удалось оформить запись. Попробуйте снова.');
                redirect('/checkout');
            }

            Cart::clear();
            $_SESSION['_last_booking_id'] = $bookingId;
            redirect('/success');
            break;

        case $route === 'GET /success':
            $bookingId = (int)($_SESSION['_last_booking_id'] ?? 0);
            $booking = $bookingId
                ? Database::selectOne('SELECT * FROM bookings WHERE id = :id', [':id' => $bookingId])
                : null;
            render('success', [
                'route'   => '/success',
                'title'   => 'Запись оформлена',
                'booking' => $booking,
            ]);
            break;

        // ============ АВТОРИЗАЦИЯ ============
        case $route === 'GET /login':
            render('login', ['route' => '/login', 'title' => 'Вход', 'from' => $_GET['from'] ?? '/']);
            break;

        case $route === 'POST /login':
            Csrf::requireValid();
            $email = (string)($_POST['email'] ?? '');
            $pass  = (string)($_POST['password'] ?? '');
            $user = Auth::attempt($email, $pass);
            if (!$user) {
                render('login', [
                    'route' => '/login',
                    'title' => 'Вход',
                    'error' => 'Неверный email или пароль.',
                    'old'   => ['email' => $email],
                    'from'  => $_POST['from'] ?? '/',
                ]);
                break;
            }
            $to = (string)($_POST['from'] ?? '/');
            if (!str_starts_with($to, '/')) $to = '/';
            redirect($to);
            break;

        case $route === 'GET /register':
            render('register', ['route' => '/register', 'title' => 'Регистрация']);
            break;

        case $route === 'POST /register':
            Csrf::requireValid();
            try {
                Auth::register(
                    (string)($_POST['email']    ?? ''),
                    (string)($_POST['password'] ?? ''),
                    (string)($_POST['name']     ?? '')
                );
                redirect('/account');
            } catch (\InvalidArgumentException $e) {
                render('register', [
                    'route' => '/register',
                    'title' => 'Регистрация',
                    'error' => $e->getMessage(),
                    'old'   => $_POST,
                ]);
            }
            break;

        case $route === 'POST /logout':
            Csrf::requireValid();
            Auth::logout();
            redirect('/');
            break;

        // ============ ЛИЧНЫЙ КАБИНЕТ ============
        case $route === 'GET /account':
            Auth::requireLogin();
            $u = Auth::user();
            $bookings = Database::select(
                'SELECT b.*,
                        (SELECT COUNT(*) FROM booking_items i WHERE i.booking_id = b.id) AS items_count
                   FROM bookings b
                  WHERE b.user_id = :uid
                  ORDER BY b.created_at DESC',
                [':uid' => $u['id']]
            );
            render('account', [
                'route'    => '/account',
                'title'    => 'Личный кабинет',
                'bookings' => $bookings,
            ]);
            break;

        // ============ АДМИНКА ============
        case $route === 'GET /admin':
        case $route === 'GET /admin/':
            Auth::requireAdmin();
            $stats = [
                'bookings_new'   => (int)(Database::selectOne("SELECT COUNT(*) c FROM bookings WHERE status='new'")['c'] ?? 0),
                'bookings_total' => (int)(Database::selectOne("SELECT COUNT(*) c FROM bookings")['c'] ?? 0),
                'services'       => (int)(Database::selectOne("SELECT COUNT(*) c FROM services")['c'] ?? 0),
                'users'          => (int)(Database::selectOne("SELECT COUNT(*) c FROM users")['c'] ?? 0),
                'revenue'        => (int)(Database::selectOne("SELECT COALESCE(SUM(total_kopecks),0) s FROM bookings WHERE status IN ('confirmed','done')")['s'] ?? 0),
            ];
            render('admin/dashboard', [
                'route' => '/admin',
                'title' => 'Админка',
                'stats' => $stats,
            ]);
            break;

        case $route === 'GET /admin/services':
            Auth::requireAdmin();
            $services = Database::select('SELECT * FROM services ORDER BY sort_order, id');
            render('admin/services', [
                'route'    => '/admin/services',
                'title'    => 'Услуги (админ)',
                'services' => $services,
                'edit'     => $_GET['edit'] ?? null,
            ]);
            break;

        case $route === 'POST /admin/services':
            Auth::requireAdmin();
            Csrf::requireValid();
            $id    = (int)($_POST['id'] ?? 0);
            $name  = trim((string)($_POST['name'] ?? ''));
            $price = (int)round(((float)($_POST['price_rub'] ?? 0)) * 100);
            $desc  = trim((string)($_POST['description'] ?? ''));
            $cat   = trim((string)($_POST['category'] ?? 'Прочее'));
            $dur   = (int)($_POST['duration_min'] ?? 30);
            $sort  = (int)($_POST['sort_order'] ?? 0);

            if ($name === '' || $price < 0) {
                flash('Заполните название и неотрицательную цену.');
                redirect('/admin/services');
            }

            if ($id > 0) {
                Database::exec(
                    'UPDATE services SET name=:n, price_kopecks=:p, description=:d, category=:c, duration_min=:du, sort_order=:s WHERE id=:id',
                    [':n'=>$name, ':p'=>$price, ':d'=>$desc, ':c'=>$cat, ':du'=>$dur, ':s'=>$sort, ':id'=>$id]
                );
                flash('Услуга обновлена.');
            } else {
                Database::exec(
                    'INSERT INTO services (name, price_kopecks, description, category, duration_min, sort_order) VALUES (:n,:p,:d,:c,:du,:s)',
                    [':n'=>$name, ':p'=>$price, ':d'=>$desc, ':c'=>$cat, ':du'=>$dur, ':s'=>$sort]
                );
                flash('Услуга добавлена.');
            }
            redirect('/admin/services');
            break;

        case $route === 'POST /admin/services/delete':
            Auth::requireAdmin();
            Csrf::requireValid();
            $id = (int)($_POST['id'] ?? 0);
            if ($id > 0) {
                Database::exec('DELETE FROM services WHERE id=:id', [':id' => $id]);
                flash('Услуга удалена.');
            }
            redirect('/admin/services');
            break;

        case $route === 'GET /admin/bookings':
            Auth::requireAdmin();
            $bookings = Database::select(
                "SELECT b.*,
                        u.email AS user_email,
                        (SELECT json_agg(json_build_object('name', i.service_name, 'qty', i.quantity, 'price', i.price_kopecks))
                           FROM booking_items i WHERE i.booking_id = b.id) AS items
                   FROM bookings b
                   LEFT JOIN users u ON u.id = b.user_id
                  ORDER BY b.created_at DESC"
            );
            render('admin/bookings', [
                'route'    => '/admin/bookings',
                'title'    => 'Записи (админ)',
                'bookings' => $bookings,
            ]);
            break;

        case $route === 'POST /admin/bookings/status':
            Auth::requireAdmin();
            Csrf::requireValid();
            $id = (int)($_POST['id'] ?? 0);
            $st = (string)($_POST['status'] ?? '');
            if ($id > 0 && in_array($st, ['new','confirmed','done','cancelled'], true)) {
                Database::exec('UPDATE bookings SET status=:s WHERE id=:id', [':s'=>$st, ':id'=>$id]);
                flash('Статус обновлён.');
            }
            $ref = $_SERVER['HTTP_REFERER'] ?? '/admin/bookings';
            if (!preg_match('#^/#', parse_url($ref, PHP_URL_PATH) ?: '')) {
                $ref = '/admin/bookings';
            }
            redirect($ref);
            break;

        // ============ 404 ============
        default:
            http_response_code(404);
            render('404', ['route' => $uri, 'title' => 'Страница не найдена']);
    }
} catch (\Throwable $e) {
    error_log('[Medika] ' . $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine());
    http_response_code(500);
    if ((getenv('APP_ENV') ?: 'production') !== 'production') {
        echo '<pre>' . htmlspecialchars((string)$e) . '</pre>';
    } else {
        render('500', ['route' => $uri, 'title' => 'Ошибка сервера']);
    }
}

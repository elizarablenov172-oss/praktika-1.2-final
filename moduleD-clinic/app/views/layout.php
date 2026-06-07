<?php
use Medika\Auth;
use Medika\Cart;
use function Medika\e;
use function Medika\setting;
use function Medika\flash;

$user = Auth::user();
$cartCount = Cart::count();
$flashMsg = flash();
?><!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? setting('clinic_name', 'МЕДИКА')) ?></title>
    <meta name="description" content="Современная многопрофильная поликлиника МЕДИКА в Москве. Терапия, кардиология, педиатрия, стоматология, диагностика, лаборатория. Запись онлайн.">
    <link rel="stylesheet" href="/css/variables.css">
    <link rel="stylesheet" href="/css/style.css">
    <link rel="stylesheet" href="/css/clinic.css">
    <link rel="icon" type="image/svg+xml" href="/assets/img/favicon.svg">
</head>
<body data-route="<?= e($route ?? '/') ?>">

<?php include __DIR__ . '/partials/header.php'; ?>

<?php if ($flashMsg): ?>
    <div class="flash" role="status"><?= e($flashMsg) ?></div>
<?php endif; ?>

<main class="main"><?= $content ?? '' ?></main>

<?php include __DIR__ . '/partials/footer.php'; ?>

<div id="toast-host" class="toast-host" aria-live="polite"></div>

<script>
    window.MEDIKA = {
        csrf: <?= json_encode(\Medika\Csrf::token()) ?>,
        cartCount: <?= (int)$cartCount ?>
    };
</script>
<script src="/js/cart.js"></script>
<?php if (($route ?? '/') === '/'): ?>
    <script src="/js/hero.js"></script>
    <script src="/js/doctor.js"></script>
    <script src="/js/countdown.js"></script>
<?php endif; ?>

</body>
</html>

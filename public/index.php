<?php
declare(strict_types=1);

// Initialisation commune avant les en-tetes et la selection de vue.
require_once dirname(__DIR__) . '/core/bootstrap.php';

$userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';

$isMobile = (bool) preg_match(
    '/iPhone|iPod|Android.*Mobile|Windows Phone/i',
    $userAgent
);

// L'utilisateur peut forcer une version :
// https://arbrotest.cque.fr/?desktop
// https://arbrotest.cque.fr/?mobile
if (isset($_GET['desktop'])) {
    $_SESSION['version_pc'] = true;
    header('Location: /desktop/', true, 302);
    exit;
}

if (isset($_GET['mobile'])) {
    unset($_SESSION['version_pc']);
    header('Location: /app/', true, 302);
    exit;
}

if ($isMobile && empty($_SESSION['version_pc'])) {
    header('Location: /app/', true, 302);
    exit;
}

header('Location: /desktop/', true, 302);
exit;
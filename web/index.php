<?php

require '../yii-init.php';


session_name('halamankepegawaian');
session_start();

if (isset($_SESSION['remember_me']) && $_SESSION['remember_me'] == 1) {
    setcookie(session_name(), session_id(), time() + (60 * 60 * 24 * 30), '/');
}

if (isset($_SESSION['user_id'])) {
    if (!isset($_SESSION['remember_me']) || $_SESSION['remember_me'] == 0) {
        $waktuSekarang = time();
        $waktuMaksimal = 3 * 60;
        
        if (isset($_SESSION['last_activity']) && ($waktuSekarang - $_SESSION['last_activity'] > $waktuMaksimal)) {
            session_unset();
            session_destroy();
            header('Location: index.php');
            exit();
        }
        $_SESSION['last_activity'] = $waktuSekarang;
    } else {
        $_SESSION['last_activity'] = time();
    }
}

// Load config
require './config.php';
$config = get_defined_vars();

// Load Cutter
require '../vendor/autoload.php';

$cutter = new \anovsiradj\Cutter;
$cutter->data($config);

// === ROUTING ===
if (isset($_SESSION['role'])) {
    $cutter->set('layout', '/pages/layout');
    $_GET['page'] ??= 'dashboard';
} else {
    $cutter->set('layout', 'layout_auth');
    $_GET['page'] ??= 'auth-login';
}

$cutter->view("/pages/{$_GET['page']}");
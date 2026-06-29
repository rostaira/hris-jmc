<?php
// yii-init.php - VERSI FINAL (AMAN DOUBLE INCLUDE)

// Cegah multiple include
if (defined('YII_INIT_LOADED')) {
    return;
}
define('YII_INIT_LOADED', true);

// Set debug
if (!defined('YII_DEBUG')) {
    define('YII_DEBUG', true);
}

// Load Yii (hanya sekali)
if (!class_exists('yii\web\Application')) {
    require __DIR__ . '/vendor/autoload.php';
    require __DIR__ . '/vendor/yiisoft/yii2/Yii.php';
}

// Konfigurasi database
$config = [
    'id' => 'prototipe-jmc',
    'basePath' => __DIR__,
    'components' => [
        'db' => [
            'class' => 'yii\db\Connection',
            'dsn' => 'mysql:host=localhost;dbname=prototipe_jmc',
            'username' => 'root',
            'password' => '',
            'charset' => 'utf8',
        ],
    ],
];

// Jalankan Yii (hanya sekali)
if (!Yii::$app) {
    new yii\web\Application($config);
}

// ===== FUNGSI AUTH BUILT-IN =====
// CEK APAKAH SUDAH DIDEKLARASIKAN SEBELUMNYA
if (!function_exists('checkAuth')) {
    function checkAuth() {
        // Cek apakah user sudah login
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php');
            exit();
        }
        
        // Cek session timeout (3 menit)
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
        }
        
        return [
            'user_id' => $_SESSION['user_id'],
            'username' => $_SESSION['username'] ?? '',
            'role' => $_SESSION['role'] ?? '',
            'nama' => $_SESSION['nama'] ?? ''
        ];
    }
}

// TAMBAHKAN CEK: Jika Yii sudah di-load, jangan jalankan lagi
if (Yii::$app) {
    // Yii sudah berjalan, lanjutkan
}
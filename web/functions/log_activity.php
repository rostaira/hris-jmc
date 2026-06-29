<?php
// web/functions/log_activity.php
// Fungsi untuk mencatat aktivitas ke tabel activities

function logActivity($title, $content = '', $url = '', $createdBy = null) {
    global $conn;
    
    // Ambil info browser & platform dari User Agent
    $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    $currentUrl = $url ?: ($_SERVER['REQUEST_URI'] ?? '');
    
    // Deteksi browser sederhana
    $browser = 'Unknown';
    $platform = 'Unknown';
    
    if (strpos($userAgent, 'Chrome') !== false && strpos($userAgent, 'Edg') === false) {
        $browser = 'Chrome';
    } elseif (strpos($userAgent, 'Firefox') !== false) {
        $browser = 'Firefox';
    } elseif (strpos($userAgent, 'Safari') !== false && strpos($userAgent, 'Chrome') === false) {
        $browser = 'Safari';
    } elseif (strpos($userAgent, 'Edg') !== false) {
        $browser = 'Edge';
    } elseif (strpos($userAgent, 'Opera') !== false || strpos($userAgent, 'OPR') !== false) {
        $browser = 'Opera';
    }
    
    if (strpos($userAgent, 'Windows') !== false) {
        $platform = 'Windows';
    } elseif (strpos($userAgent, 'Mac') !== false) {
        $platform = 'macOS';
    } elseif (strpos($userAgent, 'Linux') !== false) {
        $platform = 'Linux';
    } elseif (strpos($userAgent, 'Android') !== false) {
        $platform = 'Android';
    } elseif (strpos($userAgent, 'iPhone') !== false || strpos($userAgent, 'iPad') !== false) {
        $platform = 'iOS';
    }
    
    // Insert ke tabel activities
    $sql = "INSERT INTO activities 
            (title, content, ua, ip, url, browser, platform, created_at, created_by) 
            VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('sssssssi', $title, $content, $userAgent, $ip, $currentUrl, $browser, $platform, $createdBy);
    
    return $stmt->execute();
}

// Fungsi shortcut untuk log yang sering dipakai
function logLogin($userId, $nama = '') {
    return logActivity(
        'Login Aplikasi',
        "User '{$nama}' melakukan login ke sistem",
        '/login',
        $userId
    );
}

function logLogout($userId, $nama = '') {
    return logActivity(
        'Logout Aplikasi',
        "User '{$nama}' melakukan logout",
        '/logout',
        $userId
    );
}

function logCreate($userId, $modul, $data, $nama = '') {
    return logActivity(
        "Tambah Data {$modul}",
        "User '{$nama}' menambah data {$modul}: " . json_encode($data),
        "/{$modul}/create",
        $userId
    );
}

function logUpdate($userId, $modul, $id, $data, $nama = '') {
    return logActivity(
        "Update Data {$modul}",
        "User '{$nama}' mengubah data {$modul} ID {$id}: " . json_encode($data),
        "/{$modul}/update?id={$id}",
        $userId
    );
}

function logDelete($userId, $modul, $id, $nama = '') {
    return logActivity(
        "Hapus Data {$modul}",
        "User '{$nama}' menghapus data {$modul} ID {$id}",
        "/{$modul}/delete?id={$id}",
        $userId
    );
}

function logView($userId, $modul, $nama = '') {
    return logActivity(
        "Lihat Data {$modul}",
        "User '{$nama}' melihat halaman {$modul}",
        "/{$modul}",
        $userId
    );
}
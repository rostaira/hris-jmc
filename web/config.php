<?php
$appName = 'Aplikasi Kepegawaian';
$appSort = 'Aplikasi Kepegawaian';
$appYear = '2026';
$clientName = 'PT JMC Indonesia';

$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'kepegawaian';

$RECAPTCHA_SITE_KEY = 'YOUR_SITE_KEY_HERE';

$conn = mysqli_connect($host, $user, $pass, $db);

if(!$conn){
    die("Koneksi ke database gagal; ". mysqli_connect_error());
}

function getPaginationData($conn, $table, $where = '', $limit = 15, $page = 1) {
    $offset = ($page - 1) * $limit;
    
    $countQuery = "SELECT COUNT(*) as total FROM $table $where";
    $totalData = $conn->query($countQuery)->fetch_assoc()['total'];
    $totalPages = ceil($totalData / $limit);
    
    return [
        'totalData' => $totalData,
        'totalPages' => $totalPages,
        'offset' => $offset,
        'limit' => $limit,
        'page' => $page
    ];
}

<?php

require '../../vendor/autoload.php';
require '../../yii-init.php';
require 'middleware.php';

use yii\db\Query;

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// Validasi token
$user = validateToken();

// Parameter dari URL
$page = (int) ($_GET['page'] ?? 1);
$limit = (int) ($_GET['limit'] ?? 10);
$offset = ($page - 1) * $limit;

// Sort
$sortBy = $_GET['sort_by'] ?? 'id';
$sortOrder = $_GET['sort_order'] ?? 'ASC';
$allowedSort = ['nip', 'nama_pegawai', 'jabatan', 'tanggal_masuk', 'masa_kerja'];
if (!in_array($sortBy, $allowedSort)) $sortBy = 'id';
if (!in_array($sortOrder, ['ASC', 'DESC'])) $sortOrder = 'ASC';

// Search
$search = $_GET['search'] ?? '';

// Filter
$jabatan = $_GET['jabatan'] ?? [];
$masaKerjaMin = (int) ($_GET['masa_kerja_min'] ?? 0);
$masaKerjaMax = (int) ($_GET['masa_kerja_max'] ?? 999);
$statusKontrak = $_GET['status_kontrak'] ?? '';

// Query
$query = (new Query())
    ->from('pegawai')
    ->select('*');

// Search
if (!empty($search)) {
    $query->andWhere([
        'or',
        ['like', 'nip', $search],
        ['like', 'nama_pegawai', $search],
        ['like', 'jabatan', $search]
    ]);
}

// Filter Jabatan
if (!empty($jabatan)) {
    $query->andWhere(['in', 'jabatan', $jabatan]);
}

// Filter Masa Kerja
$query->andWhere(['between', 'masa_kerja', $masaKerjaMin, $masaKerjaMax]);

// Filter Status Kontrak
if (!empty($statusKontrak)) {
    $query->andWhere(['status_kontrak' => $statusKontrak]);
}

// Sorting & Paginasi
$total = $query->count();
$data = $query->orderBy([$sortBy => $sortOrder])
    ->limit($limit)
    ->offset($offset)
    ->all();

// Log aktivitas
Yii::$app->db->createCommand(
    "INSERT INTO activities (title, content, created_by, created_at) 
     VALUES (:title, :content, :user_id, NOW())",
    [
        ':title' => 'Lihat Daftar Pegawai',
        ':content' => "User '{$user['nama']}' melihat daftar pegawai",
        ':user_id' => $user['id']
    ]
)->execute();

// Response
http_response_code(200);
echo json_encode([
    'status' => 'success',
    'data' => $data,
    'pagination' => [
        'total' => (int) $total,
        'page' => $page,
        'limit' => $limit,
        'total_pages' => ceil($total / $limit)
    ]
]);
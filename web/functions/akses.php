<?php

function cekAkses($modulFitur, $aksi = 'akses') {
    global $conn;
    
    $roleId = $_SESSION['id_role'] ?? 3;
    
    // Superadmin (role 1) selalu punya akses penuh
    if ($roleId == 1) {
        return true;
    }
    
    // Query cek akses
    $query = "SELECT akses, `create`, `read`, `update`, `delete` 
              FROM role_permission 
              WHERE id_role = ? AND modul_fitur = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('is', $roleId, $modulFitur);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();
    $stmt->close();
    
    if (!$data) {
        return false;
    }
    
    // Cek berdasarkan aksi
    switch ($aksi) {
        case 'akses':   return $data['akses'] == 1;
        case 'create':  return $data['create'] == 1;
        case 'read':    return $data['read'] == 1;
        case 'update':  return $data['update'] == 1;
        case 'delete':  return $data['delete'] == 1;
        default:        return $data['akses'] == 1;
    }
}

// Fungsi shortcut
function cekMenu($modul) { return cekAkses($modul, 'akses'); }
function cekCreate($modul) { return cekAkses($modul, 'create'); }
function cekRead($modul) { return cekAkses($modul, 'read'); }
function cekUpdate($modul) { return cekAkses($modul, 'update'); }
function cekDelete($modul) { return cekAkses($modul, 'delete'); }
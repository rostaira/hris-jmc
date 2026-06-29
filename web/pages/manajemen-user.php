<?php

require '../yii-init.php';

// Panggil fungsi auth
 $userData = checkAuth();
$this->data([
    'pageTitle' => 'Manajemen User',
    'menuActive' => 'Manajemen User',
    'subMenuActive' => 'Manajemen User',
    'breadcrumbs' => ['Manajemen User']
]);

require_once __DIR__ . '/../config.php';

$filterRole = $_GET['filterRole'] ?? '';
$kataKunci = $_GET['cari'] ?? '';

// 1. QUERY MANGGIL DATA USER JOIN DENGAN ROLENYA
$query = "SELECT u.id, u.nama, u.username, u.disabled, r.nama_role
          FROM user u LEFT JOIN user_role r ON u.id_role = r.id
          WHERE 1 = 1";

if(!empty($filterRole)){
    // FIX: Diubah ke u.id_role karena yang difilter adalah ID Rolenya, bukan ID Usernya
    $query .= " AND u.id_role = " . (int)$filterRole;
}

if(!empty($kataKunci)){
    $kataKunciAman = mysqli_real_escape_string($conn, $kataKunci);
    // FIX: Ditambahkan tanda '$' pada variabel $kataKunciAman kedua
    $query .= " AND (u.nama LIKE '%$kataKunciAman%' OR u.username LIKE '%$kataKunciAman%')";
}

$eksekusi = mysqli_query($conn, $query);
$data = [];

// Perulangan biar otomatis nambah
if ($eksekusi) {
    while ($row = mysqli_fetch_assoc($eksekusi)){
        $data[] = [
            'id' => $row['id'],
            'nama' => $row['nama'],
            'username' => $row['username'],
            'jabatan' => 'Staff', // Silakan sesuaikan jika ada kolom jabatan asli
            'departemen' => 'HRD', // Silakan sesuaikan jika ada kolom departemen asli
            'role' => $row['nama_role'] ?? 'No Role',
            'isActive' => $row['disabled'] == 0 ? true : false
        ];
    }
}

$rolesSelect = mysqli_query($conn, "SELECT id, nama_role FROM user_role");
$rolesModal = mysqli_query($conn, "SELECT id, nama_role FROM user_role");
?>

<?php $this->begin('style') ?>
<?php $this->end() ?>

<?php $this->begin('header_next') ?>
<div class="col-auto ms-auto d-print-none">
    <a href="#" class="btn btn-primary d-none d-sm-inline-block" data-bs-toggle="modal" data-bs-target="#modal-tambah">
        <i class="bi bi-plus"></i> Tambah Data
    </a>
</div>
<?php $this->end() ?>

<?php $this->begin('content') ?>
<div class="container-xl">
    <div class="card">
        <div class="card-header">
            <form action="index.php" method="GET" class="ms-auto d-flex gap-2">
                <input type="hidden" name="page" value="manajemen-user">
                
                <select name="filterRole" class="form-select" style="width:160px" onchange="this.form.submit()">
                    <option value="">Semua Role</option>
                    <?php if($rolesSelect): ?>
                        <?php mysqli_data_seek($rolesSelect, 0); ?>
                        <?php while($r = mysqli_fetch_assoc($rolesSelect)): ?>
                            <option value="<?= $r['id'] ?>" <?= $filterRole == $r['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($r['nama_role']) ?>
                            </option>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </select>
                
                <div class="input-group">
                    <input type="text" name="cari" class="form-control" placeholder="Cari data.." value="<?= htmlspecialchars($kataKunci)?>">
                    <button type="submit" class="btn btn-light"><i class="bi bi-search"></i></button>
                </div>
            </form> </div>

        <div class="table-responsive card-body p-0">
            <table class="table table-vcenter card-table table-striped">
                <thead>
                    <tr>
                        <th width="1%">No</th>
                        <th width="1%" class="text-center">Action</th>
                        <th>Nama Pengguna</th>
                        <th>Username</th>
                        <th>Jabatan</th>
                        <th>Departemen</th>
                        <th>Role</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $number = 1; ?>
                    <?php if(!empty($data)): ?>
                        <?php foreach ($data as $item): ?>
                            <tr>
                                <td class="text-center"><?= $number++ ?></td>
                                <td class="text-nowrap">
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="#" class="text-dark" data-bs-toggle="modal" data-bs-target="#modal-tambah">
                                            <i class="bi bi-pencil" data-bs-toggle="tooltip" title="Edit"></i>
                                        </a>
                                        <a href="#" class="text-danger" data-bs-toggle="modal" data-bs-target="#modal-confirm-delete">
                                            <i class="bi bi-trash" data-bs-toggle="tooltip" title="Hapus"></i>
                                        </a>
                                    </div>
                                </td>
                                <td><?= htmlspecialchars($item['nama']) ?></td>
                                <td><?= htmlspecialchars($item['username']) ?></td>
                                <td><?= htmlspecialchars($item['jabatan']) ?></td>
                                <td><?= htmlspecialchars($item['departemen']) ?></td>
                                <td><?= htmlspecialchars($item['role']) ?></td>
                                <td>
                                    <span class="badge bg-<?= $item['isActive'] ? 'success' : 'danger' ?>-lt">
                                        <?= $item['isActive'] ? 'Aktif' : 'Non-Aktif' ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">Data tidak ditemukan atau kosong.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <div class="card-footer d-flex align-items-center justify-content-between">
            <?php include 'partials/paginasi.php' ?>
        </div>
    </div>
</div>
<?php $this->end() ?>

<?php $this->begin('modal') ?>
<div class="modal fade modal-blur" id="modal-tambah" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Form Manajemen User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" />
                </div>
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" class="form-control" />
                </div>
                <div class="mb-3">
                    <label class="form-label">Jabatan</label>
                    <select class="form-select">
                        <option value="" selected disabled>Pilih terlebih dahulu</option>
                        <option value="">Programmer</option>
                        <option value="">System Analyst</option>
                        <option value="">Akuntan</option>
                        <option value="">Manager Produksi</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Departemen</label>
                    <select class="form-select">
                        <option value="" selected disabled>Pilih terlebih dahulu</option>
                        <option value="">Produksi</option>
                        <option value="">Finance</option>
                        <option value="">Direksi</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Role</label>
                    <select class="form-select">
                        <option value="" selected disabled>Pilih terlebih dahulu</option>
                        <?php if($rolesModal): ?>
                            <?php mysqli_data_seek($rolesModal, 0); ?>
                            <?php while($rm = mysqli_fetch_assoc($rolesModal)): ?>
                                <option value="<?= $rm['id'] ?>"><?= htmlspecialchars($rm['nama_role']) ?></option>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <div class="input-group mb-2">
                        <input type="password" class="form-control" />
                    </div>
                    <button type="button" class="btn btn-outline-secondary btn-sm">Generate Password</button>
                </div>
                <div>
                    <label class="form-label">Status</label>
                    <label class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" checked />
                        <span class="form-check-label">Aktif</span>
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">Kembali</button>
                <button type="button" class="btn btn-primary ms-auto"><i class="bi bi-check-lg me-1"></i> Simpan</button>
            </div>
        </div>
    </div>
</div>

<?php include 'partials/delete_modal.php' ?>
<?php $this->end() ?>

<?php $this->begin('script') ?>
<?php $this->end() ?>








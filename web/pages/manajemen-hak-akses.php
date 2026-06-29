<?php

require '../yii-init.php';

// Panggil fungsi auth
 $userData = checkAuth();
$this->data([
    'pageTitle' => 'Hak Akses',
    'menuActive' => 'Manajemen User',
    'subMenuActive' => 'Manajemen Role',
    'breadcrumbs' => ['Manajemen User', 'Role', 'Hak Akses']
]);

// memanggil koneksi database
require_once __DIR__ . '/../config.php';

$IDRoleAktif = $_GET['id'] ?? 1;

// ini buat manggil nama role sama deskripsi (modul/fitur) di database
$queryRole = "SELECT nama_role FROM user_role WHERE id = $IDRoleAktif";
$eksekusiRole = mysqli_query($conn, $queryRole);
$dataRole = mysqli_fetch_assoc($eksekusiRole);

//buat manggil semua data di tabel role_pemission
$query = "SELECT 
          modul_fitur AS modul,
          akses AS canAksesMenu,
          `create` AS canCreateMenu,
          `read`,
          `update`,
          `delete`
          FROM role_permission
          WHERE id_role = $IDRoleAktif";
$eksekusi = mysqli_query($conn, $query);
$data = [];

// perulangan biar otomatis nambah
while ($row = mysqli_fetch_assoc($eksekusi)){
    $row['canAksesMenu'] = (bool)$row['canAksesMenu'];
    $row['canCreateMenu'] = (bool)$row['canCreateMenu'];
    $row['read'] = (bool)$row['read'];
    $row['update'] = (bool)$row['update'];
    $row['delete'] = (bool)$row['delete'];

    $data[] = $row;
}

$roleLabels = [
    1 => 'Full Akses Sistem',
    2 => 'Akses Data Kepegawaian',
    3 => 'Full Akses Kepegawaian'
];

$roleLabel = $roleLabels[$IDRoleAktif] ?? 'Tidak Diketahui';

$number = 1;
?>


<?php $this->begin('style') ?>
<?php $this->end() ?>

<?php $this->begin('content') ?>
<div class="container-xl">
    <div class="card mb-3">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4 col-lg-3">
                    <label for="" class="form-label">Nama Role</label>
                    <input type="text" class="form-control" value="<?= $dataRole['nama_role'] ?? '' ?>" readonly disabled />
                </div>
                <div class="col-md-4 col-lg-3">
                    <label for="" class="form-label">Deskripsi</label>
                    <input type="text" class="form-control" value="<?= $roleLabel ?>" readonly disabled />
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
        </div>
        <div class="table-responsive card-body p-0">
            <table class="table table-vcenter">
                <thead>
                    <tr>
                        <th width="5">No</th>
                        <th>Modul/Fitur</th>
                        <th class="text-center">Akses</th>
                        <th class="text-center">Create</th>
                        <th>Read</th>
                        <th>Update</th>
                        <th>Delete</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($data as $item): ?>
                        <tr>
                            <td class="text-center">
                                <?= $number++ ?>
                            </td>
                            <td>
                                <?= $item['modul'] ?>
                            </td>
                            <td class="text-center">
                                <?= $item['canAksesMenu'] ? '<i class="bi bi-check-circle-fill text-success fs-3"></i>' : '<i class="bi bi-x-circle-fill text-danger fs-3"></i>' ?>
                            </td>
                            <td class="text-center">
                                <?= $item['canCreateMenu'] ? '<i class="bi bi-check-circle-fill text-success fs-3"></i>' : '<i class="bi bi-x-circle-fill text-danger fs-3"></i>' ?>
                            </td>
                            <td>
                                <?= $item['read'] ?>
                            </td>
                            <td>
                                <?= $item['update'] ?>
                            </td>
                            <td>
                                <?= $item['delete'] ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="card-footer d-flex align-items-center">
            <?php include 'partials/paginasi.php' ?>
        </div>
    </div>
</div>
<?php $this->end() ?>


<?php $this->begin('modal') ?>
<?php $this->end() ?>

<?php $this->begin('script') ?>
<?php $this->end() ?>








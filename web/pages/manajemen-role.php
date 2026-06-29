<?php

require '../yii-init.php';

// Panggil fungsi auth
 $userData = checkAuth();
$this->data([
    'pageTitle' => 'Manajemen Role',
    'menuActive' => 'Manajemen User',
    'subMenuActive' => 'Manajemen Role',
    'breadcrumbs' => ['Manajemen User', 'Role']
]);

require_once __DIR__ . '/../config.php';

$filterID = $_GET['filterID'] ?? '';
$kataKunci = $_GET['cari'] ?? '';

$roleLabels = [
    1 => 'Full Akses Sistem',
    2 => 'Akses Data Kepegawaian',
    3 => 'Full Akses Kepegawaian'
];

// ini buat manggil nama role sama deskripsi (modul/fitur) di database
$query = "SELECT id, nama_role AS role, '' AS deskripsi FROM user_role WHERE 1 = 1";

if(!empty($filterID)){
    $query .= " AND id = " . (int)$filterID;
}

if(!empty($kataKunci)){
    $kataKunciAman = mysqli_real_escape_string($conn, $kataKunci);
    $query .= " AND nama_role LIKE '%$kataKunciAman%'";
}
$eksekusi = mysqli_query($conn, $query);
$data = [];

// perulangan biar otomatis nambah
while ($row = mysqli_fetch_assoc($eksekusi)){
    $data[] = $row;
}

$queryAllRoles = "SELECT id, nama_role FROM user_role";
$eksekusiAllRoles = mysqli_query($conn, $queryAllRoles);
?>


<?php $this->begin('style') ?>
<?php $this->end() ?>

<?php $this->begin('content') ?>
<div class="container-xl">
    <div class="card">
        <div class="card-header">
            <form action="index.php" method="GET" class="ms-auto d-flex gap-2">
                <input type="hidden" name="page" value="manajemen-role">
                <!-- Filter Role -->
                <select name="filterID" class="form-select" style="width: 180px" onchange="this.form.submit()">
                    <option value="">Semua Role</option>
                    <?php while($roleOpt = mysqli_fetch_assoc($eksekusiAllRoles)): ?>
                        <option value="<?= $roleOpt['id'] ?>" <?= $filterID == $roleOpt['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($roleOpt['nama_role']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>

                <!-- Cari Data -->
                <div class="input-group">
                    <input type="text" class="form-control" placeholder="Cari data.." value="<?= htmlspecialchars($kataKunci) ?>">
                    <button type="submit" class="btn"><i class="bi bi-search"></i></button>
                </div>

                <?php if(!empty($filterID) || !empty($kataKunci)): ?>
                    <a href="?page=manajemen-role" class="btn btn-light" title="Reset"><i class="bi bi-x-circle"></i></a>
                <?php endif; ?>
            </form>
        </div>
        <div class="table-responsive card-body p-0">
            <table class="table table-vcenter">
                <thead>
                    <tr>
                        <th width="5">No</th>
                        <th>Role</th>
                        <th>Deskripsi</th>
                        <th class="text-center w-1">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $number = 1 ?>
                    <?php foreach ($data as $item): ?>
                        <tr>
                            <td class="text-center">
                                <?= $number++ ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($item['role']) ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($roleLabels[$item['id']] ?? 'Tidak Diketahui') ?>
                            </td>
                            <td>
                                <a href="?page=manajemen-hak-akses&id=<?= $item['id'] ?>" class="btn btn-primary btn-sm">Hak Akses</a>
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








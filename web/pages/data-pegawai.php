<?php
require '../yii-init.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

$userData = checkAuth();

$this->data([
    'pageTitle' => 'Data Pegawai',
    'menuActive' => 'Data Pegawai',
    'breadcrumbs' => ['Data Pegawai']
]);

require_once __DIR__ . '/../config.php';

// Ambil data filter dari URL jika ada
$filterJabatan = $_GET['filterJabatan'] ?? '';
$filterKontrak = $_GET['filterKontrak'] ?? '';
$kataKunci = $_GET['cari'] ?? '';

// Query dasar mengambil data pegawai
$query = "SELECT p.nip, p.nama_pegawai, p.tanggal_masuk, p.usia, md.nama AS nama_jabatan
          FROM pegawai p 
          LEFT JOIN master_data md ON p.id_jabatan = md.id
          WHERE p.status = 'Aktif'";

if (!empty($filterJabatan)) {
    $query .= " AND p.id_jabatan = " . (int)$filterJabatan;
}

if (!empty($kataKunci)) {
    $kataKunciAman = mysqli_real_escape_string($conn, $kataKunci);
    $query .= " AND (p.nama_pegawai LIKE '%$kataKunciAman%' OR p.nip LIKE '%$kataKunciAman%')";
}

$query .= " ORDER BY p.created_at DESC";
$eksekusi = mysqli_query($conn, $query);

$data = [];
if ($eksekusi) {
    while ($row = mysqli_fetch_assoc($eksekusi)) {
        // Menghitung Masa Kerja Kasar berdasarkan tahun tanggal masuk
        $tahunMasuk = date('Y', strtotime($row['tanggal_masuk']));
        $tahunSekarang = date('Y');
        $masaKerja = ($tahunSekarang - $tahunMasuk) . ' Tahun';
        if (($tahunSekarang - $tahunMasuk) <= 0) { $masaKerja = 'Baru Masuk'; }

        $data[] = [
            'nip' => $row['nip'],
            'nama' => $row['nama_pegawai'],
            'jabatan' => $row['nama_jabatan'] ?? 'Belum Diatur',
            'tanggalMasuk' => date('d M Y', strtotime($row['tanggal_masuk'])),
            'masaKerja' => $masaKerja,
        ];
    }
}

$listJabatan = mysqli_query($conn, "SELECT id, nama FROM master_data WHERE tipe = 'jabatan' ORDER BY nama");
?>

<?php $this->begin('style') ?>
<?php $this->end() ?>

<?php $this->begin('header_next') ?>
<div class="col-auto ms-auto d-print-none">
    <a href="?page=data-pegawai-tambah" class="btn btn-primary d-none d-sm-inline-block">
        <i class="bi bi-plus"></i> Tambah Data
    </a>
</div>
<?php $this->end() ?>

<?php $this->begin('content') ?>
<div class="container-xl">
    <div class="card">
        <div class="card-header">
            <form action="index.php" method="GET" class="ms-auto d-flex gap-2">
                <input type="hidden" name="page" value="data-pegawai">

                <select name="filterJabatan" class="form-select" style="width: 180px" onchange="this.form.submit()">
                    <option value="">Semua Jabatan</option>
                    <?php while($j = mysqli_fetch_assoc($listJabatan)): ?>
                        <option value="<?= $j['id'] ?>" <?= $filterJabatan == $j['id'] ? 'selected' : '' ?>><?= htmlspecialchars($j['nama']) ?></option>
                    <?php endwhile; ?>
                </select>

                <div class="input-group">
                    <input type="text" name="cari" class="form-control" placeholder="Cari data.." value="<?= htmlspecialchars($kataKunci) ?>">
                    <button type="submit" class="btn btn-light"><i class="bi bi-search"></i></button>
                </div>
            </form>
        </div>
        <div class="table-responsive card-body p-0">
            <table class="table table-vcenter card-table table-striped">
                <thead>
                    <tr>
                        <th width="5">No</th>
                        <th width="15" class="text-center">Aksi</th>
                        <th>NIP</th>
                        <th>Nama</th>
                        <th>Jabatan</th>
                        <th>Tanggal Masuk</th>
                        <th>Masa Kerja</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $number = 1 ?>
                    <?php foreach ($data as $item): ?>
                        <tr>
                            <td class="text-center"><?= $number++ ?></td>
                            <td class="text-nowrap">
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="?page=data-pegawai-tambah&id=<?= $item['nip'] ?>" class="text-dark">
                                        <i class="bi bi-pencil" data-bs-toggle="tooltip" title="Edit"></i>
                                    </a>

                                    <a href="?page=data-pegawai-detail&id=<?= $item['nip'] ?>" class="text-dark">
                                        <i class="bi bi-file-text" data-bs-toggle="tooltip" title="Detail"></i>
                                    </a>

                                    <a href="#" class="text-danger" data-bs-toggle="modal" data-bs-target="#modal-confirm-delete">
                                        <i class="bi bi-trash" data-bs-toggle="tooltip" title="Hapus"></i>
                                    </a>
                                </div>
                            </td>
                            <td><?= htmlspecialchars($item['nip']) ?></td>
                            <td><?= htmlspecialchars($item['nama']) ?></td>
                            <td><?= htmlspecialchars($item['jabatan']) ?></td>
                            <td><?= $item['tanggalMasuk'] ?></td>
                            <td><?= $item['masaKerja'] ?></td>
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
<?php include 'partials/delete_modal.php' ?>
<?php $this->end() ?>

<?php $this->begin('script') ?>
<?php $this->end() ?>
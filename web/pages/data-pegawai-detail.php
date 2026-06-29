<?php

require '../yii-init.php';

// Panggil fungsi auth
 $userData = checkAuth();
require_once __DIR__ . '/../config.php';

// Ambil NIP dari URL parameter
$nipPegawai = $_GET['id'] ?? '';

$pegawai = null;

if (!empty($nipPegawai)) {
    // Query untuk mengambil detail data diri dan kepegawaian
    $query = "SELECT p.*, j.nama AS nama_jabatan, d.nama AS nama_departemen, k.nama AS nama_kecamatan
              FROM pegawai p
              LEFT JOIN master_data j ON p.id_jabatan = j.id
              LEFT JOIN master_data d ON p.id_departemen = d.id
              LEFT JOIN master_data k ON p.id_kecamatan = k.id
              WHERE p.nip = ? LIMIT 1";
              
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $nipPegawai);
    $stmt->execute();
    $result = $stmt->get_result();
    $pegawai = $result->fetch_assoc();
    $stmt->close();
}

// Redirect kembali jika data pegawai tidak ditemukan di sistem
if (!$pegawai) {
    header("Location: index.php?page=data-pegawai");
    exit();
}

$this->data([
    'pageTitle' => 'Detail Data Pegawai',
    'menuActive' => 'Data Pegawai',
    'breadcrumbs' => ['Data Pegawai', 'Detail Data']
]);
?>

<?php $this->begin('style') ?>
<style>
    .foto-ptofil {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        object-fit: cover;
    }
</style>
<?php $this->end() ?>

<?php $this->begin('content') ?>
<div class="container-xl">
    <div class="row g-3">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Data Diri</h3>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-12">
                            <div class="row align-items-center">
                                <div class="col-auto">
                                    <?php $foto = !empty($pegawai['foto_pegawai']) ? $pegawai['foto_pegawai'] : 'default.jpg'; ?>
                                    <img src="./assets/images/pegawai/<?= $foto ?>" alt="Profil" class="foto-ptofil" />
                                </div>

                                <div class="col">
                                    <div class="datagrid-item mb-3">
                                        <div class="datagrid-title fw-bold text-muted">NIP</div>
                                        <div class="datagrid-content fs-3"><?= htmlspecialchars($pegawai['nip']) ?></div>
                                    </div>

                                    <div class="datagrid-item">
                                        <div class="datagrid-title fw-bold text-muted">Nama Lengkap</div>
                                        <div class="datagrid-content fs-3"><?= htmlspecialchars($pegawai['nama_pegawai']) ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="datagrid-item">
                                <div class="datagrid-title fw-bold text-muted">Email</div>
                                <div class="datagrid-content"><?= htmlspecialchars($pegawai['email'] ?? '-') ?></div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="datagrid-item">
                                <div class="datagrid-title fw-bold text-muted">Nomor HP</div>
                                <div class="datagrid-content"><?= htmlspecialchars($pegawai['nomor_hp'] ?? '-') ?></div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="datagrid-item">
                                <div class="datagrid-title fw-bold text-muted">Tempat Lahir</div>
                                <div class="datagrid-content"><?= htmlspecialchars($pegawai['tempat_lahir'] ?? '-') ?></div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="datagrid-item">
                                <div class="datagrid-title fw-bold text-muted">Tanggal Lahir</div>
                                <div class="datagrid-content">
                                    <?= !empty($pegawai['tanggal_lahir']) ? date('d F Y', strtotime($pegawai['tanggal_lahir'])) : '-' ?>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="datagrid-item">
                                <div class="datagrid-title fw-bold text-muted">Usia</div>
                                <div class="datagrid-content"><?= htmlspecialchars($pegawai['usia'] ?? '0') ?> Tahun</div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="datagrid-item">
                                <div class="datagrid-title fw-bold text-muted">Status Pernikahan</div>
                                <div class="datagrid-content" style="text-transform: capitalize;"><?= htmlspecialchars($pegawai['status_kawin']) ?></div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="datagrid-item">
                                <div class="datagrid-title fw-bold text-muted">Alamat Lengkap</div>
                                <div class="datagrid-content"><?= nl2br(htmlspecialchars($pegawai['alamat_lengkap'] ?? '-')) ?></div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="datagrid-item">
                                <div class="datagrid-title fw-bold text-muted">Kecamatan</div>
                                <div class="datagrid-content"><?= htmlspecialchars($pegawai['nama_kecamatan'] ?? '-') ?></div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="datagrid-item">
                                <div class="datagrid-title fw-bold text-muted">Jumlah Anak</div>
                                <div class="datagrid-content"><?= htmlspecialchars($pegawai['jumlah_anak']) ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="card-header">
                        <h3 class="card-title">Data Kepegawaian</h3>
                    </div>
                    <div class="card-body">
                        <div class="row g-4">
                            <div class="col-12">
                                <div class="datagrid-item">
                                    <div class="datagrid-title fw-bold text-muted">Tanggal Masuk</div>
                                    <div class="datagrid-content">
                                        <?= date('d F Y', strtotime($pegawai['tanggal_masuk'])) ?>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="datagrid-item">
                                    <div class="datagrid-title fw-bold text-muted">Jabatan / Jenis Kontrak</div>
                                    <div class="datagrid-content"><?= htmlspecialchars($pegawai['nama_jabatan'] ?? 'Belum Diatur') ?></div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="datagrid-item">
                                    <div class="datagrid-title fw-bold text-muted">Departemen</div>
                                    <div class="datagrid-content"><?= htmlspecialchars($pegawai['nama_departemen'] ?? 'Belum Diatur') ?></div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="datagrid-item">
                                    <div class="datagrid-title fw-bold text-muted">Status</div>
                                    <div class="datagrid-content">
                                        <span class="badge bg-<?= $pegawai['status'] === 'Aktif' ? 'success' : 'danger' ?>-lt">
                                            <?= htmlspecialchars($pegawai['status']) ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0 d-flex mt-auto">
                    <div class="ms-auto">
                        <a href="?page=data-pegawai" class="btn btn-outline-primary">
                            Kembali ke List
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $this->end() ?>

<?php $this->begin('modal') ?>
<?php $this->end() ?>

<?php $this->begin('script') ?>
<?php $this->end() ?>








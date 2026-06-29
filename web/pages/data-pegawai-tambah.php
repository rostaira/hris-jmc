<?php

require '../yii-init.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

$userData = checkAuth();
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../functions/log_activity.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $nip = trim($_POST['nip'] ?? '');
    $nama_pegawai = trim($_POST['nama_pegawai'] ?? '');
    $gender = $_POST['gender'] ?? '';
    $email = trim($_POST['email'] ?? '');
    $nomor_hp = trim($_POST['nomor_hp'] ?? '');
    $tempat_lahir = trim($_POST['tempat_lahir'] ?? '');
    $id_kecamatan = !empty($_POST['id_kecamatan']) ? (int)$_POST['id_kecamatan'] : null;
    $alamat_lengkap = trim($_POST['alamat_lengkap'] ?? '');
    $jarak_rumah_kantor = !empty($_POST['jarak_rumah_kantor']) ? (int)$_POST['jarak_rumah_kantor'] : 0;
    $tanggal_lahir = $_POST['tanggal_lahir'] ?? null;
    $status_kawin = $_POST['status_kawin'] ?? 'tidak kawin';
    $jumlah_anak = !empty($_POST['jumlah_anak']) ? (int)$_POST['jumlah_anak'] : 0;
    $tanggal_masuk = $_POST['tanggal_masuk'] ?? date('Y-m-d');
    $id_jabatan = !empty($_POST['id_jabatan']) ? (int)$_POST['id_jabatan'] : null;
    $id_departemen = !empty($_POST['id_departemen']) ? (int)$_POST['id_departemen'] : null;
    $usia = !empty($_POST['usia']) ? (int)$_POST['usia'] : 0;
    $status = isset($_POST['status']) && $_POST['status'] == 'Aktif' ? 'Aktif' : 'Nonaktif';

    // Validasi
    $errors = [];
    if (empty($nip)) $errors[] = "NIP wajib diisi";
    if (empty($nama_pegawai)) $errors[] = "Nama pegawai wajib diisi";
    if (empty($gender)) $errors[] = "Gender wajib dipilih";
    if (empty($id_jabatan)) $errors[] = "Jabatan wajib dipilih";

    if (!empty($errors)) {
        $_SESSION['form_errors'] = $errors;
        $_SESSION['form_data'] = $_POST;
        header('Location: ?page=data-pegawai-tambah');
        exit();
    }

    // Upload Foto
    $foto_pegawai = 'default.jpg';
    if (isset($_FILES['foto_pegawai']) && $_FILES['foto_pegawai']['error'] == 0) {
        $target_dir = __DIR__ . '/../assets/images/pegawai/';
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        $file_ext = pathinfo($_FILES['foto_pegawai']['name'], PATHINFO_EXTENSION);
        $foto_pegawai = $nip . '.' . $file_ext;
        $target_file = $target_dir . $foto_pegawai;
        if (getimagesize($_FILES['foto_pegawai']['tmp_name']) !== false) {
            move_uploaded_file($_FILES['foto_pegawai']['tmp_name'], $target_file);
        }
    }

    // INSERT (tanpa status_kawin dulu)
    $sql = "INSERT INTO pegawai (
        nip, nama_pegawai, gender, email, nomor_hp, tempat_lahir,
        id_kecamatan, alamat_lengkap, jarak_rumah_kantor,
        tanggal_lahir, status_kawin, jumlah_anak,
        tanggal_masuk, id_jabatan, id_departemen, usia, status, foto_pegawai
    ) VALUES (
        ?, ?, ?, ?, ?, ?,
        ?, ?, ?,
        ?, ?, ?,
        ?, ?, ?, ?, ?, ?
    )";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        'ssssssisssisssiiss',
        $nip, $nama_pegawai, $gender, $email, $nomor_hp, $tempat_lahir,
        $id_kecamatan, $alamat_lengkap, $jarak_rumah_kantor,
        $tanggal_lahir, $status_kawin, $jumlah_anak,
        $tanggal_masuk, $id_jabatan, $id_departemen, $usia, $status, $foto_pegawai
    );

    if ($stmt->execute()) {
        logCreate($_SESSION['user_id'], 'Pegawai', $_POST, $userData['nama'] ?? '');
        $_SESSION['success_message'] = "Data pegawai berhasil ditambahkan!";
        header('Location: ?page=data-pegawai');
        exit();
    } else {
        $_SESSION['form_errors'] = ['Gagal: ' . $stmt->error];
        $_SESSION['form_data'] = $_POST;
        header('Location: ?page=data-pegawai-tambah');
        exit();
    }
}

$this->data([
    'pageTitle' => 'Tambah Data Pegawai',
    'menuActive' => 'Data Pegawai',
    'breadcrumbs' => ['Data Pegawai', 'Tambah Data']
]);

$listKecamatan = $conn->query("SELECT id, kecamatan FROM master_wilayah ORDER BY kecamatan ASC");
$listJabatan   = $conn->query("SELECT id, nama FROM master_data WHERE tipe = 'jabatan' ORDER BY nama ASC");
$listDepartemen = $conn->query("SELECT id, nama FROM master_data WHERE tipe = 'departemen' ORDER BY nama ASC");
?>

<?php $this->begin('style') ?>
<style>
    .foto-ptofil { width: 100px; height: 100px; border-radius: 50%; object-fit: cover; }
    .cursor-pointer { cursor: pointer; }
</style>
<?php $this->end() ?>

<?php $this->begin('content') ?>
<div class="container-xl">
    <form action="" method="POST" enctype="multipart/form-data">
        <div class="row g-3">
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header"><h3 class="card-title">Data Diri</h3></div>
                    <div class="card-body">
                        <div class="row g-4">
                            <div class="col-12">
                                <div class="row align-items-center">
                                    <div class="col-auto text-center">
                                        <img src="../assets/images/pegawai/default.jpg" id="preview-foto" alt="Profile" class="foto-ptofil mb-2 d-block mx-auto" />
                                        <label for="unggah-foto" class="btn btn-sm btn-outline-primary cursor-pointer">Pilih Foto</label>
                                        <input id="unggah-foto" name="foto_pegawai" type="file" accept="image/*" hidden onchange="previewImage(this)" />
                                    </div>
                                    <div class="col">
                                        <div class="mb-3">
                                            <label class="form-label required">NIP</label>
                                            <input type="text" name="nip" class="form-control" required placeholder="Masukkan NIP..." />
                                        </div>
                                        <div>
                                            <label class="form-label required">Nama Lengkap</label>
                                            <input type="text" name="nama_pegawai" class="form-control" required placeholder="Masukkan nama..." />
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label required">Gender</label>
                                <select name="gender" class="form-select" required>
                                    <option value="" selected disabled>Pilih gender</option>
                                    <option value="Laki-Laki">Laki-Laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" placeholder="contoh@perusahaan.com" />
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Nomor HP</label>
                                <input type="text" name="nomor_hp" class="form-control" placeholder="08xxxxxxxxxx" />
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Tempat Lahir</label>
                                <input type="text" name="tempat_lahir" class="form-control" placeholder="Kota/Kabupaten" />
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Tanggal Lahir</label>
                                <input type="date" name="tanggal_lahir" id="tanggal_lahir" class="form-control" onchange="hitungUsia(this.value)" />
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Usia</label>
                                <input type="number" name="usia" id="display-usia" class="form-control" readonly value="0" />
                            </div>

                            <div class="col-12">
                                <label class="form-label">Alamat Lengkap</label>
                                <textarea name="alamat_lengkap" class="form-control" rows="2" placeholder="Nama jalan, nomor rumah..."></textarea>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Kecamatan</label>
                                <select name="id_kecamatan" class="form-select">
                                    <option value="" selected disabled>Pilih kecamatan</option>
                                    <?php while($k = $listKecamatan->fetch_assoc()): ?>
                                        <option value="<?= $k['id'] ?>"><?= htmlspecialchars($k['kecamatan']) ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>

                            <div class="col-md-8">
                                <label class="form-label">Jarak Rumah ke Kantor (Km)</label>
                                <input type="number" name="jarak_rumah_kantor" min="0" max="127" class="form-control" />
                            </div>

                            <div class="col-md-6">
                                <div class="form-label">Status Pernikahan</div>
                                <div>
                                    <label class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="status_kawin" value="tidak kawin" checked />
                                        <span class="form-check-label">Belum Menikah</span>
                                    </label>
                                    <label class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="status_kawin" value="kawin" />
                                        <span class="form-check-label">Menikah</span>
                                    </label>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Jumlah Anak</label>
                                <input type="number" name="jumlah_anak" min="0" max="20" class="form-control" value="0" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card h-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="card-header"><h3 class="card-title">Data Kepegawaian</h3></div>
                        <div class="card-body">
                            <div class="row g-4">
                                <div class="col-12">
                                    <label class="form-label">Tanggal Masuk</label>
                                    <input type="date" name="tanggal_masuk" class="form-control" value="<?= date('Y-m-d') ?>" />
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label required">Jabatan</label>
                                    <select name="id_jabatan" class="form-select" required>
                                        <option value="" selected disabled>Pilih jabatan</option>
                                        <?php while($j = $listJabatan->fetch_assoc()): ?>
                                            <option value="<?= $j['id'] ?>"><?= htmlspecialchars($j['nama']) ?></option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Departemen</label>
                                    <select name="id_departemen" class="form-select">
                                        <option value="" selected disabled>Pilih departemen</option>
                                        <?php while($d = $listDepartemen->fetch_assoc()): ?>
                                            <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['nama']) ?></option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Status Pegawai</label>
                                    <label class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="status" value="Aktif" checked />
                                        <span class="form-check-label">Aktif Bekerja</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer bg-transparent border-0 d-flex mt-auto">
                        <div class="d-flex gap-2 ms-auto">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Simpan Pegawai</button>
                            <a href="?page=data-pegawai" class="btn btn-outline-secondary">Kembali</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
<?php $this->end() ?>
<?php unset($_SESSION['form_data']); ?>

<?php $this->begin('script') ?>
<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('preview-foto').src = e.target.result;
        }
        reader.readAsDataURL(input.files[0]);
    }
}

function hitungUsia(birthDateString) {
    if(!birthDateString) return;
    var today = new Date();
    var birthDate = new Date(birthDateString);
    var age = today.getFullYear() - birthDate.getFullYear();
    var m = today.getMonth() - birthDate.getMonth();
    if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) {
        age--;
    }
    document.getElementById('display-usia').value = age;
}
</script>
<?php $this->end() ?>
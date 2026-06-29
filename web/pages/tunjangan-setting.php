<?php

require '../yii-init.php';

// Panggil fungsi auth
 $userData = checkAuth();
$this->data([
    'pageTitle' => 'Setting Tunjangan Transport',
    'menuActive' => 'Tunjangan',
    'subMenuActive' => 'Setting Tunjangan Transport',
    'breadcrumbs' => ['Tunjangan', 'Setting Tunjangan Transport']
]);

require_once __DIR__ . '/../config.php';

$pesanSukses = false;
$pesanError = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tarifRaw = $_POST['base_fare'] ?? '0'; 
    $base_fare = (float) preg_replace('/\D/', '', $tarifRaw);
    
    $berlaku_mulai = $_POST['berlaku_mulai'] ?? '';
    $min_km = (int) ($_POST['min_km'] ?? 5);
    $max_km = (int) ($_POST['max_km'] ?? 25);
    $timestamp = date('Y-m-d H:i:s');

    // Validasi
    $errors = [];
    if ($base_fare <= 0) {
        $errors[] = 'Tarif per KM harus lebih dari 0';
    }
    if (empty($berlaku_mulai)) {
        $errors[] = 'Tanggal berlaku mulai harus diisi';
    }
    if ($min_km >= $max_km) {
        $errors[] = 'Minimum KM harus kurang dari Maksimum KM';
    }
    if ($min_km < 0 || $max_km < 0) {
        $errors[] = 'KM tidak boleh negatif';
    }

    if (empty($errors) && $base_fare > 0 && !empty($berlaku_mulai)) {
        // Nonaktifkan semua setting yang aktif
        $conn->query("UPDATE setting_tunjangan SET is_active = 0 WHERE is_active = 1");
        
        // Hapus data dengan tanggal sama (untuk menghindari duplikat)
        $conn->query("DELETE FROM setting_tunjangan WHERE berlaku_mulai = '" . mysqli_real_escape_string($conn, $berlaku_mulai) . "'");

        // Simpan setting baru dengan is_active = 1
        $stmtSave = $conn->prepare("INSERT INTO setting_tunjangan (base_fare, min_km, max_km, berlaku_mulai, is_active, created_at) VALUES (?, ?, ?, ?, 1, ?)");
        $stmtSave->bind_param("diiss", $base_fare, $min_km, $max_km, $berlaku_mulai, $timestamp);
        
        if ($stmtSave->execute()) {
            $pesanSukses = true;
        } else {
            $pesanError = true;
        }
        $stmtSave->close();
    } else {
        $pesanError = true;
        $errorMessages = $errors;
    }
}

// Ambil data setting terakhir yang aktif
$queryGet = $conn->query("SELECT * FROM setting_tunjangan WHERE is_active = 1 ORDER BY berlaku_mulai DESC, id DESC LIMIT 1");
$currentSetting = $queryGet->fetch_assoc();

// Jika tidak ada yang aktif, ambil yang terbaru
if (!$currentSetting) {
    $queryGet = $conn->query("SELECT * FROM setting_tunjangan ORDER BY berlaku_mulai DESC, id DESC LIMIT 1");
    $currentSetting = $queryGet->fetch_assoc();
}

$currentFare = $currentSetting['base_fare'] ?? 5000; 
$currentFareFormatted = $currentFare ? number_format($currentFare, 0, ',', '.') : '5.000';
$currentMulai = $currentSetting['berlaku_mulai'] ?? date('Y-m-d');
$currentMin = $currentSetting['min_km'] ?? 5;
$currentMax = $currentSetting['max_km'] ?? 25;

// Ambil history setting untuk ditampilkan
$historyQuery = $conn->query("SELECT * FROM setting_tunjangan ORDER BY berlaku_mulai DESC, id DESC LIMIT 10");
$historySettings = [];
if ($historyQuery) {
    while ($row = $historyQuery->fetch_assoc()) {
        $historySettings[] = $row;
    }
}
?>

<?php $this->begin('content') ?>
<div class="container-xl">
    <div class="row">
        <div class="col-md-8">
            <!-- Alert Sukses -->
            <?php if ($pesanSukses): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> 
                    Pengaturan tarif berhasil disimpan! Setting aktif mulai <?= date('d F Y', strtotime($berlaku_mulai ?? $currentMulai)) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Alert Error -->
            <?php if ($pesanError && isset($errorMessages)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <strong>Gagal menyimpan:</strong>
                    <ul class="mb-0 mt-1">
                        <?php foreach ($errorMessages as $error): ?>
                            <li><?= $error ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Form Setting -->
            <form action="" method="POST" class="card">
                <div class="card-header">
                    <h4 class="card-title">
                        <i class="bi bi-gear me-2"></i> Pengaturan Tunjangan Transport
                    </h4>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Tarif per KM (Base Fare)</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="text" id="display-tarif" name="base_fare" class="form-control text-end" placeholder="0" value="<?= $currentFareFormatted ?>" required />
                                <span class="input-group-text">/ km</span>
                            </div>
                            <small class="text-muted">Tarif dasar per kilometer perjalanan</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Berlaku Mulai</label>
                            <input type="date" name="berlaku_mulai" class="form-control" value="<?= $currentMulai ?>" required />
                            <small class="text-muted">Tanggal efektif pengaturan ini berlaku</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Minimum Kilometer</label>
                            <div class="input-group">
                                <input type="number" min="0" name="min_km" class="form-control text-end" value="<?= $currentMin ?>" required />
                                <span class="input-group-text">km</span>
                            </div>
                            <small class="text-muted">Jarak minimal untuk mendapat tunjangan</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Maksimum Kilometer</label>
                            <div class="input-group">
                                <input type="number" min="0" name="max_km" class="form-control text-end" value="<?= $currentMax ?>" required />
                                <span class="input-group-text">km</span>
                            </div>
                            <small class="text-muted">Jarak maksimal yang mendapat tunjangan</small>
                        </div>
                    </div>

                    <!-- Info Setting Aktif -->
                    <div class="mt-3 p-3 bg-light rounded">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-info-circle text-primary me-2 fs-4"></i>
                            <div>
                                <strong>Setting Aktif:</strong>
                                Rp <?= number_format($currentFare, 0, ',', '.') ?> / km,
                                Min <?= $currentMin ?> km,
                                Max <?= $currentMax ?> km
                                <br>
                                <small class="text-muted">
                                    Berlaku mulai: <?= date('d F Y', strtotime($currentMulai)) ?>
                                    <?php if ($currentSetting && $currentSetting['is_active'] ?? 0): ?>
                                        <span class="badge bg-success ms-2">Aktif</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning ms-2">Tidak Aktif</span>
                                    <?php endif; ?>
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i> Simpan Pengaturan
                    </button>
                    <a href="?page=tunjangan-transport" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                    <button type="reset" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                    </button>
                </div>
            </form>
        </div>

        <!-- History Setting -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">
                        <i class="bi bi-clock-history me-2"></i> History Setting
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        <?php if (empty($historySettings)): ?>
                            <div class="list-group-item text-muted text-center py-3">
                                <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                Belum ada history setting
                            </div>
                        <?php else: ?>
                            <?php foreach ($historySettings as $history): ?>
                                <div class="list-group-item">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <small class="text-muted d-block">
                                                <?= date('d F Y', strtotime($history['berlaku_mulai'])) ?>
                                            </small>
                                            <span class="fw-bold">
                                                Rp <?= number_format($history['base_fare'], 0, ',', '.') ?>
                                            </span>
                                            <span class="text-muted ms-2">
                                                (Min <?= $history['min_km'] ?> / Max <?= $history['max_km'] ?>)
                                            </span>
                                        </div>
                                        <?php if ($history['is_active'] ?? 0): ?>
                                            <span class="badge bg-success">Aktif</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Tidak Aktif</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const displayInput = document.getElementById('display-tarif');
    
    // Format angka saat input
    displayInput.addEventListener('input', function() {
        let value = this.value.replace(/\D/g, '');
        this.value = value ? new Intl.NumberFormat('id-ID').format(value) : '';
    });

    // Validasi min_km < max_km
    const minInput = document.querySelector('input[name="min_km"]');
    const maxInput = document.querySelector('input[name="max_km"]');
    
    function validateKm() {
        const min = parseInt(minInput.value) || 0;
        const max = parseInt(maxInput.value) || 0;
        
        if (min >= max && max > 0) {
            maxInput.setCustomValidity('Maksimum KM harus lebih besar dari Minimum KM');
        } else {
            maxInput.setCustomValidity('');
        }
    }
    
    minInput.addEventListener('change', validateKm);
    maxInput.addEventListener('change', validateKm);
});
</script>
<?php $this->end() ?>








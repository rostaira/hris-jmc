<?php

require '../yii-init.php';

// Panggil fungsi auth
 $userData = checkAuth();
require_once __DIR__ . '/../config.php';

$bulan = $_GET['bulan'] ?? date('m');
$tahun = $_GET['tahun'] ?? date('Y');

function customRoundKm($km) {
    $fraction = $km - floor($km);
    return ($fraction >= 0.5) ? (int) ceil($km) : (int) floor($km);
}

$namaBulanList = ['01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April','05'=>'Mei','06'=>'Juni','07'=>'Juli','08'=>'Agustus','09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember'];
$namaBulanSkarang = $namaBulanList[$bulan] ?? 'Januari';

function getSettingByPeriod($conn, $bulan, $tahun) {
    $tglAkhir = date("Y-m-t", strtotime("$tahun-$bulan-01"));
    
    $query = "SELECT base_fare, min_km, max_km 
              FROM setting_tunjangan 
              WHERE berlaku_mulai <= ? 
              ORDER BY berlaku_mulai DESC 
              LIMIT 1";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $tglAkhir);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result && $result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    
    return ['base_fare' => 75000, 'min_km' => 5, 'max_km' => 25];
}

$sortField = $_GET['sort'] ?? 'nama_pegawai';
$sortOrder = $_GET['order'] ?? 'ASC';
$nextOrder = ($sortOrder === 'ASC') ? 'DESC' : 'ASC';

$allowedSortFields = [
    'nama_pegawai' => 'p.nama_pegawai', 
    'km' => 't.km_dihitung', 
    'hari' => 't.hari_masuk', 
    'nominal' => 't.nominal'
];
$orderByClause = $allowedSortFields[$sortField] ?? 'p.nama_pegawai';

// ============================================================
// PROSES HITUNG TUNJANGAN
// ============================================================
if (isset($_POST['aksi_hitung'])) {
    
    $setting = getSettingByPeriod($conn, $bulan, $tahun);
    $base_fare = $setting['base_fare'];
    $min_km = $setting['min_km'];
    $max_km = $setting['max_km'];
    
    // Hapus data lama
    $conn->query("DELETE FROM tunjangan WHERE nama_tunjangan = 'Tunjangan Transport' AND bulan = '$namaBulanSkarang' AND tahun = $tahun");
    
    // Ambil semua Manager AKTIF
    $queryPegawai = "SELECT p.id, p.nama_pegawai, p.jarak_rumah_kantor 
                     FROM pegawai p 
                     LEFT JOIN master_data md ON p.id_jabatan = md.id 
                     WHERE p.status = 'Aktif' 
                     AND md.nama LIKE '%Manager%'";
    
    $resPegawai = $conn->query($queryPegawai);
    $totalInserted = 0;

    if ($resPegawai && $resPegawai->num_rows > 0) {
        while ($pegawai = $resPegawai->fetch_assoc()) {
            
            $hariKerjaMasuk = 22;
            
            // FILTER 1: Minimal hari masuk 19
            if ($hariKerjaMasuk < 19) continue;
            
            // Pembulatan km
            $pembulatanKm = customRoundKm($pegawai['jarak_rumah_kantor']);
            
            // FILTER 2: Jarak harus > 5 km
            if ($pembulatanKm < $min_km) continue;
            
            // FILTER 3: Jarak harus <= 25 km
            if ($pembulatanKm > $max_km) continue;
            
            $kmDihitung = $pembulatanKm;
            $nominalTunjangan = $base_fare * $kmDihitung * $hariKerjaMasuk;
            
            if ($nominalTunjangan <= 0) continue;
            
            $timestamp = time();
            
            // ============================================================
            // INSERT PAKAI QUERY LANGSUNG - PALING AMAN
            // ============================================================
            $namaTunjangan = 'Tunjangan Transport';
            
            $queryInsert = "INSERT INTO tunjangan (
                                id_pegawai, 
                                nama_tunjangan, 
                                nominal, 
                                km_dihitung, 
                                hari_masuk, 
                                bulan, 
                                tahun, 
                                created_at
                            ) VALUES (
                                {$pegawai['id']},
                                '{$namaTunjangan}',
                                {$nominalTunjangan},
                                {$kmDihitung},
                                {$hariKerjaMasuk},
                                '{$namaBulanSkarang}',
                                {$tahun},
                                {$timestamp}
                            )";
            
            // EKSEKUSI QUERY
            if ($conn->query($queryInsert)) {
                $totalInserted++;
            } else {
                // TAMPILKAN ERROR
                echo "Error: " . $conn->error . "<br>";
                echo "Query: " . $queryInsert . "<br>";
                exit();
            }
        }
    }
    
    header("Location: index.php?page=tunjangan-transport-detail&bulan=$bulan&tahun=$tahun&hitung_sukses=1&total=$totalInserted");
    exit();
}

// ============================================================
// AMBIL DATA HASIL PERHITUNGAN
// ============================================================
$kataKunci = $_GET['cari'] ?? '';

$queryTampil = "SELECT t.*, p.nama_pegawai 
                FROM tunjangan t 
                JOIN pegawai p ON t.id_pegawai = p.id 
                WHERE t.nama_tunjangan = 'Tunjangan Transport' 
                AND t.bulan = ? 
                AND t.tahun = ?";

if (!empty($kataKunci)) {
    $queryTampil .= " AND p.nama_pegawai LIKE '%" . mysqli_real_escape_string($conn, $kataKunci) . "%'";
}
$queryTampil .= " ORDER BY $orderByClause $sortOrder";

$stmtView = $conn->prepare($queryTampil);
$stmtView->bind_param("si", $namaBulanSkarang, $tahun);
$stmtView->execute();
$resultView = $stmtView->get_result();

$calculatedData = [];
$totalNominal = 0;
if ($resultView) {
    while ($row = $resultView->fetch_assoc()) {
        $calculatedData[] = [
            'id'      => $row['id'],
            'nama'    => $row['nama_pegawai'],
            'km'      => $row['km_dihitung'],
            'hari'    => $row['hari_masuk'],
            'nominal' => $row['nominal']
        ];
        $totalNominal += $row['nominal'];
    }
}
$stmtView->close();
$totalPenerima = count($calculatedData);

$currentSetting = getSettingByPeriod($conn, $bulan, $tahun);
?>

<?php $this->begin('content') ?>
<div class="container-xl">
    <!-- Info Konfigurasi -->
    <div class="alert alert-info alert-dismissible fade show" role="alert">
        <i class="bi bi-info-circle-fill me-2"></i>
        <strong>Setting berlaku untuk <?= $namaBulanSkarang ?> <?= $tahun ?>:</strong> 
        Base Fare = Rp <?= number_format($currentSetting['base_fare'] ?? 75000, 0, ',', '.') ?> | 
        Min KM = <?= $currentSetting['min_km'] ?? 5 ?> km | 
        Max KM = <?= $currentSetting['max_km'] ?? 25 ?> km
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>

    <!-- Pesan Sukses -->
    <?php if (isset($_GET['hitung_sukses']) && $_GET['hitung_sukses'] == 1): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i> 
        Perhitungan tunjangan berhasil! 
        Total <strong><?= $_GET['total'] ?? $totalPenerima ?></strong> penerima 
        dengan total <strong>Rp <?= number_format($totalNominal, 0, ',', '.') ?></strong>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <div class="d-flex align-items-center mb-3">
        <h3>Bulan <?= $namaBulanSkarang ?> <?= htmlspecialchars($tahun) ?></h3>
        <div class="ms-auto">
            <span class="badge bg-info me-2">Total Penerima: <?= $totalPenerima ?></span>
            <span class="badge bg-success me-2">Total: Rp <?= number_format($totalNominal, 0, ',', '.') ?></span>
            <a href="?page=tunjangan-transport&tahun=<?= $tahun ?>" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex align-items-center">
            <form action="" method="POST" class="m-0">
                <input type="hidden" name="aksi_hitung" value="1">
                <button type="submit" class="btn btn-primary" onclick="return confirm('Yakin ingin menghitung ulang? Data lama akan dihapus.');">
                    <i class="bi bi-calculator me-1"></i> Hitung Tunjangan
                </button>
            </form>
            <div class="ms-auto">
                <form method="GET" action="" class="input-group" style="width: 250px">
                    <input type="hidden" name="page" value="tunjangan-transport-detail">
                    <input type="hidden" name="bulan" value="<?= $bulan ?>">
                    <input type="hidden" name="tahun" value="<?= $tahun ?>">
                    <input type="text" name="cari" class="form-control" placeholder="Cari penerima.." value="<?= htmlspecialchars($kataKunci) ?>">
                    <button type="submit" class="btn btn-light"><i class="bi bi-search"></i></button>
                </form>
            </div>
        </div>
        
        <div class="table-responsive card-body p-0">
            <table class="table table-vcenter card-table table-striped">
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>
                            <a href="?page=tunjangan-transport-detail&bulan=<?= $bulan ?>&tahun=<?= $tahun ?>&sort=nama_pegawai&order=<?= $nextOrder ?>">
                                Nama Penerima 
                                <?php if ($sortField == 'nama_pegawai'): ?>
                                    <i class="bi bi-arrow-<?= strtolower($sortOrder) ?>"></i>
                                <?php else: ?>
                                    <i class="bi bi-arrow-down-up small text-muted"></i>
                                <?php endif; ?>
                            </a>
                        </th>
                        <th class="text-center">
                            <a href="?page=tunjangan-transport-detail&bulan=<?= $bulan ?>&tahun=<?= $tahun ?>&sort=km&order=<?= $nextOrder ?>">
                                Km
                                <?php if ($sortField == 'km'): ?>
                                    <i class="bi bi-arrow-<?= strtolower($sortOrder) ?>"></i>
                                <?php else: ?>
                                    <i class="bi bi-arrow-down-up small text-muted"></i>
                                <?php endif; ?>
                            </a>
                        </th>
                        <th class="text-center">
                            <a href="?page=tunjangan-transport-detail&bulan=<?= $bulan ?>&tahun=<?= $tahun ?>&sort=hari&order=<?= $nextOrder ?>">
                                Hari
                                <?php if ($sortField == 'hari'): ?>
                                    <i class="bi bi-arrow-<?= strtolower($sortOrder) ?>"></i>
                                <?php else: ?>
                                    <i class="bi bi-arrow-down-up small text-muted"></i>
                                <?php endif; ?>
                            </a>
                        </th>
                        <th class="text-end">
                            <a href="?page=tunjangan-transport-detail&bulan=<?= $bulan ?>&tahun=<?= $tahun ?>&sort=nominal&order=<?= $nextOrder ?>">
                                Nominal
                                <?php if ($sortField == 'nominal'): ?>
                                    <i class="bi bi-arrow-<?= strtolower($sortOrder) ?>"></i>
                                <?php else: ?>
                                    <i class="bi bi-arrow-down-up small text-muted"></i>
                                <?php endif; ?>
                            </a>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($calculatedData)): ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted p-4">
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                Belum ada data perhitungan untuk bulan <?= $namaBulanSkarang ?> <?= $tahun ?>.
                                <br>Silakan klik tombol <strong>"Hitung Tunjangan"</strong>.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php 
                        $number = 1; 
                        $subtotal = 0;
                        foreach ($calculatedData as $item): 
                            $subtotal += $item['nominal'];
                        ?>
                            <tr>
                                <td class="text-center"><?= $number++ ?></td>
                                <td class="fw-bold"><?= htmlspecialchars($item['nama']) ?></td>
                                <td class="text-center"><?= number_format($item['km'], 0) ?> km</td>
                                <td class="text-center"><?= $item['hari'] ?> hari</td>
                                <td class="text-end text-success fw-bold">Rp <?= number_format($item['nominal'], 0, ',', '.') ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <tr class="table-primary fw-bold">
                            <td colspan="4" class="text-end">TOTAL</td>
                            <td class="text-end">Rp <?= number_format($subtotal, 0, ',', '.') ?></td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $this->end() ?>








<?php

require '../yii-init.php';

// Panggil fungsi auth
 $userData = checkAuth();
$this->data([
    'pageTitle' => 'Tunjangan Transport',
    'menuActive' => 'Tunjangan',
    'subMenuActive' => 'Tunjangan Transport',
    'breadcrumbs' => ['Tunjangan', 'Tunjangan Transport']
]);

require_once __DIR__ . '/../config.php';
$filterTahun = $_GET['tahun'] ?? date('Y');
$listBulan = ['01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April','05'=>'Mei','06'=>'Juni','07'=>'Juli','08'=>'Agustus','09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember'];

// Menghitung data transaksi real pegawai (id_pegawai > 0)
$querySummary = "SELECT bulan, COUNT(id_pegawai) AS total_penerima, SUM(nominal) AS total_nominal 
                 FROM tunjangan 
                 WHERE nama_tunjangan = 'Tunjangan Transport' AND id_pegawai > 0 AND tahun = ? 
                 GROUP BY bulan";

$stmt = $conn->prepare($querySummary);
$stmt->bind_param("i", $filterTahun);
$stmt->execute();
$resultSummary = $stmt->get_result();

$dbData = [];
while ($row = $resultSummary->fetch_assoc()) {
    $dbData[$row['bulan']] = ['totalPenerima' => $row['total_penerima'], 'totalTunjangan' => $row['total_nominal']];
}
$stmt->close();

$dataSummary = []; $idx = 1;
foreach ($listBulan as $num => $namaBulan) {
    $dataSummary[] = [
        'id' => $idx++, 'bulan_num' => $num, 'bulan' => $namaBulan,
        'totalPenerima' => $dbData[$namaBulan]['totalPenerima'] ?? 0,
        'totalTunjangan' => $dbData[$namaBulan]['totalTunjangan'] ?? 0
    ];
}
?>

<?php $this->begin('content') ?>
<div class="container-xl">
    <div class="card">
        <div class="card-header">
            <form method="GET" action="" class="ms-auto d-flex gap-2">
                <input type="hidden" name="page" value="tunjangan-transport">
                <select name="tahun" class="form-select" style="width: 150px" onchange="this.form.submit()">
                    <?php for($t = date('Y'); $t >= date('Y')-3; $t--): ?>
                        <option value="<?= $t ?>" <?= $filterTahun == $t ? 'selected' : '' ?>><?= $t ?></option>
                    <?php endfor; ?>
                </select>
            </form>
        </div>
        <div class="table-responsive card-body p-0">
            <table class="table table-vcenter card-table table-striped">
                <thead>
                    <tr>
                        <th width="5">No</th>
                        <th>Nama Bulan</th>
                        <th class="text-center">Total Penerima</th>
                        <th class="text-end">Total Tunjangan Transport</th>
                        <th width="10" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($dataSummary as $item): ?>
                        <tr>
                            <td class="text-center"><?= $item['id'] ?></td>
                            <td><?= $item['bulan'] ?></td>
                            <td class="text-center fw-bold"><?= number_format($item['totalPenerima'], 0, ',', '.') ?></td>
                            <td class="text-end fw-bold text-indigo">Rp <?= number_format($item['totalTunjangan'], 0, ',', '.') ?></td>
                            <td class="text-center">
                                <a href="?page=tunjangan-transport-detail&bulan=<?= $item['bulan_num'] ?>&tahun=<?= $filterTahun ?>" class="btn btn-sm btn-outline-primary">Detail</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $this->end() ?>








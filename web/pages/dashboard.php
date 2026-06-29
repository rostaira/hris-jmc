<?php

require '../yii-init.php';

$this->data([
  'pageTitle' => 'Dashboard',
  'menuActive' => 'Dashboard',
  'breadcrumbs' => ['Overview']
]);

require_once __DIR__ . '/../config.php';
if(session_status() === PHP_SESSION_NONE){
  session_start();
}

$IDUserAktif = $_SESSION['user_id'] ?? null;
$namaPengguna = 'Pengguna'; // DEFAULT
$roleID = 3;

if($IDUserAktif){
  $stmtUser = $conn->prepare("SELECT nama, id_role FROM user WHERE id = ? LIMIT 1");
  $stmtUser->bind_param("i", $IDUserAktif);
  $stmtUser->execute();
  $resultUser = $stmtUser->get_result();
  $userRow = $resultUser->fetch_assoc();

  if($userRow){
    $namaPengguna = $userRow['nama'] ?? 'Pengguna';
    $roleID = $userRow['id_role'] ?? 3;
  }
  $stmtUser->close();
}

$roleName = ($roleID == 1) ? 'Superadmin' : (($roleID == 3) ? 'Admin HRD' : 'Manager HRD');

// Inisialisasi default variabel
$totalStatistik = [];
$dataPegawaiTerbaru = [];
$totalPKWT = $totalPKWTT = $totalMagang = $totalPria = $totalWanita = 0;

if($roleID == 2){
  $stmtTotal = $conn->query("SELECT COUNT(*) AS total FROM pegawai WHERE status = 'Aktif'");
  $totalPegawai = $stmtTotal->fetch_assoc()['total'] ?? 0;
  
  $stmtKontrak = $conn->query("SELECT
                 SUM(CASE WHEN id_jabatan = 1 THEN 1 ELSE 0 END) as pkwt,
                 SUM(CASE WHEN id_jabatan = 2 THEN 1 ELSE 0 END) as pkwtt,
                 SUM(CASE WHEN id_jabatan = 3 THEN 1 ELSE 0 END) as magang,
                 SUM(CASE WHEN gender IN ('L', 'Laki-Laki', 'Pria') THEN 1 ELSE 0 END) as pria,
                 SUM(CASE WHEN gender IN ('P', 'Perempuan', 'Wanita') THEN 1 ELSE 0 END) as wanita
                 FROM pegawai WHERE status = 'Aktif'");
  $counts = $stmtKontrak->fetch_assoc();

  $totalPKWT   = $counts['pkwt'] ?? 0;
  $totalPKWTT  = $counts['pkwtt'] ?? 0;
  $totalMagang = $counts['magang'] ?? 0;
  $totalPria   = $counts['pria'] ?? 0;
  $totalWanita = $counts['wanita'] ?? 0;

  $totalStatistik = [
    [
      'title' => 'Total Pegawai',
      'value' => $totalPegawai,
      'icon' => '<i class="bi bi-people"></i>',
      'backgroundColor' => 'linear-gradient(180deg, #549CE3 0%, #4A7BB2 100%)',
    ],
    [
      'title' => 'Total Pegawai Kontrak',
      'value' => $totalPKWT,
      'icon' => '<i class="bi bi-hourglass"></i>',
      'backgroundColor' => 'linear-gradient(180deg, #EACE5C 0%, #D4A94D 100%)',
    ],
    [
      'title' => 'Total Pegawai Tetap',
      'value' => $totalPKWTT,
      'icon' => '<i class="bi bi-file-earmark-person"></i>',
      'backgroundColor' => 'linear-gradient(180deg, #20BF91 0%, #1DA17D 100%)',
    ],
    [
      'title' => 'Peserta Magang',
      'value' => $totalMagang,
      'icon' => '<i class="bi bi-backpack"></i>',
      'backgroundColor' => 'linear-gradient(180deg, #F48968 0%, #CD795D 100%)',
    ],
  ];

  $queryTerbaru = "SELECT nip, nama_pegawai, tanggal_masuk, foto_pegawai, status
                   FROM pegawai ORDER BY tanggal_masuk DESC LIMIT 5";
  $stmtmTerbaru = $conn->query($queryTerbaru);
  while($row = $stmtmTerbaru->fetch_assoc()){
    $dataPegawaiTerbaru[] = $row;
  }
}
?>

<?php $this->begin('content') ?>
<div class="container-xl">
  <?php if($roleID == 1 || $roleID == 3): ?>
    <div class="card bg-dark h-100 position-relative">
      <div class="card-body text-white">
        <h2>Selamat Datang <?= htmlspecialchars($namaPengguna) ?> - <?= htmlspecialchars($roleName) ?></h2>
      <div class="text-center">
        <img src="./assets/images/illustrations/greeting-img.svg" alt="" class="img-fluid mb-4" />
      </div>
      </div>
    </div>

  <?php elseif($roleID == 2): ?>
    <div class="row g-3">
      <div class="col-md-3">
        <div class="card bg-dark h-100 position-relative">
          <div class="card-body">
            <div class="text-center">
              <img src="./assets/images/illustrations/greeting-img.svg" alt="" class="img-fluid mb-4" />
            </div>
            <h3 class="card-title text-white">
              Halo, selamat datang <?= htmlspecialchars($namaPengguna ?? 'Pengguna') ?> di Aplikasi Kepegawaian
            </h3>
          </div>
        </div>
      </div>

      <div class="col-md-9">
        <div class="row g-3">
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <div class="row g-3">
                  <?php foreach ($totalStatistik as $item): ?>
                    <div class="col-md-6 col-lg-3">
                      <div class="row align-items-center">
                        <div class="col-auto">
                          <div class="d-flex rounded-circle" style="width: 56px; height: 56px; background: <?= $item['backgroundColor'] ?>">
                            <span class="m-auto text-white fs-2">
                              <?= $item['icon'] ?>
                            </span>
                          </div>
                        </div>
                        <div class="col">
                          <h3 class="fs-2 mb-1"><?= $item['value'] ?></h3>
                          <p class="text-secondary fw-light mb-0">
                            <?= $item['title'] ?>
                          </p>
                        </div>
                      </div>
                    </div>
                  <?php endforeach; ?>
                </div>
              </div>
            </div>
          </div>
          
          <div class="col-md-6">
            <div class="card">
              <div class="card-body">
                <h3 class="card-title">Total Pegawai Berdasarkan Status Kontrak</h3>
                <div id="chart-status-pegawai"></div>
              </div>
            </div>
          </div>
          
          <div class="col-md-6">
            <div class="card">
              <div class="card-body">
                <h3 class="card-title">Total Pegawai Berdasarkan Gender</h3>
                <div id="chart-gender-pegawai"></div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">Data Pegawai Terbaru</h3>
          </div>
          <div class="table-responsive card-body p-0">
            <table class="table table-vcenter table-striped card-table">
              <thead>
                <tr>
                  <th class="w-1">No</th>
                  <th>NIP</th>
                  <th>Nama Lengkap</th>
                  <th>Tanggal Masuk</th>
                  <th>Status Kepegawaian</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php $index = 1; ?>
                <?php foreach ($dataPegawaiTerbaru as $item): ?>
                  <tr>
                    <td class="text-center"><?= $index++ ?></td>
                    <td><?= htmlspecialchars($item['nip'] ?? '-') ?></td>
                    <td>
                      <div class="d-flex align-items-center gap-1">
                        <?php $photo = !empty($item['foto_pegawai']) ? $item['foto_pegawai'] : 'default.jpg'; ?>
                        <img src="./assets/images/pegawai/<?= $photo ?>" alt="" style="width: 32px; height: 32px" class="rounded-pill" />
                        <p class="mb-0"><?= htmlspecialchars($item['nama_pegawai'] ?? '-') ?></p>
                      </div>
                    </td>
                    <td><?= isset($item['tanggal_masuk']) ? date('d M Y', strtotime($item['tanggal_masuk'])) : '-' ?></td>
                    <td><?= htmlspecialchars($item['status'] ?? 'Belum Ditentukan') ?></td>
                    <td>
                      <a href="?page=data-pegawai-detail&id=<?= $item['nip'] ?? '' ?>" class="btn btn-primary btn-sm">
                        Detail Pegawai
                      </a>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  <?php endif; ?>

</div>
<?php $this->end() ?>

<?php $this->begin('script') ?>
<?php if($roleID == 2): ?>
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
  document.addEventListener("DOMContentLoaded", function () {
    new ApexCharts(
      document.querySelector("#chart-status-pegawai"),
      {
        chart: {type: "donut", height: 250},
        series: [<?= $totalPKWT ?>, <?= $totalPKWTT ?>, <?= $totalMagang ?>],
        labels: ["PKWT", "PKWTT", "Magang"],
        colors: ["#5480C7", "#2B508E", "#FE7E00"],
        legend: {position: "bottom"},
        dataLabels: {enabled: true}
      }
    ).render();

    new ApexCharts(
      document.querySelector("#chart-gender-pegawai"),
      {
        chart: {type: "donut", height: 250},
        series: [<?= $totalPria ?>, <?= $totalWanita ?>],
        labels: ["Pria", "Wanita"],
        colors: ["#2B508E", "#FE7E00"],
        legend: {position: "bottom"},
        dataLabels: {enabled: true}
      }
    ).render();
  });
</script>
<?php endif; ?>
<?php $this->end() ?>
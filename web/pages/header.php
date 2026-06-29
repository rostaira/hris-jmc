<?php

$role = $_SESSION['role'] ?? null;

$userName = $_SESSION['userName'] ?? 'Guest';
$user = isset($_SESSION['userName']) ? substr($_SESSION['userName'], 0, 2) : 'G';
$userRole = $role ?? 'Visitor';

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../functions/akses.php';

$logQuery = "SELECT a.*, u.nama AS user_nama 
             FROM activities a 
             LEFT JOIN user u ON a.created_by = u.id 
             ORDER BY a.created_at DESC 
             LIMIT 5";
$logResult = $conn->query($logQuery);
$recentLogs = [];
while ($row = $logResult->fetch_assoc()) {
    $recentLogs[] = $row;
}

?>

<header class="navbar navbar-expand-lg d-print-none sticky-top" id="navbar">
    <div class="container-xl justify-content">
        <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebar-menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="navbar-nav flex-row order-md-last ms-md-auto">
            <button class="nav-link px-0 btn-toggle-theme hide-theme-dark" title="Enable dark mode" data-bs-toggle="tooltip" data-bs-placement="bottom" type="button">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <path d="M12 3c.132 0 .263 0 .393 0a7.5 7.5 0 0 0 7.92 12.446a9 9 0 1 1 -8.313 -12.454z" />
                </svg>
            </button>
            <button class="nav-link px-0 btn-toggle-theme hide-theme-light" title="Enable light mode" data-bs-toggle="tooltip" data-bs-placement="bottom" type="button">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                    <path d="M12 12m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0"></path>
                    <path d="M3 12h1m8 -9v1m8 8h1m-9 8v1m-6.4 -15.4l.7 .7m12.1 -.7l-.7 .7m0 11.4l.7 .7m-12.1 -.7l-.7 .7"></path>
                </svg>
            </button>
            <?php if (cekMenu('modul_log')): ?>
            <div class="nav-item dropdown">
                <a href="#" class="nav-link d-flex lh-1 text-reset p-0 me-3" data-bs-toggle="dropdown">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                        <path d="M10 5a2 2 0 1 1 4 0a7 7 0 0 1 4 6v3a4 4 0 0 0 2 3h-16a4 4 0 0 0 2 -3v-3a7 7 0 0 1 4 -6"></path>
                        <path d="M9 17v1a3 3 0 0 0 6 0v-1"></path>
                    </svg>
                    <span class="badge bg-red"></span>
                </a>     
                <div class="dropdown-menu dropdown-menu-arrow dropdown-menu-end dropdown-menu-card" style="min-width: 350px;">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Aktivitas Terbaru</h3>
                        </div>
                        <div class="list-group list-group-flush list-group-hoverable">
                            <?php if (empty($recentLogs)): ?>
                                <div class="list-group-item text-center text-muted py-3">
                                    Belum ada aktivitas
                                </div>
                            <?php else: ?>
                                <?php foreach ($recentLogs as $log): ?>
                                    <div class="list-group-item">
                                        <div class="row align-items-center">
                                            <div class="col-auto">
                                                <?php
                                                $dotColor = 'bg-secondary';
                                                if (strpos($log['title'], 'Login') !== false) {
                                                    $dotColor = 'bg-green';
                                                } elseif (strpos($log['title'], 'Logout') !== false || strpos($log['title'], 'Hapus') !== false) {
                                                    $dotColor = 'bg-red';
                                                } elseif (strpos($log['title'], 'Tambah') !== false || strpos($log['title'], 'Update') !== false) {
                                                    $dotColor = 'bg-blue';
                                                }
                                                ?>
                                                <span class="status-dot status-dot-animated <?= $dotColor ?> d-block"></span>
                                            </div>
                                            <div class="col text-truncate">
                                                <span class="text-body d-block">
                                                    <strong><?= htmlspecialchars($log['user_nama'] ?? 'System') ?></strong>
                                                </span>
                                                <div class="d-block text-secondary text-truncate mt-n1">
                                                    <?= htmlspecialchars($log['title']) ?>
                                                </div>
                                            </div>
                                            <div class="col-auto">
                                                <span class="text-muted small">
                                                    <?= date('H:i', strtotime($log['created_at'])) ?>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                            
                            <!-- Link ke halaman log -->
                            <div class="list-group-item text-center border-top">
                                <a href="?page=log-aktifitas" class="text-primary text-decoration-none small">
                                    <i class="bi bi-arrow-right-circle"></i> Lihat Semua Log
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <div class="nav-item dropdown">
                <a href="#" class="nav-link d-flex lh-1 text-reset p-0 dropdown-toggle" data-bs-toggle="dropdown">
                    <span class="bg-primary text-white avatar rounded-circle">
                        <?= $user; ?>
                    </span>
                    <div class="d-none d-xl-block ps-2">
                        <div class="fw-bold"><?= $userName; ?></div>
                        <div class="mt-1 small text-primary"><?= $userRole; ?></div>
                    </div>
                </a>
                <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                    <a href="?page=profile" class="dropdown-item"><i class="bi bi-person me-2"></i> My Profile</a>
                    <a href="?page=change-password" class="dropdown-item"><i class="bi bi-key me-2"></i> Change Password</a>
                    <div class="dropdown-divider"></div>
                    <a href="logout.php" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i> Logout</a>
                </div>
            </div>
        </div>
    </div>
</header>

<div class="modal fade modal-blur" id="modal-form-password" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Form Ganti Password</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-2">
                    <label for="" class="form-label">Password</label>
                    <div class="input-group input-group-flat">
                        <input type="password" class="form-control fs-3 input-password" name="password" placeholder="Masukkan Password" required>
                        <span class="input-group-text bg-white">
                            <a href="#" class="input-group-link toggle-password"><i class="bi bi-eye-fill text-muted fs-3"></i></a>
                        </span>
                    </div>
                </div>
                <div class="mb-2">
                    <label for="" class="form-label">Ulangi Password</label>
                    <div class="input-group input-group-flat">
                        <input type="password" class="form-control fs-3 input-password" name="password" placeholder="Masukkan Password" required>
                        <span class="input-group-text bg-white">
                            <a href="#" class="input-group-link toggle-password"><i class="bi bi-eye-fill text-muted fs-3"></i></a>
                        </span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-gradient" data-bs-dismiss="modal">Submit</button>
            </div>
        </div>
    </div>
</div>








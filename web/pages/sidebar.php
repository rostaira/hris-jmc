<?php
// web/pages/sidebar.php

$role = $_SESSION['role'];
$modul = isset($_GET['modul']) ? $_GET['modul'] : false;

require_once __DIR__ . '/../functions/akses.php';
?>

<aside class="navbar navbar-vertical navbar-expand-lg navbar-dark sidebar" data-bs-theme="dark">
    <div class="container-fluid px-0 justify-content-start">
        <h1 class="navbar-brand text-white ms-3 ms-lg-0 gap-3">
            <div class="logo">
                <img src="./assets/images/logo_jmc.png" alt="" height="15">
            </div>
            <a href="#" class="fw-bold hstack gap-3 text-decoration-none">
                <div style="font-size: .9rem;"><?= $appName; ?></div>
            </a>
        </h1>
        <div class="offcanvas offcanvas-start px-lg-3" id="sidebar-menu">
            <div class="offcanvas-header">
                <div class="d-flex gap-3 align-items-center">
                    <div class="image">
                        <img src="../assets/images/logo_jmc.png" alt="" height="15">
                    </div>
                    <div class="logo-text flex-grow-1">
                        <h3 class="m-0"></h3>
                        <div class="fs-4 fw-bold"><?= $appName; ?></div>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body p-3 p-lg-0 flex-column flex-grow-1 overflow-auto">

                <ul class="navbar-nav align-items-start mt-lg-3">
                    <?php if (cekMenu('dashboard')): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $menuActive == 'Dashboard' ? 'active' : '' ?>" href="?page=dashboard">
                            <i class="bi bi-grid-1x2-fill fs-3 me-3"></i> <span>Dashboard</span>
                        </a>
                    </li>
                    <?php endif; ?>

                    <?php if (cekMenu('modul_pegawai')): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $menuActive == 'Data Pegawai' ? 'active' : '' ?>" href="?page=data-pegawai">
                            <i class="bi bi-person-fill fs-3 me-3"></i> <span>Data Pegawai</span>
                        </a>
                    </li>
                    <?php endif; ?>

                   <?php if (cekMenu('modul_tunjangan_transport') || cekMenu('setting_tunjangan_transport') || $_SESSION['id_role'] == 1): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle <?= strpos($menuActive, 'Tunjangan') !== false ? 'active' : '' ?>" href="#" data-bs-toggle="dropdown">
                                <i class="bi bi-database-fill fs-3 me-3"></i><span>Tunjangan</span>
                            </a>
                            <div class="dropdown-menu">
                                <?php if (cekMenu('setting_tunjangan_transport') || $_SESSION['id_role'] == 1): ?>
                                <a href="?page=tunjangan-setting" class="dropdown-item <?= $subMenuActive == 'Setting Tunjangan Transport' ? 'active' : '' ?>">Setting Tunjangan Transport</a>
                                <?php endif; ?>
                                <?php if (cekMenu('modul_tunjangan_transport') || $_SESSION['id_role'] == 1): ?>
                                <a href="?page=tunjangan-transport" class="dropdown-item <?= $subMenuActive == 'Tunjangan Transport' ? 'active' : '' ?>">Tunjangan Transport</a>
                                <?php endif; ?>
                            </div>
                        </li>
                        <?php endif; ?>

                    <?php if (cekMenu('kelola_user') || cekMenu('kelola_role')): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle <?= strpos($menuActive, 'Manajemen') !== false ? 'active' : '' ?>" href="#" data-bs-toggle="dropdown">
                            <i class="bi bi-people-fill fs-3 me-3"></i><span>Manajemen User</span>
                        </a>
                        <div class="dropdown-menu">
                            <?php if (cekMenu('kelola_role')): ?>
                            <a href="?page=manajemen-role" class="dropdown-item <?= $subMenuActive == 'Manajemen Role' ? 'active' : '' ?>">Manajemen Role</a>
                            <?php endif; ?>
                            <?php if (cekMenu('kelola_user')): ?>
                            <a href="?page=manajemen-user" class="dropdown-item <?= $subMenuActive == 'Manajemen User' ? 'active' : '' ?>">Manajemen User</a>
                            <?php endif; ?>
                        </div>
                    </li>
                    <?php endif; ?>

                    <?php if (cekMenu('modul_log')): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $menuActive == 'Log Aktivitas' ? 'active' : '' ?>" href="?page=log-aktifitas">
                            <i class="bi bi-clock-history fs-3 me-3"></i> <span>Log Aktivitas</span>
                        </a>
                    </li>
                    <?php endif; ?>

                </ul>
            </div>
        </div>
    </div>
</aside>
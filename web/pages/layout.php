<?php

$pageTitle ??= $appName;
$pageSubTitle ??= null;

$menuActive ??= 'Dashboard';
$subMenuActive ??= null;
$breadcrumbs ??= [];
?>

<!DOCTYPE html>

<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title><?= $pageTitle ?> | <?= $appName ?></title>
    <link rel="shortcut icon" href="./assets/images/favicon.png">
    <link rel="stylesheet" href="../vendor/npm-asset/bootstrap-icons/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../vendor/npm-asset/tabler--core/dist/css/tabler.min.css" />
    <link rel="stylesheet" href="./assets/styles/backend.css" />

    <?php $cutter->section('style') ?>
</head>

<body>
    <div class="page">
        <?php include 'sidebar.php'; ?>
        <?php include 'header.php'; ?>

        <div class="page-wrapper"
            data-menu-active="<?= $menuActive ?>"
            <?= $subMenuActive ? "data-submenu-active=\"$subMenuActive\"" : "" ?>>

            <div class="container-xl">
                <!-- Page title -->
                <div class="page-header d-print-none">
                    <div class="row g-2 align-items-center">
                        <?php if (!$cutter->section('header_prev')) { ?>
                            <div class="col">
                                <div class="page-pretitle">
                                    <ol class="breadcrumb" aria-label="breadcrumbs">
                                        <?php foreach ($breadcrumbs as $breadcrumb) : ?>
                                            <li class="breadcrumb-item"><a href="#"><?= $breadcrumb ?></a></li>
                                        <?php endforeach; ?>
                                    </ol>
                                </div>
                                <h2 class="page-title"><?= $pageTitle ?></h2>
                            </div>
                        <?php } ?>

                        <?php $cutter->section('header_next') ?>
                    </div>
                </div>
            </div>

            <div class="page-body">
                <?php $cutter->section('content') ?>
            </div>
        </div>
    </div>

    <?php $cutter->section('modal') ?>

    <script src="../vendor/npm-asset/jquery/dist/jquery.min.js"></script>
    <script src="../vendor/npm-asset/tabler--core/dist/js/tabler.min.js"></script>
    <script src="./assets/scripts/backend.js"></script>

    <?php $cutter->section('script') ?>

</body>

</html>










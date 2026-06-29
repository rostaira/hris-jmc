
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title><?= $appName; ?></title>
    <link rel="shortcut icon" href="#">

    <link rel="stylesheet" href="../vendor/npm-asset/bootstrap-icons/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../vendor/npm-asset/tabler--core/dist/css/tabler.min.css" />
    <link rel="stylesheet" href="../assets/styles/backend.css" />
    <link rel="stylesheet" href="./assets/styles/login.css" />
    <?php $cutter->section('style') ?>
</head>

<body class="d-flex flex-column">

    <?php $cutter->section('content') ?>

    <script src="../vendor/npm-asset/jquery/dist/jquery.min.js"></script>
    <script src="../vendor/npm-asset/tabler--core/dist/js/tabler.min.js" defer></script>
    <script src="./assets/scripts/backend.js" defer></script>

    <?php $cutter->section('script') ?>
</body>

</html>



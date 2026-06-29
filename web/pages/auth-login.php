<?php

require '../yii-init.php';  // ← AKTIFKAN YII
require './functions/log_activity.php';  // Tambahkan ini!

if($_POST) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    // PAKE Yii Active Record (ganti dengan model User Anda)
    $user = (new \yii\db\Query())
        ->select('*')
        ->from('users')
        ->where(['username' => $username])
        ->one();
    
    if($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        header('Location: index.php?page=dashboard');
        exit();
    } else {
        $error = "Username atau password salah!";
    }
}

?>

<?php $this->begin('style') ?>
<link rel="stylesheet" href="../vendor/npm-asset/swiper/swiper-bundle.min.css">
<?php $this->end() ?>

<?php $this->begin('content') ?>
<div class="login-cover bg-dark col-lg-7 d-flex align-items-end order-md-last swiper d-none d-lg-block">
    <div class="swiper-wrapper">
        <div class="swiper-slide">
            <img src="./assets/images/login/work02.jpeg" alt="" class="cover">
        </div>
        <div class="swiper-slide">
            <img src="./assets/images/login/work01.jpeg" alt="" class="cover">
        </div>
    </div>
    <div class="swiper-pagination"></div>
    <div class="swiper-button-prev"></div>
    <div class="swiper-button-next"></div>
</div>
<div class="loginbox d-flex align-items-center justify-content-center col">
    <div class="box col-md-8 p-4">
        <div class="d-flex gap-3 mb-4 align-items-center">
            <div class="logo">
                <img src="./assets/images/logo_jmc_black.png" alt="" height="30">
            </div>
            <div class="logo-text">
                <h1 class="mb-0 text-primary"><?= $appName; ?></h1>
                <div><?= $clientName; ?></div>
            </div>
        </div>
        <p>
            Selamat Datang, silahkan masukkan username dan password anda!
        </p>
        <form action="auth.php" method="POST">
            <div class="mb-2">
                <input type="username" class="form-control py-3 border-0 bg-light text-dark" placeholder="Username" name="username" required>
            </div>
            <div class="mb-2">
                <input type="password" class="form-control py-3 border-0 bg-light text-dark input-password" name="password" placeholder="Password">
            </div>
            <div class="mb-2">
                <label class="form-check">
                    <input class="form-check-input" type="checkbox">
                    <span class="form-check-label">Remember me</span>
                </label>
            </div>
            <div class="mb-2">
                <div class="g-recaptcha" data-sitekey="<?= $RECAPTCHA_SITE_KEY ?>"></div>
            </div>
            <div class="d-grid mt-4">
                <button class="btn btn-primary text-uppercase shadow py-3" type="submit">Masuk</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Forgot Password -->
<div class="modal fade modal-blur" id="modal-forgot-password" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Forgot Password</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Enter your email and we'll send you a link to get back into your account. <br /><br />
                <div class="mb-2">
                    <label for="" class="form-label">Your Email</label>
                    <input type="email" class="form-control">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Send Password Change Link</button>
            </div>
        </div>
    </div>
</div>
<?php $this->end() ?>

<?php $this->begin('script') ?>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<script src="../vendor/npm-asset/swiper/swiper-bundle.min.js"></script>

<script type="text/javascript">
    $('body').addClass('flex-md-row page-login')
    const swiper = new Swiper('.swiper', {
        // Optional parameters
        loop: true,
        effect: 'fade',
        speed: 2000,
        autoplay: {
            delay: 5000,
        },

        // If we need pagination
        pagination: {
            el: '.swiper-pagination',
        },

        // Navigation arrows
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },
    });
</script>
<?php $this->end() ?>

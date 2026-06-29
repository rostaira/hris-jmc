<?php

require '../yii-init.php';

// Panggil fungsi auth
 $userData = checkAuth();
$this->data([
    'pageTitle' => 'Change Password',
]);

$error = $_SESSION['pwd_error'] ?? null;
$success = $_SESSION['pwd_success'] ?? null;

unset($_SESSION['pwd_error'], $_SESSION['pwd_success']);
?>

<?php $this->begin('style') ?>
<?php $this->end() ?>

<?php $this->begin('content') ?>
<div class="container">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <!-- Recent Password -->
                <div class="mb-3">
                    <label for="input-recent-password" class="form-label">Recent Password</label>
                    <div class="position-relative">
                        <input type="password" id="input-recent-password" class="form-control">
                        <div class="position-absolute top-50 translate-middle-y cursor-pointer show-password" style="right: 10px;">
                            <i class="bi bi-eye icon-show"></i>
                        </div>
                    </div>
                </div>

                <!-- New Password -->
                <div class="mb-3">
                    <label for="input-new-password" class="form-label">New Password</label>
                    <div class="position-relative">
                        <input type="password" id="input-new-password" class="form-control">
                        <div class="position-absolute top-50 translate-middle-y cursor-pointer show-password" style="right: 10px;">
                            <i class="bi bi-eye icon-show"></i>
                        </div>
                    </div>
                </div>

                <!-- Confirm Password -->
                <div class="mb-3">
                    <label for="input-confirm-password" class="form-label">Confirm Password</label>
                    <div class="position-relative">
                        <input type="password" id="input-confirm-password" class="form-control">
                        <div class="position-absolute top-50 translate-middle-y cursor-pointer show-password" style="right: 10px;">
                            <i class="bi bi-eye icon-show"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer d-flex">
                <div class="ms-auto">
                    <a href="?page=dashboard" class="btn btn-secondary">Batal</a>
                    <a type="submit" class="btn btn-primary">Simpan</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $this->end() ?>

<?php $this->begin('modal') ?>
<?php $this->end() ?>

<?php $this->begin('script') ?>
<script>
    $('.show-password').click(function() {
        if ($(this).parent().find('input')[0]['type'] == 'password') {
            $(this).parent().find('input')[0]['type'] = 'text'
            $(this).parent().find('.icon-show').removeClass('bi-eye')
            $(this).parent().find('.icon-show').addClass('bi-eye-slash')
        } else {
            $(this).parent().find('input')[0]['type'] = 'password'
            $(this).parent().find('.icon-show').removeClass('bi-eye-slash')
            $(this).parent().find('.icon-show').addClass('bi-eye')
        }
    })
</script>
<?php $this->end() ?>








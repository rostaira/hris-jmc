<?php
// web/pages/profile.php
// Halaman profile + proses update (1 file)

require '../yii-init.php';

// Cek login
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

$userData = checkAuth();
$userId = $_SESSION['user_id'] ?? 0;
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../functions/log_activity.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    // $tanggal_lahir = $_POST['tanggal_lahir'] ?? null;
    $note = trim($_POST['note'] ?? '');
    
    // Validasi
    $errors = [];
    if (empty($nama)) $errors[] = "Nama wajib diisi";
    if (empty($email)) $errors[] = "Email wajib diisi";
    
    if (!empty($errors)) {
        $_SESSION['profile_errors'] = $errors;
        header('Location: ?page=profile');
        exit();
    }
    
    $sql = "UPDATE user SET nama = ?, email = ?, note = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('sssi', $nama, $email, $note, $userId);
    
    if ($stmt->execute()) {
        $_SESSION['userName'] = $nama;
        logActivity('Update Profile', "User {$nama} mengupdate profile", '/profile', $userId);
        $_SESSION['profile_success'] = "Profile berhasil diupdate!";
        header('Location: ?page=profile');
        exit();
    } else {
        $_SESSION['profile_errors'] = ['Gagal menyimpan: ' . $stmt->error];
        header('Location: ?page=profile');
        exit();
    }
}

$role = $_SESSION['role'] ?? 'Visitor';
$userName = $_SESSION['userName'] ?? 'Guest';

$query = "SELECT u.*, p.tanggal_lahir, p.nama_pegawai 
          FROM user u
          LEFT JOIN pegawai p ON u.id_pegawai = p.id
          WHERE u.id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $userId);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

$email = $user['email'] ?? 'user@mail.com';
$tanggal_lahir = $user['tanggal_lahir'] ?? '2000-01-01';
$note = $user['note'] ?? '';

$this->data([
    'pageTitle' => 'Profile',
]);
?>

<?php $this->begin('style') ?>
<style>
    .profile-wrapper {
        position: relative;
    }
    .profile-avatar {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: linear-gradient(135deg, #216ac4, #1d60b0);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 48px;
        font-weight: 700;
        border: 4px solid white;
        box-shadow: 0 4px 20px rgba(33, 106, 196, 0.3);
        transition: all 0.3s ease;
    }
</style>
<?php $this->end() ?>

<?php $this->begin('content') ?>
<div class="container">
    <div class="card overflow-hidden">
        <div class="card-header p-0">
            <div class="bg-secondary w-100" style="height: 150px;"></div>
        </div>
        <div class="card-body">
            <div class="row g-4 mb-5 profile-wrapper align-items-center">
                <div class="col-auto">
                    <!-- ===== AVATAR INISIAL ===== -->
                    <div class="profile-avatar">
                        <?= strtoupper(substr($userName, 0, 1)) ?>
                    </div>
                </div>
                <div class="col">
                    <h2 class="mb-1" style="font-weight: 700;"><?= htmlspecialchars($userName) ?></h2>
                    <div class="text-secondary" style="font-size: 14px;">
                        <i class="bi bi-building me-1"></i> <?= htmlspecialchars($role) ?>
                    </div>
                </div>
            </div>

            <form action="" method="POST">
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label for="input-name" class="form-label">Name</label>
                        <input type="text" id="input-name" name="nama" class="form-control" value="<?= htmlspecialchars($userName) ?>">
                    </div>

                    <div class="col-md-4">
                        <label for="input-email" class="form-label">Email</label>
                        <input type="email" id="input-email" name="email" class="form-control" value="<?= htmlspecialchars($email) ?>">
                    </div>

                    <div class="col-md-4">
                        <label for="input-birthday" class="form-label">Birthday</label>
                        <input type="date" id="input-birthday" name="tanggal_lahir" class="form-control" value="<?= htmlspecialchars($tanggal_lahir) ?>">
                    </div>
                </div>

                <div>
                    <label for="input-note" class="form-label">Note</label>
                    <textarea id="input-note" name="note" class="form-control" rows="4"><?= htmlspecialchars($note) ?></textarea>
                </div>
                
                <div class="card-footer d-flex mt-3 px-0">
                    <div class="ms-auto">
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $this->end() ?>

<?php $this->begin('modal') ?>
<?php $this->end() ?>

<?php $this->begin('script') ?>
<?php $this->end() ?>
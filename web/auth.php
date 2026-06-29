<?php
session_name('halamankepegawaian');
session_start();

require __DIR__ . '/config.php';

$username = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_SPECIAL_CHARS);
$password = $_POST['password'];
$remember_me = isset($_POST['remember_me']) ? 1 : 0;

if(empty($username) || empty($password)){
    $_SESSION['failed'] = 1;
    header('Location:index.php');
    exit();
}

$query = "SELECT id, username, password_hash, nama, id_role FROM user 
          WHERE (username = ? OR email = ?) AND disabled = 0 LIMIT 1";
$stmt = mysqli_prepare($conn, $query);

if($stmt){
    mysqli_stmt_bind_param($stmt, "ss", $username, $username);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    if($user && password_verify($password, $user['password_hash'])){
        $_SESSION['failed'] = 0;
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['id_role'] = $user['id_role']; // Dipakai untuk membedakan dashboard (1, 2, 3)
        $_SESSION['userName'] = $user['nama'];

        if($user['id_role'] == 1) $_SESSION['role'] = 'Superadmin';
        if($user['id_role'] == 2) $_SESSION['role'] = 'Manager HRD';
        if($user['id_role'] == 3) $_SESSION['role'] = 'Admin HRD';

        $_SESSION['remember_me'] = $remember_me;
        $_SESSION['last_activity'] = time();

        // Update waktu login terakhir
        $updateQuery = "UPDATE user SET last_login = CURRENT_TIMESTAMP WHERE id = ?";
        $updateStmt = mysqli_prepare($conn, $updateQuery);
        mysqli_stmt_bind_param($updateStmt, "i", $user['id']);
        mysqli_stmt_execute($updateStmt);
        mysqli_stmt_close($updateStmt);
        
        mysqli_stmt_close($stmt);
        header('Location:index.php');
        exit();
    } else {
        $_SESSION['failed'] = 1;
        mysqli_stmt_close($stmt);
        header('Location:index.php');
        exit();
    }
} else {
    die("Gagal menyiapkan sistem keamanan login. Alasan: " . mysqli_error($conn));
}
?>

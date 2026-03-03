<?php
require_once 'services/db.php';
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("location: index.php");
    exit;
}
$msg = '';
$usr = $_SESSION['username'];
if (isset($_POST['old_password'])) {
    $old_pw = $_POST['old_password'];
    $new_pw = $_POST['new_password'];
    $confirm_pw = $_POST['confirm_password'];
    if ($new_pw !== $confirm_pw) $msg = "Password baru & konfirmasi tidak cocok.";
    else {
        require_once 'model/Akun.php';
        $akunModel = new Akun($mysqli);
        $user = $akunModel->findByUsername($usr);
        if ($user && password_verify($old_pw, $user['password'])) {
            $hashed_new_password = password_hash($new_pw, PASSWORD_DEFAULT);
            if ($akunModel->changePassword($usr, $hashed_new_password)) $msg = "Password berhasil diubah";
            else $msg = "Gagal mengubah password";
        } else $msg = "Password lama salah";
    }
}
$mysqli->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Password</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="css/changepass.css">
    <link rel="stylesheet" href="css/rwd.css">
</head>
<body>
    <a href="index.php" class="btn-back">← Kembali</a>
    <div class="wrapper">
        <h2>Reset Password</h2>
        <?php if (!empty($msg)): ?>
            <div class="msg <?= (strpos($msg, 'berhasil') !== false ? 'success' : 'error') ?>">
                <?= $msg ?>
            </div>
        <?php endif; ?>
        <form action="" method="post">
            <label>Password Lama:</label><input class="input-box" name="old_password" type="password" required>
            <label>Password Baru:</label><input class="input-box" name="new_password" type="password" required>
            <label>Konfirmasi Password Baru:</label><input class="input-box" name="confirm_password" type="password" required>
            <button type="submit">Ubah Password</button>
        </form>
    </div>
</body>
</html>
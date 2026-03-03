<?php
session_start();
$eror_msg = '';
if (isset($_GET['error'])) $eror_msg = $_GET['error'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="css/rwd.css">
    <link rel="stylesheet" href="css/login.css">
</head>
<body>
    <div class="login-wrapper">
        <div class="login-image" style="background-image: url('uploads/ubaya.jpg');">
        </div>
        <div class="login-form-container">
            <h1>Login</h1>
            <?php if (!empty($eror_msg)): ?>
                <div class="error"><?= htmlspecialchars($eror_msg) ?></div>
            <?php endif; ?>
            <form action="login_proses.php" method="POST">
                <label>User ID</label>
                <input type="text" name="username" placeholder="Masukkan username" required>

                <label>Password</label>
                <input type="password" name="password" placeholder="Masukkan password" required>

                <input type="submit" value="Login" class="btn-submit">
            </form>
        </div>
</body>
</html>
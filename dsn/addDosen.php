<?php
session_start();
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION["role"] !== "admin") {
    //kalo ga login sbg admin maka lempar ke index.php
    header("location: ../index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>

<head>
    <link rel="stylesheet" href="../css/adddosen.css">
    <link rel="stylesheet" href="../css/rwd.css">
    <title>Add dosen</title>
</head>
<?php if (isset($_GET['error'])): ?>
    <div style="background: #ffdddd; color: red; padding: 10px; border: 1px solid red; border-radius: 5px; margin-bottom: 15px;">
        <?= htmlspecialchars($_GET['error']); ?>
    </div>
<?php endif; ?>

<body>
    <h1>Add New Dosen</h1>
    <form action="addDosen_proses.php" method="POST" enctype="multipart/form-data">
        <p><label>NPK:</label><br><input type="text" name="npk" required></p>
        <p><label>Nama:</label><br><input type="text" name="nama" required></p>
        <p><label>Username:</label><br><input type="text" name="username" required></p>
        <p><label>Password:</label><br><input type="password" name="password" required></p>
        <p><label>Foto:</label><br><input type="file" name="foto" accept="image/*" required></p>
        <input type="submit" value="Add Dosen">
    </form><br>
    <div class="back-link"><a href="manageDosen.php">Back to Manage Dosen</a></div>
</body>

</html>
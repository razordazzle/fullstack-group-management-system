<?php
session_start();
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION["role"] !== "admin"){
    header("location: ../index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="../css/addmhs.css">
    <link rel="stylesheet" href="../css/rwd.css">
    <title>Add Mahasiswa</title>
</head>
<?php if (isset($_GET['error'])): ?>
    <div style="background: #ffdddd; color: red; padding: 10px; border: 1px solid red; border-radius: 5px; margin-bottom: 15px;">
        <?= htmlspecialchars($_GET['error']); ?>
    </div>
<?php endif; ?>
<body>
    <h1>Add New Mahasiswa</h1>
    <form action="addMahasiswa_proses.php" method="POST" enctype="multipart/form-data">
        <p><label>NRP:</label><br><input type="text" name="nrp" required></p>
        <p><label>Nama:</label><br><input type="text" name="nama" required></p>
        <p><label>Username:</label><br><input type="text" name="username" required></p>
        <p><label>Password:</label><br><input type="password" name="password" required></p>
        <p><label>Gender:</label><br><input type="radio" name="gender" value="Pria"><label>Pria</label><input type="radio" name="gender" value="Wanita"><label>Wanita</label></p>
        <p><label>Tanggal Lahir:</label><br><input type="date" name="tanggal_lahir" required></p>
        <p><label>Angkatan:</label><br><input type="number" name="angkatan" min="1990" max="2025" required></p>
        <p><label>Foto:</label><br><input type="file" name="foto" accept="image/*" required></p>
        <input type="submit" value="Add Mahasiswa">
    </form><br>
    <div class="back-link"><a href="manageMahasiswa.php">Back to Manage Mahasiswa</a></div>
</body>
</html>
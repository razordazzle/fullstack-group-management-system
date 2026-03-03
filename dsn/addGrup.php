<?php
session_start();
if (!isset($_SESSION["loggedin"]) || $_SESSION["role"] !== "dosen") {
    header("location: ../index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Buat Group</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../css/rwd.css">
    <link rel="stylesheet" href="../css/addgrup.css">
</head>
<body>
    <a href="../index.php" class="btn-back">← Kembali</a>
    <div class="wrapper">
        <h2>Buat Grup Baru</h2>
        <form action="addGrup_proses.php" method="POST">
            <label>Nama Grup:</label><input class="input-box" name="nama" required>
            <label>Deskripsi:</label><textarea class="input-box" name="deskripsi" required></textarea>
            <label>Jenis Grup:</label>
            <select class="input-box" name="jenis">
                <option value="Privat">Private</option>
                <option value="Publik">Public</option>
            </select>
            <button type="submit">Buat Grup</button>
        </form>
    </div>
</body>
</html>
<?php
session_start();
if (!isset($_SESSION['loggedin']) || ($_SESSION['role'] !== 'dosen' && $_SESSION['role'] !== 'mahasiswa')) {
    header("location: ../index.php");
    exit;
}
$idgrup = $_GET['idgrup'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Thread</title>
    <link rel="stylesheet" href="../css/rwd.css">
    <link rel="stylesheet" href="../css/addthread.css">
</head>
<body>
    <a href="../dsn/detailGrup.php?idgrup=<?= $idgrup ?>" class="btn-back">← Kembali</a>
    <div class="wrapper">
        <h2>Tambah Thread</h2>
        <form action="addThread_proses.php" method="post">
            <input type="hidden" name="idgrup" value="<?= $idgrup ?>">
            <label>Status Thread</label>
            <select name="status" class="input-box">
                <option value="Open">Open</option>
                <option value="Close">Close</option>
            </select>
            <button type="submit">Simpan Thread</button>
        </form>
    </div>
</body>
</html>
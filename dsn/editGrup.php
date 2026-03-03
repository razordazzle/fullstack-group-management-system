<?php
session_start();
require_once '../services/db.php';
if (!isset($_SESSION["loggedin"]) || $_SESSION["role"] !== "dosen") {
    header("location: ../index.php");
    exit;
}
if (!isset($_GET["idgrup"])) {
    header("location: ../index.php");
    exit;
}
$idgrup = $_GET["idgrup"];
$usr = $_SESSION["username"];
require_once '../model/Grup.php';
$grupModel = new Grup($mysqli);
$grup = $grupModel->findById($idgrup);
if (!$grup || $grup['username_pembuat'] !== $usr) {
    echo "Grup tidak ditemukan atau Anda tidak berhak mengedit";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/rwd.css">
    <link rel="stylesheet" href="../css/editgrup.css">
    <title>Edit Group - <?= $grup['nama'] ?></title>
</head>
<body>
    <a href="detailGrup.php?idgrup=<?= $grup['idgrup'] ?>" class="btn-back">← Back to Group Details</a>
    <div class="wrapper">
        <h2>Edit Group</h2>
        <form action="editGrup_proses.php" method="POST">
            <input type="hidden" name="idgrup" value="<?= $grup['idgrup']; ?>">
            <label>Group Name:</label><input class="input-box" name="nama" value="<?= $grup['nama']; ?>" required>
            <label>Description:</label><textarea class="input-box" name="deskripsi" required><?= $grup['deskripsi']; ?></textarea>
            <label>Group Type:</label>
            <select class="input-box" name="jenis">
                <option value="Privat" <?= $grup["jenis"] == "Privat" ? "selected" : ""; ?>>Private</option>
                <option value="Publik" <?= $grup["jenis"] == "Publik" ? "selected" : ""; ?>>Public</option>
            </select>
            <button type="submit">Save Changes</button>
        </form>
    </div>
</body>
</html>
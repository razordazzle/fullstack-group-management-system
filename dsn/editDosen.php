<?php
require_once '../services/db.php';
require_once '../model/Dosen.php';
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION["role"] !== "admin") {
    header("location: ../index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="../css/rwd.css">
    <link rel="stylesheet" href="../css/editdosen.css">
    <title>Edit Dosen</title>
</head>
<body>
    <?php
    $dosens = [];
    $data = Dosen::findById($mysqli, $_GET['id']);
    if ($data) $dosens[] = $data;
    $mysqli->close();
    ?>
    <h1>Edit Dosen</h1>
    <form action="editDosen_proses.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="original_npk" value="<?php echo $dosens[0]['npk']; ?>">
        <p><label>NPK:</label><br><input type="text" id="npk" name="npk" value="<?php echo $dosens[0]['npk']; ?>" required></p>
        <p><label>Nama:</label><br><input type="text" id="nama" name="nama" value="<?php echo $dosens[0]['nama']; ?>" required></p>
        <p><label>Foto (biarkan kosong jika tidak ingin mengubah):</label><br><input type="file" id="foto" name="foto" accept="image/*"></p>
        <input type="submit" value="Update Dosen">
    </form><br><br>
    <form action="hapusFoto_proses.php" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus foto ini?');">
        <input type="hidden" name="npk" value="<?php echo $dosens[0]['npk']; ?>">
        <input type="hidden" name="foto_extension" value="<?php echo $dosens[0]['foto_extension']; ?>">
        <input type="hidden" name="nama" value="<?php echo $dosens[0]['nama']; ?>">
        <?php if (!empty($dosens[0]['foto_extension'])): ?>
            <p><b>Foto saat ini:</b></p>
            <p><img src="../uploads/<?php echo $dosens[0]['nama'] . "-" . $dosens[0]['npk'] . $dosens[0]['foto_extension']; ?>" width="150"></p>
            <input type="submit" value="Hapus Foto" style="background-color:red; color:white; padding:10px 15px; border:none; cursor:pointer; border-radius:4px;">
        <?php else: ?>
            <p><i>Tidak ada foto untuk dihapus</i></p>
        <?php endif; ?>
    </form>
    <br>
    <a href="manageDosen.php">Back to Manage Dosen</a>
</body>
</html>
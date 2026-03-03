<?php
require_once '../services/db.php';
require_once '../model/Mahasiswa.php';
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION["role"] !== "admin"){
    header("location: ../index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="../css/editmhs.css">
    <link rel="stylesheet" href="../css/rwd.css">
    <title>Edit Mahasiswa</title>
</head>
<body>
    <?php
        $mahasiswa = Mahasiswa::findById($mysqli, $_GET['id']);
        $mysqli->close();
    ?>
    <h1>Edit Mahasiswa</h1>
    <form action="editMahasiswa_proses.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="original_nrp" value="<?php echo $mahasiswa['nrp']; ?>">
        <p><label>NRP:</label><br><input type="text" name="nrp" value="<?php echo $mahasiswa['nrp']; ?>" required></p>
        <p><label>Nama:</label><br><input type="text" name="nama" value="<?php echo $mahasiswa['nama']; ?>" required></p>
        <p><label>Gender:</label><br><input type="radio" name="gender" value="Pria" <?php echo ($mahasiswa['gender'] == 'Pria') ? 'checked' : '' ?>><label>Pria</label><input type="radio" name="gender" value="Wanita" <?php echo $mahasiswa['gender'] == 'Wanita' ? 'checked' : '' ?>><label>Wanita</label></p>
        <p><label>Tanggal Lahir:</label><br><input type="date" name="tanggal_lahir" value="<?php echo $mahasiswa['tanggal_lahir']; ?>" required></p>
        <p><label>Angkatan:</label><br><input type="number" name="angkatan" value="<?php echo $mahasiswa['angkatan']; ?>" required></p>
        <p><label>Foto (biarkan kosong jika tidak ingin mengubah):</label><br><input type="file" name="foto" accept="image/*"></p>
        <input type="submit" value="Update Mahasiswa">
    </form>
    <br><br>
    <form action="hapusFotoMahasiswa_proses.php" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus foto ini?');">
        <input type="hidden" name="nrp" value="<?php echo $mahasiswa['nrp']; ?>">
        <input type="hidden" name="foto_extension" value="<?php echo $mahasiswa['foto_extention']; ?>">
        <?php if(!empty($mahasiswa['foto_extention'])): ?>
            <p><b>Foto saat ini:</b></p>    
            <p><img src="../uploads/<?php echo $mahasiswa['nrp'].$mahasiswa['foto_extention']; ?>" width="150"></p>
            <input type="submit" value="Hapus Foto" style="background-color:red;color:white;padding:10px 15px; border:none; cursor:pointer; border-radius:4px;">
        <?php else: ?>
            <p><i>Tidak ada foto untuk dihapus</i></p>
        <?php endif; ?>
    </form><br>
    <a href="manageMahasiswa.php">Back to Manage Mahasiswa</a>
</body>
</html>
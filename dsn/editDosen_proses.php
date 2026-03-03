<?php
require_once '../services/db.php';
require_once '../model/Dosen.php';
$ori_npk = $_POST['original_npk'];
$current = Dosen::findById($mysqli, $ori_npk);
$new_dosen = new Dosen($mysqli);
$new_dosen->npk = $_POST['npk'];
$new_dosen->nama = $_POST['nama'];
$new_dosen->username = $current['username'];
$new_dosen->password = $current['password'];
$ext = $current['foto_extension'];
$is_uploaded = false;
if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK && !empty($_FILES['foto']['name'])) {
    $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
    if ($ext === "jpeg" || $ext === "jpe") {
        $ext = "jpg";
    }
    $ext = "." . $ext;
    $is_uploaded = true;
}
$new_dosen->foto_extension = $ext;
if ($new_dosen->update($ori_npk)) {
    if ($is_uploaded) {
        $old_file = "../uploads/" . $current['nama'] . "-" . $current['npk'] . $current['foto_extension'];
        if (file_exists($old_file)) unlink($old_file);

        $new_file = "../uploads/" . $new_dosen->nama . "-" . $new_dosen->npk . $new_dosen->foto_extension;
        move_uploaded_file($_FILES['foto']['tmp_name'], $new_file);
    }
    
    header("Location: manageDosen.php");
    exit();
} else {
    echo "Gagal nyimpen data ke DB";
}
?>
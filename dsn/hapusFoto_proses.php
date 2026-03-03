<?php
require_once '../services/db.php';
$npk=$_POST['npk'];
$nama=$_POST['nama'];
$ext=$_POST['foto_extension'];
if(!empty($npk) && !empty($ext)){
    $path='../uploads/'.$nama."-".$npk.$ext;
    if(file_exists($path)) unlink($path);
    $stmt=$mysqli->prepare("UPDATE dosen SET foto_extension='' WHERE npk=?");
    $stmt->bind_param("s",$npk);
    $stmt->execute();
    $stmt->close();
    echo "<p>Foto berhasil dihapus.</p>";
    echo "<a href='editDosen.php?id=".$npk."'>Kembali ke Edit</a> | ";
    echo "<a href='manageDosen.php'>Kembali ke Manage</a>";
}
$mysqli->close();
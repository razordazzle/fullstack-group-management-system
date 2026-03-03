<?php
require_once '../services/db.php';
$nrp=$_POST['nrp'];
$ext=$_POST['foto_extension'];
if(!empty($nrp) && !empty($ext)){
    $path='../uploads/'.$nrp.$ext;
    if(file_exists($path)) unlink($path);
    $stmt=$mysqli->prepare("UPDATE mahasiswa SET foto_extention='' WHERE nrp=?");
    $stmt->bind_param("s",$nrp);
    $stmt->execute();
    $stmt->close();
    echo "<p>Foto berhasil dihapus</p>";
    echo "<a href='editMahasiswa.php?id=".$nrp."'>Kembali ke Edit</a> | ";
    echo "<a href='manageMahasiswa.php'>Kembali ke Manage</a>";
}
$mysqli->close();
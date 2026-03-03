<?php
require_once '../services/db.php';
require_once '../model/Member.php';
require_once '../model/Grup.php';
$idgrup=$_POST['idgrup'];
$usr=$_POST['username'];
$grupModel = new Grup($mysqli);
$grup = $grupModel->findById($idgrup);
$creator = $grup['username_pembuat'] ?? '';
$member = new Member($mysqli);
if($usr === $creator){
    echo "Tidak dapat menghapus pembuat grup";
}elseif($member->remove($idgrup,$usr)){
    echo "Mahasiswa berhasil dihapus dari grup";
}else{
    echo "Gagal menghapus mahasiswa";
}
$mysqli->close();
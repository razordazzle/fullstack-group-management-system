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
    echo "Tidak dapat menambahkan pembuat grup";
}elseif($member->isMember($idgrup,$usr)){
    echo "Pengguna sudah menjadi anggota";
}elseif($member->add($idgrup,$usr)){
    echo "Mahasiswa berhasil ditambahkan ke grup";
}else{
    echo "Gagal menambahkan mahasiswa";
}
$mysqli->close();
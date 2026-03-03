<?php
require_once '../services/db.php';
require_once '../model/Grup.php';
session_start();
if(!isset($_SESSION["loggedin"]) || $_SESSION["role"] !== "dosen"){
    header("location: ../index.php");
    exit;
}
$nama=$_POST['nama'];
$deskripsi=$_POST['deskripsi'];
$jenis=$_POST['jenis'];
$username=$_SESSION['username'];
$tanggal=date("Y-m-d H:i:s");
$kode="GRP-".substr(str_shuffle("abcdefghijklmnopqrstuvwxyz0123456789"),0,6);
$grup = new Grup($mysqli);
$idgrup = $grup->create($username,$nama,$deskripsi,$tanggal,$jenis,$kode);
if($idgrup){
    require_once '../model/Member.php';
    $memberModel = new Member($mysqli);
    $memberModel->add($idgrup, $username);

    header("Location: ../index.php");
    exit;
}else{
    echo "Gagal membuat grup";
}
$mysqli->close();
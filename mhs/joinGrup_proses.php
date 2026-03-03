<?php
session_start();
if(!isset($_SESSION["loggedin"])||$_SESSION["loggedin"]!==true||$_SESSION["role"]!=="mahasiswa"){
    header("location: ../index.php");
    exit;
}
include '../services/db.php';
$cur_user=$_SESSION['username'];
if(isset($_POST['kode_grup'])){
    $kode_grp=$_POST['kode_grup'];
    require_once '../model/Grup.php';
    require_once '../model/Member.php';
    $grupModel = new Grup($mysqli);
    $memberModel = new Member($mysqli);
    // cek apakah kode grup valid
    $grp = $grupModel->findByCode($kode_grp);
    if($grp){
        $id_grp = $grp['idgrup'];
        $nama_grp = $grp['nama'];
        if($memberModel->isMember($id_grp,$cur_user)){
            $eror_msg="Anda sudah menjadi bagian dari grup ".$nama_grp;
            header("Location: joinGrup.php?error=".urlencode($eror_msg));
            exit();
        }else{
            $memberModel->add($id_grp,$cur_user);
            header("Location: ../mhs/detailGrup.php?idgrup=$id_grp");
            exit();
        }
    }else{
        $eror_msg="Kode yang Anda masukkan tidak valid";
        header("Location: joinGrup.php?error=".urlencode($eror_msg));
        exit();
    }
    $mysqli->close();
}else{
    header("Location: joinGrup.php");
    exit();
}
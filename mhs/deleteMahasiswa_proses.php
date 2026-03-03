<?php
require_once '../services/db.php';
require_once '../model/Mahasiswa.php';
$nrp=$_GET['id'];
$data_mhs=Mahasiswa::findById($mysqli,$nrp);
if($data_mhs){
    $mhs=new Mahasiswa($mysqli,$data_mhs['nrp']);
    $mhs->delete();
    if(!empty($data_mhs['foto_extention'])){
        $path='../uploads/'.$data_mhs['nrp'].$data_mhs['foto_extention'];
        if(file_exists($path)) unlink($path);
    }
    header("Location: manageMahasiswa.php");
    exit;
}else die("Mahasiswa dengan NRP tersebut tidak ditemukan.");
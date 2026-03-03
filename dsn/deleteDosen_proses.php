<?php
require_once '../services/db.php';
require_once '../model/Dosen.php';
$nrp=$_GET['id'];
$data_dsn=Dosen::findById($mysqli,$nrp);
if($data_dsn){
    $dsn=new Dosen($mysqli,$data_dsn['npk'],);
    $dsn->delete();
    if(!empty($data_dsn['foto_extension'])){
        $path='../uploads/'.$data_dsn['npk'].$data_dsn['foto_extension'];
        if(file_exists($path)) unlink($path);
    }
    header("Location: manageDosen.php");
    exit;
}else die("Dosen dengan NPK tersebut tidak ditemukan.");
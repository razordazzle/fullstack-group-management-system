<?php
require_once '../services/db.php';
require_once '../model/Event.php';
$idgrup=$_POST['idgrup'];
$judul=$_POST['judul'];
$judul_slug=strtolower(str_replace(" ","-",$judul));
$tgl=$_POST['tanggal'];
$jenis=$_POST['jenis'];
$ket=$_POST['keterangan'];
$ext='';
if(isset($_FILES['poster'])&&$_FILES['poster']['error']===UPLOAD_ERR_OK){
    $ori_name=$_FILES['poster']['name'];
    if(!empty($ori_name)){
        $ext=strtolower(pathinfo($ori_name,PATHINFO_EXTENSION));
        if($ext==="jpeg"||$ext==="jpe") $ext="jpg";
        $ext=".".$ext;
    }
}
$event = new Event($mysqli);
$idevent = $event->create($idgrup,$judul,$judul_slug,$tgl,$ket,$jenis,$ext);
if($idevent){
    if(!empty($ext)){
        $new_name="event_".$idevent.$ext;
        move_uploaded_file($_FILES['poster']['tmp_name'],"../uploads/".$new_name);
    }
    header("Location: ../dsn/detailGrup.php?idgrup=".$idgrup);
    exit;
} else echo "Gagal menambah event";
$mysqli->close();
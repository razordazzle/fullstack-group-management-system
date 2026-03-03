<?php
require_once '../services/db.php';
require_once '../model/Event.php';
$idevent=$_POST['idevent'];
$idgrup=$_POST['idgrup'];
$judul=$_POST['judul'];
$judul_slug=strtolower(str_replace(" ","-",$judul));
$tgl=$_POST['tanggal'];
$jenis=$_POST['jenis'];
$ket=$_POST['keterangan'];
$ext='';
$upload_new=false;
if(!empty($_FILES['poster']['name'])){
    $ori_name=$_FILES['poster']['name'];
    $ext=strtolower(pathinfo($ori_name,PATHINFO_EXTENSION));
    if($ext === "jpeg" || $ext === "jpe") $ext="jpg";
    $ext=".".$ext;
    $upload_new=true;
}
$event = new Event($mysqli);
$ok = $event->update($idevent,$judul,$judul_slug,$tgl,$ket,$jenis, $upload_new ? $ext : null);
if($ok){
    if($upload_new){
        $new_name="../uploads/event_".$idevent.$ext;
        move_uploaded_file($_FILES['poster']['tmp_name'],$new_name);
    }
    header("Location: ../dsn/detailGrup.php?idgrup=$idgrup");
    exit;
}else echo "Gagal update event";
$mysqli->close();
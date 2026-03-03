<?php
session_start();
require_once '../services/db.php';
require_once '../model/Grup.php';
if(!isset($_SESSION["loggedin"]) || $_SESSION["role"] !== "dosen"){
    header("location: ../index.php");
    exit;
}
$idgrup=$_POST["idgrup"];
$nama=$_POST["nama"];
$desc=$_POST["deskripsi"];
$jenis=$_POST["jenis"];
$usr=$_SESSION["username"];
$stmt=$mysqli->prepare("SELECT idgrup FROM grup WHERE idgrup=? AND username_pembuat=?");
$stmt->bind_param("is",$idgrup,$usr);
$stmt->execute();
$res=$stmt->get_result();
if($res->num_rows==0){
    echo "Anda tidak memiliki akses mengubah grup ini";
    exit;
}
$stmt->close();
$grup = new Grup($mysqli);
if($grup->update($idgrup,$nama,$desc,$jenis)) header("Location: detailGrup.php?idgrup=$idgrup");
else echo "Gagal mengupdate grup";
$mysqli->close();
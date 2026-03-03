<?php
session_start();
require_once '../services/db.php';
require_once '../model/Grup.php';
session_start();
if(!isset($_SESSION["loggedin"]) || $_SESSION["role"] !== "dosen"){
    header("location: ../index.php");
    exit;
}
$idgrup=$_POST["idgrup"];
$usr=$_SESSION["username"];
$stmt=$mysqli->prepare("SELECT idgrup FROM grup WHERE idgrup=? AND username_pembuat=?");
$stmt->bind_param("is",$idgrup,$usr);
$stmt->execute();
$res=$stmt->get_result();
if($res->num_rows===0){
    echo "Anda tidak memiliki izin menghapus grup ini!";
    exit;
}
$stmt->close();
$grup = new Grup($mysqli);
if($grup->deleteWithDependencies($idgrup)){
    header("Location: ../index.php");
    exit;
}else echo "Gagal menghapus grup";
$mysqli->close();
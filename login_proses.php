<?php
session_start();
require_once './services/db.php';
require_once './model/Akun.php';
$usr=$_POST['username'];
$pw=$_POST['password'];
$akunModel = new Akun($mysqli);
$row = $akunModel->findByUsername($usr);
if($row){
    if(password_verify($pw,$row['password'])){
        session_regenerate_id(true);
        $_SESSION["loggedin"]=true;
        $_SESSION["username"]=$row['username'];
        if(!is_null($row['npk_dosen']))
            $_SESSION["role"]="dosen";
        else if(!is_null($row['nrp_mahasiswa']))
            $_SESSION["role"]="mahasiswa";
        else
            $_SESSION["role"]="admin";
        header("location: index.php");
        exit();
    }else{
        header("location: login.php?error=Password salah");
        exit();
    }
}else{
    header("location: login.php?error=Username atau password salah");
    exit();
}
$mysqli->close();
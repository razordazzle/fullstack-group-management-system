<?php
require_once '../services/db.php';
require_once '../model/Dosen.php';
$new_dosen=new Dosen($mysqli);
$new_dosen->npk=$_POST['npk'];
$new_dosen->nama=$_POST['nama'];
$new_dosen->username=$_POST['username'];
$hashed_pw=password_hash($_POST['password'],PASSWORD_DEFAULT);
$new_dosen->password=$hashed_pw;
$ext='';
if(isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK){
    $ori_name=$_FILES['foto']['name'];
    if(!empty($ori_name)){
        $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        if ($ext === "jpeg" || $ext === "jpe") {
            $ext = "jpg";
        }
        $ext = "." . $ext;
    }
}
$new_dosen->foto_extension=$ext;
if($new_dosen->save()){
    if ($ext !== null) {
        $dir='../uploads/';
        $new_name=$new_dosen->nama."-".$new_dosen->npk.$new_dosen->foto_extension;
        $path=$dir.$new_name;
        move_uploaded_file($_FILES['foto']['tmp_name'],$path);
    }
    header("Location: manageDosen.php");
    exit();
}else{
    header("Location: addDosen.php?error=NPK sudah terdaftar, gunakan yang berbeda");
    exit();
}
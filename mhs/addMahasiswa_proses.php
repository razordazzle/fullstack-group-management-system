<?php
require_once '../services/db.php';
require_once '../model/Mahasiswa.php';
$new_mahasiswa=new Mahasiswa($mysqli);
$new_mahasiswa->nrp=$_POST['nrp'];
$new_mahasiswa->nama=$_POST['nama'];
$new_mahasiswa->gender=$_POST['gender'];
$new_mahasiswa->tanggal_lahir=$_POST['tanggal_lahir'];
$new_mahasiswa->angkatan=$_POST['angkatan'];
$new_mahasiswa->username=$_POST['username'];
$hashed_pw=password_hash($_POST['password'],PASSWORD_DEFAULT);
$new_mahasiswa->password=$hashed_pw;
$ext="";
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
$new_mahasiswa->foto_extention=$ext;
if($new_mahasiswa->save()){
    if($ext !== null){
        $dir='../uploads/';
        $new_name=$new_mahasiswa->nrp.$new_mahasiswa->foto_extention;
        $path=$dir.$new_name;
        move_uploaded_file($_FILES['foto']['tmp_name'],$path);
    }
    header("Location: manageMahasiswa.php");
    exit();
}else{
    header("Location: addMahasiswa.php?error=NRP sudah terdaftar, gunakan yang berbeda");
    exit();
}
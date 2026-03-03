<?php
require_once '../services/db.php';
require_once '../model/Mahasiswa.php';
$ori_nrp=$_POST['original_nrp'];
$new_nrp=$_POST['nrp'];
$cur_data=Mahasiswa::findById($mysqli,$ori_nrp);
if(!$cur_data) die("Mahasiswa tidak ditemukan.");
$ext=$cur_data['foto_extention'];
$is_uploaded=false;
if(isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK && !empty($_FILES['foto']['name'])){
    $ori_name=$_FILES['foto']['name'];
    $ext='.'.pathinfo($ori_name,PATHINFO_EXTENSION);
    $is_uploaded=true;
}
$mahasiswa=new Mahasiswa($mysqli);
$mahasiswa->nrp=$new_nrp;
$mahasiswa->nama=$_POST['nama'];
$mahasiswa->gender=$_POST['gender'];
$mahasiswa->tanggal_lahir=$_POST['tanggal_lahir'];
$mahasiswa->angkatan=$_POST['angkatan'];
$mahasiswa->foto_extention=$ext;
if($mahasiswa->update($ori_nrp)){
    if($is_uploaded){
        $old_path='../uploads/'.$ori_nrp.$cur_data['foto_extention'];
        if(file_exists($old_path)) unlink($old_path);
        $dir='../uploads/';
        $new_name=$mahasiswa->nrp.$mahasiswa->foto_extention;
        $path=$dir.$new_name;
        move_uploaded_file($_FILES['foto']['tmp_name'],$path);
    }else{
        if($new_nrp !== $ori_nrp && !empty($cur_data['foto_extention'])){
            $old_path='../uploads/'.$ori_nrp.$cur_data['foto_extention'];
            $new_path='../uploads/'.$new_nrp.$cur_data['foto_extention'];
            if(file_exists($old_path)) rename($old_path, $new_path);
        }
    }
    header("Location: manageMahasiswa.php");
    exit();
}else echo "Gagal memperbarui data mahasiswa.";
$mysqli->close();
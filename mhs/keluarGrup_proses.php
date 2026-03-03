<?php
session_start();
if(isset($_POST['idgrup'])&&isset($_POST['username'])){
    include '../services/db.php';
    $id_grp=$_POST['idgrup'];
    $usr_post=$_POST['username'];
    $usr_session=$_SESSION['username'];
    require_once '../model/Member.php';
    require_once '../model/Grup.php';
    $grupModel = new Grup($mysqli);
    $grup = $grupModel->findById($id_grp);
    if($usr_post === ($grup['username_pembuat'] ?? '')){
        echo "<script>
                alert('Pembuat grup tidak dapat keluar dari grup'); 
                window.location.href='../index.php';
              </script>";
        $mysqli->close();
        exit;
    }
    $memberModel = new Member($mysqli);
    if($memberModel->remove($id_grp,$usr_post)){
        echo "<script>
                alert('Anda berhasil keluar dari grup'); 
                window.location.href='../index.php';
              </script>";
    }else{
        echo "<script>
                alert('Gagal keluar grup'); 
                window.location.href='../index.php';
              </script>";
    }
    $mysqli->close();
}else{
    header("location: ../index.php");
    exit;
}
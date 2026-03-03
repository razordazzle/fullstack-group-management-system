<?php
session_start();
require_once "../services/db.php";
require_once "../model/Thread.php";
require_once "../model/Member.php";
if (!isset($_SESSION['loggedin']) || ($_SESSION['role'] !== 'dosen' && $_SESSION['role'] !== 'mahasiswa'))  die("Akses ditolak.");
$idgrup = $_POST['idgrup'] ?? '';
$username_pembuat = $_SESSION['username'];
$status = $_POST['status'] ?? 'Open';
$role = $_SESSION['role'];
$kembalike = ($role === 'dosen') ? '../dsn/detailGrup.php' : '../mhs/detailGrup.php';
$threadModel = new Thread($mysqli);
$memberModel = new Member($mysqli);
if (!$memberModel->isMember($idgrup, $username_pembuat)) die("Anda bukan member grup ini.");
if ($threadModel->addThread($username_pembuat, $idgrup, $status)) {
    header("Location: $kembalike?idgrup=$idgrup");
    exit;
} else die("Gagal menambahkan thread.");
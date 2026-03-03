<?php
session_start();
require_once '../services/db.php';
require_once '../model/Thread.php';
if (!isset($_SESSION['loggedin'])) die("Akses ditolak");
$cur_user = $_SESSION['username'];
$idthread = $_POST['idthread'] ?? '';
$new_status = $_POST['status'] ?? '';
$idgrup = $_POST['idgrup'] ?? '';
$threadModel = new Thread($mysqli);
$kembalike = ($_SESSION['role'] === 'dosen') ? '../dsn/detailGrup.php' : '../mhs/detailGrup.php';
$thread = $threadModel->findById($idthread);
if (!$thread) die("Thread tidak ditemukan");
if ($thread['username_pembuat'] !== $cur_user) die("Anda bukan pembuat thread ini");
if ($threadModel->updateStatus($idthread, $new_status)) {
    header("Location: $kembalike?idgrup=$idgrup");
    exit;
} else die("Gagal mengubah status");
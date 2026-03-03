<?php
session_start();
require_once '../services/db.php';
require_once '../model/Thread.php';
if (!isset($_SESSION['loggedin'])) die("Akses ditolak");
$cur_user = $_SESSION['username'];
$idthread = $_POST['idthread'] ?? '';
$idgrup = $_POST['idgrup'] ?? '';
if (!$idthread || !$idgrup) die("Data tidak lengkap");
$threadModel = new Thread($mysqli);
$thread = $threadModel->findById($idthread);
$kembalike = ($_SESSION['role'] === 'dosen') ? '../dsn/detailGrup.php' : '../mhs/detailGrup.php';
if (!$thread) die("Thread tidak ditemukan");
if ($thread['username_pembuat'] !== $cur_user) die("Anda bukan pembuat thread ini");
if ($threadModel->deleteThread($idthread)) {
    header("Location: $kembalike?idgrup=$idgrup");
    exit;
} else die("Gagal menghapus thread");
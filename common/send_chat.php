<?php
session_start();
header('Content-Type: application/json');
require_once '../services/db.php';
require_once '../model/Chat.php';
require_once '../model/Thread.php';
if (!isset($_SESSION['username'], $_SESSION['role'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}
if (!isset($_POST['idthread'], $_POST['message'])) {
    echo json_encode(['success' => false, 'message' => 'Data tidak lengkap']);
    exit;
}
$idthread = (int)$_POST['idthread'];
$message  = trim($_POST['message']);
if ($message === '') {
    echo json_encode(['success' => false, 'message' => 'Pesan kosong']);
    exit;
}
$threadModel = new Thread($mysqli);
$thread = $threadModel->findById($idthread);
if (!$thread) {
    echo json_encode(['success' => false, 'message' => 'Thread tidak ditemukan']);
    exit;
}
if ($thread['status'] !== 'Open') {
    echo json_encode(['success' => false, 'closed'  => true,'message' => 'Thread sudah ditutup. Anda tidak dapat mengirim pesan.']);
    exit;
}
$username = $_SESSION['username'];
$chatModel = new Chat($mysqli);
$chatModel->addChat($idthread, $username, $message);
echo json_encode(['success' => true]);
exit;
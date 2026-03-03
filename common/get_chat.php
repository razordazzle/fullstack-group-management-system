<?php
session_start();
require_once '../services/db.php';
require_once '../model/Chat.php';
if (!isset($_GET['idthread'])) exit;
$idthread = intval($_GET['idthread']);
$chatModel = new Chat($mysqli);
$chats = $chatModel->getChatsByThread($idthread);
echo json_encode($chats);
<?php
session_start();
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: ../index.php");
    exit;
}
include '../services/db.php';
require_once '../model/Thread.php';
require_once '../model/Chat.php';
require_once '../model/Member.php';
require_once '../model/Grup.php';
$cur_user = $_SESSION['username'];
$role = $_SESSION['role'];
$idthread = isset($_GET['idthread']) ? (int)$_GET['idthread'] : 0;
$threadModel = new Thread($mysqli);
$chatModel = new Chat($mysqli);
$memberModel = new Member($mysqli);
$grupModel = new Grup($mysqli);
$thread = $threadModel->findById($idthread);
if (!$thread) die("Thread tidak ditemukan.");
$id_grp = $thread['idgrup'];
if (!$memberModel->isMember($id_grp, $cur_user)) die("Anda bukan anggota grup ini.");
$messages = $chatModel->getChatsByThread($idthread);
$group = $grupModel->findById($id_grp);
$firstChat = $chatModel->getFirstChatByThread($idthread);
$folder = ($role === 'dosen') ? 'dsn' : 'mhs';
$kembalike = "../$folder/detailGrup.php?idgrup=$id_grp";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Thread: <?= $thread['status'] ?></title>
    <style>
        body {
            font-family: Arial;
            background: whitesmoke;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
        h1 { color: purple; }
        .message {
            padding: 10px;
            margin-bottom: 8px;
            border-radius: 6px;
        }
        .self {
            background: #d1ffd1;
            text-align: right;
        }
        .other {
            background: #eee;
            text-align: left;
        }
        .message-meta {
            font-size: 12px;
            color: gray;
            margin-bottom: 3px;
        }
        .chat-box { margin-top: 20px; }
        textarea {
            width: 100%;
            height: 80px;
            padding: 10px;
        }
        button {
            padding: 10px 15px;
            background: purple;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        button:hover { background: darkmagenta; }
        a.back {
            display: inline-block;
            margin-bottom: 15px;
            text-decoration: none;
            color: white;
            background: grey;
            padding: 8px 12px;
            border-radius: 6px;
        }
        a.back:hover { background: darkgrey; }
    </style>
</head>
<body>
    <a href="<?= $kembalike ?>" class="back">← Kembali ke Grup</a>
    <div class="container">
        <h1><?= $firstChat ? htmlspecialchars(mb_strimwidth($firstChat['message'], 0, 50, '...')) : 'Thread tanpa judul' ?></h1>
        <h2>Thread: <?= htmlspecialchars($thread['status']) ?></h2>
        <p><b>Grup:</b> <?= htmlspecialchars($group['nama']) ?> | <b>Dibuat oleh:</b> <?= htmlspecialchars($thread['username_pembuat']) ?> | <b>Status:</b> <?= htmlspecialchars($thread['status']) ?></p>
        <hr>
        <div class="chat-box" id="chatBox"></div>
        <hr>
        <?php if ($thread['status'] === 'Open'): ?>
            <form action="send_chat.php" method="POST">
                <input type="hidden" name="idthread" value="<?= $idthread ?>">
                <input type="hidden" name="idgrup" value="<?= $id_grp ?>">
                <textarea name="message" required placeholder="Tulis pesan..."></textarea><br><br>
                <button type="submit">Kirim</button>
            </form>
        <?php else: ?>
            <p style="color:red; font-style:italic;">🔒 Thread ini sudah ditutup. Anda tidak dapat mengirim pesan.</p>
        <?php endif; ?>
    </div>
    <script>
        const chatBox = document.getElementById("chatBox");
        const curUser = "<?= $_SESSION['username'] ?>";
        const idthread = <?= $idthread ?>;
        const idgrup = <?= $id_grp ?>;
        function loadChats() {
            fetch(`get_chat.php?idthread=${idthread}`).then(res => res.json()).then(data => {
                let html = "";
                data.forEach(msg => {
                    const cls = msg.username === curUser ? "self" : "other";
                    html += `<div class="message ${cls}">
                                <div class="message-meta">${msg.nama} | ${msg.tanggal}</div>
                                <div>${msg.message.replace(/\n/g, "<br>")}</div>
                            </div>`;
                });
                const isScrolledToBottom = chatBox.scrollHeight - chatBox.clientHeight <= chatBox.scrollTop + 50;
                chatBox.innerHTML = html;
                if (isScrolledToBottom) chatBox.scrollTop = chatBox.scrollHeight;
            });
        }
        loadChats();
        setInterval(loadChats, 3000);
        const chatForm = document.querySelector('form[action="send_chat.php"]');
        if (chatForm) {
            chatForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const messageInput = this.message;
                const msg = messageInput.value;
                if (!msg.trim()) return;
                fetch('send_chat.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: `idthread=${idthread}&idgrup=${idgrup}&message=${encodeURIComponent(msg)}`
                }).then(res => res.json()).then(data => {
                    if (data.success) {
                        messageInput.value = '';
                        loadChats();
                        setTimeout(() => {
                            chatBox.scrollTop = chatBox.scrollHeight;
                        }, 100);
                    } else alert("Gagal kirim: " + (data.error || "Unknown error"));
                }).catch(err => console.error(err));
            });
        }
    </script>
</body>
</html>
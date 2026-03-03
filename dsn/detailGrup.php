<?php
session_start();
require_once '../services/db.php';
if (!isset($_SESSION["loggedin"]) || $_SESSION["role"] !== "dosen") {
    header("location: ../index.php");
    exit;
}
if (!isset($_GET['idgrup'])) {
    header("location: ../index.php");
    exit;
}
$idgrup = $_GET['idgrup'];
$usr = $_SESSION['username'];
require_once '../model/Grup.php';
$grupModel = new Grup($mysqli);
$grup = $grupModel->findById($idgrup);
$is_pembuat = $grup['username_pembuat'] === $usr;
require_once '../model/Thread.php';
$threadModel = new Thread($mysqli);
$threads = $threadModel->getThreadByGrup($idgrup);
require_once '../model/Chat.php';
$chatModel = new Chat($mysqli);
$idthread = isset($_GET['idthread']) ? (int)$_GET['idthread'] : 0;
$activeThread = null;
if ($idthread > 0) {
    $activeThread = $threadModel->findById($idthread);
    if (!$activeThread || $activeThread['idgrup'] != $idgrup) {
        $activeThread = null;
        $idthread = 0;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Group Details - <?= $grup['nama'] ?></title>
    <link rel="stylesheet" href="../css/rwd.css">
    <link rel="stylesheet" href="../css/detailgrup.css">
</head>
<body>
    <a href="../index.php" class="btn-back">← Kembali</a>
    <div class="container">
        <h1><?= $grup['nama'] ?></h1>
        <div class="meta-info">
            <b>Pembuat:</b> <?= $grup['nama_pembuat'] ?> |
            <b>Tanggal:</b> <?= $grup['tanggal_pembentukan'] ?> |
            <b>Jenis:</b>
            <span class="badge" style="background-color: <?= $grup['jenis'] == 'Privat' ? 'red' : 'green' ?>;">
                <?= $grup['jenis'] ?>
            </span>
        </div>
        <h3>Deskripsi Grup</h3>
        <div class=""><?= nl2br($grup['deskripsi']) ?></div>
        <p><b>Kode Pendaftaran:</b><code style="padding:3px 6px;font-size:1.1em;"><?= $grup['kode_pendaftaran'] ?></code></p>
        <?php if ($is_pembuat): ?>
            <a href="editGrup.php?idgrup=<?= $grup['idgrup'] ?>" class="btn-primary">✏️ Edit Grup</a>
            <form action="deleteGrup_proses.php" method="POST" onsubmit="return confirm('Yakin ingin menghapus grup ini? Semua data event & member akan ikut terhapus!');" style="display:inline;">
                <input type="hidden" name="idgrup" value="<?= $grup['idgrup'] ?>">
                <button type="submit" class="btn-danger">🗑 Hapus Group</button>
            </form>
        <?php endif; ?>
        <hr>
        <div id="eventArea" style="margin-top:15px;">
            <?php
                $_POST['idgrup'] = $idgrup;
                if (file_exists("../event/listEvent.php")) include "../event/listEvent.php";
            ?>
            <?php if ($is_pembuat): ?>
                <div style="margin-top:10px;">
                    <a href="../event/addEvent.php?idgrup=<?= $idgrup ?>" class="btn-primary">➕ Tambah Event</a>
                </div>
            <?php endif; ?>
        </div>
        <div class="grid-layout">
            <div class="grid-thread-list">
                <h3>Daftar Thread</h3>
                <?php if ($threads->num_rows == 0): ?>
                    <p><i>Belum ada thread.</i></p>
                <?php else: ?>
                    <?php $no = 1; ?>
                    <?php while ($t = $threads->fetch_assoc()): ?>
                        <?php
                            $firstChat = $chatModel->getFirstChatByThread($t['idthread']);
                            $judulThread = $firstChat ? mb_strimwidth($firstChat['message'], 0, 50, '...') : '(Belum ada judul)';
                        ?>
                        <div class="thread-card">
    <div class="thread-info">
        <div class="thread-title">
            <b><?= $no++ ?>. <?= htmlspecialchars($judulThread) ?></b>
        </div>
        <div class="thread-meta">
            <span><b>Pembuat:</b> <?= htmlspecialchars($t['nama_pembuat']) ?></span><br>
            <span><b>Tanggal:</b> <?= $t['tanggal_pembuatan'] ?></span>
        </div>
        <span class="thread-status <?= $t['status'] === 'Open' ? 'status-open' : 'status-close' ?>">
            <?= $t['status'] ?>
        </span>
    </div>
    <div class="thread-actions">
        <?php if ($t['username_pembuat'] === $_SESSION['username']): ?>
            <form action="../common/ubahStatus_proses.php" method="post">
                <input type="hidden" name="idthread" value="<?= $t['idthread'] ?>">
                <input type="hidden" name="idgrup" value="<?= $idgrup ?>">
                <select name="status">
                    <option value="Open" <?= $t['status'] === 'Open' ? 'selected' : '' ?>>Open</option>
                    <option value="Close" <?= $t['status'] === 'Close' ? 'selected' : '' ?>>Close</option>
                </select>
                <button type="submit" class="btn-secondary">Ubah</button>
            </form>

            <form action="../common/deleteThread_proses.php" method="post"
                  onsubmit="return confirm('Yakin ingin menghapus thread ini?');">
                <input type="hidden" name="idthread" value="<?= $t['idthread'] ?>">
                <input type="hidden" name="idgrup" value="<?= $idgrup ?>">
                <button type="submit" class="btn-danger">Hapus</button>
            </form>
        <?php endif; ?>

        <a href="?idgrup=<?= $idgrup ?>&idthread=<?= $t['idthread'] ?>" class="btn-primary">
            Buka
        </a>
    </div>
</div>

                    <?php endwhile; ?>
                <?php endif; ?>
            </div>
            <!-- kanan -->
            <div class="grid-chat-area">
                <?php if ($idthread > 0): ?>
                    <div class="chat_box">
                        <div class="chat-header">
                            <b>Diskusi (ID: <?= $idthread ?>)</b>
                            <a href="?idgrup=<?= $idgrup ?>" style="color:red;font-weight:bold;">[Tutup]</a>
                        </div>

                        <div id="chat-container">
                            <div style="text-align:center;color:grey;">Memuat pesan...</div>
                        </div>

                        <div class="chat-input-area">
                            <?php if ($activeThread['status'] === 'Open'): ?>
                                <form id="chat-form" class="chat-input-form">
                                    <input type="text" name="message" placeholder="Tulis pesan..." required>
                                    <button type="submit">➤</button>
                                </form>
                            <?php else: ?>
                                <div class="thread-closed-msg">
                                     🔒 Thread ini telah ditutup.
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php else: ?>
                    <p style="text-align:center;color:grey;margin-top:30px;">
                        <i>Pilih thread untuk membuka chat</i>
                    </p>
                <?php endif; ?>
            </div>
            <div style="margin-bottom:15px;">
            <a href="../common/addThread.php?idgrup=<?= $idgrup ?>" class="btn-primary">
                Tambah Thread
            </a>
        </div>

        </div>
        <?php if ($is_pembuat): ?>
            <hr>
            <div id="memberArea" style="margin-top:15px;">
                <?php
                $_POST['idgrup'] = $idgrup;
                if (file_exists("../member/manageMember.php")) include "../member/manageMember.php";
                ?>
            </div>
        <?php endif; ?>
    </div>

    <script>
        const chatContainer = document.getElementById('chat-container');
        const curUser = "<?= $usr ?>";
        const idthread = <?= $idthread ?>;

        let isFirstLoad = true;

        if (idthread > 0) {
            function loadChats() {
                fetch('../common/get_chat.php?idthread=' + idthread)
                    .then(res => res.json())
                    .then(data => {
                        let html = '';
                        if (data.length === 0) {
                            html = '<div style="text-align:center; padding-top:20px; color:grey;">Belum ada pesan.</div>';
                        } else {
                            data.forEach(c => {
                                let cls = (c.username === curUser) ? 'chat-self' : 'chat-other';
                                let senderName = (c.username === curUser) ? 'Anda' : c.nama;
                                html += `<div class="chat-bubble ${cls}">
                                        <div style="font-size:0.75rem; font-weight:bold; color:purple;">${senderName}</div>
                                        <div>${c.message.replace(/\n/g,'<br>')}</div>
                                        <div class="chat-meta">${c.tanggal}</div>
                                      </div>`;
                            });
                        }

                        const isScrolledToBottom = chatContainer.scrollHeight - chatContainer.clientHeight <= chatContainer.scrollTop + 100;

                        chatContainer.innerHTML = html;

                        if (isFirstLoad || isScrolledToBottom) {
                            chatContainer.scrollTop = chatContainer.scrollHeight;
                            isFirstLoad = false;
                        }
                    });
            }

            loadChats();
            setInterval(loadChats, 2000);

            const chatForm = document.getElementById('chat-form');
            if (chatForm) {
                chatForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const msg = this.message.value;
                    if (!msg.trim()) return;

                    fetch('../common/send_chat.php', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/x-www-form-urlencoded'
                            },
                            body: `idthread=${idthread}&message=${encodeURIComponent(msg)}`
                        })
                        .then(res => res.json())
                        .then(res => {
                            if (res.success) {
                                this.message.value = '';
                                loadChats();
                                setTimeout(() => {
                                    chatContainer.scrollTop = chatContainer.scrollHeight;
                                }, 300);
                            } else {
                                alert('Gagal mengirim pesan. thread sudah ditutup atau terjadi kesalahan.');
                            }
                        });
                });
            }
        }
    </script>
</body>
</html>
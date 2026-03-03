<?php
session_start();
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION["role"] !== "mahasiswa") {
    header("location: ../index.php");
    exit;
}
if (!isset($_GET['idgrup'])) {
    header("location: ../index.php");
    exit;
}
include '../services/db.php';
$cur_user = $_SESSION['username'];
$id_grp = $_GET['idgrup'];
$idthread = isset($_GET['idthread']) ? (int)$_GET['idthread'] : 0;
require_once '../model/Member.php';
require_once '../model/Grup.php';
require_once '../model/Event.php';
require_once '../model/Thread.php';
require_once '../model/Chat.php';
$memberModel = new Member($mysqli);
$grupModel = new Grup($mysqli);
$eventModel = new Event($mysqli);
$threadModel = new Thread($mysqli);
$chatModel = new Chat($mysqli);
$data_grp = $grupModel->findById($id_grp);
$res_member = $memberModel->listMembers($id_grp);
$res_event = $eventModel->findByGroup($id_grp);
$threads = $threadModel->getThreadByGrup($id_grp);
$is_pembuat = ($data_grp['username_pembuat'] === $cur_user);
$activeThread = null;
if ($idthread > 0) {
    $activeThread = $threadModel->findById($idthread);
    if (!$activeThread || $activeThread['idgrup'] != $id_grp) {
        $activeThread = null;
        $idthread = 0;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Detail Grup - <?= htmlspecialchars($data_grp['nama']) ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../css/rwd.css">
    <link rel="stylesheet" href="../css/detailgrup_mhs.css">
</head>
<body>
    <a href="../index.php" class="btn-back">← Kembali</a>
    <div class="container">
        <h1><?= htmlspecialchars($data_grp['nama']); ?></h1>
        <p>
            <b>Pembuat:</b> <?= htmlspecialchars($data_grp['nama_pembuat']); ?> |
            <b>Tanggal:</b> <?= $data_grp['tanggal_pembentukan']; ?> |
            <b>Jenis:</b> <span class="badge"><?= $data_grp['jenis']; ?></span>
        </p>
        <div class="deskripsi-box"><?= nl2br($data_grp['deskripsi']); ?></div>
        <p><b>Kode Join:</b>
            <span class="code-box">
                <?= $data_grp['kode_pendaftaran']; ?>
            </span>
        </p>
        <?php if ($is_pembuat): ?>
        <?php endif; ?>
        <div style="margin: 15px 0;">
            <a href="../common/addThread.php?idgrup=<?= $id_grp ?>" class="btn-primary">+ Tambah Thread</a>
        </div>
        <hr>
        <h3>Daftar Event</h3>
        <?php if (!empty($res_event)): ?>
            <div class="event-grid">
                <?php foreach ($res_event as $evt): ?>
                    <div class="event-card">
                        <?php
                        $poster = "../uploads/event_" . $evt['idevent'] . $evt['poster_extension'];
                        if (file_exists($poster)) {
                            echo '<img src="' . $poster . '" class="event-img">';
                        } else {
                            echo '<div class="event-img">No Image</div>';
                        }
                        ?>
                        <div class="event-content">
                            <h4 class="event-title"><?= htmlspecialchars($evt['judul']); ?></h4>
                            <span class="event-date">
                                <?= date("d M Y, H:i", strtotime($evt['tanggal'])); ?>
                            </span>
                            <p><?= nl2br(htmlspecialchars($evt['keterangan'])); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p style="color:grey; font-style:italic;">Belum ada event</p>
        <?php endif; ?>
        <hr>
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
                                <b><?= $no++ ?>. <?= htmlspecialchars($judulThread) ?></b><br>
                                <b>Pembuat:</b> <?= htmlspecialchars($t['nama_pembuat']) ?><br>
                                <b>Tanggal:</b> <?= $t['tanggal_pembuatan'] ?><br>
                                <span class="thread-status <?= $t['status'] === 'Open' ? 'status-open' : 'status-close' ?>">
                                    <?= $t['status'] ?>
                                </span>
                            </div>
                            <div class="thread-actions">
                                <div class="thread-action-group">
                                    <?php if ($t['username_pembuat'] === $_SESSION['username']): ?>
                                        <form action="../common/ubahStatus_proses.php" method="post" class="form-change-status">
                                            <input type="hidden" name="idthread" value="<?= $t['idthread'] ?>">
                                            <input type="hidden" name="idgrup" value="<?= $id_grp ?>">
                                            <select name="status" class="select-status">
                                                <option value="Open" <?= $t['status'] === 'Open' ? 'selected' : '' ?>>Open</option>
                                                <option value="Close" <?= $t['status'] === 'Close' ? 'selected' : '' ?>>Close</option>
                                            </select>
                                            <button type="submit" class="btn-secondary btn-sm">Ubah</button>
                                        </form>
                                        <form action="../common/deleteThread_proses.php" method="post" class="form-delete-thread" onsubmit="return confirm('Yakin ingin menghapus thread ini?');">
                                            <input type="hidden" name="idthread" value="<?= $t['idthread'] ?>">
                                            <input type="hidden" name="idgrup" value="<?= $id_grp ?>">
                                            <button type="submit" class="btn-danger btn-sm">Hapus</button>
                                        </form>
                                    <?php endif; ?>
                                    <a href="?idgrup=<?= $id_grp ?>&idthread=<?= $t['idthread'] ?>" class="btn-primary btn-sm">Buka</a>
                                </div>
                            </div>
                        </div>

                    <?php endwhile; ?>
                <?php endif; ?>
            </div>
            <div class="grid-chat-area">
                <?php if ($idthread > 0 && $activeThread): ?>
                    <div class="chat_box">
                        <div class="chat-header">
                            <b>Diskusi (ID: <?= $idthread ?>)</b>
                            <a href="?idgrup=<?= $id_grp ?>" style="text-decoration:none; color:red; font-weight:bold;">[Tutup Chat]</a>
                        </div>
                        <div id="chat-container">
                            <div style="text-align:center; padding-top:20px; color:grey;">Memuat pesan...</div>
                        </div>
                        <div class="chat-input-area">
                            <?php if ($activeThread['status'] === 'Open'): ?>
                                <form id="chat-form" class="chat-input-form">
                                    <input type="text" name="message" placeholder="Tulis pesan..." autocomplete="off" required><button type="submit">➤</button>
                                </form>
                            <?php else: ?>
                                <div class="thread-closed-msg">🔒 Thread ini telah ditutup.</div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php else: ?>
                    <p style="text-align:center; color:grey; margin-top:30px;">
                        <i>Pilih thread di kiri untuk melihat chat.</i>
                    </p>
                <?php endif; ?>
            </div>
        </div>
        <h3>Daftar Anggota</h3>
        <table>
            <tr>
                <th>No</th>
                <th>Username</th>
                <th>Nama</th>
                <th>Tipe</th>
            </tr>
            <?php
            $i = 1;
            foreach ($res_member as $m):
                $highlightClass = ($m['username'] === $cur_user) ? "highlight-row" : "";
            ?>
                <tr class="<?= $highlightClass ?>">
                    <td><?= $i++ ?></td>
                    <td><?= htmlspecialchars($m['username']) ?>
                        <?= $m['username'] === $cur_user ? "<b>(Anda)</b>" : "" ?>
                    </td>
                    <td><?= htmlspecialchars($m['nama']) ?></td>
                    <td><?= ucfirst($m['tipe']) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
    <script>
        const chatContainer = document.getElementById('chat-container');
        const curUser = "<?= $cur_user ?>";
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
                                            <div class="chat-sender">${senderName}</div>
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
                                alert('Gagal mengirim pesan.');
                            }
                        });
                });
            }
        }
    </script>
</body>
</html>
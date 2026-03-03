<?php
session_start();
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login.php");
    exit;
}
$usr = $_SESSION["username"];
$role = $_SESSION["role"];
require './services/db.php';
require_once 'model/Grup.php';
$grupModel = new Grup($mysqli);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Home</title>
    <link rel="stylesheet" href="css/utama.css">
    <link rel="stylesheet" href="css/rwd.css">
</head>
<body>
    <h1>Selamat Datang, <?= $usr ?>!</h1>
    <p>Anda masuk sebagai : <b><?= ucfirst($role) ?></b></p>
    <hr>
    <div>
        <?php
        if ($role == 'admin') {
            echo '<h2>Menu Admin</h2>';
            echo '<a href="dsn/manageDosen.php" class="button-link">Manage Dosen</a>';
            echo '<a href="mhs/manageMahasiswa.php" class="button-link">Manage Mahasiswa</a>';
        } elseif ($role == 'dosen') {
            echo '<h2>Dashboard Dosen</h2>';
            echo '<a href="dsn/addGrup.php" class="button-link">Buat Grup Baru</a>';
            $grups_buat = $grupModel->getByCreator($usr);
            echo '<h3>Grup yang Anda Buat:</h3>';
            if (!empty($grups_buat)) {
                echo '<div class="cardContainer">';
                foreach ($grups_buat as $g) {
                    echo '<a class="card" href="dsn/detailGrup.php?idgrup=' . $g['idgrup'] . '">';
                    echo '<h4>' . $g['nama'] . '</h4>';
                    echo '<p>' . $g['deskripsi'] . '</p>';
                    echo '<p><b>Kode:</b> ' . $g['kode_pendaftaran'] . '</p>';
                    echo '</a>';
                }
                echo '</div>';
            } else {
                echo '<p>Belum ada grup yang Anda buat.</p>';
            }

            echo '</div>';
            $grups_join = $grupModel->getGroupsForMember($usr, true);
            echo '<h3>Grup yang Menginvite Anda:</h3>';
            if (!empty($grups_join)) {
                echo '<div class="cardContainer">';
                foreach ($grups_join as $g) {
                    echo '<a class="card" href="dsn/detailGrup.php?idgrup=' . $g['idgrup'] . '">';
                    echo '<h4>' . $g['nama'] . '</h4>';
                    echo '<p>' . $g['deskripsi'] . '</p>';
                    echo '<p><b>Jenis:</b> <span class="badge">' . $g['jenis'] . '</span></p>';
                    echo '</a>';
                }
                echo '</div>';
            } else echo '<p>Belum ada grup yang anda gabung sebagai anggota.</p>';
        } elseif ($role == 'mahasiswa') {
            echo '<h2>Dashboard Mahasiswa</h2>';
            $result = $grupModel->getGroupsForMember($usr);
            echo '<h3>Grup yang Anda Ikuti:</h3>';
            if (!empty($result)) {
                echo '<div class="cardContainer">';
                foreach ($result as $row) {
                    echo '<a class="card" href="mhs/detailGrup.php?idgrup=' . $row['idgrup'] . '">';
                    echo '<h4>' . $row['nama'] . '</h4>';
                    echo '<p>' . $row['deskripsi'] . '</p>';
                    echo '<p><b>Jenis:</b> <span class="badge">' . $row['jenis'] . '</span></p>';
                    echo '</a>';
                }
                echo '</div>';
            } else echo '<p>Anda belum bergabung dengan grup manapun.</p>';
            echo '<hr><h3>Grup Publik yang Belum Anda Ikuti:</h3>';
            $pub = $grupModel->getPublicNotJoined($usr);
            if (!empty($pub)) {
                echo '<div class="cardContainer">';
                foreach ($pub as $row) {
                    echo '<div class="card">';
                    echo '<h4>' . $row['nama'] . '</h4>';
                    echo '<p>' . $row['deskripsi'] . '</p>';
                    echo '<p><b>Jenis:</b> <span class="badge">' . $row['jenis'] . '</span></p>';
                    echo '<form action="mhs/joinGrup_proses.php" method="POST">';
                    echo '<input type="hidden" name="idgrup" value="' . $row['idgrup'] . '">';
                    echo '<button type="submit" class="joinBtn">Join Grup</button>';
                    echo '</form>';
                    echo '</div>';
                }
                echo '</div>';
            } else echo '<p>Tidak ada grup publik yang tersedia</p>';
        }
        ?>
    </div>
    <hr>
    <a href="change_password.php" class="button-link" style="background:purple;">Reset Password</a>
    <a href="logout.php" class="button-link" style="background:#d80000ff;">Logout</a>
</body>
</html>
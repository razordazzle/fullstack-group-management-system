<?php
session_start();
require_once '../services/db.php';
if (!isset($_SESSION["loggedin"]) || $_SESSION["role"] !== "dosen") {
  header("location: ../index.php");
  exit;
}
$idgrup = $_GET['idgrup'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah Event</title>
  <link rel="stylesheet" href="../css/rwd.css">
  <style>
    body {
      background-color: var(--main-bg-color);
      margin: 0;
      padding: 20px;
      font-family: Arial, sans-serif;
      color: var(--primary-text-color);
    }
    .btn-back {
      display: inline-block;
      padding: 10px 15px;
      background: #666;
      color: white;
      text-decoration: none;
      border-radius: 6px;
      cursor: pointer;
      font-size: 14px;
      position: fixed;
      top: 15px;
      left: 15px;
      z-index: 1000;
    }
    .btn-back:hover {
      background: #444;
    }
    .wrapper {
      max-width: 480px;
      margin: 80px auto 50px auto;
      background-color: var(--card-bg-color);
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
      border: 1px solid var(--border-color);
    }
    h2 {
      text-align: center;
      margin-top: 0;
      margin-bottom: 20px;
      color: var(--accent-color);
    }
    label {
      font-weight: bold;
      color: var(--primary-text-color);
      margin-bottom: 6px;
      display: block;
    }
    .input-box {
      width: 100%;
      padding: 11px;
      margin-bottom: 16px;
      border-radius: 6px;
      border: 1px solid var(--border-color);
      background-color: var(--input-bg);
      color: var(--primary-text-color);
      font-size: 15px;
      box-sizing: border-box;
    }
    .input-box:focus {
      outline: none;
      border-color: var(--accent-color);
    }
    input[type="datetime-local"] {
      color-scheme: light dark;
    }
    textarea.input-box {
      height: 100px;
      resize: vertical;
    }
    button {
      width: 100%;
      padding: 10px;
      background: var(--accent-color);
      color: white;
      border: none;
      border-radius: 8px;
      font-size: 15px;
      cursor: pointer;
      font-weight: bold;
    }
    button:hover { filter: brightness(0.8); }
  </style>
</head>
<body>
  <a href="../dsn/detailGrup.php?idgrup=<?= $idgrup ?>" class="btn-back">← Kembali</a>
  <div class="wrapper">
    <h2>Tambah Event</h2>
    <form action="addEvent_proses.php" method="post" enctype="multipart/form-data">
      <input type="hidden" name="idgrup" value="<?= htmlspecialchars($idgrup) ?>">
      <label>Judul:</label><input class="input-box" type="text" name="judul" required placeholder="Masukkan judul event...">
      <label>Tanggal:</label><input class="input-box" type="datetime-local" name="tanggal" required>
      <label>Jenis:</label>
      <select class="input-box" name="jenis">
        <option value="Privat">Privat</option>
        <option value="Publik">Publik</option>
      </select>
      <label>Keterangan:</label><textarea class="input-box" name="keterangan" placeholder="Deskripsi event..."></textarea>
      <label>Poster:</label><input class="input-box" type="file" name="poster" accept="image/*">
      <button type="submit">Simpan Event</button>
    </form>
  </div>
</body>
</html>
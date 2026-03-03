<?php
session_start();
require_once '../services/db.php';
if (!isset($_SESSION["loggedin"]) || $_SESSION["role"] !== "dosen") {
    header("location: ../index.php");
    exit;
}
$idevent = $_GET['idevent'];
$idgrup = $_GET['idgrup'];
require_once '../model/Event.php';
$eventModel = new Event($mysqli);
$event = $eventModel->findById($idevent);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Event</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
            z-index: 100;
        }
        .btn-back:hover { background: #444; }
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
            margin-bottom: 6px;
            display: block;
            color: var(--primary-text-color);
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
        input[type="datetime-local"] { color-scheme: light dark; }
        textarea.input-box {
            height: 100px;
            resize: vertical;
        }
        button {
            width: 100%;
            padding: 10px;
            background-color: var(--accent-color);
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
    <a href="../dsn/detailGrup.php?idgrup=<?= $idgrup ?>" class="btn-back">← Back to Group Details</a>
    <div class="wrapper">
        <h2>Edit Event</h2>
        <form action="../event/editEvent_proses.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="idevent" value="<?= $event['idevent'] ?>">
            <input type="hidden" name="idgrup" value="<?= $idgrup ?>">
            <label>Title:</label><input class="input-box" type="text" name="judul" value="<?= htmlspecialchars($event['judul']) ?>" required>
            <label>Date:</label><input class="input-box" type="datetime-local" name="tanggal" value="<?= date('Y-m-d\TH:i', strtotime($event['tanggal'])) ?>" required>
            <label>Type:</label>
            <select class="input-box" name="jenis">
                <option value="Privat" <?= $event['jenis'] == 'Privat' ? 'selected' : '' ?>>Private</option>
                <option value="Publik" <?= $event['jenis'] == 'Publik' ? 'selected' : '' ?>>Public</option>
            </select>
            <label>Keterangan:</label><textarea class="input-box" name="keterangan"><?= htmlspecialchars($event['keterangan']) ?></textarea>
            <label>Poster (kosongkan jika tidak diubah):</label><input class="input-box" type="file" name="poster" accept="image/*">
            <button type="submit">Update Event</button>
        </form>
    </div>
</body>
</html>
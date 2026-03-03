<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/rwd.css">
    <link rel="stylesheet" href="../css/joingrup.css">
    <title>Join Grup</title>
</head>
<body>
    <a href="../index.php" class="btn-back">← Kembali</a>
    <div class="wrapper">
        <h2>Bergabung dengan Grup</h2>
        <?php if (isset($_GET['error'])): ?>
            <div class="error-msg"><?= $_GET['error']; ?></div>
        <?php endif; ?>
        <form action="joinGrup_proses.php" method="POST">
            <label>Masukkan Kode Grup:</label><input class="input-text" type="text" name="kode_grup" placeholder="Contoh: GRP-a82jd9" required>
            <button type="submit">Join Grup</button>
        </form>
    </div>
</body>
</html>
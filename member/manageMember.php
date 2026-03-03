<?php
require_once '../services/db.php';
require_once '../model/Member.php';
require_once '../model/Grup.php';
$idgrup = $_POST['idgrup'] ?? $_GET['idgrup'] ?? null;
$memberModel = new Member($mysqli);
$grupModel = new Grup($mysqli);
$grup = $grupModel->findById($idgrup);
$creator = $grup['username_pembuat'] ?? null;
if (isset($_POST['add'])) {
    $usr = $_POST['username'];
    if ($usr === $creator) {
    } else {
        $memberModel->add($idgrup, $usr);
    }
}
if (isset($_POST['remove'])) {
    $usr = $_POST['username'];
    if ($usr === $creator) {
    } else {
        $memberModel->remove($idgrup, $usr);
    }
}
$keyword = isset($_POST['keyword']) ? $_POST['keyword'] : "";
$calon_rows = $memberModel->searchCandidates($keyword, $idgrup);
$anggota_rows = $memberModel->listMembers($idgrup);
$cur_member = [];
foreach ($anggota_rows as $m) {
    $cur_member[] = $m['username'];
}
?>
<br>
<h4>Manage Mahasiswa/Dosen</h4>
<form method="post">
    <input type="text" name="keyword" placeholder="Search ID/Name">
    <input type="hidden" name="idgrup" value="<?= $idgrup ?>">
    <input type="submit" value="Search">
</form><br>
<div class="table-wrapper">
    <table border="1" width="100%">
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Role</th>
            <th>Aksi</th>
        </tr>
        <?php foreach ($calon_rows as $m): ?>
            <tr>
                <td><?= $m['id'] ?></td>
                <td><?= $m['nama'] ?></td>
                <td><span class="role-badge"><?= ucfirst($m['tipe']) ?></span></td>
                <td>
                    <form method="post" style="display:inline;">
                        <input type="hidden" name="idgrup" value="<?= $idgrup ?>">
                        <input type="hidden" name="username" value="<?= $m['username'] ?>">
                        <?php if (in_array($m['username'], $cur_member)): ?>
                            <button type="submit" name="remove" onclick="return confirm('Apakah anda yakin ingin menghapus member ini?')">Remove</button>
                        <?php else: ?>
                            <button type="submit" name="add">Add</button>
                        <?php endif; ?>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
<br>
<h4>Daftar Anggota Grup</h4>
<div class="table-wrapper">
    <table border="1" width="100%">
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Role</th>
            <th>Username</th>
            <th>Aksi</th>
        </tr>
        <?php foreach ($anggota_rows as $a): ?>
            <tr>
                <td><?= $a['id'] ?></td>
                <td><?= $a['nama'] ?></td>
                <td><span class="role-badge"><?= ucfirst($a['tipe']) ?></span></td>
                <td><?= $a['username'] ?></td>
                <td>
                    <?php if ($a['username'] === $creator): ?>
                        <strong>Owner</strong>
                    <?php else: ?>
                        <form method="post" style="display:inline;">
                            <input type="hidden" name="idgrup" value="<?= $idgrup ?>">
                            <input type="hidden" name="username" value="<?= $a['username'] ?>">
                            <button type="submit" name="remove" onclick="return confirm('Apakah anda yakin ingin menghapus member ini?')">Remove</button>
                        </form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
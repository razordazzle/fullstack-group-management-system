<?php
require_once '../services/db.php';
require_once '../model/Event.php';
$idgrup = $_POST['idgrup'];
$eventModel = new Event($mysqli);
$events = $eventModel->findByGroup($idgrup);
?>
<h3>Daftar Event</h3>
<div class="table-wrapper">
  <table border="1" width="100%">
    <tr>
      <th>Judul</th>
      <th>Tanggal</th>
      <th>Jenis</th>
      <th>Keterangan</th>
      <th>Poster</th>
      <th>Aksi</th>
    </tr>
    <?php foreach ($events as $row): ?>
      <tr>
        <td><?= $row['judul'] ?></td>
        <td><?= $row['tanggal'] ?></td>
        <td><?= $row['jenis'] ?></td>
        <td><?= nl2br($row['keterangan']) ?></td>
        <td>
          <?php if (!empty($row['poster_extension'])): ?>
            <img src="../uploads/event_<?= $row['idevent'] . $row['poster_extension'] ?>" width="100">
          <?php else: ?>
            <i>Tidak ada poster</i>
          <?php endif; ?>
        </td>
        <td>
          <a href="../event/editEvent.php?idevent=<?= $row['idevent'] ?>&idgrup=<?= $idgrup ?>"><button>Edit</button></a> |
          <form action="../event/deleteEvent_proses.php" method="POST" style="display:inline;">
            <input type="hidden" name="idevent" value="<?= $row['idevent'] ?>">
            <input type="hidden" name="idgrup" value="<?= $idgrup ?>">
            <button type="submit" onclick="return confirm('Yakin ingin menghapus event ini?')">Delete</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>
</div>
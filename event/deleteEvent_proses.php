<?php
require_once '../services/db.php';
require_once '../model/Event.php';
$idevent=$_POST['idevent'];
$idgrup=$_POST['idgrup'];
$event = new Event($mysqli);
$row = $event->findById($idevent);
if($row && !empty($row['poster_extension'])){
    $path="../uploads/event_".$idevent.$row['poster_extension'];
    if(file_exists($path)) unlink($path);
}
$event->delete($idevent);
$mysqli->close();
header("Location: ../dsn/detailGrup.php?idgrup=$idgrup");
exit;
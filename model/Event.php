<?php
class Event{
    private $mysqli;

    public function __construct($db_connection){
        $this->mysqli = $db_connection;
    }

    public function create($idgrup,$judul,$judul_slug,$tanggal,$keterangan,$jenis,$poster_extension){
        $stmt = $this->mysqli->prepare("INSERT INTO event (idgrup,judul,`judul-slug`,tanggal,keterangan,jenis,poster_extension) VALUES (?,?,?,?,?,?,?)");
        $stmt->bind_param("issssss", $idgrup, $judul, $judul_slug, $tanggal, $keterangan, $jenis, $poster_extension);
        $ok = $stmt->execute();
        if($ok) $id = $stmt->insert_id;
        else $id = false;
        $stmt->close();
        return $id;
    }

    public function update($idevent,$judul,$judul_slug,$tanggal,$keterangan,$jenis,$poster_extension=null){
        if($poster_extension !== null){
            $stmt = $this->mysqli->prepare("UPDATE event SET judul=?,`judul-slug`=?,tanggal=?,keterangan=?,jenis=?,poster_extension=? WHERE idevent=?");
            $stmt->bind_param("ssssssi", $judul, $judul_slug, $tanggal, $keterangan, $jenis, $poster_extension, $idevent);
        }else{
            $stmt = $this->mysqli->prepare("UPDATE event SET judul=?,`judul-slug`=?,tanggal=?,keterangan=?,jenis=? WHERE idevent=?");
            $stmt->bind_param("sssssi", $judul, $judul_slug, $tanggal, $keterangan, $jenis, $idevent);
        }
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function delete($idevent){
        $stmt = $this->mysqli->prepare("DELETE FROM event WHERE idevent=?");
        $stmt->bind_param("i", $idevent);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function findById($idevent){
        $stmt = $this->mysqli->prepare("SELECT * FROM event WHERE idevent=?");
        $stmt->bind_param("i", $idevent);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row;
    }

    public function findByGroup($idgrup){
        $stmt = $this->mysqli->prepare("SELECT * FROM event WHERE idgrup=? ORDER BY tanggal DESC");
        $stmt->bind_param("i", $idgrup);
        $stmt->execute();
        $res = $stmt->get_result();
        $rows = [];
        while($r = $res->fetch_assoc()) $rows[] = $r;
        $stmt->close();
        return $rows;
    }
}

?>

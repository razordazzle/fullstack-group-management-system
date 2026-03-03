<?php
class Grup{
    private $mysqli;

    public function __construct($db_connection){
        $this->mysqli = $db_connection;
    }

    public function create($username_pembuat, $nama, $deskripsi, $tanggal, $jenis, $kode){
        $stmt = $this->mysqli->prepare("INSERT INTO grup (username_pembuat,nama,deskripsi,tanggal_pembentukan,jenis,kode_pendaftaran) VALUES (?,?,?,?,?,?)");
        $stmt->bind_param("ssssss", $username_pembuat, $nama, $deskripsi, $tanggal, $jenis, $kode);
        $ok = $stmt->execute();
        if ($ok) $id = $stmt->insert_id;
        else $id = false;
        $stmt->close();
        return $id;
    }

    public function findById($idgrup){
        $sql = "SELECT g.*, COALESCE(m.nama, d.nama) AS nama_pembuat FROM grup g
                LEFT JOIN mahasiswa m ON g.username_pembuat = m.nrp
                LEFT JOIN dosen d ON g.username_pembuat = d.npk
                WHERE g.idgrup = ?
                ";
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param("i", $idgrup);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function findByCode($kode){
        $stmt = $this->mysqli->prepare("SELECT idgrup, nama FROM grup WHERE kode_pendaftaran=?");
        $stmt->bind_param("s", $kode);
        $stmt->execute();
        $res = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $res;
    }

    public function getByCreator($username) {
        $stmt = $this->mysqli->prepare("SELECT * FROM grup WHERE username_pembuat=? ORDER BY tanggal_pembentukan DESC");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $res = $stmt->get_result();
        $rows = [];
        while ($r = $res->fetch_assoc()) $rows[] = $r;
        $stmt->close();
        return $rows;
    }
    public function getGroupsForMember($username, $exclude_creator = false){
        if ($exclude_creator) {
            $stmt = $this->mysqli->prepare("SELECT g.* FROM grup g INNER JOIN member_grup mg ON g.idgrup=mg.idgrup WHERE mg.username=? AND g.username_pembuat <> ? ORDER BY g.tanggal_pembentukan DESC");
            $stmt->bind_param("ss", $username, $username);
        } else {
            $stmt = $this->mysqli->prepare("SELECT g.* FROM grup g INNER JOIN member_grup mg ON g.idgrup=mg.idgrup WHERE mg.username=? ORDER BY g.tanggal_pembentukan DESC");
            $stmt->bind_param("s", $username);
        }
        $stmt->execute();
        $res = $stmt->get_result();
        $rows = [];
        while ($r = $res->fetch_assoc()) $rows[] = $r;
        $stmt->close();
        return $rows;
    }

    public function getPublicNotJoined($username){
        $stmt = $this->mysqli->prepare("SELECT * FROM grup WHERE jenis='publik' AND idgrup NOT IN (SELECT idgrup FROM member_grup WHERE username=?) ORDER BY tanggal_pembentukan DESC");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $res = $stmt->get_result();
        $rows = [];
        while ($r = $res->fetch_assoc()) $rows[] = $r;
        $stmt->close();
        return $rows;
    }

    public function update($idgrup, $nama, $deskripsi, $jenis){
        $stmt = $this->mysqli->prepare("UPDATE grup SET nama=?,deskripsi=?,jenis=? WHERE idgrup=?");
        $stmt->bind_param("sssi", $nama, $deskripsi, $jenis, $idgrup);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function deleteWithDependencies($idgrup){
        $del_event = $this->mysqli->prepare("DELETE FROM event WHERE idgrup=?");
        $del_event->bind_param("i", $idgrup);
        $del_event->execute();
        $del_event->close();
        $del_member = $this->mysqli->prepare("DELETE FROM member_grup WHERE idgrup=?");
        $del_member->bind_param("i", $idgrup);
        $del_member->execute();
        $del_member->close();
        $del_grp = $this->mysqli->prepare("DELETE FROM grup WHERE idgrup=?");
        $del_grp->bind_param("i", $idgrup);
        $ok = $del_grp->execute();
        $del_grp->close();
        return $ok;
    }
}

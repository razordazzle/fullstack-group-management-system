<?php
class Thread{

    private $conn;

    public function __construct($conn){
        $this->conn = $conn;
    }

    public function addThread($username_pembuat, $idgrup, $status){
        $sql = "INSERT INTO `thread` (username_pembuat, idgrup, tanggal_pembuatan, status) VALUES (?, ?, NOW(), ?)";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) die("Prepare failed: " . $this->conn->error);
        $stmt->bind_param("sis", $username_pembuat, $idgrup, $status);
        return $stmt->execute();
    }

    public function getThreadByGrup($idgrup){
        $sql = "SELECT  t.*, COALESCE(m.nama, d.nama) AS nama_pembuat FROM thread t
                LEFT JOIN mahasiswa m ON t.username_pembuat = m.nrp
                LEFT JOIN dosen d ON t.username_pembuat = d.npk
                WHERE t.idgrup = ?
                ORDER BY t.tanggal_pembuatan DESC
                ";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $idgrup);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function findById($idthread){
        $stmt = $this->conn->prepare("SELECT * FROM thread WHERE idthread = ?");
        $stmt->bind_param("i", $idthread);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function updateStatus($idthread, $status){
        $stmt = $this->conn->prepare("UPDATE thread SET status = ? WHERE idthread = ?");
        if (!$stmt) die("Prepare failed: " . $this->conn->error);
        $stmt->bind_param("si", $status, $idthread);
        return $stmt->execute();
    }
    public function deleteThread($idthread){
        $stmt = $this->conn->prepare("DELETE FROM thread WHERE idthread = ?");
        if (!$stmt) die("Prepare failed: " . $this->conn->error);
        $stmt->bind_param("i", $idthread);
        return $stmt->execute();
    }
}

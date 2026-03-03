<?php
class Chat{
    private $mysqli;

    public function __construct($mysqli){$this->mysqli = $mysqli;}

    public function getChatsByThread($idthread){
        $sql = "SELECT c.username_pembuat AS username, c.isi AS message, c.tanggal_pembuatan AS tanggal,
                CASE
                    WHEN m.nrp IS NOT NULL THEN m.nama
                    WHEN d.npk IS NOT NULL THEN d.nama
                    ELSE c.username_pembuat
                END AS nama
                FROM chat c
                LEFT JOIN akun a ON a.username = c.username_pembuat
                LEFT JOIN mahasiswa m ON m.nrp = a.nrp_mahasiswa
                LEFT JOIN dosen d ON d.npk = a.npk_dosen
                WHERE c.idthread = ?
                ORDER BY c.tanggal_pembuatan ASC
                ";
        $stmt = $this->mysqli->prepare($sql);
        if (!$stmt) die("Prepare error: " . $this->mysqli->error);
        $stmt->bind_param("i", $idthread);
        $stmt->execute();
        $res = $stmt->get_result();
        $data = [];
        while ($row = $res->fetch_assoc()) {
            $data[] = $row;
        }
        $stmt->close();
        return $data;
    }
    public function getFirstChatByThread($idthread){
        $stmt = $this->mysqli->prepare("
            SELECT isi AS message, tanggal_pembuatan AS tanggal FROM chat
            WHERE idthread = ?
            ORDER BY tanggal_pembuatan ASC
            LIMIT 1
        ");
        if (!$stmt) die("Prepare error: " . $this->mysqli->error);
        $stmt->bind_param("i", $idthread);
        $stmt->execute();
        $res = $stmt->get_result();
        $data = $res->fetch_assoc();
        $stmt->close();
        return $data;
    }

    public function addChat($idthread, $username, $message){
        $stmt = $this->mysqli->prepare("INSERT INTO chat (idthread, username_pembuat, isi, tanggal_pembuatan) VALUES (?, ?, ?, NOW())");
        if (!$stmt) die("Prepare error: " . $this->mysqli->error);
        $stmt->bind_param("iss", $idthread, $username, $message);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }
    public function getChatsByThreadWithNama($idthread){
        $stmt = $this->mysqli->prepare("
            SELECT c.username_pembuat AS username, c.isi AS message, c.tanggal_pembuatan AS tanggal,
            COALESCE(m.nama, d.nama, c.username_pembuat) AS nama
            FROM chat c
            LEFT JOIN mahasiswa m ON c.username_pembuat = m.nrp
            LEFT JOIN dosen d ON c.username_pembuat = d.npk
            ORDER BY c.tanggal_pembuatan ASC
        ");
        $stmt->execute();
        $res = $stmt->get_result();
        $data = [];
        while ($row = $res->fetch_assoc()) { $data[] = $row; }
        $stmt->close();
        return $data;
    }
}
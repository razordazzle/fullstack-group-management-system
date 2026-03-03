<?php
class Member{
    private $mysqli;

    public function __construct($db_connection){
        $this->mysqli = $db_connection;
    }

    public function add($idgrup, $username){
        $stmt = $this->mysqli->prepare("INSERT INTO member_grup (idgrup,username) VALUES (?,?)");
        $stmt->bind_param("is", $idgrup, $username);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function remove($idgrup, $username){
        $stmt = $this->mysqli->prepare("DELETE FROM member_grup WHERE idgrup=? AND username=?");
        $stmt->bind_param("is", $idgrup, $username);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function isMember($idgrup, $username){
        $sql = "SELECT 1 FROM grup g
                LEFT JOIN member_grup mg ON g.idgrup = mg.idgrup AND mg.username = ?
                WHERE g.idgrup = ? AND (g.username_pembuat = ? OR mg.username IS NOT NULL)
                LIMIT 1
                ";

        $stmt = $this->mysqli->prepare($sql);
        if (!$stmt) die("Prepare gagal: " . $this->mysqli->error);
        $stmt->bind_param("sis", $username, $idgrup, $username);
        $stmt->execute();
        $res = $stmt->get_result();
        $ok = ($res->num_rows > 0);
        $stmt->close();
        return $ok;
    }
    public function listMembers($idgrup){
        $sql = "SELECT a.username, COALESCE(m.nrp,d.npk) AS id, COALESCE(m.nama,d.nama) AS nama, 
                       CASE WHEN m.nrp IS NOT NULL THEN 'mahasiswa' ELSE 'dosen' END AS tipe
                FROM (
                    SELECT username FROM member_grup WHERE idgrup=?
                    UNION
                    SELECT username_pembuat AS username FROM grup WHERE idgrup=?
                ) mg
                INNER JOIN akun a ON mg.username=a.username
                LEFT JOIN mahasiswa m ON a.nrp_mahasiswa=m.nrp
                LEFT JOIN dosen d ON a.npk_dosen=d.npk
                ORDER BY nama ASC";
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param("ii", $idgrup, $idgrup);
        $stmt->execute();
        $res = $stmt->get_result();
        $rows = [];
        while ($r = $res->fetch_assoc()) $rows[] = $r;
        $stmt->close();
        return $rows;
    }

    public function searchCandidates($keyword, $idgrup)
    {
        $kw = "%" . $keyword . "%";
        $stmt = $this->mysqli->prepare("SELECT username_pembuat FROM grup WHERE idgrup=?");
        $stmt->bind_param("i", $idgrup);
        $stmt->execute();
        $res = $stmt->get_result()->fetch_assoc();
        $creator = $res ? $res['username_pembuat'] : '';
        $stmt->close();
        $sql = "(SELECT m.nrp AS id, m.nama AS nama, a.username, 'mahasiswa' AS tipe 
                        FROM akun a 
                        JOIN mahasiswa m ON m.nrp=a.nrp_mahasiswa 
                        WHERE (a.username LIKE ? OR m.nama LIKE ? OR m.nrp LIKE ?) 
                        AND a.username NOT IN (SELECT username FROM member_grup WHERE idgrup=?) 
                        AND a.username <> ?) 
                        UNION 
                        (SELECT d.npk AS id, d.nama AS nama, a.username, 'dosen' AS tipe 
                        FROM akun a 
                        JOIN dosen d ON d.npk=a.npk_dosen 
                        WHERE (a.username LIKE ? OR d.nama LIKE ? OR d.npk LIKE ?) 
                        AND a.username NOT IN (SELECT username FROM member_grup WHERE idgrup=?) 
                        AND a.username <> ?) 
                        ORDER BY nama ASC";
        $stmt2 = $this->mysqli->prepare($sql);
        $stmt2->bind_param("sssissssis", $kw, $kw, $kw, $idgrup, $creator, $kw, $kw, $kw, $idgrup, $creator);
        $stmt2->execute();
        $res2 = $stmt2->get_result();
        $rows = [];
        while ($r = $res2->fetch_assoc()) $rows[] = $r;
        $stmt2->close();
        return $rows;
    }
}
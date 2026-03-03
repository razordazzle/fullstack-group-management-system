<?php
class Akun{
    private $mysqli;
    public function __construct($db_connection){ $this->mysqli = $db_connection; }
    public function findByUsername($username){
        $stmt = $this->mysqli->prepare("SELECT username,password,npk_dosen,nrp_mahasiswa FROM akun WHERE username=?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row;
    }
    public function changePassword($username,$hashed_password){
        $stmt = $this->mysqli->prepare("UPDATE akun SET password=? WHERE username=?");
        $stmt->bind_param("ss", $hashed_password, $username);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }
}
?>
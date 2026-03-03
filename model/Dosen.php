<?php
class Dosen{
    public $npk;
    public $nama;
    public $foto_extension;
    public $username;
    public $password;
    private $mysqli;

    public function __construct($db_connection,$npk="",$nama="",$foto_extension="",$username="",$password=""){
        $this->mysqli=$db_connection;
        $this->npk=$npk;
        $this->nama=$nama;
        $this->foto_extension=$foto_extension;
        $this->username=$username;
        $this->password=$password;
    }

    public function save(){
        $check=$this->mysqli->prepare("SELECT npk FROM dosen WHERE npk=?");
        $check->bind_param("s",$this->npk);
        $check->execute();
        $res=$check->get_result();
        $check->close();
        if($res->num_rows>0) return false;
        $stmt=$this->mysqli->prepare("INSERT INTO dosen (npk,nama,foto_extension) VALUES (?,?,?)");
        $stmt->bind_param("sss",$this->npk,$this->nama,$this->foto_extension);
        $is_success=$stmt->execute();
        $stmt->close();
        if($is_success){
            $stmtAkun=$this->mysqli->prepare("INSERT INTO akun (username,password,npk_dosen) VALUES (?,?,?)");
            $stmtAkun->bind_param("sss",$this->username,$this->password,$this->npk);
            $stmtAkun->execute();
            $stmtAkun->close();
        }
        return $is_success;
    }

    public function update($original_npk){
        $stmt=$this->mysqli->prepare("UPDATE dosen SET npk=?,nama=?,foto_extension=? WHERE npk=?");
        $stmt->bind_param("ssss",$this->npk,$this->nama,$this->foto_extension,$original_npk);
        $is_success=$stmt->execute();
        $stmt->close();
        return $is_success;
    }

    public function delete(){
        $stmt_akun=$this->mysqli->prepare("DELETE FROM akun WHERE npk_dosen=?");
        $stmt_akun->bind_param("s",$this->npk);
        $stmt_akun->execute();
        $stmt_akun->close();
        $stmt_dsn=$this->mysqli->prepare("DELETE FROM dosen WHERE npk=?");
        $stmt_dsn->bind_param("s",$this->npk);
        $stmt_dsn->execute();
        $stmt_dsn->close();
        return true;
    }

    public static function getAllDosen($mysqli,$start_from,$limit){
        $stmt=$mysqli->prepare("SELECT * FROM dosen ORDER BY nama ASC LIMIT ?,?");
        $stmt->bind_param("ii",$start_from,$limit);
        $stmt->execute();
        $res=$stmt->get_result();
        $dosens=[];
        while($row=$res->fetch_assoc()){$dosens[]=$row;}
        $stmt->close();
        return $dosens;
    }

    public static function getTotalDosen($mysqli){
        $stmt=$mysqli->prepare("SELECT COUNT(*) AS total FROM dosen");
        $stmt->execute();
        $res=$stmt->get_result();
        $row = $res->fetch_assoc();
        $stmt->close();
        return $row['total'];
    }

    public static function findById($mysqli, $npk){
        $stmt=$mysqli->prepare("SELECT * FROM dosen WHERE npk=?");
        $stmt->bind_param("s",$npk);
        $stmt->execute();
        $res=$stmt->get_result();
        $dosen=$res->fetch_assoc();
        $stmt->close();
        return $dosen;
    }
}
?>
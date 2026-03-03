<?php
class Mahasiswa{
    public $nrp;
    public $nama;
    public $gender;
    public $angkatan;
    public $tanggal_lahir;
    public $foto_extention;
    public $password;
    public $username;
    private $mysqli;

    public function __construct($db_connection,$nrp="",$nama="",$gender="",$tanggal_lahir="",$angkatan="",$foto_extention="",$password="",$username=""){
        $this->mysqli=$db_connection;
        $this->nrp=$nrp;
        $this->nama=$nama;
        $this->gender=$gender;
        $this->tanggal_lahir=$tanggal_lahir;
        $this->angkatan=$angkatan;
        $this->foto_extention=$foto_extention;
        $this->password=$password;
        $this->username=$username;
    }

    public function save(){
        $check=$this->mysqli->prepare("SELECT nrp FROM mahasiswa WHERE nrp=?");
        $check->bind_param("s",$this->nrp);
        $check->execute();
        $res=$check->get_result();
        $check->close();
        if($res->num_rows > 0) return false;
        $stmt=$this->mysqli->prepare("INSERT INTO mahasiswa (nrp,nama,gender,tanggal_lahir,angkatan,foto_extention) VALUES (?,?,?,?,?,?)");
        $stmt->bind_param("ssssis",$this->nrp,$this->nama,$this->gender,$this->tanggal_lahir,$this->angkatan,$this->foto_extention);
        $is_success=$stmt->execute();
        $stmt->close();
        if($is_success){
            $stmtAkun=$this->mysqli->prepare("INSERT INTO akun (username,password,nrp_mahasiswa) VALUES (?,?,?)");
            $stmtAkun->bind_param("sss",$this->username,$this->password,$this-> nrp);
            $stmtAkun->execute();
            $stmtAkun->close();
        }
        return $is_success;
    }

    public function update($original_nrp){
        $stmt=$this->mysqli->prepare("UPDATE mahasiswa SET nrp=?,nama=?,gender=?,tanggal_lahir=?,angkatan=?,foto_extention=? WHERE nrp=?");
        $stmt->bind_param("ssssiss",$this->nrp,$this->nama,$this->gender,$this->tanggal_lahir,$this->angkatan,$this->foto_extention,$original_nrp);
        $is_success=$stmt->execute();
        $stmt->close();
        return $is_success;
    }

    public function delete(){
        $stmt_akun=$this->mysqli->prepare("DELETE FROM akun WHERE nrp_mahasiswa=?");
        $stmt_akun->bind_param("s",$this->nrp);
        $stmt_akun->execute();
        $stmt_akun->close();
        $stmt_mhs=$this->mysqli->prepare("DELETE FROM mahasiswa WHERE nrp=?");
        $stmt_mhs->bind_param("s",$this->nrp);
        $stmt_mhs->execute();
        $stmt_mhs->close();
        return true;
    }

    public static function getAllMahasiswa($mysqli,$start_from,$limit){
        $stmt=$mysqli->prepare("SELECT * FROM mahasiswa ORDER BY nama ASC LIMIT ?,?");
        $stmt->bind_param("ii",$start_from,$limit);
        $stmt->execute();
        $res=$stmt->get_result();
        $mahasiswas=[];
        while($row=$res->fetch_assoc()){$mahasiswas[]=$row;}
        $stmt->close();
        return $mahasiswas;
    }

    public static function getTotalMahasiswa($mysqli){
        $stmt=$mysqli->prepare("SELECT COUNT(*) AS total FROM mahasiswa");
        $stmt->execute();
        $res=$stmt->get_result();
        $row=$res->fetch_assoc();
        $stmt->close();
        return $row['total'];
    }

    public static function findById($mysqli, $nrp){
        $stmt=$mysqli->prepare("SELECT * FROM mahasiswa WHERE nrp=?");
        $stmt->bind_param("s",$nrp);
        $stmt->execute();
        $res=$stmt->get_result();
        $mahasiswa=$res->fetch_assoc();
        $stmt->close();
        return $mahasiswa;
    }
}

<?php
require_once '../services/db.php';
require_once '../model/Dosen.php';
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION["role"] !== "admin"){
    header("location: ../index.php");
    exit;
}
$limit=5;
$cur_page=isset($_GET['page']) && is_numeric($_GET['page']) && (int)$_GET['page'] > 0 ? (int)$_GET['page'] : 1;
$start=($cur_page-1)*$limit;
$total=Dosen::getTotalDosen($mysqli);
$total_page=ceil($total/$limit);
if($cur_page>$total_page && $total_page>0){
    $cur_page=$total_page;
    $start=($cur_page-1)*$limit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="../css/managedosen.css">
    <link rel="stylesheet" href="../css/rwd.css">
    <title>Manage Dosen</title>
    <style>
        .active{color:blue; background-color:white; font-weight:bold;}
        .pagination{margin-top:20px;}
        .pagination a{
            display:inline-block;
            margin:0 4px;
            padding:6px 12px;
            text-decoration:none;
            border:1px solid blue;
            border-radius:5px;
            color:blue;
            transition:all 0.3s ease;
        }
        .pagination a:hover{background-color:blue; color:white;}
        .pagination a.active{background-color:blue; color:white; cursor:default;}
    </style>
</head>
<body>
    <a href="addDosen.php">
        <button style="cursor: pointer;">Add Dosen</button></a>
    <?php
    $dosens=Dosen::getAllDosen($mysqli,$start,$limit);
    echo "<table border='1'>
            <tr>
                <th>NPK</th>
                <th>Nama</th>
                <th>Foto</th>
                <th>Aksi</th>
            </tr>";
    foreach($dosens as $dosen){
        $path='../uploads/'.$dosen['nama']."-".$dosen['npk'].$dosen['foto_extension'];
        echo "<tr>
                <td>".$dosen['npk']."</td>
                <td>".$dosen['nama']."</td>
                <td><img src='".$path."' width='100'></td>
                <td>
                    <a href='editDosen.php?id=".$dosen['npk']."'>Edit</a> |
                    <a href='deleteDosen_proses.php?id=".$dosen['npk']."' onclick=\"return confirm('Are you sure you want to delete this dosen?');\">Delete</a>
              </tr>";
    }
    echo "</table>";
    ?>
    <div class="pagination">
        <?php
        $prev=$cur_page-1;
        echo "<a href='manageDosen.php?page={$prev}'>Prev </a>";
        for($i=1; $i<=$total_page; $i++):
            $active=($i==$cur_page) ? 'active' : '';
            echo "<a href='manageDosen.php?page={$i}' class='{$active}'>{$i}</a>";
        endfor;
        $next=$cur_page+1;
        echo "<a href='manageDosen.php?page={$next}'> Next</a>";
        ?>
        <br><br>
    </div>
    <div class="back-link"><a href="../index.php">Back to Home</a></div>
</body>
</html>
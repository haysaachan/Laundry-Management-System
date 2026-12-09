<?php
include "../koneksi.php";

//$id_outlet = $_POST['id_outlet'];
$nama = $_POST['nama'];
$alamat = $_POST['alamat'];
$tlp = $_POST['tlp'];

$var = "INSERT INTO tb_outlet VALUES('','$nama','$alamat','$tlp')";
// var_dump($var);
$hasil = mysqli_query($koneksi, "INSERT INTO tb_outlet VALUES('','$nama','$alamat','$tlp')");

if(!$hasil){
    echo "Gagal Memasukkan Data Outlet" . mysqli_error($koneksi);
}else{
    header('Location:../dashboard.php?page=outlet');
    exit;
}


?>
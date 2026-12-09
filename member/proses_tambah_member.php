<?php
include "../koneksi.php";

//$id_outlet = $_POST['id_member'];
$nama = $_POST['nama'];
$alamat = $_POST['alamat'];
$jenis_kelamin = $_POST['jenis_kelamin'];
$tlp = $_POST['tlp'];

$var = "INSERT INTO tb_member VALUES('','$nama','$alamat','$jenis_kelamin','$tlp')";
// var_dump($var);
$hasil = mysqli_query($koneksi, "INSERT INTO tb_member VALUES('','$nama','$alamat','$jenis_kelamin','$tlp')");

if(!$hasil){
    echo "Gagal Memasukkan Data Member" . mysqli_error($koneksi);
}else{
    header('Location:../dashboard.php?page=tambah_transaksi');
    exit;
}


?>
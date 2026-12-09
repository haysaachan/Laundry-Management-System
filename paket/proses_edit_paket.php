<?php
include "../koneksi.php";   
$id = $_POST['id'];
$jenis = $_POST['jenis'];
$nama = $_POST['nama_paket'];
$harga = $_POST['harga'];

// echo $test = "UPDATE tb_paket SET jenis='$jenis', nama_paket='$nama', harga='$harga' WHERE id_paket='$id'";

$hasil = mysqli_query($koneksi, "UPDATE tb_paket SET jenis='$jenis', nama_paket='$nama', harga='$harga' WHERE id_paket='$id'");

if(!$hasil){
    echo "Gagal Mengedit Data Paket" . mysqli_error($koneksi);
}else{
   
    header('Location:../dashboard.php?page=paket');
    exit;
}

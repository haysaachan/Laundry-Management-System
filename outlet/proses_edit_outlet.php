<?php
include "../koneksi.php";   
$id = $_POST['id'];
$nama = $_POST['nama'];
$alamat = $_POST['alamat'];
$tlp = $_POST['tlp'];

$hasil = mysqli_query($koneksi, "UPDATE tb_outlet SET nama='$nama', alamat='$alamat', tlp='$tlp' WHERE id_outlet='$id'");

if(!$hasil){
    echo "Gagal Mengedit Data Outlet" . mysqli_error($koneksi);
}else{
   
    header('Location:../dashboard.php?page=outlet');
    exit;
}

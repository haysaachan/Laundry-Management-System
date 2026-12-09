<?php
include "../koneksi.php";   
$id = $_POST['id'];
$nama = $_POST['nama'];
$alamat = $_POST['alamat'];
$jenis_kelamin = $_POST['jenis_kelamin'];
$tlp = $_POST['tlp'];

$hasil = mysqli_query($koneksi, "UPDATE tb_member SET nama='$nama', alamat='$alamat',jenis_kelamin='$jenis_kelamin', tlp='$tlp' WHERE id_member='$id'");

if(!$hasil){
    echo "Gagal Mengedit Data Member" . mysqli_error($koneksi);
}else{
   
    header('Location:../dashboard.php?page=member');
    exit;
}

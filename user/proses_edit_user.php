<?php
include "../koneksi.php";   
$id = $_POST['id'];
$nama = $_POST['nama'];
$username = $_POST['username'];
$outlet = $_POST['id_outlet'];
$role = $_POST['role'];

$hasil = mysqli_query($koneksi, "UPDATE tb_user SET nama='$nama', username='$username', id_outlet='$outlet', role='$role' WHERE id_user='$id'");

if(!$hasil){
    echo "Gagal Mengedit Data User" . mysqli_error($koneksi);
}else{
   
    header('Location:../dashboard.php?page=user');
    exit;
}

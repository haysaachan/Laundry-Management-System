<?php
$cari_transaksi = mysqli_num_rows(mysqli_query($koneksi, "SELECT id_member FROM tb_transaksi WHERE id_member='$id_member'"));
if($cari_transaksi % 3 == 0 && $cari_transaksi !=0){
    $diskon = 0.1;
}else{
    $diskon = 0;
}
?>
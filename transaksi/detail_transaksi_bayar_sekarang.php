<?php
if(@$_POST['bayar_sekarang']){
    $tgl_bayar = date("Y-m-d H:i:s");
    mysqli_query($koneksi, "UPDATE tb_transaksi SET dibayar='dibayar', tgl_bayar='$tgl_bayar' WHERE id='$idtransaksi'");
    header("Location:".$_SERVER["REQUEST_URL"]);
}
?>
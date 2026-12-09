<?php
session_start();
include "../koneksi.php";

if (isset($_GET['id'])) {
    $idtransaksi = $_GET['id'];
} elseif (isset($_SESSION['idtransaksi'])) {
    $idtransaksi = $_SESSION['idtransaksi'];
}

if (isset($_GET['status']) && isset($idtransaksi)) {
    $status = $_GET['status'];
    $query = "UPDATE tb_transaksi SET status='$status' WHERE id_transaksi='$idtransaksi'";
    mysqli_query($koneksi, $query);
    echo "<script>window.location.href=window.location.href</script>";
} else {
    echo "Invalid request";
}
?>

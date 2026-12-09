<?php
include "../koneksi.php"; // Include your database connection file

// Check if the required parameters are set
if(isset($_GET['id']) && isset($_GET['status'])) {
    $id_transaksi = $_GET['id']; // Assuming the column name is id_transaksi
    $status = $_GET['status'];

    // Update the status in the database
    $query = mysqli_query($koneksi, "UPDATE tb_transaksi SET status='$status' WHERE id_transaksi='$id_transaksi'");

    // Check if the query was successful
    if($query) {
        echo "<script>window.location.href='../dashboard.php?page=laporan&status=$status';</script>";
    } else {
        echo "Error updating status: " . mysqli_error($koneksi);
    }
} else {
    echo "ID and status parameters are required.";
}
?>

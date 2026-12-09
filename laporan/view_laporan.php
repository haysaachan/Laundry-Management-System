<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Transaksi SanLaundry</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Gulzar&family=Merriweather:wght@300&family=PT+Serif&display=swap');
        body {
            font-family: 'Gulzar', serif;
            font-family: 'Merriweather', serif;
            font-family: 'PT Serif', serif;
            padding: 200px;
            background-color: #F3F7FA;
        }

        h2 {
            color: #393B42;
            text-align: center;
            margin-bottom: 40px;
        }

        table {
            border-collapse: collapse;
            width: 70%;
            margin-left: auto;
            margin-right: 120px;
            background-color: #FFFFFF;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }

        th,
        td {
            border: 1px solid #ECECEC;
            padding: 15px;
            text-align: left;
        }

        th {
            background-color: #87C4FF;
            font-weight: bold;
            text-align: center;
        }

        tr:nth-child(even) {
            background-color: #F7F9FE;
        }

        select {
            width: 100%;
            padding: 8px;
            border-radius: 5px;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }

        select {
            width: 150px;
            padding: 8px;
            border-radius: 5px;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }

        input[type="date"] {
            padding: 8px;
            border-radius: 5px;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }

        input[type="submit"] {
            padding: 10px 20px;
            background-color: #86B6F6;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        input[type="submit"]:hover {
            background-color: #87C4FF;
        }
    </style>
</head>

<body>
    
    <center>
        <br>
        <!-- Form for generating report -->
        <form action="laporan/cetak_laporan.php" target="blank" method="POST">
            <span>Tanggal Awal</span>
            <input type="date" name="masukan_tgl_awal" required>
            <span>Tanggal Akhir</span>
            <input type="date" name="masukan_tgl_akhir" required>
            <input type="submit" name="tombol_cetak_laporan" required>
        </form>
        <br>
        <br><br>
        <!-- Table for displaying transaction data -->
        <table border="1">
            <thead>
                <tr>
                    <th>Kode Invoice</th>
                    <th>Nama Pegawai</th>
                    <th>Nama Paket</th>
                    <th>Status
            <select onchange="filterTable(this.value)">
                <option value="">All</option>
                <option value="baru" <?php if ($_GET['status'] === 'baru') echo 'selected'; ?>>Baru</option>
                <option value="proses" <?php if ($_GET['status'] === 'proses') echo 'selected'; ?>>Proses</option>
                <option value="selesai" <?php if ($_GET['status'] === 'selesai') echo 'selected'; ?>>Selesai</option>
                <option value="diambil" <?php if ($_GET['status'] === 'diambil') echo 'selected'; ?>>Diambil</option>
            </select>
        </th>

                </tr>
            </thead>
            <tbody>
                <!-- PHP code for fetching and displaying transaction data -->
                <?php
                // Include your database connection file
                // include "../koneksi.php";

                // Define the status based on GET parameters
                if (isset($_GET['status']) && !empty($_GET['status'])) {
                    $status = $_GET['status'];
                    $status_filter = "WHERE status LIKE '%$status%'";
                } else {
                    $status_filter = "";
                }

                // Construct the SQL query based on user role
                if ($_SESSION['role'] == 'admin' || $_SESSION['role'] == 'owner') {
                    $query = mysqli_query($koneksi, "SELECT *, tb_outlet.id_outlet AS id_outlet_tb_outlet, tb_outlet.nama AS nama_outlet, tb_transaksi.id_transaksi AS id_transaksi, tb_member.nama AS nama_member FROM tb_detail_transaksi
                    INNER JOIN tb_transaksi ON tb_detail_transaksi.id_transaksi=tb_transaksi.id_transaksi
                    INNER JOIN tb_member ON tb_transaksi.id_member=tb_member.id_member
                    INNER JOIN tb_paket ON tb_detail_transaksi.id_paket=tb_paket.id_paket
                    INNER JOIN tb_outlet ON tb_transaksi.id_outlet=tb_outlet.id_outlet
                    INNER JOIN tb_user ON tb_transaksi.id_user=tb_user.id_user $status_filter GROUP BY kode_invoice");
                } else {
                    $id_outlet = $_SESSION['id_outlet'];
                    if ($status_filter != "") {
                        $id_outlet = "AND tb_outlet.id_outlet='$id_outlet'";
                    } else {
                        $id_outlet = "WHERE tb_outlet.id_outlet='$id_outlet'";
                    }

                    $query = mysqli_query($koneksi, "SELECT *, tb_outlet.id_outlet AS id_outlet_tb_outlet, tb_outlet.nama AS nama_outlet, tb_transaksi.id_transaksi AS id_transaksi, tb_member.nama AS nama_member FROM tb_detail_transaksi
                    INNER JOIN tb_transaksi ON tb_detail_transaksi.id_transaksi=tb_transaksi.id_transaksi
                    INNER JOIN tb_member ON tb_transaksi.id_member=tb_member.id_member
                    INNER JOIN tb_paket ON tb_detail_transaksi.id_paket=tb_paket.id_paket
                    INNER JOIN tb_outlet ON tb_transaksi.id_outlet=tb_outlet.id_outlet
                    INNER JOIN tb_user ON tb_transaksi.id_user=tb_user.id_user $status_filter  $id_outlet GROUP BY kode_invoice");
                }

                // Loop through the query results and display data
                while ($baris = mysqli_fetch_assoc($query)) {
                    $batas_waktu = $baris['batas_waktu'];
                    $kode_invoice = $baris['kode_invoice'];
                    $nama_member = $baris['nama'];
                    $id_transaksi = $baris['id_transaksi'];
                    $baris_status = $baris['status'];
                ?>
                    <tr>
                        <!-- Existing columns -->
                        <td align="left">
                            <!-- Content for the "Nama Outlet" column -->
                            Nama Outlet: <b><?= $baris['nama_outlet'] ?></b>
                        </td>
                    </tr>
                    <tr>
                        <!-- Existing columns -->
                        <td align="left">
                            <!-- Content for the "Batas Pengambilan" and "Kode Invoice" columns -->
                            <?php
                            $pecah_string_tanggal = explode(" ", $batas_waktu);
                            echo $batas_waktu;
                            $pecah_string_hari = explode("-", $pecah_string_tanggal['0']);
                            $pecah_string_jam = explode(":", $pecah_string_tanggal['1']);
                
                            echo "Batas Pengambilan : " . $pecah_string_hari['2'] . "-" . $pecah_string_hari['1'] . "-" . $pecah_string_hari['0'];
                            echo "<br>";
                            echo "Jam :" . $pecah_string_jam['0'] . ":" . $pecah_string_jam['1'];
                            echo "<br><br>";
                
                            echo "<br>" . $kode_invoice . "<br>";
                            ?>
                        </td>
                
                        <!-- Existing columns -->
                        <td><?= $nama_member ?></td>
                
                        <!-- Existing columns -->
                        <td align="left">
    <?php
    // Query to get package details
    $query_paket = mysqli_query($koneksi, "SELECT nama_paket, qty, harga FROM tb_detail_transaksi INNER JOIN tb_paket ON tb_detail_transaksi.id_paket=tb_paket.id_paket WHERE id_transaksi='$id_transaksi'");
    $total_harga = 0; // Initialize total harga

    while ($data_paket = mysqli_fetch_assoc($query_paket)) {
        echo $data_paket['nama_paket'] . "<br>";

        // Calculate and accumulate total harga for each paket
        $harga_paket = $data_paket['harga'];
        $qty_paket = $data_paket['qty'];
        $total_harga_paket = $harga_paket * $qty_paket;
        $total_harga += $total_harga_paket;
        echo "<br>";
    }

    // Get additional cost from the database (assuming it's stored in the variable $biaya_tambahan)
    $biaya_tambahan = $baris['biaya_tambahan'];

    // Calculate the final total harga including discount and additional cost
    $diskon = $total_harga * $baris['diskon'];
    $total_harga_setelah_diskon = $total_harga - $diskon;
    $total_harga_final = $total_harga_setelah_diskon + $biaya_tambahan;

    // Display the final total harga
    echo "Total Harga: <b>Rp." . number_format($total_harga_final, 0, ',', '.') . "</b>";
    ?>
</td>
                
                        <!-- Existing column for status -->
                        <td>
                            <!-- Dropdown for changing status -->
                            <select onchange="pilihStatus(this.value, <?= $id_transaksi ?>)">
                                <option value="baru" <?php if ($baris_status == 'baru') echo "selected"; ?>>Baru</option>
                                <option value="proses" <?php if ($baris_status == 'proses') echo "selected"; ?>>Proses</option>
                                <option value="selesai" <?php if ($baris_status == 'selesai') echo "selected"; ?>>Selesai</option>
                                <option value="diambil" <?php if ($baris_status == 'diambil') echo "selected"; ?>>Diambil</option>
                            </select>
                            <br>
                            <a href="dashboard.php?page=detail_transaksi&idtransaksi=<?= $id_transaksi ?>" class="view-btn">Lihat Detail</a>
                            <!-- JavaScript function for handling status change -->
                            <script>
                                function pilihStatus(value, id) {
                                    // Construct the redirection URL with id and status parameters
                                    let redirectUrl = `./laporan/proses_edit_status_laporan.php?id=${id}&status=${value}`;
                                    // Redirect to the URL for status update
                                    window.location.href = redirectUrl;
                                }
                            </script>
                        </td>
                
                        

                    </tr>
                <?php
                }
                ?>
            </tbody>
        </table>
        <script>
        // Function to export table data to Excel
        document.getElementById("export-btn").addEventListener("click", function () {
            const table = document.querySelector("table");
            const rows = Array.from(table.querySelectorAll("tr"));

            const wb = XLSX.utils.book_new();
            const ws = XLSX.utils.table_to_sheet(table);

            XLSX.utils.book_append_sheet(wb, ws, "Sheet1");

            const today = new Date().toISOString().slice(0, 10);
            const filename = `Laporan_Transaksi_SanLaundry_${today}.xlsx`;

            /* Start of code from ./laporan/cetak_laporan.php */
            // Set up a POST request to download the Excel file
            const xhr = new XMLHttpRequest();
            xhr.open("POST", "laporan/cetak_laporan.php", true);
            xhr.responseType = "blob";

            xhr.onload = function () {
                if (this.status === 200) {
                    const blob = new Blob([this.response], { type: "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" });
                    const link = document.createElement("a");
                    link.href = window.URL.createObjectURL(blob);
                    link.download = filename;
                    link.click();
                }
            };

            xhr.send();
            /* End of code from ./laporan/cetak_laporan.php */
        });

        function pilihStatus(value, id) {
            // Construct the redirection URL with id and status parameters
            let redirectUrl = `./laporan/proses_edit_status_laporan.php?id=${id}&status=${value}`;
            // Redirect to the URL for status update
            window.location.href = redirectUrl;
        }

        function filterTable(status) {
            // Construct the redirection URL with status parameter
            let redirectUrl = `dashboard.php?page=laporan&status=${status}`;
            // Redirect to the URL for status filtering
            window.location.href = redirectUrl;
        }
    </script>
</body>

</html>

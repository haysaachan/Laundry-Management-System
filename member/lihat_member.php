<?php
// include "../koneksi.php";
$query = "SELECT * FROM tb_member";
if(isset($_POST['cari'])) {
    $search = mysqli_real_escape_string($koneksi, $_POST['cari']);
    // Cek apakah input pencarian berupa angka
    if(is_numeric($search)) {
        // Jika input pencarian adalah angka, cari berdasarkan ID member
        $query .= " WHERE id_member LIKE '%$search%'";
    } else {
        // Jika input pencarian bukan angka, cari berdasarkan nama member
        $query .= " WHERE nama LIKE '%$search%'";
    }
}
$result = mysqli_query($koneksi, $query);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Member SanLaundry</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Gulzar&family=Merriweather:wght@300&family=PT+Serif&display=swap');
        body {
            font-family: 'Gulzar', serif;
            font-family: 'Merriweather', serif;
            font-family: 'PT Serif', serif;
            padding-top: 200px;
            padding-left: 300px;
            padding-right: 250px;
            background-color: #F3F7FA;
        }

        h2 {
            color: #393B42;
            text-align: center;
            margin-bottom: 40px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            background-color: #FFFFFF;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        th, td {
            border: 1px solid #ECECEC;
            padding: 15px;
            text-align: center;
        }

        th {
            background-color: #87C4FF;
            font-weight: bold;
            text-align: center;
        }

        tr:nth-child(even) {
            background-color: #F7F9FE;
        }

        .tambah-member-container {
            margin-bottom: 20px;
            text-align: center;
        }

        .tambah-member {
            display: inline-block;
            background-color: #86B6F6;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            cursor: pointer;
            border: 0;
            float: left;
        }

        .tambah-member:hover {
            background-color: #87C4FF;
        }

        .search-container {
            margin-bottom: 20px;
            text-align: center;
        }

        .search-container input[type="text"] {
            padding: 8px;
            width: 30%;
            border-radius: 5px;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }

        .search-container button[type="submit"] {
            padding: 8px 15px;
            background-color: #86B6F6;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .search-container button[type="submit"]:hover {
            background-color: #87C4FF;
        }

        .export-container {
            float: right;
        }

        .export {
            display: inline-block;
            background-color: #86B6F6;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            cursor: pointer;
            border: 0;
        }

        .export:hover {
            background-color: #87C4FF;
        }

        .bx-trash, .bx-edit {
            color: #4070F4;
        }

        .bx-trash:hover, .bx-edit:hover {
            color: #87C4FF;
        }
    </style>
</head>
<body>


    <div id="member-table">
        <h2>Data Member SanLaundry</h2>
        <div class="search-container">
            <form action="" method="post">
                <input type="text" placeholder="Cari member" name="cari">
                <button type="submit">Search</button>
            </form>
        </div>
        <div class="tambah-member-container">
            <a href="dashboard.php?page=tambah_member" class="tambah-member">+ Tambah Member</a>
        </div>

        <div class="export-container">
            <button class="export" id="export-btn">Export to Excel</button>
        </div>

        <table>
            <thead>
                <tr>
                    <th>ID Member</th>
                    <th>Nama Member</th>
                    <th>Alamat</th>
                    <th>Jenis Kelamin</th>
                    <th>Telepon</th>
                    <th colspan="2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                while ($row = mysqli_fetch_assoc($result)) {
                ?>
                    <tr>
                        <td><?= $row['id_member'] ?></td>
                        <td><?= $row['nama'] ?></td>
                        <td><?= $row['alamat'] ?></td>
                        <td><?= $row['jenis_kelamin'] ?></td>
                        <td><?= $row['tlp'] ?></td>
                        <td>
                            <a href="dashboard.php?page=edit_member&id_member=<?= $row['id_member'] ?>">
                                <i class='bx bx-edit'></i>
                            </a>
                        </td>
                        <td>
                            <?php
                            // Check if member has transactions
                            $id_member = $row['id_member'];
                            $query_check_transactions = "SELECT COUNT(*) as total FROM tb_transaksi WHERE id_member='$id_member'";
                            $result_check_transactions = mysqli_query($koneksi, $query_check_transactions);
                            $row_check_transactions = mysqli_fetch_assoc($result_check_transactions);

                            if($row_check_transactions['total'] == 0) {
                                // Member has no transactions, display delete button
                                echo "<a href='../laundry_sania/member/delete_member.php?id_member=$id_member'><i class='bx bx-trash'></i></a>";
                            } else {
                                // Member has transactions, disable delete button
                                echo "<i class='bx bx-trash' style='color: #ccc; cursor: not-allowed;'></i>";
                            }
                            ?>
                        </td>
                    </tr>
                <?php
                }
                ?>
            </tbody>
        </table>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.3/xlsx.full.min.js"></script>
    <script>
        document.getElementById("export-btn").addEventListener("click", function () {
            const table = document.querySelector("table");
            const ws = XLSX.utils.table_to_sheet(table);

            const wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, ws, "Sheet1");

            const today = new Date().toISOString().slice(0, 10);
            const filename = `Data_Member_SanLaundry_${today}.xlsx`;
            XLSX.writeFile(wb, filename);
        });
    </script>
</body>
</html>

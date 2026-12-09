<?php
// include "../koneksi.php";
$query = "SELECT p.*, o.nama AS nama_outlet 
          FROM tb_paket p 
          INNER JOIN tb_outlet o ON p.id_outlet = o.id_outlet";
if(isset($_POST['search'])) {
    $search = mysqli_real_escape_string($koneksi, $_POST['search']);
    $query .= " WHERE p.nama_paket LIKE '%$search%' OR p.jenis LIKE '%$search%'";
}
$query .= " ORDER BY o.nama"; // Order by outlet name
$result = mysqli_query($koneksi, $query);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Paket SanLaundry</title>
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

        .tambah-paket-container {
            margin-bottom: 20px;
            text-align: center;
        }

        .tambah-paket {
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

        .tambah-paket:hover {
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
    <div id="paket-table">
        <h2>Data Paket SanLaundry</h2>
        <div class="search-container">
            <form action="" method="post">
                <input type="text" placeholder="cari paket" name="search">
                <button type="submit">Cari</button>
            </form>
        </div>
        <div class="tambah-paket-container">
            <a href="dashboard.php?page=tambah_paket" class="tambah-paket">+ Tambah Paket</a>
        </div>
        <div class="export-container">
            <button class="export" id="export-btn">Export to Excel</button>
        </div>
        <br><br><br>
        <?php
        // Initialize variables
        $current_outlet = null;
        $tableCounter = 1;
        while ($row = mysqli_fetch_assoc($result)) {
            if ($row['nama_outlet'] !== $current_outlet) {
                // New outlet, reset number and create a new table
                $number = 1;
                if ($current_outlet !== null) {
                    echo "</tbody></table>"; // Close the previous table
                }
                $current_outlet = $row['nama_outlet'];
                echo "<h3>$current_outlet</h3>";
                echo "<table id='table-$tableCounter'><thead><tr><th>No</th><th>Jenis</th><th>Nama Paket</th><th>Harga</th><th>Outlet</th><th colspan='2'>Aksi</th></tr></thead><tbody>";
                $tableCounter++;
            }
            ?>
            <tr>
                <td><?= $number++ ?></td>
                <td><?= $row['jenis'] ?></td>
                <td><?= $row['nama_paket'] ?></td>
                <td><?= $row['harga'] ?></td>
                <td><?= $row['nama_outlet'] ?></td>
                <td>
                    <a href="../laundry_sania/paket/delete_paket.php?id_paket=<?= $row['id_paket'] ?>">
                        <i class='bx bx-trash'></i>
                    </a>
                </td> 
                <td>
                    <a href="dashboard.php?page=edit_paket&id_paket=<?= $row['id_paket'] ?>">
                        <i class='bx bx-edit'></i>
                    </a>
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
            const tables = document.querySelectorAll("table");
            const wb = XLSX.utils.book_new();
            let sheetCounter = 1;


            tables.forEach(table => {
                const ws = XLSX.utils.table_to_sheet(table, { raw: true });
                XLSX.utils.book_append_sheet(wb, ws, `Outlet_${sheetCounter}`);
                sheetCounter++;
            });

            const today = new Date().toISOString().slice(0, 10);
            const filename = `Data_Paket_SanLaundry_${today}.xlsx`;
            XLSX.writeFile(wb, filename);
        });
    </script>
</body>
</html>
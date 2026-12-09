<?php

$logged_in_role = isset($_SESSION['role']) ? $_SESSION['role'] : '';
$show_delete_button = ($logged_in_role === 'admin');

$search = isset($_POST['search']) ? $_POST['search'] : '';

$query = "SELECT u.*, o.nama AS nama_outlet 
          FROM tb_user u 
          INNER JOIN tb_outlet o ON u.id_outlet=o.id_outlet
          WHERE u.username LIKE '%$search%' OR u.nama LIKE '%$search%'
          ORDER BY o.nama";


$result = mysqli_query($koneksi, $query);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data User SanLaundry</title>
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

        .tambah-user-container {
            margin-bottom: 20px;
            text-align: center;
            text-decoration: none;
        }

        .tambah-user {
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
        .tambah-user a{
            text-decoration: none;
            color: white;
        }

        .tambah-user:hover {
            background-color: #87C4FF;
        }
    </style>
</head>
<body>
    <div id="user-table">
        <h2>Data User SanLaundry</h2>
        <div class="search-container">
            <form action="" method="post">
                <input type="text" placeholder="Search user" name="search">
                <button type="submit">Search</button>
            </form>
        </div>
        <div class="tambah-user">
            <a href="register/register.php">+ Tambah User</a>
        </div>
        <div class="export-container">
            <button class="export" id="export-btn">Export to Excel</button>
        </div>
        <br><br><br>
        <?php
        $number = 1; // Initialize $number here
        $current_outlet = null;
        while ($row = mysqli_fetch_assoc($result)) {
            if ($row['nama_outlet'] !== $current_outlet) {
                // New outlet, create a new table
                if ($current_outlet !== null) {
                    echo "</tbody></table>"; // Close the previous table
                }
                $current_outlet = $row['nama_outlet'];
                echo "<h3>$current_outlet</h3>";
                echo "<table><thead><tr><th>No</th><th>Nama</th><th>Username</th><th>Nama Outlet</th><th>Role</th><th colspan='2'>Actions</th></tr></thead><tbody>";
            }
            ?>
            <tr>
                <td><?= $number++ ?></td>
                <td><?= $row['nama'] ?></td>
                <td><?= $row['username'] ?></td>
                <td><?= $row['nama_outlet'] ?></td>
                <td><?= $row['role'] ?></td>
                <td>
                        <a href="user/delete_user.php?id=<?= $row['id_user'] ?>">
                            <i class='bx bx-trash'></i>
                        </a>
                   
                </td> 
                <td>
                    <a href="dashboard.php?page=edit_user&id=<?= $row['id_user'] ?>">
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

            tables.forEach((table, index) => {
                const ws = XLSX.utils.table_to_sheet(table);
                XLSX.utils.book_append_sheet(wb, ws, `Sheet${index + 1}`);
            });

            const today = new Date().toISOString().slice(0, 10);
            const filename = `Data_User_SanLaundry_${today}.xlsx`;
            XLSX.writeFile(wb, filename);
        });
    </script>
</body>
</html>

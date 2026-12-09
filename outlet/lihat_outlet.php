<?php
// include "../koneksi.php";
$query = "SELECT * FROM tb_outlet";
if(isset($_POST['search'])) {
    $search = mysqli_real_escape_string($koneksi, $_POST['search']);
    $query .= " WHERE nama LIKE '%$search%' OR alamat LIKE '%$search%'";
}
$result = mysqli_query($koneksi, $query);
?>
<style>
   @import url('https://fonts.googleapis.com/css2?family=Gulzar&family=Merriweather:wght@300&family=PT+Serif&display=swap'); 
    body {
        font-family: 'Gulzar', serif;
        font-family: 'Merriweather', serif;
        font-family: 'PT Serif', serif;
        padding: 20px;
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

    .tambah_outlet {
        margin-bottom: 20px;
        display: flex;
    }

    .edit-btn, .delete-btn {
        display: inline-block;
        background-color: #4CAF50;
        color: white;
        padding: 10px 20px;
        text-decoration: none;
        border-radius: 5px;
        margin-right: 10px;
    }

    .delete-btn {
        background-color: #F44336;
    }
    .container{
        /* background-color: red; */
        position: relative;
        width: 80%;
        float: right;
    }
    .button-container {
    display: flex;
    justify-content: space-between;
    margin-bottom: 20px;
}

.tambah_outlet a {
    display: inline-block;
    background-color: #86B6F6;
    color: white;
    padding: 10px 20px;
    text-decoration: none;
    border-radius: 5px;
    cursor: pointer;
    border: 0;
}

.export-container {
    float: right;
}

    .export{
        display: inline-block;
        background-color: #86B6F6;
        color: white;
        padding:  10px  20px;
        text-decoration: none;
        border-radius:  5px;
        cursor: pointer;
        border: 0;
    }
    .export-container {
    float: right; /* Mengatur agar container berada di ujung kanan */
}

    .tambah_outlet :hover{
        background-color: #87C4FF;

    }
    
    .export :hover{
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
    padding: 8px 15px; /* Atur padding tombol */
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

</style>
<br><br><br><br><br>
<div class="container">
    <h2>Data Outlet SanLaundry</h2>
    <div class="search-container">
        <form action="" method="post">
            <input type="text" placeholder="data outlet" name="search">
            <button type="submit">Cari</button>
        </form>
    </div>

    <div class="button-container">
    <div class="tambah_outlet">
        <a href="dashboard.php?page=tambah_outlet">+ Tambah Outlet</a>
    </div>
    <div class="export-container">
        <button class="export" id="export-btn">Export to Excel</button>
    </div>
</div>



    <center>
        <table>
            <thead>
                <tr>
                    <th>No</th> 
                    <th>Nama Outlet</th>
                    <th>Alamat</th>
                    <th>Telp</th>
                    <th colspan="2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                while ($row = mysqli_fetch_assoc($result)) {
                ?>
                    <tr>
                        <td><?php echo $no++; ?></td> <!-- Menampilkan nomor urutan -->
                        <td><?php echo $row['nama']; ?></td>
                        <td><?php echo $row['alamat']; ?></td>
                        <td><?php echo $row['tlp']; ?></td>
                        <td><a href="outlet/delete_outlet.php?id=<?php echo $row['id_outlet']; ?>">
                                <i class='bx bx-trash'></i>
                            </a></td>
                        <td><a href="dashboard.php?page=edit_outlet&id=<?php echo $row['id_outlet']; ?>">
                                <i class='bx bx-edit'></i>
                            </a></td>
                    </tr>
                <?php
                }
                ?>
            </tbody>
        </table>
    </center>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.3/xlsx.full.min.js"></script>
<script>
    document.getElementById("export-btn").addEventListener("click", function () {
        const table = document.querySelector("table"); // Select the table element
        const rows = Array.from(table.querySelectorAll("tr")); // Get all rows in the table

        // Create a new Excel workbook and sheet
        const wb = XLSX.utils.book_new();
        const ws = XLSX.utils.table_to_sheet(table);

        // Add the sheet to the workbook
        XLSX.utils.book_append_sheet(wb, ws, "Sheet1");

        // Save the workbook as an Excel file
        const today = new Date().toISOString().slice(0, 10); // Get today's date
        const filename = `Data_Outlet_SanLaundry_${today}.xlsx`;
        XLSX.writeFile(wb, filename);
    });
</script>
<?php
?>
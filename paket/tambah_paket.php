<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <style>
        body {
            font-family: Arial, sans-serif; /* Use Arial font family */
            margin: 0; /* Remove default margin */
            padding-left: 600px; /* Remove default padding */
            background-color: #F3F7FA; /* Set background color */
        }

        .container {
            display: grid;
            grid-template-columns: 1fr 3fr; /* Sidebar on the left, content in the center */
            gap: 20px; /* Gap between columns */
            justify-content: center; /* Center-align content */
            padding-top: 50px; /* Add top padding */
        }

        .col {
            background-color: #FFFFFF; /* Background color for columns */
            padding: 20px; /* Padding inside columns */
            border-radius: 5px; /* Rounded corners */
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1); /* Box shadow for a subtle effect */
        }

        .tambah_paket_button {
            margin-top: 10px; /* Top margin for the button */
        }

        form {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        /* Style for select and input elements */
        select,
        input[type="text"],
        input[type="submit"] {
            width: 100%; /* Full width */
            padding: 10px; /* Padding inside */
            margin-bottom: 10px; /* Bottom margin */
            border: 1px solid #ECECEC; /* Border color */
            border-radius: 5px; /* Rounded corners */
            box-sizing: border-box; /* Include padding and border in width calculation */
        }

        /* Style for the button */
        button[type="submit"] {
         background-color: #86B6F6; /* Warna latar belakang */
        color: white; /* Warna teks */
         border: none; /* Tanpa garis batas */
        cursor: pointer; /* Gaya kursor */
        transition: background-color 0.3s ease; /* Transisi halus untuk efek hover */
        padding: 10px 16px; /* Padding */
        border-radius: 5px; /* Sudut melengkung */
        font-size: 16px; /* Ukuran font */
        font-weight: bold; /* Ketebalan font */
    }

        /* Hover effect for the button */
        button[type="submit"]:hover {
        background-color: #649DD1; /* Ubah warna latar belakang saat hover */
    }
    /* Gaya untuk tombol "Selanjutnya" */
input[type="submit"] {
    background-color: #007bff; /* Warna latar belakang */
    color: white; /* Warna teks */
    border: none; /* Tanpa garis batas */
    padding: 10px 20px; /* Padding */
    text-align: center; /* Teks di tengah */
    text-decoration: none; /* Tanpa dekorasi teks */
    display: inline-block; /* Tampilan inline */
    font-size: 16px; /* Ukuran font */
    border-radius: 5px; /* Sudut melengkung */
    cursor: pointer; /* Gaya kursor */
    transition: background-color 0.3s ease; /* Transisi halus untuk efek hover */
}

input[type="submit"]:hover {
    background-color: #0056b3; /* Ubah warna latar belakang saat hover */
}

    </style>
</head>
<body>
    <br><br><br><br>
    <div class="container">
        <div class="col">
            <?php
            if (@$_POST['selanjutnya']) {
                ?>
                <form action="paket/proses_tambah_paket.php" method="POST">
                    <input type="text" hidden name="id_outlet" value="<?=$_POST['id_outlet'];?>">
                    <select name="jenis">
                        <option value="kiloan">kiloan</option>
                        <option value="selimut">selimut</option>
                        <option value="bed_cover">bed cover</option>
                        <option value="kaos">kaos</option>
                        <option value="lain">lain</option>
                    </select>
                    <div class="namapaket">
                        <input type="text" placeholder="nama paket" name="nama_paket">
                    </div>
                    <div class="harga">
                        <span>Rp.</span>
                        <input type="text" name="harga" placeholder="harga" aria-label="username">
                    </div>
                    <button type="submit">Simpan</button>
                </form>
                <?php
            } else {
                ?>
                <form action="dashboard.php?page=tambah_paket" method="POST">
                    <select name="id_outlet">
                        <?php
                        $query = mysqli_query($koneksi, "SELECT id_outlet, nama FROM tb_outlet");
                        while ($row = mysqli_fetch_assoc($query)) {
                            ?>
                            <option value="<?=$row['id_outlet']?>"><?=$row['nama']?></option>
                            <?php
                        }
                        ?>
                    </select>
                    <input type="submit" name="selanjutnya" value="selanjutnya">
                </form>
                <?php
            }
            ?>
        </div>
    </div>
</body>
</html>

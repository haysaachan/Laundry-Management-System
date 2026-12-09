<?php
    include_once "../koneksi.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Account</title>
    <style>
        body {
            padding-top: 150px;
            background-color: #F3F7FA;
        }

        /* Style for the registration box */
        .register-box {
            max-width: 500px; /* Maximum width of the box */
            margin: 0 auto; /* Center the box horizontally */
            padding: 20px; /* Padding inside the box */
            border-radius: 10px; /* Rounded corners */
            background-color: #FFFFFF; /* Background color */
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1); /* Box shadow for a subtle effect */
        }

        /* Style for the title */
        .register-box h1 {
            text-align: center; /* Center-align the text */
            color: #393B42; /* Text color */
            margin-bottom: 20px; /* Bottom margin for spacing */
        }

        /* Style for input fields and select dropdown */
        .register-box input[type="text"],
        .register-box select {
            width: 100%; /* Full width input fields and select dropdown */
            padding: 10px; /* Padding inside input fields */
            margin-bottom: 10px; /* Bottom margin for spacing between elements */
            border: 1px solid #ECECEC; /* Border for input fields */
            border-radius: 5px; /* Rounded corners */
            box-sizing: border-box; /* Include padding and border in the width calculation */
        }

        /* Style for the submit button */
        .register-box input[type="submit"] {
            width: 100%; /* Full width button */
            padding: 10px; /* Padding inside the button */
            background-color: #86B6F6; /* Background color of the button */
            color: white; /* Text color of the button */
            border: none; /* No border */
            border-radius: 5px; /* Rounded corners */
            cursor: pointer; /* Cursor style */
            transition: background-color 0.3s ease; /* Smooth transition for hover effect */
        }

        /* Hover effect for the submit button */
        .register-box input[type="submit"]:hover {
            background-color: #649DD1; /* Change background color on hover */
        }

        /* Center-align the form within the box */
        .register-box form {
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="register-box">
        <h1>Register SanLaundry</h1>
        <form action="register/proses_register_enkripsi.php" method="POST">
            <table cellpadding="10">
                <tr>
                    <td>Nama Lengkap</td>
                    <td><input type="text" name="nama_lengkap"></td>
                </tr>
                <tr>
                    <td>Username</td>
                    <td><input type="text" name="username"></td>
                </tr>
                <tr>
                    <td>Password</td>
                    <td><input type="text" name="password"></td>
                </tr>
                <tr>
                    <td>Outlet</td>
                    <td>
                        <select name="id_outlet" id="">
                        <?php                               
                                $query = mysqli_query($koneksi, "SELECT * FROM tb_outlet");
                                while($hasil = mysqli_fetch_assoc($query)){
                            ?>
                            <option value="<?=$hasil['id_outlet'];?>"><?=$hasil['nama'];?></option>
                            <?php
                                }
                            ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Level User</td>
                    <td>
                        <select name="level_user" id="">
                            <option value="kasir">Kasir</option>
                            <option value="admin">Admin</option>
                            <option value="owner">Owner</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td></td>
                    <td><input type="submit" value="Register"></td>
                </tr>
            </table>
            <img src="../img/register_laundry.png" alt="">
        </form>
    </div>
</body>
</html>

<?php
$id = $_GET['id'];
$query_user = mysqli_query($koneksi, "SELECT * FROM tb_user WHERE id_user='$id'");
$baris_user = mysqli_fetch_assoc($query_user);

$query_outlet = mysqli_query($koneksi, "SELECT * FROM tb_outlet");
?>

<style>
    /* Style for the edit user form */
    .edit-user-form {
        max-width: 500px; /* Maximum width of the form */
        margin: 0 auto; /* Center the form horizontally */
        padding: 20px; /* Padding inside the form */
        border-radius: 10px; /* Rounded corners */
        background-color: #FFFFFF; /* Background color */
        box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1); /* Box shadow for a subtle effect */
    }

    /* Style for the form title */
    .edit-user-form h1 {
        text-align: center; /* Center-align the title */
        color: #393B42; /* Text color */
        margin-bottom: 20px; /* Bottom margin for spacing */
    }

    /* Style for input fields */
    .edit-user-form input[type="text"] {
        width: 100%; /* Full width input fields */
        padding: 10px; /* Padding inside input fields */
        margin-bottom: 10px; /* Bottom margin for spacing between elements */
        border: 1px solid #ECECEC; /* Border for input fields */
        border-radius: 5px; /* Rounded corners */
        box-sizing: border-box; /* Include padding and border in the width calculation */
    }

    /* Style for select input */
    .edit-user-form select {
        width: 100%; /* Full width select input */
        padding: 10px; /* Padding inside select input */
        margin-bottom: 10px; /* Bottom margin for spacing between elements */
        border: 1px solid #ECECEC; /* Border for select input */
        border-radius: 5px; /* Rounded corners */
        box-sizing: border-box; /* Include padding and border in the width calculation */
    }

    /* Style for the submit button */
    .edit-user-form input[type="submit"] {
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
    .edit-user-form input[type="submit"]:hover {
        background-color: #649DD1; /* Change background color on hover */
    }

    /* Center-align the form within the container */
    .edit-user-form form {
        text-align: center;
    }
</style>

<br><br><br><br><br><br>
<div class="edit-user-form">
    <h1>Edit User</h1>

    <form action="user/proses_edit_user.php" method="POST">
        <input type="text" hidden name="id" value="<?=$id?>">
        <table cellpadding="10">
            <tr>
                <td>Nama</td>
                <td><input type="text" name="nama" value="<?=$baris_user['nama']?>"></td>
            </tr>
            <tr>
                <td>Username</td>
                <td><input type="text" name="username" value="<?=$baris_user['username']?>"></td>
            </tr>
            <tr>
                <td>Outlet</td>
                <td>
                    <select name="id_outlet" class="form-input">
                        <?php 
                        while ($row_outlet = mysqli_fetch_assoc($query_outlet)){
                            $selected = ($row_outlet['id_outlet'] == $baris_paket['id_outlet']) ? 'selected' : '';
                            echo "<option value='{$row_outlet['id_outlet']}' $selected>{$row_outlet['nama']}</option>";
                        }
                        ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Role</td>
                <td><input type="text" name="role" value="<?=$baris_user['role']?>"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" value="Save User"></td>
            </tr>
        </table>
    </form>
</div>

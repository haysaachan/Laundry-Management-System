<?php

$id = $_GET['id'];
$query_outlet = mysqli_query($koneksi, "SELECT * FROM tb_outlet WHERE id_outlet='$id'");
$baris_outlet = mysqli_fetch_assoc($query_outlet);
?>
<style>
    @import url('https://fonts.googleapis.com/css2?family=Gulzar&family=Merriweather:wght@300&family=PT+Serif&display=swap'); 
    body{
        font-family: 'Gulzar', serif;
        font-family: 'Merriweather', serif;
        font-family: 'PT Serif', serif;
    }
    .form-container {
        max-width:  600px;
        margin: auto;
        padding:  20px;
        background-color: #FFFFFF;
        box-shadow:  0px  0px  10px rgba(0,  0,  0,  0.1);
        border-radius:  5px;
    }
    .form-title {
        text-align: center;
        color: #393B42;
        margin-bottom:  20px;
    }

    .form-input {
        width:  100%;
        padding:  10px;
        margin:  5px  0  10px  0;
        border:  1px solid #CCCCCC;
        border-radius:  4px;
    }

    .form-submit {
        background-color: #39A7FF;
        color: white;
        padding:  10px  20px;
        border: none;
        border-radius:  4px;
        cursor: pointer;
        float: right;
    }

    .form-submit:hover {
        background-color: #2D8EEA;
    }

    /* Table styling */
    table {
        width:  100%;
        border-collapse: collapse;
    }

    table td {
        vertical-align: top;
        padding:  5px;
    }
</style>
<br><br><br><br><br>
<center>
    <div class="form-container">
        <h1 class="form-title">Edit Data Outlet</h1>
        <br>

        <form action="outlet/proses_edit_outlet.php" method="POST">
            <input type="hidden" name="id" value="<?=$id?>">
            <table cellpadding="10">
                <tr>
                    <td>Nama Outlet</td>
                    <td><input class="form-input" type="text" name="nama" value="<?=$baris_outlet['nama']?>"></td>
                </tr>
                <tr>
                    <td>Alamat</td>
                    <td><input class="form-input" type="text" name="alamat" value="<?=$baris_outlet['alamat']?>"></td>
                </tr>
                <tr>
                    <td>No Telephone</td>
                    <td><input class="form-input" type="text" name="tlp" value="<?=$baris_outlet['tlp']?>"></td>
                </tr>
                <tr>
                    <td></td>
                    <td><input class="form-submit" type="submit" value="Save Outlet"></td>
                </tr>
            </table>
        </form>
    </div>
</center>

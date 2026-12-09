<?php
$id = $_GET['id_paket'];

// Fetch paket data
$query_paket = mysqli_query($koneksi, "SELECT * FROM tb_paket WHERE id_paket='$id'");
$baris_paket = mysqli_fetch_assoc($query_paket);

// Fetch outlet data
$query_outlet = mysqli_query($koneksi, "SELECT * FROM tb_outlet");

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

    table {
        width:  100%;
        border-collapse: collapse;
    }

    table td {
        vertical-align: top;
        padding:  5px;
    }
</style>
<center><br><br><br><br><br><br>
    <div class="form-container">
        <h1 class="form-title">Edit Paket</h1>
        <br>

        <form action="paket/proses_edit_paket.php" method="POST">
            <input type="text" hidden name="id" value="<?=$id?>">
            <table cellpadding="10">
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
                    <td>Jenis</td>
                    <td>
                        <select name="jenis" class="form-input">
                            <option value="Reguler" <?=($baris_paket['jenis'] == "kiloan") ? 'selected' : ''?>>kiloan</option>
                            <option value="Express" <?=($baris_paket['jenis'] == "selimut") ? 'selected' : ''?>>selimut</option>
                            <option value="Express" <?=($baris_paket['jenis'] == "bed_cover") ? 'selected' : ''?>>bed_cover</option>
                            <option value="Express" <?=($baris_paket['jenis'] == "kaos") ? 'selected' : ''?>>kaos</option>
                            <option value="Express" <?=($baris_paket['jenis'] == "lain") ? 'selected' : ''?>>lain</option>
                           
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Nama Paket</td>
                    <td><input type="text" name="nama_paket" value="<?=$baris_paket['nama_paket']?>" class="form-input"></td>
                </tr>
                <tr>
                    <td>Harga</td>
                    <td><input type="text" name="harga" value="<?=$baris_paket['harga']?>" class="form-input"></td>
                </tr>
                <tr>
                    <td></td>
                    <td><input type="submit" value="Save Paket" class="form-submit"></td>
                </tr>
            </table>
        </form>
    </div>
</center>


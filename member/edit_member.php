<?php
$id = $_GET['id_member'];
$query_outlet = mysqli_query($koneksi, "SELECT * FROM tb_member WHERE id_member='$id'");
$baris_member = mysqli_fetch_assoc($query_outlet);
?>
<style>
    @import url('https://fonts.googleapis.com/css2?family=Gulzar&family=Merriweather:wght@300&family=PT+Serif&display=swap'); 

    body {
        font-family: 'Gulzar', serif;
        font-family: 'Merriweather', serif;
        font-family: 'PT Serif', serif;
        background-color: #F3F7FA;
        padding: 20px;
    }

    .form-container {
        max-width: 600px;
        margin: auto;
        padding: 20px;
        background-color: #FFFFFF;
        box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        border-radius: 5px;
    }

    .form-title {
        text-align: center;
        color: #393B42;
        margin-bottom: 20px;
    }

    .form-input {
        width: 100%;
        padding: 10px;
        margin: 5px 0 10px 0;
        border: 1px solid #CCCCCC;
        border-radius: 4px;
    }

    .form-select {
        width: 100%;
        padding: 10px;
        margin: 5px 0 10px 0;
        border: 1px solid #CCCCCC;
        border-radius: 4px;
        background-color: #FFFFFF;
        appearance: none;
    }

    .form-submit {
        background-color: #39A7FF;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        float: right;
    }

    .form-submit:hover {
        background-color: #2D8EEA;
    }

    /* Table styling */
    table {
        width: 100%;
        border-collapse: collapse;
    }

    table td {
        vertical-align: top;
        padding: 5px;
    }
</style>

<br><br><br><br><br>
<center>
    <div class="form-container">
        <h1 class="form-title">Edit Member</h1>
        <br>

        <form action="member/proses_edit_member.php" method="POST">
            <input type="hidden" name="id" value="<?=$id?>">
            <table cellpadding="10">
                <tr>
                    <td>Nama Member</td>
                    <td><input class="form-input" type="text" name="nama" value="<?=$baris_member['nama']?>"></td>
                </tr>
                <tr>
                    <td>Alamat</td>
                    <td><input class="form-input" type="text" name="alamat" value="<?=$baris_member['alamat']?>"></td>
                </tr>
                <tr>
                    <td>Jenis Kelamin</td>
                    <td>
                        <select class="form-select" name="jenis_kelamin" id="jenis_kelamin">
                            <option value="Laki-laki" <?=($baris_member['jenis_kelamin'] == 'Laki-laki') ? 'selected' : ''?>>Laki-laki</option>
                            <option value="Perempuan" <?=($baris_member['jenis_kelamin'] == 'Perempuan') ? 'selected' : ''?>>Perempuan</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>No Telephone</td>
                    <td><input class="form-input" type="text" name="tlp" value="<?=$baris_member['tlp']?>"></td>
                </tr>
                <tr>
                    <td></td>
                    <td><input class="form-submit" type="submit" value="Save Member"></td>
                </tr>
            </table>
        </form>
    </div>
</center>

<?php
if(@$_GET['idtransaksi']){
    $idtransaksi = $_GET['idtransaksi'];                       
}elseif(@$_SESSION['idtransaksi']){
    $idtransaksi = $_SESSION['idtransaksi'];
}

$data_transaksi = mysqli_fetch_row(mysqli_query($koneksi, "SELECT * FROM tb_transaksi
INNER JOIN tb_member ON tb_transaksi.id_member=tb_member.id_member
INNER JOIN tb_outlet ON tb_transaksi.id_outlet=tb_outlet.id_outlet
INNER JOIN tb_user ON tb_transaksi.id_user=tb_user.id_user WHERE tb_transaksi.id_transaksi='$idtransaksi'"));

if(@$_POST['pilih_paket']){
    $qty = $_POST['qty'];
    $nama_paket = $_POST['nama_paket'];
    $row_paket = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM tb_paket WHERE nama_paket='$nama_paket'"));
    $harga = $row_paket['harga'];
    $total_harga = $qty * $harga;
    $id_paket = $row_paket['id_paket'];
    $keterangan = $_POST['keterangan'];
    mysqli_query($koneksi, "INSERT INTO tb_detail_transaksi VALUES(NULL, '$idtransaksi', '$id_paket', '$qty', '$keterangan', '$harga', '$total_harga')");
    echo "<script>window.location.href=window.location.href</script>";
}

if(@$_POST['bayar_sekarang'] && $data_transaksi['11'] == 'belum_dibayar' && mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM tb_detail_transaksi WHERE id_transaksi='$idtransaksi'")) > 0){
    mysqli_query($koneksi, "UPDATE tb_transaksi SET dibayar='dibayar'");
    echo "<script>window.location.href=window.location.href</script>";
}

if($data_transaksi['11']=='dibayar'){
    $pembayaran = "Lunas";
    $warna = "#ffbc00";
}else{
    $pembayaran = "Belum Dibayar";
    $warna = "#60dd60";
}
if(@$_POST['tombol_biaya_tambahan']){
    $biaya_tambahan = $_POST['biaya_tambahan'];
    mysqli_query($koneksi, "UPDATE tb_transaksi SET biaya_tambahan='$biaya_tambahan' WHERE id_transaksi='$idtransaksi'");
    echo "<script>window.location.href=window.location.href</script>";
}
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
        margin-bottom: 0px;
    }

    table {
        border-collapse: collapse;
        width: 70%; 
        margin-left: auto; 
        margin-right: 120px;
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
    input[type="text"],
    input[type="number"] {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 5px;
        box-sizing: border-box;
    }
    .btn-submit {
        display: block;
        width: 100%;
        padding: 10px;
        background-color: #86B6F6;
        color: #fff;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 16px;
        transition: background-color 0.3s ease;
    }

    .btn-submit:hover {
        background-color: #87C4FF;
    }
</style>
<br><br><br><br>
<center>
        <h3><?=$pembayaran?></h3>





        <!-- tabel diatas -->
        <table border="1" cellspacing="0" <?=$warna?>
        <tbody>
            <tr>
                <td>Kode Invoice</td>
                <td><?=$data_transaksi['2'];?></td>
            </tr>
            <tr>
                <td>Nama Pelanggan</td>
                <td><?=$data_transaksi['14'];?></td>
            </tr>
            <tr>
                <td>No Telp</td>
                <td><?=$data_transaksi['17'];?></td>
            </tr>
            <tr>
                <td>Alamat Pelanggan</td>
                <td><?=$data_transaksi['15'];?></td>
            </tr>
            <tr>
                <td>Nama Kasir</td>
                <td><?=$data_transaksi['23'];?></td>
            </tr>
            <tr>
                <td>Ambi Sebelum</td>
                <td>
                    <?php
                        $data_transaksi['5'];
                        $pecah_string_tanggal = explode(" ", $data_transaksi['5']);
                        $pecah_string_hari = explode("-", $pecah_string_tanggal['0']);
                        $pecah_string_jam = explode(":", $pecah_string_tanggal['1']);

                        echo "Tanggal :".$pecah_string_hari['2']."-".$pecah_string_hari['1'].$pecah_string_hari['0'];
                        echo "<br>"; 
                        echo "Jam :".$pecah_string_jam['0'].":".$pecah_string_jam['1'];
                    ?>
                </td>
            </tr>
            <!-- <form action="transaksi/proses_edit_status.php" method="POST"> -->
            <!-- <table> -->
                <tr>
                    <td>Status</td>
                    <td>
                        <select name="status" onchange="pilihStatus(this.options[this.selectedIndex].value, <?= $data_transaksi['0'] ?>)">
                            <option value="baru" <?php if ($data_transaksi['10'] == 'baru') {
                                                    echo "selected";
                                                } ?>>
                                Baru
                            </option>
                            <option value="proses" <?php if ($data_transaksi['10'] == 'proses') {
                                                        echo "selected";
                                                    } ?>>
                                Proses
                            </option>
                            <option value="selesai" <?php if ($data_transaksi['10'] == 'selesai') {
                                                        echo "selected";
                                                    } ?>>
                                Selesai
                            </option>
                            <option value="diambil" <?php if ($data_transaksi['10'] == 'diambil') {
                                                        echo "selected";
                                                    } ?>>
                                Sudah diambil
                            </option>
                        </select>
                        <script>
                            function pilihStatus(value, id) {
                                window.location.href = 'transaksi/proses_edit_status.php?status=' + value + '&id=' + id;
                            }
                        </script>
                    </td>
                </tr>
            <!-- </table>
            <input type="submit" value="Simpan" class="btn-submit"> -->
        </form>
            <tr><!-- input paket -->
                <td colspan='2'>
                    <?php
                    if($data_transaksi['11']== 'belum_dibayar'){
                        ?>
                        <form action="dashboard.php?page=detail_transaksi" method="POST">
                                <span>Nama Paket</span>
                                <input type="text" name="nama_paket" list="nama_paket" autocomplete="off" required>
                                <datalist id="nama_paket">
                                    <?php
                                    echo $id_outlet=$data_transaksi['18'];
                                    $query_paket = mysqli_query($koneksi, "SELECT nama_paket FROM tb_paket WHERE id_outlet='$id_outlet'");
                                    while($data_paket = mysqli_fetch_assoc($query_paket)){
                                    ?>
                                    <option value="<?=$data_paket['nama_paket']?>"></option>
                                    <?php
                                    }
                                    ?>
                                </datalist>
                                <span>Qty</span>
                                <input type="number" name="qty" required>
                                <span>Keterangan</span>
                                <input type="text" name="keterangan" autocomplete="off">
                                <input type="submit" class="btn-submit" value="Masukan Paket" name="pilih_paket">
                        </form>
                    <?php
                }
                ?>  
                </td>
            </tr>
            <tr>
                <!-- biaya tambahan -->
                <td colspan='2'>
                    <?php
                if($data_transaksi['11']=='belum_dibayar'){
                    ?>
                    <form action="dashboard.php?page=detail_transaksi" class="custom-form" method="POST">
                                    <input type="number" placeholder="Biaya Tambahan" name="biaya_tambahan">
                                    <input class="btn-submit" type="submit" value="Tambah" name="tombol_biaya_tambahan">
                    </form>
                    <?php
                }
                ?>
                </td>
            </tr>
        </tbody>
        </table>



        <!-- tabel transaksi -->
        <br>
        <table border="1" cellspacing="0">
            <thead>
                <tr>
                    <td>Nama Paket</td>
                    <td align="right">Keterangan</td>
                    <td align="center">Qty</td>
                    <td>Harga</td>
                    <td align="right">Total Harga</td>
                </tr>
            </thead>
            <tbody>
                <?php
                $result_detail = mysqli_query($koneksi, "SELECT * FROM tb_detail_transaksi WHERE id_transaksi='$idtransaksi'");
                while ($detail = mysqli_fetch_assoc($result_detail)){
                ?>
                <tr>
                    <td>  
                    <?php
                        $idpaket = $detail['id_paket'];
                        $paket = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT nama_paket, jenis, harga FROM tb_paket WHERE id_paket='$idpaket'"));
                        echo $paket['nama_paket'];
                        echo "<br>";
                        echo $paket['jenis'];
                ?>    
                    </td>
                
                
                    <td align="right"><?=$detail['keterangan']?></td>
                    <td align="center"><?=$detail['qty']?></td>
                    <td><?=number_format($detail['harga_paket'], 0, ',', '.')?></td>
                    <td align="right">
                        Rp.<?=number_format($detail['total_harga'], 0, ',', ',')?></td>
                        <?php
                        if($data_transaksi['11']=='belum_bayar'){
                            ?>
                            <form action="transaksi/delete_paket_detail.php" method="GET">
                                <input type="text" name="id" hidden value="<?=$detail['id']?>">
                                <td><button type="submit">Delete</button></td>
                            </form>
                            <?php
                        }
                        ?>
                        </td>
                        <?php
                }
                        $grand_total = mysqli_fetch_row(mysqli_query($koneksi, "SELECT SUM(total_harga) FROM tb_detail_transaksi INNER JOIN tb_paket ON tb_detail_transaksi.id_paket=tb_paket.id_paket WHERE id_transaksi='$idtransaksi'"));
                        if(!$grand_total['0']=='0'){
                            ?>  
                        <tr>
                            <td colspan="4" align="right">Pajak</td>
                            <td align="right">
                                <?php
                                    echo "0,75%";
                                    echo "<br>";
                                    $pajak = $grand_total['0'] * $data_transaksi['9'];
                                    echo "Rp.".number_format($pajak, 0, ',', '.');
                                ?>
                            </td>
                        </tr>
                        <?php
                        if($data_transaksi['7']!='0'){
                        ?>
                        <tr>
                            <td colspan="4" align="right">Biaya Tambahan</td>
                            <td align="right">
                                <?= "Rp.".number_format($data_transaksi['7'], 0,',','.');?>
                            </td>
                        </tr>
                        <?php
                        }
                        if($data_transaksi['8']!='0'){
                            ?>
                            <tr>
                                <td colspan="4" align="right">Diskon</td>
                                <td align="right">
                                    <?php
                                    echo "10%";
                                    echo "<br>";
                                    $diskon = $grand_total['0'] * $data_transaksi['8'];
                                    echo "Rp.".number_format($diskon, 0, ',', '.');
                                    ?>
                                </td>
                            </tr>
                            <?php
                        }else{
                            $diskon= 0;
                        }
                            ?>
                            <tr>
                                <td colspan="4" align="right">Total Keseluruhan</td>
                                <td align="right">
                                    <?php
                                    $total_keseluruhan = ($grand_total['0'] +$data_transaksi['7']+$pajak)-$diskon;
                                    echo "Rp.".number_format($total_keseluruhan, 0, ',', '.');
                                    ?>
                                </td>
                            </tr>
                            <?php
                        }
                        ?>
                </td>
            </tbody>
        </table><br>




        <!-- tombol bayar sekarang -->
        <form action="dashboard.php?page=detail_transaksi" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin melakukan pembayaran sekarang?');">
    <table <?php if($data_transaksi['11']=='dibayar' || mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM tb_detail_transaksi WHERE id_transaksi='$idtransaksi'")) == 0) echo "style='opacity:0;'"; ?>>
        <tr>
            <td>
                <input class="btn-submit" type="submit" value="Bayar Sekarang?" name="bayar_sekarang">
            </td>
        </tr>
    </table>
</form>

</center>
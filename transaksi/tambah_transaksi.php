<?php
// error_reporting(0);
// include "../koneksi.php";
// session_start();

if (@$_POST['Selanjutnya']) {
    $id_outlet = $_SESSION['id_outlet'];

    @$kode_invoice_terakhir = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT kode_invoice FROM tb_transaksi ORDER BY id_transaksi DESC LIMIT 1"));
    if (!$kode_invoice_terakhir) {
        $kode_invoice = "INV/" . date("Y/m/d") . "/1";
    } else {
        $pecah_string = explode("/", $kode_invoice_terakhir['kode_invoice']);
        $bulan_sebelum = $pecah_string[2];
        $bulan_saat_ini = date('m');
        if ($bulan_saat_ini != $bulan_sebelum) {
            $number_urut = 1;
        } else {
            $number_urut = $pecah_string[4];
            $number_urut++;
        }
        $kode_invoice = "INV/" . date("Y/m/d") . "/" . $number_urut;
    }

    $nama_member = $_POST['namamember'];
    $id_member = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT id_member FROM tb_member WHERE nama = '$nama_member'"));
    $id_member['id_member'];

    date_default_timezone_set('Asia/Makassar');
    $tanggal = date("Y-m-d H:i:s");

    $batas_waktu = date("Y-m-d H-i-s", strtotime($tanggal . " +3 days"));
    $dibayar = "belum_dibayar";
    // $dibayar = isset($_POST['bayar']) ? $_POST['bayar'] : '';

    // if ($dibayar == 'Sudah_Bayar') {
    //     $tgl_bayar = $tanggal;
    // } else {
        $tgl_bayar = "0000-00-00 00:00:00";
    // }

    // if (@$_POST['biaya_tambahan']) {
    //     $biaya_tambahan =  $_POST['biaya_tambahan'];
    // } else {
        $biaya_tambahan = 0;
    // }

    $cari_transaksi = mysqli_num_rows(mysqli_query($koneksi, "SELECT id_member FROM tb_transaksi WHERE id_member = '$id_member[id_member]'"));
    if ($cari_transaksi % 3 == 0 && $cari_transaksi != 0) {
        $diskon = 0.1;
    } else {
        $diskon = 0;
    }   

    $pajak = 0.0075;

    $status = "Baru";

    $id_user = $_SESSION['id_user'];

    $hasil = mysqli_query($koneksi, "INSERT INTO tb_transaksi VALUES(NULL, '$id_outlet', '$kode_invoice', '$id_member[id_member]', '$tanggal', '$batas_waktu', '$tgl_bayar', '$biaya_tambahan', '$diskon', '$pajak', '$status', '$dibayar', '$id_user')");
    $id_transaksi = mysqli_fetch_row(mysqli_query($koneksi, "SELECT LAST_INSERT_ID()"));
    $_SESSION['idtransaksi'] = $id_transaksi[0];
    if(!$hasil){
        echo "Gagal Tambah Data Transaksi : " . mysqli_error($koneksi);
    }else{
         echo "<script>window.location.href='dashboard.php?page=detail_transaksi'</script>";
    }
}
?>
<style>
    /* Style untuk kotak tambah transaksi */
    .container {
        width: 60%; /* Lebar kotak */
        margin: 0 auto; /* Posisi kotak di tengah halaman */
        padding: 20px; /* Padding dalam kotak */
        background-color: #FFFFFF; /* Warna latar belakang kotak */
        border: 1px solid #ECECEC; /* Garis pinggir kotak */
        border-radius: 10px; /* Sudut bulatan pada kotak */
        margin-right: 20%; /* Geser ke kanan untuk memberi ruang bagi sidebar */
    }

    /* Style untuk judul */
    .container h1 {
        text-align: center; /* Posisi teks di tengah */
        color: #393B42; /* Warna teks */
    }

    /* Style untuk input field */
    .container input[type="text"] {
        width: 100%; /* Lebar input field */
        padding: 10px; /* Padding dalam input field */
        margin-bottom: 10px; /* Jarak antar input field */
        border: 1px solid #ECECEC; /* Garis pinggir input field */
        border-radius: 5px; /* Sudut bulatan pada input field */
    }

    /* Style untuk tombol */
    .container input[type="submit"] {
        width: 100%; /* Lebar tombol */
        padding: 10px; /* Padding dalam tombol */
        background-color: #86B6F6; /* Warna latar belakang tombol */
        color: white; /* Warna teks pada tombol */
        border: none; /* Tanpa garis pinggir */
        border-radius: 5px; /* Sudut bulatan pada tombol */
        cursor: pointer; /* Mengubah kursor saat dihover */
    }
</style>

<br><br><br><br><br>
<center>
    <form action="dashboard.php?page=tambah_transaksi" method="POST">
        <div class="container mt-5">
            <h1 class="fs-1 fw-bolder text-center">Tambah Transaksi</h1>
            <div class="mb-3 row">
                <label for="nama-member" class="col-sm-2 col-form-label">Cari Nama Member</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" name="namamember" id="namamember" list="nama_member" placeholder="Cari Nama Member" autocomplete="off">
                    <datalist id="nama_member">
                        <?php
                        $query_member = mysqli_query($koneksi, "SELECT nama FROM tb_member");
                        while ($data_member = mysqli_fetch_assoc($query_member)) {
                        ?>
                            <option value="<?= $data_member['nama'] ?>"></option>
                        <?php
                        }
                        ?>
                    </datalist>
                </div>
            </div>
            <div class="mb-3 row">
                <div class="col-sm-2"></div>
                <div class="col-sm-10">
                    <input type="submit" class="btn btn-outline-success" name="Selanjutnya" id="" value="Selanjutnya">
                </div>
            </div>
        </div>

    </form>
</center>
</div>

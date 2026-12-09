<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laundry Management Dashboard</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Gulzar&family=Merriweather:wght@300&family=PT+Serif&display=swap');

        body {
            font-family: 'Gulzar', serif;
            font-family: 'Merriweather', serif;
            font-family: 'PT Serif', serif;
            background-color: #F3F7FA;
            padding-top: 100px;
            padding-left :250px;
            margin: 0;
        }

        .dashboard-container {
            display: flex;
            justify-content: space-around;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 10px;
        }

        .dashboard-card {
            background-color: #39A7FF;
            color: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            padding: 20px;
            width: 500px;
            text-align: center;
        }

        .dashboard-card h3 {
            font-size: 24px;
            margin-bottom: 15px;
        }

        .dashboard-card p {
            font-size: 18px;
            color: #fff;
        }

        .dashboard-card.total-revenue {
            background-color: #39A7FF;
        }

        .dashboard-card.total-revenue p {
            font-size: 22px;
            font-weight: bold;
        }

        .dashboard-table-container {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            margin-top: 20px;
        }

        .dashboard-table {
            width: 50%;
            margin: 25px;
            border-collapse: collapse;
            background-color: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .dashboard-table th,
        .dashboard-table td {
            padding: 10px;
            border: 1px solid #ccc;
            text-align: center;
        }

        .dashboard-table th {
            background-color: #39A7FF;
            color: #fff;
        }

        .dashboard-table th,
        .dashboard-table td {
            font-size: 16px;
        }

        .welcome-message {
            font-size: 24px;
            text-align: center;
            margin-bottom: 20px;
            color: #39A7FF;
        }
    </style>
</head>
<body>
    <?php
    // Check if user is logged in
    if (isset($_SESSION['username'])) {
        $welcomeMessage = "Halo";
        if ($_SESSION['role'] == 'admin') {
            $welcomeMessage .= " Admin";
        } elseif ($_SESSION['role'] == 'kasir') {
            $welcomeMessage .= " Kasir";
        } elseif ($_SESSION['role'] == 'owner') {
            $welcomeMessage .= " Owner";
        }
        $welcomeMessage .= " " . $_SESSION['username'];
    } else {
        // Redirect or display error if user is not logged in
        header("Location: login.php");
        exit();
    }

    // Fetch Member Count
    $sqlMemberCount = "SELECT COUNT(*) AS member_count FROM tb_member";
    $resultMemberCount = mysqli_query($koneksi, $sqlMemberCount);
    $rowMemberCount = mysqli_fetch_assoc($resultMemberCount);
    $memberCount = $rowMemberCount['member_count'];

    // Fetch User Count
    $sqlUserCount = "SELECT COUNT(*) AS user_count FROM tb_user";
    $resultUserCount = mysqli_query($koneksi, $sqlUserCount);
    $rowUserCount = mysqli_fetch_assoc($resultUserCount);
    $userCount = $rowUserCount['user_count'];

    // Calculate Total Revenue
    $sqlTotalRevenue = "SELECT SUM(total_harga) AS total_revenue FROM tb_detail_transaksi";
    $resultTotalRevenue = mysqli_query($koneksi, $sqlTotalRevenue);
    $rowTotalRevenue = mysqli_fetch_assoc($resultTotalRevenue);
    $totalRevenue = $rowTotalRevenue['total_revenue'];

    // Fetch Revenue per Outlet
    $sqlRevenuePerOutlet = "SELECT tb_outlet.nama AS outlet_name, SUM(tb_detail_transaksi.total_harga) AS outlet_revenue
                            FROM tb_outlet
                            INNER JOIN tb_transaksi ON tb_outlet.id_outlet = tb_transaksi.id_outlet
                            INNER JOIN tb_detail_transaksi ON tb_transaksi.id_transaksi = tb_detail_transaksi.id_transaksi
                            GROUP BY tb_outlet.nama";
    $resultRevenuePerOutlet = mysqli_query($koneksi, $sqlRevenuePerOutlet);

    // Store revenue per outlet in an array
    $revenuePerOutlet = []; //menampung data array
    while ($row = mysqli_fetch_assoc($resultRevenuePerOutlet)) {
        $revenuePerOutlet[$row['outlet_name']] = $row['outlet_revenue'];
    }
    ?>

    <div class="welcome-message"><?php echo $welcomeMessage; ?></div>

    <div class="dashboard-container">
        <div class="dashboard-card">
            <h3>Member Akun</h3>
            <p>Total Members: <?php echo $memberCount; ?></p>
        </div>

        <div class="dashboard-card">
            <h3>User Akun</h3>
            <p>Total Users: <?php echo $userCount; ?></p>
        </div>


    </div>

    <div class="dashboard-table-container">
        <table class="dashboard-table">
            <tr>
                <th>Total Penghasilan</th>
            </tr>
            <tr>
                <td>Rp <?php echo number_format($totalRevenue, 0, ',', '.'); ?></td>
            </tr>
        </table>

        <table class="dashboard-table">
            <tr>
                <th>Penghasilan per Outlet</th>
            </tr>
            <?php foreach ($revenuePerOutlet as $outletName => $outletRevenue) : ?>
                <tr>
                    <td><?php echo $outletName . ": Rp " . number_format($outletRevenue, 0, ',', '.'); ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</body>
</html>

<?php

include 'koneksi.php';
session_start();

?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet" />

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Gulzar&family=Merriweather:wght@300&family=PT+Serif&display=swap'); 
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Gulzar', serif;
            font-family: 'Merriweather', serif;
            font-family: 'PT Serif', serif;
        }

        :root {
            --white-color: #fff;
            --blue-color: #86B6F6;
            --grey-color: #707070;
            --grey-color-light: #393B42;
        }

        body {
            background-color: #F7F9FE;
            transition: all 0.5s ease;
        }

        section {
            padding: 100px 70px 0 300px;
        }

        /* navbar */

        .navbar {
            position: fixed;
            top: 0;
            width: 100%;
            left: 0;
            background-color: #39A7FF;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px 30px;
            z-index: 1000;
            box-shadow: 0 0 2px var(--grey-color-light);
        }

        .logo_item {
            display: flex;
            align-items: center;
            column-gap: 10px;
            font-size: 22px;
            font-weight: 500;
            color: white;
        }

        .navbar img {
            width:  100%;
            height:  50px; /* Tinggi yang diinginkan */
            object-fit: cover;
        }

        .search_bar {
            height: 47px;
            max-width: 430px;
            width: 100%;
        }

        .search_bar input {
            height: 100%;
            width: 100%;
            border-radius: 25px;
            font-size: 18px;
            outline: none;
            background-color: var(--white-color);
            color: var(--grey-color);
            border: 1px solid var(--grey-color-light);
            padding: 0 20px;
        }

        .navbar_content {
            display: flex;
            align-items: center;
            column-gap: 25px;
            color: white;
        }

        /* sidebar */

        .sidebar {
            background-color: var(--white-color);
            width: 260px;
            position: fixed;
            top: 0;
            left: 0;
            height: 100%;
            padding: 80px 20px;
            z-index: 100;
            overflow-y: scroll;
            box-shadow: 0 0 1px var(--grey-color-light);
            transition: all 0.5s ease;
        }

        .sidebar::-webkit-scrollbar {
            display: none;
        }

        .menu_content {
            position: relative;
        }

        .menu_title {
            margin: 15px 0;
            padding: 0 20px;
            font-size: 18px;
        }

        .menu_dahsboard::before {
            content: "Dashboard";
        }

        .menu_items {
            padding: 0;
            list-style: none;
        }

        .navlink_icon {
            position: relative;
            font-size: 22px;
            min-width: 50px;
            line-height: 40px;
            display: inline-block;
            text-align: center;
            border-radius: 6px;
        }

        .navlink_icon::before {
            content: "";
            position: absolute;
            height: 100%;
            width: calc(100% + 100px);
            left: -20px;
        }

        .navlink_icon:hover {
            background: var(--blue-color);
        }

        .sidebar .nav_link {
            display: flex;
            align-items: center;
            width: 100%;
            padding: 4px 15px;
            border-radius: 8px;
            text-decoration: none;
            color: #393B42;
            white-space: nowrap;
        }

        .nav_link:hover {
            color: var(--white-color);
            background: var(--blue-color);
        }

        .submenu_item {
            cursor: pointer;
        }

        .submenu {
            display: none;
        }

        .submenu_item .arrow-left {
            position: absolute;
            right: 10px;
            display: inline-block;
            margin-right: auto;
        }
        .img a{
                text-decoration: none;
                color: white;
            }
        /* .sidebar.close .submenu {
     display: none;
 } */

        .show_submenu~.submenu {
            display: block;
        }

        .show_submenu .arrow-left {
            transform: rotate(90deg);
        }

        .submenu .sublink {
            padding: 15px 15px 15px 52px;
        }

        .bottom_content {
            position: fixed;
            bottom: 60px;
            left: 0;
            width: 260px;
            cursor: pointer;
            transition: all 0.5s ease;
        }

        .bottom {
            position: absolute;
            display: flex;
            align-items: center;
            left: 0;
            justify-content: space-around;
            padding: 18px 0;
            text-align: center;
            width: 100%;
            color: var(--grey-color);
            border-top: 1px solid var(--grey-color-light);
            background-color: var(--white-color);
        }

        .bottom i {
            font-size: 20px;
        }

        .bottom a {
            font-size: 18px;
            text-decoration: none;
            color: #393B42;
        }
        
        .logo_item {
            display: flex;
            align-items: center;
            justify-content: flex-start; /* Add this line */
            column-gap:  10px;
            font-size:  22px;
            font-weight:  500;
            color: white;
        }

        .img {
            display: flex;
            align-items: center;
        gap:  10px; 
        }

        #sidebarOpen {
            display: none;
        }

        @media screen and (max-width: 768px) {
            #sidebarOpen {
                font-size: 25px;
                display: block;
                margin-right: 10px;
                cursor: pointer;
                color: var(--white-color);
            }

            .sidebar.close {
                left: -100%;
            }

            .search_bar {
                display: none;
            }

            .sidebar.close .bottom_content {
                left: -100%;
            }

            section {
                padding: 75px;
            }
        }
    </style>
</head>
<body>
<!-- navbar -->
<nav class="navbar">
    <div class="logo_item">
        <i class="bx bx-menu" id="sidebarOpen"></i>  
        <div class="img">
            <img src="./img/logo_laundry.png" alt="">  
            <a href="dashboard.php?page=page_dashboard">Laundry</a>
        </div>
    </div>
    <div class="navbar_content">
        <?= $_SESSION['username'] ?>
    </div>
</nav>
    <!-- admin sidebar -->
    <nav class="sidebar" style="">
        <div class="menu_content">
            <ul class="menu_items">
                <br>
                <br>
    <?php
    if(@$_SESSION['role'] == 'admin'){
    ?>
                <li class="item">
                    <div href="#" class="nav_link submenu_item">
                        <span class="navlink_icon">
                            <i class='bx bxs-home'></i>
                        </span>
                        <span class="navlink">Data Admin</span>
                        <i class="bx bx-chevron-right arrow-left"></i>
                    </div>

                    <ul class="menu_items submenu">
                        <a href="dashboard.php?page=outlet" class="nav_link sublink">Data Outlet</a>
                        <a href="dashboard.php?page=paket" class="nav_link sublink">Data Paket</a>
                        <a href="dashboard.php?page=member" class="nav_link sublink">Data Member</a>
                        <a href="dashboard.php?page=user" class="nav_link sublink">Data User</a>
                    </ul>
                </li>
            </ul>
            <ul class="menu_items">
                <li class="item">
                    <a href="dashboard.php?page=tambah_member" class="nav_link">
                        <span class="navlink_icon">
                        <i class='bx bxs-group'></i>
                        </span>
                        <span class="navlink">Registrasi Pelanggan</span>
                    </a>
                </li>
                <li class="item">
                    <a href="dashboard.php?page=tambah_transaksi" class="nav_link">
                        <span class="navlink_icon">
                        <i class='bx bxs-wallet'></i>
                        </span>
                        <span class="navlink">Transaksi</span>
                    </a>
                </li>
                <li class="item">
                    <a href="dashboard.php?page=laporan" class="nav_link">
                        <span class="navlink_icon">
                        <i class='bx bxs-book-reader'></i>
                        </span>
                        <span class="navlink">Laporan</span>
                    </a>
                </li>
                <!-- kasir sidebar -->
            <?php
            }elseif(@$_SESSION['role'] == 'kasir'){  
            ?>
                  <li class="item">
                    <a href="dashboard.php?page=tambah_member" class="nav_link">
                        <span class="navlink_icon">
                        <i class='bx bxs-group'></i>
                        </span>
                        <span class="navlink">Registrasi Pelanggan</span>
                    </a>
                </li>
                <li class="item">
                    <a href="dashboard.php?page=tambah_transaksi" class="nav_link">
                        <span class="navlink_icon">
                        <i class='bx bxs-wallet'></i>
                        </span>
                        <span class="navlink">Transaksi</span>
                    </a>
                </li>
                <li class="item">
                    <a href="dashboard.php?page=laporan" class="nav_link">
                        <span class="navlink_icon">
                        <i class='bx bxs-book-reader'></i>
                        </span>
                        <span class="navlink">Laporan</span>
                    </a>
                </li>
                <!-- owner sidebar -->
            <?php
            }else{
            ?>
               <li class="item">
                    <a href="dashboard.php?page=laporan" class="nav_link">
                        <span class="navlink_icon">
                        <i class='bx bxs-book-reader'></i>
                        </span>
                        <span class="navlink">Laporan</span>
                    </a>
                </li>
                <?php
                   }
                ?>
            <!-- Sidebar Open / Close -->
            <div class="bottom_content">
                <div class="bottom">
                    <a href="../laundry_sania/login/logout.php">Logout</a>
                    <i class='bx bx-log-out'></i>
                </div>
            </div>
        </div>
    </nav>
    <!-- content template -->
    <div class="content-template">
        <?php
        switch (@$_GET['page']) {
            case "outlet":
                include_once "outlet/lihat_outlet.php";
                break;
            case "tambah_outlet":
                include_once "outlet/tambah_outlet.php";
                break;
            case "edit_outlet":
                include_once "outlet/edit_outlet.php";
                break;


            case "member":
                include_once "member/lihat_member.php";
                break;
            case "tambah_member":
                include_once "member/tambah_member.php";
                break;
            case "lihat_member":
                include_once "member/lihat_member.php";
                break;
            case "delete_member":
                include_once "member/delete_member.php";
                break;
            case "edit_member":
                include_once "member/edit_member.php";
                break;


            case "user":
                include_once "user/lihat_user.php";
                break;
            case "tambah_user":
                include_once "register/register.php";
                break;
            case "edit_user" :
                include_once "user/edit_user.php";
                break;


            case "paket":
                include_once "paket/lihat_paket.php";
                break;
            case "tambah_paket":
                include_once "paket/tambah_paket.php";
                break;
            case "edit_paket" :
                include_once "paket/edit_paket.php";
                break;


            case "tambah_transaksi" :
                include_once "transaksi/tambah_transaksi.php";
                break;
            case "detail_transaksi" :
                include_once "transaksi/detail_transaksi.php";
                break;
            case "laporan" :
                include_once "laporan/view_laporan.php";
                break;
            case "proses_laporan" :
            include_once "laporan/proses_edit_status_laporan.php";
            break;

            case "page_dashboard";
                include_once "page/page.php";
                break;
        }
        
        ?>
        
    <script>
        const body = document.querySelector("body");
        const sidebar = document.querySelector(".sidebar");
        const submenuItems = document.querySelectorAll(".submenu_item");
        const sidebarOpen = document.querySelector("#sidebarOpen");
        sidebarOpen.addEventListener("click", () => sidebar.classList.toggle("close"));



        submenuItems.forEach((item, index) => {
            item.addEventListener("click", () => {
                item.classList.toggle("show_submenu");
                submenuItems.forEach((item2, index2) => {
                    if (index !== index2) {
                        item2.classList.remove("show_submenu");
                    }
                });
            });
        });
    </script>
</body>

</html>
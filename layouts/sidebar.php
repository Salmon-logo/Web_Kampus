<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$role = $_SESSION['admin']['role'] ?? '';
?>

<div class="sidebar">

    <h2 class="logo">
        WEB KAMPUS
    </h2>

    <ul>

        <!-- DASHBOARD -->
        <li>
            <a href="../dashboard">
                <i class="fa fa-home"></i>
                Dashboard
            </a>
        </li>

        <!-- ================= ADMIN ================= -->
        <?php if($role == "admin"){ ?>

        <!-- MASTER DATA -->
        <li class="menu-title">

            <a href="javascript:void(0)" onclick="toggleMenu('masterMenu')">
                <i class="fa fa-database"></i>
                Master Data
                <i class="fa fa-chevron-down float-right"></i>
            </a>

            <ul class="submenu" id="masterMenu">

                <li>
                    <a href="../mahasiswa/">
                        <i class="fa fa-user-graduate"></i>
                        Mahasiswa
                    </a>
                </li>

                <li>
                    <a href="../dosen/">
                        <i class="fa fa-chalkboard-teacher"></i>
                        Dosen
                    </a>
                </li>

                <li>
                    <a href="../matkul/">
                        <i class="fa fa-book"></i>
                        Mata Kuliah
                    </a>
                </li>

                <li>
                    <a href="../jadwal/">
                        <i class="fa fa-calendar-alt"></i>
                        Jadwal
                    </a>
                </li>

            </ul>

        </li>

        <!-- TRANSAKSI -->
        <li class="menu-title">

            <a href="javascript:void(0)" onclick="toggleMenu('transaksiMenu')">
                <i class="fa fa-money-bill"></i>
                Transaksi
                <i class="fa fa-chevron-down float-right"></i>
            </a>

            <ul class="submenu" id="transaksiMenu">

                <li>
                    <a href="../krs/">
                        <i class="fa fa-file"></i>
                        KRS
                    </a>
                </li>

                <li>
                    <a href="../pembayaran/">
                        <i class="fa fa-wallet"></i>
                        Pembayaran
                    </a>
                </li>

                <li>
                    <a href="../pengajaran/">
                        <i class="fa fa-calendar"></i>
                        Pengajaran
                    </a>
                </li>

            </ul>

        </li>

        <!-- LAPORAN -->
        <li>
            <a href="../laporan/">
                <i class="fa fa-print"></i>
                Laporan
            </a>
        </li>

        <?php } ?>

        <!-- ================= DOSEN ================= -->
        <?php if($role == "dosen"){ ?>

        <li>
            <a href="../pengajaran/">
                <i class="fa fa-calendar"></i>
                Pengajaran
            </a>
        </li>

        <li>
            <a href="../jadwal/">
                <i class="fa fa-calendar-alt"></i>
                Jadwal
            </a>
        </li>

        <?php } ?>

        <!-- ================= MAHASISWA ================= -->
        <?php if($role == "mahasiswa"){ ?>

        <li>
            <a href="../krs/">
                <i class="fa fa-file"></i>
                KRS
            </a>
        </li>

        <li>
            <a href="../jadwal/">
                <i class="fa fa-calendar-alt"></i>
                Jadwal
            </a>
        </li>

        <li>
            <a href="../pembayaran/">
                <i class="fa fa-money-bill"></i>
                Pembayaran
            </a>
        </li>
        <li>

    <a href="../kalender_akademik/index.php">

        <i class="fas fa-calendar"></i>

        Kalender Akademik

    </a>

</li>

        <?php } ?>

        <!-- LOGOUT -->
        <li>
            <a href="../auth/logout.php">
                <i class="fa fa-sign-out-alt"></i>
                Logout
            </a>
        </li>

    </ul>

</div>

<!-- JAVASCRIPT DROPDOWN -->
<script>
function toggleMenu(menuId) {

    var menu = document.getElementById(menuId);

    if(menu.style.display === "block"){
        menu.style.display = "none";
    } else {
        menu.style.display = "block";
    }
}
</script>

<!-- CSS -->
<style>

.sidebar ul{
    list-style: none;
    padding: 0;
    margin: 0;
}

.sidebar ul li a{
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 15px;
    color: white;
    text-decoration: none;
}

.sidebar ul li a:hover{
    background: #0f172a;
    border-left: 4px solid cyan;
}

.submenu{
    display:none;
    background:#0b1220;
    border-radius:10px;
    margin-top:5px;
}
}

.submenu li a{
    padding-left: 45px;
    font-size: 14px;
}

.float-right{
    margin-left: auto;
}

</style>
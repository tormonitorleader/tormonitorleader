<?php 
session_start();
include "../koneksi.php";
include "../temp.php";


$menunggu = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM aspirasi WHERE status='menunggu'");
$total_menunggu = mysqli_fetch_assoc($menunggu)['total'];

$diproses = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM aspirasi WHERE status='diproses'");
$total_diproses = mysqli_fetch_assoc($diproses)['total'];

$selesai = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM aspirasi WHERE status='selesai'");
$total_selesai = mysqli_fetch_assoc($selesai)['total'];

$riwayat = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM aspirasi");
$total_riwayat = mysqli_fetch_assoc($riwayat)['total'];

?>


<nav class="navbar bg-dark p-3 mb-3">
    <div class="container">
        <div>
            <a href="dashboard_admin.php" class="btn btn-primary">dashboard</a>
            <a href="aspirasi.php" class="btn btn-primary">buat pengaduan</a>
            <a href="riwayat.php" class="btn btn-primary">riwayat pengajuan</a>
        </div>
        <a href="../logout.php" class="btn btn-danger" onclick="return confirm=('apakah anda yakin ingin log out?')" >log out</a>
    </div>
</nav>

<div class="card">
    <div class="card-body">
            <h2>selamat datang siswa</h2>
            <div class="row g-4">


                <div class="col md-4">
                    <div class="card">
                        <div class="card-body bg-info text-light text-center">
                            <h3>total menunggu</h3>
                            <h4><?= $total_menunggu ?></h4>
                        </div>
                    </div>
                </div> 

                <div class="col md-4">
                    <div class="card">
                        <div class="card-body bg-info text-light text-center">
                            <h3>total diproses</h3>
                            <h4><?= $total_diproses ?></h4>
                        </div>
                    </div>
                </div> 

                <div class="col md-4">
                    <div class="card">
                        <div class="card-body bg-info text-light text-center">
                            <h3>total selesai</h3>
                            <h4><?= $total_selesai ?></h4>
                        </div>
                    </div>
                </div> 

                <div class="col md-4">
                    <div class="card">
                        <div class="card-body bg-info text-light text-center">
                            <h3>total riwayat</h3>
                            <h4><?= $total_riwayat ?></h4>
                        </div>
                    </div>
                </div> 

            </div>
    </div>
</div>
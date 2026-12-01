<?php
include "../koneksi.php";
include "../temp.php";
$tampil = mysqli_query($koneksi, "SELECT * FROM siswa");
$no=1;
?>

<div class="container">
    <div class="card mt-4">
        <div class="card_body">
            <h3 class="text-center">selamat datang di data kategori</h3>
            <a href="../admin/dashboard_admin.php" class="btn btn-primary mt-3 mb-4">dashboard</a>
            <table class="table table-bordered">
                <tr>
                    <td>no</td>
                    <td>nisn</td>
                    <td>nama siswa</td>
                    <td>kelas</td>
                    <td>jurusan</td>
                </tr>
                <?php foreach($tampil as $data):?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $data ['nisn'] ?></td>
                    <td><?= $data ['nama_siswa'] ?></td>
                    <td><?= $data ['kelas'] ?></td>
                    <td><?= $data ['jurusan'] ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </div>
</div>
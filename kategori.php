<?php
include "../koneksi.php";
include "../temp.php";
$tampil = mysqli_query($koneksi, "SELECT * FROM kategori");
$no=1;
?>

<div class="container">
    <div class="card mt-4">
        <div class="card_body">
            <h3 class="text-center">selamat datang di data kategori</h3>
            <a href="../admin/dashboard_admin.php" class="btn btn-primary mt-3 mb-4">dashboard</a>
            <a href="tambah_kategori.php" class="btn btn-primary mt-3 mb-4">tambah kategori</a>
            <table class="table table-bordered">
                <tr>
                    <td>no</td>
                    <td>keterangan kategori</td>
                    <td>aksi</td>
                </tr>
                <?php foreach($tampil as $data):?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $data ['ket_kategori'] ?></td>
                    <td>
                        <a href="update_kategori.php?id_kategori=<?= $data ['id_kategori'] ?>" class="btn btn-warning">edit</a>
                        <a href="delete_kategori.php?id_kategori=<?= $data ['id_kategori'] ?>" class="btn btn-danger">hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </div>
</div>
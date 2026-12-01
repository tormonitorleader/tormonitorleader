<?php
session_start();
include "../koneksi.php";
include "../temp.php";

if (!isset($_SESSION['id_siswa'])) {
    echo "<script>
    alert('Silahkan login terlebih dahulu');
    window.location='../login.php';
    </script>";
    exit;
}

$id_siswa = $_SESSION['id_siswa'];

$tampil_siswa = mysqli_query($koneksi, "SELECT * FROM siswa WHERE id_siswa='$id_siswa'");
$siswa = mysqli_fetch_assoc($tampil_siswa);

$tampil_kategori = mysqli_query($koneksi, "SELECT * FROM kategori");
$kategori = mysqli_fetch_all($tampil_kategori, MYSQLI_ASSOC);

if(isset($_POST['tambah'])){
    $nisn = $siswa ['nisn'];
    $id_kategori = $_POST ['id_kategori'];
    $deskripsi = $_POST ['deskripsi'];

    $sql = mysqli_query($koneksi, "INSERT INTO aspirasi(id_siswa, nisn, id_kategori, deskripsi, tanggal_pengajuan, status)
    VALUES('$id_siswa','$nisn','$id_kategori', '$deskripsi', NOW(), 'menunggu')");

    if($sql){
        echo"<script>
        alert ('berhasil mengajukan aspirasi');
        window.location='dashboard_siswa.php';
        </script>";
    }else{
        echo"<script>
        alert ('gagal mengajuakn aspirasi');
        window.location='aspirasi.php';
        </script>";
    }
}

?>

<div class="container">
    <div class="card mt-4">
        <div class="card_body">
            <h3 class="text-center">form pengaduan</h3>
            <p class="text-center">silahkan ajukan pengaduan yang ingin anda ajukan sesaui data yang sudah ada</p>
            <form action="" method="POST">
                <div class="mb-3">
                    <label for="" class="form-label">nisn</label>
                    <input type="text" name="nisn" class="form-control" value="<?= $siswa ['nisn'] ?>">
                </div>

                <div class="mb-3">
                    <label for="" class="form-label">nama_siswa</label>
                    <input type="text" name="nama_siswa" class="form-control" value="<?= $siswa ['nama_siswa'] ?>">
                </div>

                <div class="mb-3">
                    <label for="" class="form-label">kategori</label>
                    <select name="id_kategori" id="" class="form-control">
                        <?php foreach ($kategori as $data):?>
                        <option value="<?= $data ['id_kategori'];?>"><?= $data ['ket_kategori'];?></option>
                        <?php endforeach;?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="" class="form-label">deskripsi</label>
                    <textarea type="text" name="deskripsi" class="form-control"></textarea>
                </div>
                <button type="submit" name="tambah" class="btn btn-primary">ajukan</button>
                <a href="dashboard_siswa.php" class="btn btn-warning">kembali</a>
            </form>
        </div>
    </div>
</div>
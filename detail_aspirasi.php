<?php
session_start();
include "../koneksi.php";
include "../temp.php";

$id_admin = $_SESSION['id_admin'] ?? '';

$tampil = mysqli_query($koneksi, "SELECT * FROM aspirasi
    JOIN siswa ON aspirasi.id_siswa = siswa.id_siswa
    JOIN kategori ON aspirasi.id_kategori = kategori.id_kategori
        ORDER BY aspirasi.id_aspirasi
");

$ambil_aspirasi = mysqli_fetch_assoc($tampil);

if(isset($_POST['simpan'])){
    $status = $_POST ['status'];
    $feedback = $_POST ['feedback'];

    $sql = mysqli_query($koneksi, "UPDATE aspirasi SET
    status = '$status'
    feedback = '$feedback'
    tanggal_tanggpan = NOW()
    WHERE id_aspiraasi = '$id_aspirasi'");
    if($sql){
        echo"<script>
        alert ('berhasil');
        window.location='kelola_aspirasi.php';
        </script>";
    }else{
        echo"<script>
        alert ('gagal');
        window.location='detail_aspirasi.php';
        </script>";
    }
}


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
                    <td>kategori</td>
                    <td>deskripsi</td>
                    <td>tanggal_pengajuan</td>
                    <td>status</td>
                    <td>feedback</td>
                    <td>tanggal_tanggapan</td>
                    <td>aksi</td>
                </tr>
                <?php foreach($tampil as $data):?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $data ['nisn'] ?></td>
                    <td><?= $data ['id_kategori'] ?></td>
                    <td><?= $data ['deskripsi'] ?></td>
                    <td><?= $data ['tanggal_pengajuan'] ?></td>
                    <td>
                        <?php
                        if($data['status']=='menunggu'){
                            echo'<span class="badge bg-warning text-dark">menunggu</span>';
                        }elseif($data['status']=='diproses'){
                            echo'<span class="badge bg-primary text-dark">diproses</span>';
                        }elseif($data['status']=='selesai'){
                            echo'<span class="badge bg-success text-dark">selesai</span>';
                        }
                        ?>
                    </td>
                    <td><?= $data ['feedback'] ?></td>
                    <td><?= $data ['tanggal_tanggapan'] ?></td>
                    <td>
                        <a href="kelola_aspirasi.php?id_aspirasi=<?= $data ['id_aspirasi'] ?>" class="btn btn-primary">kelola</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
            <a href="dashboard_admin.php" class="btn btn-primary">kembali</a>
        </div>
    </div>
</div>
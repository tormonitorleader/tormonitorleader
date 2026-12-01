<?php
session_start();
include "../koneksi.php";
include "../temp.php";

$id_aspirasi = $_GET['id_aspirasi'] ?? '';

$tampil = mysqli_query($koneksi, "SELECT aspirasi.*, siswa.nama_siswa,
    kategori.ket_kategori FROM aspirasi JOIN siswa ON aspirasi.id_siswa = siswa.id_siswa
    JOIN kategori ON aspirasi.id_kategori = kategori.id_kategori
    WHERE aspirasi.id_aspirasi = '$id_aspirasi'");

$ambil_aspirasi = mysqli_fetch_assoc($tampil);

if(isset($_POST['simpan'])){
    $status = $_POST ['status'];
    $feedback = $_POST ['feedback'] ?? '';

    $sql = mysqli_query($koneksi, "UPDATE aspirasi SET
    status = '$status',
    feedback = '$feedback',
    tanggal_tanggapan = NOW()
    WHERE id_aspirasi = '$id_aspirasi'");
    if($sql){
        echo"<script>
        alert ('berhasil menanggapi');
        window.location='dashboard_admin.php';
        </script>";
    }else{
        echo"<script>
        alert ('gagal di tanggapi');
        window.location='kelola_aspirasi.php';
        </script>";
    }
}


$no=1;
?>


<div class="container">
    <div class="card mt-4">
        <div class="card_body">
            <h3 class="text-center">selamat datang di data kategori</h3>
            <a href="dashboard_admin.php" class="btn btn-primary mt-3 mb-4">dashboard</a>
            <table class="table table-bordered">
                <tr>
                    <td width="30%">nisn</td>
                    <td><?= $ambil_aspirasi ['nisn'] ?></td>
                </tr>
                
                <tr>
                    <td width="30%">nama siswa</td>
                    <td><?= $ambil_aspirasi ['nama_siswa'] ?></td>
                </tr>

                <tr>
                    <td width="30%">keterangan kategori</td>
                    <td><?= $ambil_aspirasi ['ket_kategori'] ?></td>
                </tr>

                <tr>
                    <td width="30%">deskripsi</td>
                    <td><?= $ambil_aspirasi ['deskripsi'] ?></td>
                </tr>

                <tr>
                    <td width="30%">tanggal pengajuan</td>
                    <td><?= $ambil_aspirasi ['tanggal_pengajuan'] ?></td>
                </tr>
                
                <tr>
                    <td width="30%">status</td>
                    <td>
                        <?php
                        if($ambil_aspirasi['status']=='menunggu'){
                            echo'<span class="badge bg-warning text-dark">menunggu</span>';
                        }elseif($ambil_aspirasi['status']=='diproses'){
                            echo'<span class="badge bg-primary text-dark">diproses</span>';
                        }elseif($ambil_aspirasi['status']=='selesai'){
                            echo'<span class="badge bg-success text-dark">selesai</span>';
                        }
                        ?>
                    </td>
                </tr>

    
            </table>
            <form action="" method="POST">
                    <div class="mb-3">
                    <label class="form-label">status</label>
                    <select name="status"  class="form-select">
                        <option value="menunggu">menunggu</option>
                        <option value="diproses">diproses</option>
                        <option value="selesai">selesai</option>
                    </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">feedback</label>
                        <textarea name="feedback" class="form-control" placeholder="masukan penjelasan jawaban"></textarea>
                    </div>
                    <div class="mb-3">
                        <button type="submit" name="simpan" class="btn btn-primary">simpan perubahan</button>
                        <a href="dashboard_admin.php" class="btn btn-primary">kembali</a>
                    </div>
                </form>
        </div>
    </div>
</div>
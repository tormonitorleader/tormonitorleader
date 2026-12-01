<?php
include "koneksi.php";
include "temp.php";
if(isset($_POST['regis'])){
    $nisn = $_POST['nisn'];
    $nama_siswa = $_POST['nama_siswa'];
    $kelas = $_POST['kelas'];
    $jurusan = $_POST['jurusan'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = mysqli_query($koneksi, "INSERT INTO siswa (nisn, nama_siswa, kelas, jurusan, password) VALUES ('$nisn', '$nama_siswa', '$kelas', '$jurusan', '$password')");

    if($sql){
        echo"<script>
        alert ('berhasil register');
        window.location='login.php';
        </script>";
    }else{
        echo"<script>
        alert ('gagal register');
        window.location='register_siswa.php';
        </script>";
    }
}


?>

<div class="container">
    <div class="card mt-4">
        <div class="card_body">
            <h3 class="text-center">REGISTER    </h3>
            <form action="" method="POST">
                    <label for="" class="form-label">NISN</label>
                    <input type="text" name="nisn" class="form-control" placeholder="masukan nisn anda" >

                    <label for="" class="form-label">NAMA SISWA</label>
                    <input type="text"  name="nama_siswa" class="form-control" placeholder="masukan nama siswa" >

                    <label for="" class="form-label">KELAS</label>
                    <input type="text"  name="kelas" class="form-control" placeholder="masukan nama kelas" >

                    <label for="" class="form-label">JURUSAN</label>
                    <select name="jurusan" id="" class="form-control">
                        <option value="">--pilih--</option>
                        <option value="rpl">rpl</option>
                        <option value="tsm">tsm</option>
                    </select>


                    <label class="form-label">password</label>
                    <input type="text" name="password" class="form-control" placeholder="masukan password anda" >
                <div class="text-center mt-3">
                    <button type="submit" name="regis" class="btn btn-primary">REGISTER</button>
                    <p class="text-center">sudah punya akun? <a href="login.php">login</a></p>
                </div>
            </form>
        </div>
    </div>
</div>
<?php
include "koneksi.php";
include "temp.php";
if(isset($_POST['regis'])){
    $username = $_POST['username'];
    $nama_admin = $_POST['nama_admin'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = mysqli_query($koneksi, "INSERT INTO admin (username, nama_admin, password) VALUES ('$username', '$nama_admin', '$password')");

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
                    <label for="" class="form-label">USERNAME</label>
                    <input type="text" name="username" class="form-control" placeholder="masukan username anda" >

                    <label for="" class="form-label">NAMA ADMIN</label>
                    <input type="text"  name="nama_admin" class="form-control" placeholder="masukan nama admin" >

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
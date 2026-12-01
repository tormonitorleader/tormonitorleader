<?php
session_start();
include "koneksi.php";
include "temp.php";
if(isset($_POST['login'])){
    $username = $_POST ['username'];
    $password = $_POST ['password'];

    $sql = mysqli_query($koneksi, "SELECT * FROM admin WHERE username='$username'");
    $admin = mysqli_fetch_assoc($sql);  

    if($admin && password_verify($password, $admin['password'])){
        $_SESSION ['login'] = true;
        $_SESSION [' id_admin'] = $admin['id_admin'];
        $_SESSION ['nama_admin'] = $admin['nama_admin'];
        echo"<script>
        alert ('berhasil login sebagai admin');
        window.location='admin/dashboard_admin.php';
        </script>";
    }else{
    $sql = mysqli_query($koneksi, "SELECT * FROM siswa WHERE nisn='$username'");
    $siswa = mysqli_fetch_assoc($sql);  

    if($siswa && password_verify($password, $siswa['password'])){
        $_SESSION ['login'] = true;
        $_SESSION ['id_siswa'] = $siswa['id_siswa'];
        $_SESSION ['nama_siswa'] = $siswa['nama_siswa'];
        echo"<script>
        alert ('berhasil login sebagai siswa');
        window.location='siswa/dashboard_siswa.php';
        </script>";
    }else{
        echo"<script>
        alert ('gagal  login');
        window.location='login.php';
        </script>";
    }
}
}


?>

<div class="container">
    <div class="card mt-4">
        <div class="card_body">
            <h3 class="text-center">LOGIN</h3>
            <form action="" method="POST">
                <div class="mb-3">
                    <label for="username" class="form-label">USERNAME / NISN</label>
                    <input type="text" id="username" name="username" class="form-control" placeholder="masukan username/nisn anda" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">password</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="masukan password anda" required>
                </div>
                <div class="text-center mt-3">
                    <button type="submit" name="login" class="btn btn-primary">LOGIN</button>
                    <div>             
                        <a href="register_siswa.php" class="text-decoration-none me-2">REGISTER SISWA</a>
                        <a href="register_admin.php" class="text-decoration-none me-2">REGISTER ADMIN</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
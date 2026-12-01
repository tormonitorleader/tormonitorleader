<?php
include "../koneksi.php";
include "../temp.php";
if(isset($_POST['tambah'])){
    $ket_kategori = $_POST ['ket_kategori'];

    $sql = mysqli_query($koneksi, "INSERT INTO kategori(ket_kategori)
    VALUES('$ket_kategori')");

    if($sql){
        echo"<script>
        alert ('berhasil menambahkan data');
        window.location='kategori.php';
        </script>";
    }else{
        echo"<script>
        alert ('gagal menambahkan data');
        window.location='tambah_kategori.php';
        </script>";
    }
}

?>

<div class="container">
    <div class="card mt-4">
        <div class="card_body">
            <h3 class="text-center">tambahkan data kategori yag baru</h3>
            <form action="" method="POST">
                <label for="" class="form-label">keterangan kategori</label>
                <input type="text" name="ket_kategori" class="form-control" placeholder="tambahkan nama kategori">

                <button type="submit" name="tambah" class="btn btn-primary">tambahkan data baru</button>
            </form>
        </div>
    </div>
</div>
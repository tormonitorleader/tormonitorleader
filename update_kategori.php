<?php
include "../koneksi.php";
include "../temp.php";

$id_kategori = $_GET ['id_kategori'];
$data = mysqli_query($koneksi, "SELECT * FROM kategori WHERE id_kategori='$id_kategori'");
$tampil = mysqli_fetch_array($data);

if(isset($_POST['edit'])){
    $ket_kategori = $_POST ['ket_kategori'];

    $sql = mysqli_query($koneksi, "UPDATE kategori SET
    ket_kategori = '$ket_kategori'
    WHERE id_kategori = '$id_kategori'");

    if($sql){
        echo"<script>
        alert ('berhasil mengedit data');
        window.location='kategori.php';
        </script>";
    }else{
        echo"<script>
        alert ('gagal mengedit data');
        window.location='update_kategori.php';
        </script>";
    }
}

?>

<div class="container">
    <div class="card mt-4">
        <div class="card_body">
            <h3 class="text-center">edit data kategori</h3>
            <form action="" method="POST">
                <label for="" class="form-label">keterangan kategori</label>
                <input type="text" name="ket_kategori" class="form-control" value="<?= $tampil ['ket_kategori'] ?>">

                <button type="submit" name="edit" class="btn btn-primary">edit data ini</button>
            </form>
        </div>
    </div>
</div>
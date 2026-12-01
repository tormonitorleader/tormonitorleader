<?php
include "../koneksi.php";

$id_kategori = $_GET ['id_kategori'];
$delete = mysqli_query($koneksi, "DELETE FROM kategori WHERE id_kategori='$id_kategori'");

    if($delete){
        echo"<script>
        alert ('data kategori berhasil di hapus ');
        window.location='kategori.php';
        </script>";
    }else{
        echo"<script>
        alert ('data kategori gagal di hapus');
        window.location='delete_kategori.php';
        </script>";
    }

?>
<?php
require_once '../../config/koneksi.php';

// Ambil ID dari URL
$id = $_GET['id'];

// Hapus data
$query = "DELETE FROM barang WHERE id_barang = '$id'";

if(mysqli_query($conn, $query)) {
    header("Location: index.php?pesan=hapus");
} else {
    header("Location: index.php?pesan=gagal");
}
exit;
?>

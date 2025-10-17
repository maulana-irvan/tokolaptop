<?php
require_once '../../config/koneksi.php';

// Ambil ID dari URL
$id = $_GET['id'];

// Ambil data transaksi untuk mengembalikan stok
$query = "SELECT * FROM transaksi WHERE id_transaksi = '$id'";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

if($data) {
    // Kembalikan stok barang
    $query_barang = "SELECT stok FROM barang WHERE id_barang = '{$data['id_barang']}'";
    $result_barang = mysqli_query($conn, $query_barang);
    $data_barang = mysqli_fetch_assoc($result_barang);
    
    $stok_baru = $data_barang['stok'] + $data['jumlah'];
    $query_update = "UPDATE barang SET stok = '$stok_baru' WHERE id_barang = '{$data['id_barang']}'";
    mysqli_query($conn, $query_update);
    
    // Hapus transaksi
    $query_hapus = "DELETE FROM transaksi WHERE id_transaksi = '$id'";
    
    if(mysqli_query($conn, $query_hapus)) {
        header("Location: index.php?pesan=hapus");
    } else {
        header("Location: index.php?pesan=gagal");
    }
} else {
    header("Location: index.php?pesan=gagal");
}
exit;
?>

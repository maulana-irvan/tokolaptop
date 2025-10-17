<?php
require_once '../../config/koneksi.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form dan konversi nama ke huruf kapital
    $nama_barang = strtoupper($_POST['nama_barang']);
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    
    // Insert data
    $query = "INSERT INTO barang (nama_barang, harga, stok) VALUES ('$nama_barang', '$harga', '$stok')";
    
    if(mysqli_query($conn, $query)) {
        header("Location: index.php?pesan=sukses");
    } else {
        header("Location: index.php?pesan=gagal");
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Barang - Toko Laptop</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>🖥️ TOKO LAPTOP</h1>
            <p>Sistem Informasi Penjualan Laptop</p>
        </header>
        
        <nav>
            <ul>
                <li><a href="../../index.php">Dashboard</a></li>
                <li><a href="../barang/index.php" class="active">Data Barang</a></li>
                <li><a href="../pembeli/index.php">Data Pembeli</a></li>
                <li><a href="../transaksi/index.php">Data Transaksi</a></li>
                <li><a href="../laporan/index.php">Laporan Penjualan</a></li>
            </ul>
        </nav>
        
        <div class="content">
            <h2>Tambah Barang Baru</h2>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label>Nama Barang:</label>
                    <input type="text" name="nama_barang" required placeholder="Contoh: ASUS ROG STRIX">
                    <small style="color: #718096;">*Nama akan otomatis dikonversi ke huruf kapital</small>
                </div>
                
                <div class="form-group">
                    <label>Harga:</label>
                    <input type="number" name="harga" required placeholder="Contoh: 15000000" min="0">
                </div>
                
                <div class="form-group">
                    <label>Stok:</label>
                    <input type="number" name="stok" required placeholder="Contoh: 10" min="0" oninvalid="this.setCustomValidity('Stok tidak boleh negatif!')" oninput="this.setCustomValidity('')">
                </div>
                
                <button type="submit" class="btn btn-success">Simpan</button>
                <a href="index.php" class="btn btn-danger">Batal</a>
            </form>
        </div>
    </div>
</body>
</html>

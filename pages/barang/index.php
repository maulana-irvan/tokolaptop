<?php
require_once '../../config/koneksi.php';

// Ambil semua data barang
$query = "SELECT * FROM barang ORDER BY id_barang DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Barang - Toko Laptop</title>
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
            <h2>Data Barang</h2>
            
            <?php if(isset($_GET['pesan'])): ?>
                <?php if($_GET['pesan'] == 'sukses'): ?>
                    <div class="alert alert-success">Data berhasil disimpan!</div>
                <?php elseif($_GET['pesan'] == 'update'): ?>
                    <div class="alert alert-success">Data berhasil diupdate!</div>
                <?php elseif($_GET['pesan'] == 'hapus'): ?>
                    <div class="alert alert-success">Data berhasil dihapus!</div>
                <?php elseif($_GET['pesan'] == 'gagal'): ?>
                    <div class="alert alert-error">Operasi gagal!</div>
                <?php endif; ?>
            <?php endif; ?>
            
            <a href="tambah.php" class="btn btn-success">+ Tambah Barang Baru</a>
            
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID Barang</th>
                        <th>Nama Barang</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    while($row = mysqli_fetch_assoc($result)): 
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo $row['id_barang']; ?></td>
                        <td><?php echo $row['nama_barang']; ?></td>
                        <td>Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></td>
                        <td><?php echo $row['stok']; ?></td>
                        <td class="action-buttons">
                            <a href="edit.php?id=<?php echo $row['id_barang']; ?>" class="btn btn-warning">Edit</a>
                            <a href="hapus.php?id=<?php echo $row['id_barang']; ?>" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    <?php if(mysqli_num_rows($result) == 0): ?>
                    <tr>
                        <td colspan="6" class="text-center">Belum ada data barang</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>

<?php
require_once '../../config/koneksi.php';

// Ambil semua data transaksi dengan join
$query = "SELECT t.*, p.nama_pembeli, b.nama_barang, b.harga 
          FROM transaksi t 
          JOIN pembeli p ON t.id_pembeli = p.id_pembeli 
          JOIN barang b ON t.id_barang = b.id_barang 
          ORDER BY t.id_transaksi DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Transaksi - Toko Laptop</title>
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
                <li><a href="../barang/index.php">Data Barang</a></li>
                <li><a href="../pembeli/index.php">Data Pembeli</a></li>
                <li><a href="../transaksi/index.php" class="active">Data Transaksi</a></li>
                <li><a href="../laporan/index.php">Laporan Penjualan</a></li>
            </ul>
        </nav>
        
        <div class="content">
            <h2>Data Transaksi</h2>
            
            <?php if(isset($_GET['pesan'])): ?>
                <?php if($_GET['pesan'] == 'sukses'): ?>
                    <div class="alert alert-success">Data transaksi berhasil disimpan!</div>
                <?php elseif($_GET['pesan'] == 'update'): ?>
                    <div class="alert alert-success">Data transaksi berhasil diupdate!</div>
                <?php elseif($_GET['pesan'] == 'hapus'): ?>
                    <div class="alert alert-success">Data transaksi berhasil dihapus!</div>
                <?php elseif($_GET['pesan'] == 'gagal'): ?>
                    <div class="alert alert-error">Operasi gagal!</div>
                <?php elseif($_GET['pesan'] == 'stok'): ?>
                    <div class="alert alert-error">Stok barang tidak mencukupi!</div>
                <?php endif; ?>
            <?php endif; ?>
            
            <a href="tambah.php" class="btn btn-success">+ Tambah Transaksi Baru</a>
            
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID Transaksi</th>
                        <th>Tanggal</th>
                        <th>Pembeli</th>
                        <th>Barang</th>
                        <th>Harga Satuan</th>
                        <th>Jumlah</th>
                        <th>Total Harga</th>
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
                        <td><?php echo $row['id_transaksi']; ?></td>
                        <td><?php echo date('d/m/Y', strtotime($row['tanggal'])); ?></td>
                        <td><?php echo $row['nama_pembeli']; ?></td>
                        <td><?php echo $row['nama_barang']; ?></td>
                        <td>Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></td>
                        <td><?php echo $row['jumlah']; ?></td>
                        <td>Rp <?php echo number_format($row['total_harga'], 0, ',', '.'); ?></td>
                        <td class="action-buttons">
                            <a href="edit.php?id=<?php echo $row['id_transaksi']; ?>" class="btn btn-warning">Edit</a>
                            <a href="hapus.php?id=<?php echo $row['id_transaksi']; ?>" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    <?php if(mysqli_num_rows($result) == 0): ?>
                    <tr>
                        <td colspan="9" class="text-center">Belum ada data transaksi</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>

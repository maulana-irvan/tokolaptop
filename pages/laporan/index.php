<?php
require_once '../../config/koneksi.php';

// Filter
$where = "WHERE 1=1";
$tanggal_dari = isset($_GET['tanggal_dari']) ? $_GET['tanggal_dari'] : '';
$tanggal_sampai = isset($_GET['tanggal_sampai']) ? $_GET['tanggal_sampai'] : '';
$id_pembeli = isset($_GET['id_pembeli']) ? $_GET['id_pembeli'] : '';
$id_barang = isset($_GET['id_barang']) ? $_GET['id_barang'] : '';

if($tanggal_dari) {
    $where .= " AND t.tanggal >= '$tanggal_dari'";
}
if($tanggal_sampai) {
    $where .= " AND t.tanggal <= '$tanggal_sampai'";
}
if($id_pembeli) {
    $where .= " AND t.id_pembeli = '$id_pembeli'";
}
if($id_barang) {
    $where .= " AND t.id_barang = '$id_barang'";
}

// Query data transaksi dengan filter
$query = "SELECT t.*, p.nama_pembeli, b.nama_barang, b.harga 
          FROM transaksi t 
          JOIN pembeli p ON t.id_pembeli = p.id_pembeli 
          JOIN barang b ON t.id_barang = b.id_barang 
          $where
          ORDER BY t.tanggal DESC, t.id_transaksi DESC";
$result = mysqli_query($conn, $query);

// Hitung total pendapatan
$query_total = "SELECT SUM(total_harga) as total FROM transaksi t $where";
$result_total = mysqli_query($conn, $query_total);
$total_pendapatan = mysqli_fetch_assoc($result_total)['total'] ?? 0;

// Ambil data pembeli untuk filter
$query_pembeli = "SELECT * FROM pembeli ORDER BY nama_pembeli";
$result_pembeli = mysqli_query($conn, $query_pembeli);

// Ambil data barang untuk filter
$query_barang = "SELECT * FROM barang ORDER BY nama_barang";
$result_barang = mysqli_query($conn, $query_barang);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penjualan - Toko Laptop</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        @media print {
            nav, .filter-form, .btn {
                display: none;
            }
            .container {
                box-shadow: none;
            }
        }
    </style>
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
                <li><a href="../transaksi/index.php">Data Transaksi</a></li>
                <li><a href="../laporan/index.php" class="active">Laporan Penjualan</a></li>
            </ul>
        </nav>
        
        <div class="content">
            <h2>Laporan Penjualan</h2>
            
            <!-- Filter Form -->
            <div class="filter-form">
                <form method="GET" action="">
                    <div class="form-group">
                        <label>Dari Tanggal:</label>
                        <input type="date" name="tanggal_dari" value="<?php echo $tanggal_dari; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>Sampai Tanggal:</label>
                        <input type="date" name="tanggal_sampai" value="<?php echo $tanggal_sampai; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>Pembeli:</label>
                        <select name="id_pembeli">
                            <option value="">Semua Pembeli</option>
                            <?php while($row = mysqli_fetch_assoc($result_pembeli)): ?>
                            <option value="<?php echo $row['id_pembeli']; ?>" 
                                    <?php echo ($id_pembeli == $row['id_pembeli']) ? 'selected' : ''; ?>>
                                <?php echo $row['nama_pembeli']; ?>
                            </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Barang:</label>
                        <select name="id_barang">
                            <option value="">Semua Barang</option>
                            <?php while($row = mysqli_fetch_assoc($result_barang)): ?>
                            <option value="<?php echo $row['id_barang']; ?>" 
                                    <?php echo ($id_barang == $row['id_barang']) ? 'selected' : ''; ?>>
                                <?php echo $row['nama_barang']; ?>
                            </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-success">Filter</button>
                    <a href="index.php" class="btn">Reset</a>
                    <button type="button" class="btn" onclick="window.print()">🖨️ Cetak</button>
                </form>
            </div>
            
            <!-- Tabel Laporan -->
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>ID Transaksi</th>
                        <th>Pembeli</th>
                        <th>Barang</th>
                        <th>Harga Satuan</th>
                        <th>Jumlah</th>
                        <th>Total Harga</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    while($row = mysqli_fetch_assoc($result)): 
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo date('d/m/Y', strtotime($row['tanggal'])); ?></td>
                        <td><?php echo $row['id_transaksi']; ?></td>
                        <td><?php echo $row['nama_pembeli']; ?></td>
                        <td><?php echo $row['nama_barang']; ?></td>
                        <td>Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></td>
                        <td><?php echo $row['jumlah']; ?></td>
                        <td>Rp <?php echo number_format($row['total_harga'], 0, ',', '.'); ?></td>
                    </tr>
                    <?php endwhile; ?>
                    <?php if(mysqli_num_rows($result) == 0): ?>
                    <tr>
                        <td colspan="8" class="text-center">Tidak ada data transaksi</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
            
            <!-- Total Pendapatan -->
            <div class="total-box">
                <h3>Total Pendapatan</h3>
                <p>Rp <?php echo number_format($total_pendapatan, 0, ',', '.'); ?></p>
            </div>
        </div>
    </div>
</body>
</html>

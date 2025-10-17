<?php
require_once '../../config/koneksi.php';

// Pencarian pembeli
$keyword = isset($_GET['keyword']) ? $_GET['keyword'] : '';
$where = "";
if($keyword != '') {
    $where = "WHERE nama_pembeli LIKE '%$keyword%' OR alamat LIKE '%$keyword%'";
}

// Ambil semua data pembeli
$query = "SELECT * FROM pembeli $where ORDER BY id_pembeli DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pembeli - Toko Laptop</title>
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
                <li><a href="../pembeli/index.php" class="active">Data Pembeli</a></li>
                <li><a href="../transaksi/index.php">Data Transaksi</a></li>
                <li><a href="../laporan/index.php">Laporan Penjualan</a></li>
            </ul>
        </nav>
        
        <div class="content">
            <h2>Data Pembeli</h2>
            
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
            
            <!-- Form Pencarian -->
            <div class="filter-form">
                <form method="GET" action="">
                    <div class="form-group">
                        <input type="text" name="keyword" placeholder="Cari nama pembeli atau alamat..." value="<?php echo $keyword; ?>" style="min-width: 300px;">
                    </div>
                    <button type="submit" class="btn btn-success">🔍 Cari</button>
                    <?php if($keyword): ?>
                    <a href="index.php" class="btn">Reset</a>
                    <?php endif; ?>
                </form>
            </div>
            
            <a href="tambah.php" class="btn btn-success">+ Tambah Pembeli Baru</a>
            
            <?php if($keyword): ?>
            <div class="alert alert-info" style="margin-top: 10px;">
                Hasil pencarian untuk: <strong>"<?php echo $keyword; ?>"</strong> - Ditemukan <?php echo mysqli_num_rows($result); ?> data
            </div>
            <?php endif; ?>
            
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID Pembeli</th>
                        <th>Nama Pembeli</th>
                        <th>Alamat</th>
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
                        <td><?php echo $row['id_pembeli']; ?></td>
                        <td><?php echo $row['nama_pembeli']; ?></td>
                        <td><?php echo $row['alamat']; ?></td>
                        <td class="action-buttons">
                            <a href="edit.php?id=<?php echo $row['id_pembeli']; ?>" class="btn btn-warning">Edit</a>
                            <a href="hapus.php?id=<?php echo $row['id_pembeli']; ?>" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    <?php if(mysqli_num_rows($result) == 0): ?>
                    <tr>
                        <td colspan="5" class="text-center">Belum ada data pembeli</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>

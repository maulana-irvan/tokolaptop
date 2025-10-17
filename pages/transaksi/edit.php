<?php
require_once '../../config/koneksi.php';

// Ambil ID dari URL
$id = $_GET['id'];

// Ambil data transaksi berdasarkan ID
$query = "SELECT t.*, b.stok as stok_barang, b.harga 
          FROM transaksi t 
          JOIN barang b ON t.id_barang = b.id_barang 
          WHERE t.id_transaksi = '$id'";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

if(!$data) {
    header("Location: index.php?pesan=gagal");
    exit;
}

// Ambil data pembeli untuk dropdown
$query_pembeli = "SELECT * FROM pembeli ORDER BY nama_pembeli";
$result_pembeli = mysqli_query($conn, $query_pembeli);

// Ambil data barang untuk dropdown
$query_barang = "SELECT * FROM barang ORDER BY nama_barang";
$result_barang = mysqli_query($conn, $query_barang);

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_pembeli = $_POST['id_pembeli'];
    $id_barang = $_POST['id_barang'];
    $jumlah = $_POST['jumlah'];
    $tanggal = $_POST['tanggal'];
    
    // Cek stok barang
    $query_cek = "SELECT stok, harga FROM barang WHERE id_barang = '$id_barang'";
    $result_cek = mysqli_query($conn, $query_cek);
    $data_barang = mysqli_fetch_assoc($result_cek);
    
    // Kembalikan stok lama jika barang berbeda atau jumlah berubah
    if($id_barang == $data['id_barang']) {
        $stok_tersedia = $data_barang['stok'] + $data['jumlah'];
    } else {
        // Kembalikan stok barang lama
        $stok_lama_baru = $data['stok_barang'] + $data['jumlah'];
        $query_kembalikan = "UPDATE barang SET stok = '$stok_lama_baru' WHERE id_barang = '{$data['id_barang']}'";
        mysqli_query($conn, $query_kembalikan);
        $stok_tersedia = $data_barang['stok'];
    }
    
    if($stok_tersedia < $jumlah) {
        header("Location: index.php?pesan=stok");
        exit;
    }
    
    // Hitung total harga otomatis
    $total_harga = $data_barang['harga'] * $jumlah;
    
    // Update transaksi
    $query = "UPDATE transaksi SET id_pembeli='$id_pembeli', id_barang='$id_barang', 
              jumlah='$jumlah', total_harga='$total_harga', tanggal='$tanggal' 
              WHERE id_transaksi='$id'";
    
    if(mysqli_query($conn, $query)) {
        // Update stok barang
        $stok_baru = $stok_tersedia - $jumlah;
        $query_update = "UPDATE barang SET stok = '$stok_baru' WHERE id_barang = '$id_barang'";
        mysqli_query($conn, $query_update);
        
        header("Location: index.php?pesan=update");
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
    <title>Edit Transaksi - Toko Laptop</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <script>
        function hitungTotal() {
            var barangSelect = document.getElementById('id_barang');
            var jumlah = document.getElementById('jumlah').value;
            
            if(barangSelect.value && jumlah) {
                var harga = barangSelect.options[barangSelect.selectedIndex].getAttribute('data-harga');
                var stok = barangSelect.options[barangSelect.selectedIndex].getAttribute('data-stok');
                var total = harga * jumlah;
                
                document.getElementById('harga_satuan').innerHTML = 'Rp ' + formatRupiah(harga);
                document.getElementById('stok_tersedia').innerHTML = 'Stok tersedia: ' + stok + ' unit';
                document.getElementById('total_harga').innerHTML = 'Rp ' + formatRupiah(total);
            }
        }
        
        function formatRupiah(angka) {
            return angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }
        
        window.onload = function() {
            hitungTotal();
        }
    </script>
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
            <h2>Edit Transaksi</h2>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label>Pembeli:</label>
                    <select name="id_pembeli" required>
                        <option value="">-- Pilih Pembeli --</option>
                        <?php while($row = mysqli_fetch_assoc($result_pembeli)): ?>
                        <option value="<?php echo $row['id_pembeli']; ?>" 
                                <?php echo ($row['id_pembeli'] == $data['id_pembeli']) ? 'selected' : ''; ?>>
                            <?php echo $row['nama_pembeli']; ?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Barang:</label>
                    <select name="id_barang" id="id_barang" required onchange="hitungTotal()">
                        <option value="">-- Pilih Barang --</option>
                        <?php while($row = mysqli_fetch_assoc($result_barang)): ?>
                        <option value="<?php echo $row['id_barang']; ?>" 
                                data-harga="<?php echo $row['harga']; ?>" 
                                data-stok="<?php echo ($row['id_barang'] == $data['id_barang']) ? ($row['stok'] + $data['jumlah']) : $row['stok']; ?>"
                                <?php echo ($row['id_barang'] == $data['id_barang']) ? 'selected' : ''; ?>>
                            <?php echo $row['nama_barang']; ?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                    <small id="harga_satuan" style="color: #718096;"></small><br>
                    <small id="stok_tersedia" style="color: #718096;"></small>
                </div>
                
                <div class="form-group">
                    <label>Jumlah:</label>
                    <input type="number" name="jumlah" id="jumlah" value="<?php echo $data['jumlah']; ?>" required min="1" onkeyup="hitungTotal()" onchange="hitungTotal()">
                </div>
                
                <div class="form-group">
                    <label>Tanggal Transaksi:</label>
                    <input type="date" name="tanggal" value="<?php echo $data['tanggal']; ?>" required>
                </div>
                
                <div class="alert alert-info">
                    <strong>Total Harga: <span id="total_harga">Rp 0</span></strong>
                    <p style="margin-top: 5px; font-size: 0.9em;">*Total harga akan dihitung otomatis</p>
                </div>
                
                <button type="submit" class="btn btn-success">Update Transaksi</button>
                <a href="index.php" class="btn btn-danger">Batal</a>
            </form>
        </div>
    </div>
</body>
</html>

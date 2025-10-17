<?php
require_once '../../config/koneksi.php';

// Ambil ID dari URL
$id = $_GET['id'];

// Ambil data pembeli berdasarkan ID
$query = "SELECT * FROM pembeli WHERE id_pembeli = '$id'";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

if(!$data) {
    header("Location: index.php?pesan=gagal");
    exit;
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form
    $nama_pembeli = $_POST['nama_pembeli'];
    $alamat = $_POST['alamat'];
    
    // Update data
    $query = "UPDATE pembeli SET nama_pembeli='$nama_pembeli', alamat='$alamat' WHERE id_pembeli='$id'";
    
    if(mysqli_query($conn, $query)) {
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
    <title>Edit Pembeli - Toko Laptop</title>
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
            <h2>Edit Pembeli</h2>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label>Nama Pembeli:</label>
                    <input type="text" name="nama_pembeli" value="<?php echo $data['nama_pembeli']; ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Alamat:</label>
                    <textarea name="alamat" rows="4" required><?php echo $data['alamat']; ?></textarea>
                </div>
                
                <button type="submit" class="btn btn-success">Update</button>
                <a href="index.php" class="btn btn-danger">Batal</a>
            </form>
        </div>
    </div>
</body>
</html>

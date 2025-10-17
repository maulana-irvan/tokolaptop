<?php
require_once 'config/koneksi.php';

// Hitung statistik
$query_barang = "SELECT COUNT(*) as total FROM barang";
$result_barang = mysqli_query($conn, $query_barang);
$total_barang = mysqli_fetch_assoc($result_barang)['total'];

$query_pembeli = "SELECT COUNT(*) as total FROM pembeli";
$result_pembeli = mysqli_query($conn, $query_pembeli);
$total_pembeli = mysqli_fetch_assoc($result_pembeli)['total'];

$query_transaksi = "SELECT COUNT(*) as total FROM transaksi";
$result_transaksi = mysqli_query($conn, $query_transaksi);
$total_transaksi = mysqli_fetch_assoc($result_transaksi)['total'];

$query_pendapatan = "SELECT SUM(total_harga) as total FROM transaksi";
$result_pendapatan = mysqli_query($conn, $query_pendapatan);
$total_pendapatan = mysqli_fetch_assoc($result_pendapatan)['total'] ?? 0;

// Barang Terlaris
$query_terlaris = "SELECT b.nama_barang, b.id_barang, SUM(t.jumlah) as total_terjual, COUNT(t.id_transaksi) as jumlah_transaksi 
                   FROM transaksi t 
                   JOIN barang b ON t.id_barang = b.id_barang 
                   GROUP BY b.id_barang, b.nama_barang 
                   ORDER BY total_terjual DESC 
                   LIMIT 5";
$result_terlaris = mysqli_query($conn, $query_terlaris);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Laptop - Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        .floating {
            animation: float 3s ease-in-out infinite;
        }
        .stat-icon {
            font-size: 3em;
            margin-bottom: 10px;
            display: inline-block;
            animation: float 3s ease-in-out infinite;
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
                <li><a href="index.php" class="active">Dashboard</a></li>
                <li><a href="pages/barang/index.php">Data Barang</a></li>
                <li><a href="pages/pembeli/index.php">Data Pembeli</a></li>
                <li><a href="pages/transaksi/index.php">Data Transaksi</a></li>
                <li><a href="pages/laporan/index.php">Laporan Penjualan</a></li>
            </ul>
        </nav>
        
        <div class="content">
            <h2>Dashboard</h2>
            <p style="color: #718096; font-size: 1.1em; margin-bottom: 20px;">
                ✨ Selamat datang di Sistem Informasi Penjualan Laptop - 
                <span style="color: #667eea; font-weight: 600;">Kelola bisnis Anda dengan mudah</span>
            </p>
            
            <div class="dashboard-cards">
                <a href="pages/barang/index.php" class="card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <div class="stat-icon">📦</div>
                    <h3>Total Barang</h3>
                    <p><?php echo $total_barang; ?></p>
                    <small style="opacity: 0.8;">Produk tersedia</small>
                </a>
                
                <a href="pages/pembeli/index.php" class="card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                    <div class="stat-icon">👥</div>
                    <h3>Total Pembeli</h3>
                    <p><?php echo $total_pembeli; ?></p>
                    <small style="opacity: 0.8;">Pelanggan terdaftar</small>
                </a>
                
                <a href="pages/transaksi/index.php" class="card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                    <div class="stat-icon">🛒</div>
                    <h3>Total Transaksi</h3>
                    <p><?php echo $total_transaksi; ?></p>
                    <small style="opacity: 0.8;">Pesanan selesai</small>
                </a>
                
                <a href="pages/laporan/index.php" class="card" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
                    <div class="stat-icon">💰</div>
                    <h3>Total Pendapatan</h3>
                    <p>Rp <?php echo number_format($total_pendapatan, 0, ',', '.'); ?></p>
                    <small style="opacity: 0.8;">Revenue keseluruhan</small>
                </a>
            </div>
            
            <!-- Barang Terlaris -->
            <div style="margin-top: 40px;">
                <h2>🏆 Barang Terlaris</h2>
                <p style="color: #718096; margin-bottom: 20px;">Produk paling laris berdasarkan total penjualan</p>
                <table>
                    <thead>
                        <tr>
                            <th style="width: 80px;">Peringkat</th>
                            <th>Nama Barang</th>
                            <th style="text-align: center;">Total Terjual</th>
                            <th style="text-align: center;">Jumlah Transaksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        if(mysqli_num_rows($result_terlaris) > 0):
                            $peringkat = 1;
                            while($row = mysqli_fetch_assoc($result_terlaris)): 
                        ?>
                        <tr style="<?php echo $peringkat <= 3 ? 'background: linear-gradient(90deg, rgba(255,215,0,0.1) 0%, rgba(255,255,255,0) 100%);' : ''; ?>">
                            <td style="text-align: center; font-size: 1.5em;">
                                <?php 
                                if($peringkat == 1) echo '🥇';
                                elseif($peringkat == 2) echo '🥈';
                                elseif($peringkat == 3) echo '🥉';
                                else echo '<span style="font-size: 1.2em; font-weight: bold; color: #667eea;">' . $peringkat . '</span>';
                                ?>
                            </td>
                            <td><strong><?php echo $row['nama_barang']; ?></strong></td>
                            <td style="text-align: center;">
                                <span class="badge" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                                    <?php echo $row['total_terjual']; ?> unit
                                </span>
                            </td>
                            <td style="text-align: center;">
                                <span class="badge" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                                    <?php echo $row['jumlah_transaksi']; ?> transaksi
                                </span>
                            </td>
                        </tr>
                        <?php 
                            $peringkat++;
                            endwhile; 
                        else:
                        ?>
                        <tr>
                            <td colspan="4" class="text-center" style="padding: 40px;">
                                <div style="font-size: 3em; margin-bottom: 10px;">📊</div>
                                <p style="color: #718096;">Belum ada data transaksi</p>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <script>
        // Add smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });

        // Animate numbers on cards
        document.querySelectorAll('.card p').forEach(element => {
            const text = element.textContent;
            if(text.match(/^\d+$/)) {
                const target = parseInt(text);
                let current = 0;
                const increment = target / 50;
                const timer = setInterval(() => {
                    current += increment;
                    if(current >= target) {
                        element.textContent = target;
                        clearInterval(timer);
                    } else {
                        element.textContent = Math.floor(current);
                    }
                }, 20);
            }
        });

        // Add hover effect sound (optional)
        document.querySelectorAll('.card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-10px) scale(1.02)';
            });
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) scale(1)';
            });
        });
    </script>
</body>
</html>

-- Database: toko_laptop
-- Dibuat untuk UTS - Aplikasi Penjualan Laptop

-- Buat database jika belum ada
CREATE DATABASE IF NOT EXISTS toko_laptop;
USE toko_laptop;

-- Tabel barang
CREATE TABLE IF NOT EXISTS barang (
    id_barang INT AUTO_INCREMENT PRIMARY KEY,
    nama_barang VARCHAR(100) NOT NULL,
    harga DECIMAL(12, 2) NOT NULL,
    stok INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel pembeli
CREATE TABLE IF NOT EXISTS pembeli (
    id_pembeli INT AUTO_INCREMENT PRIMARY KEY,
    nama_pembeli VARCHAR(100) NOT NULL,
    alamat TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel transaksi
CREATE TABLE IF NOT EXISTS transaksi (
    id_transaksi INT AUTO_INCREMENT PRIMARY KEY,
    id_pembeli INT NOT NULL,
    id_barang INT NOT NULL,
    jumlah INT NOT NULL,
    total_harga DECIMAL(12, 2) NOT NULL,
    tanggal DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_pembeli) REFERENCES pembeli(id_pembeli) ON DELETE CASCADE,
    FOREIGN KEY (id_barang) REFERENCES barang(id_barang) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert data sample untuk barang
INSERT INTO barang (nama_barang, harga, stok) VALUES
('ASUS ROG STRIX G15', 15000000, 10),
('LENOVO THINKPAD X1 CARBON', 18000000, 8),
('HP PAVILION GAMING', 12000000, 15),
('DELL XPS 13', 20000000, 5),
('ACER PREDATOR HELIOS 300', 16000000, 12);

-- Insert data sample untuk pembeli
INSERT INTO pembeli (nama_pembeli, alamat) VALUES
('Budi Santoso', 'Jl. Merdeka No. 10, Jakarta'),
('Siti Aminah', 'Jl. Sudirman No. 25, Bandung'),
('Ahmad Rizki', 'Jl. Gatot Subroto No. 5, Surabaya');

-- Insert data sample untuk transaksi
INSERT INTO transaksi (id_pembeli, id_barang, jumlah, total_harga, tanggal) VALUES
(1, 1, 2, 30000000, '2025-10-10'),
(2, 3, 1, 12000000, '2025-10-12'),
(3, 2, 1, 18000000, '2025-10-15');

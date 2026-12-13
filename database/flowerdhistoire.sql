CREATE DATABASE IF NOT EXISTS flowerdhistoire_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE flowerdhistoire_db;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'staf') NOT NULL DEFAULT 'staf',
    failed_attempts INT NOT NULL DEFAULT 0,
    locked_until DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sku VARCHAR(30) NOT NULL UNIQUE,
    name VARCHAR(150) NOT NULL,
    category VARCHAR(60) NOT NULL,
    price DECIMAL(12, 2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    image VARCHAR(255) NULL,
    description TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_code VARCHAR(30) NOT NULL UNIQUE,
    customer_name VARCHAR(120) NOT NULL,
    customer_phone VARCHAR(25) NOT NULL,
    notes TEXT NULL,
    status ENUM('Menunggu', 'Diproses', 'Selesai', 'Dibatalkan') NOT NULL DEFAULT 'Menunggu',
    total_price DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
    created_by INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_orders_user FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NULL,
    product_name VARCHAR(150) NOT NULL,
    unit_price DECIMAL(12, 2) NOT NULL,
    quantity INT NOT NULL,
    subtotal DECIMAL(12, 2) NOT NULL,
    CONSTRAINT fk_items_order FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    CONSTRAINT fk_items_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS chat_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    session_key VARCHAR(100) NOT NULL,
    user_message TEXT NOT NULL,
    bot_reply TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_chat_rate (session_key, created_at),
    CONSTRAINT fk_chat_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

INSERT INTO products (sku, name, category, price, stock, description) VALUES
('FLW-001', 'Buket Mawar Merah Classic (12 Tangkai)', 'Hand Bouquet', 185000.00, 15, 'Buket 12 tangkai mawar merah segar dengan wrapping kertas Korea matte dan pita satin.'),
('FLW-002', 'Buket Tulip Pastel Bloom', 'Hand Bouquet', 240000.00, 8, 'Rangkaian tulip impor warna pastel cocok untuk ulang tahun dan wisuda.'),
('FLW-003', 'Bloom Box Lily & Baby Breath', 'Bloom Box', 310000.00, 10, 'Bunga lily putih harum dan baby breath dalam kotak beludru elegan.'),
('FLW-004', 'Buket Bunga Matahari Ceria', 'Hand Bouquet', 150000.00, 20, '5 tangkai bunga matahari segar untuk ucapan semangat atau kelulusan.'),
('FLW-005', 'Standing Flower Grand Opening', 'Standing Flower', 650000.00, 5, 'Papan rangkaian bunga segar berdiri ukuran standar untuk peresmian toko.'),
('FLW-006', 'Mini Dried Flower Rustic', 'Dried Flower', 95000.00, 25, 'Buket bunga kering estetik tahan lama, cocok untuk kado meja kerja.');

INSERT INTO orders (order_code, customer_name, customer_phone, notes, status, total_price, created_at) VALUES
('FDH-20261210-001', 'Nadia Putri', '6281234567890', 'Kartu ucapan: Happy Graduation Kak!', 'Selesai', 335000.00, '2026-12-10 09:30:00'),
('FDH-20261211-002', 'Raka Pratama', '6285711223344', 'Kirim sebelum jam 4 sore', 'Diproses', 310000.00, '2026-12-11 13:15:00'),
('FDH-20261212-003', 'Sinta Maharani', '6289655443322', 'Wrapping warna krem', 'Menunggu', 480000.00, '2026-12-12 16:40:00'),
('FDH-20261213-004', 'Dimas Aditya', '6281377889900', 'Untuk peresmian kafe teman', 'Menunggu', 650000.00, '2026-12-13 08:20:00');

INSERT INTO order_items (order_id, product_id, product_name, unit_price, quantity, subtotal) VALUES
(1, 1, 'Buket Mawar Merah Classic (12 Tangkai)', 185000.00, 1, 185000.00),
(1, 4, 'Buket Bunga Matahari Ceria', 150000.00, 1, 150000.00),
(2, 3, 'Bloom Box Lily & Baby Breath', 310000.00, 1, 310000.00),
(3, 2, 'Buket Tulip Pastel Bloom', 240000.00, 2, 480000.00),
(4, 5, 'Standing Flower Grand Opening', 650000.00, 1, 650000.00);
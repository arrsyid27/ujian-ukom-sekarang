-- Database schema untuk Not4Posers (N4P) POS
CREATE DATABASE IF NOT EXISTS n4p_pos CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE n4p_pos;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  full_name VARCHAR(150) NOT NULL,
  email VARCHAR(150) NOT NULL,
  created_at DATETIME NOT NULL,
  INDEX (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(191) NOT NULL,
  sku VARCHAR(100) NOT NULL,
  price DECIMAL(12,2) NOT NULL DEFAULT 0,
  stock INT NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL,
  INDEX (sku)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS sales (
  id INT AUTO_INCREMENT PRIMARY KEY,
  invoice VARCHAR(120) NOT NULL,
  product_id INT NOT NULL,
  quantity INT NOT NULL,
  total_price DECIMAL(14,2) NOT NULL,
  customer_name VARCHAR(150) DEFAULT NULL,
  sold_at DATETIME NOT NULL,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS stock_adjustments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  product_id INT NOT NULL,
  change_qty INT NOT NULL,
  reason TEXT NOT NULL,
  adjusted_at DATETIME NOT NULL,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert contoh pengguna
INSERT INTO users (username, password_hash, full_name, email, created_at)
VALUES ('admin', '$2y$10$uHiY2bAcjP5vE0VVyZBf5.7kyixsWd0wxqsXx2yc3Bn7mdFSHWiTe', 'Admin N4P', 'admin@n4p.local', NOW());

INSERT INTO products (name, sku, price, stock, created_at)
VALUES ('Kopi Hitam', 'N4P-001', 25000, 50, NOW());

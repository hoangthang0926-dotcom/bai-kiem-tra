CREATE DATABASE IF NOT EXISTS shop_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE shop_db;

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    price DECIMAL(12, 2) NOT NULL,
    quantity INT NOT NULL DEFAULT 0,
    image VARCHAR(255) NOT NULL DEFAULT 'default.jpg'
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(150) NOT NULL,
    total_amount DECIMAL(12, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO products (name, price, quantity, image) VALUES
('Bàn phím cơ Keychron K2', 1850000.00, 15, 'keyboard.jpg'),
('Chuột không dây Logitech M331', 420000.00, 30, 'mouse.jpg'),
('Tai nghe Sony WH-CH520', 1190000.00, 20, 'headphone.jpg'),
('Lót chuột chống trượt cỡ lớn', 150000.00, 50, 'mousepad.jpg');

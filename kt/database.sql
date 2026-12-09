CREATE DATABASE IF NOT EXISTS shop_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE shop_db;

-- Bảng danh mục
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

-- Bảng sản phẩm
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    price DECIMAL(12, 2) NOT NULL,
    quantity INT NOT NULL DEFAULT 0,
    category_id INT NOT NULL,
    CONSTRAINT fk_product_category FOREIGN KEY (category_id) 
        REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Dữ liệu mẫu: 3 danh mục
INSERT INTO categories (name) VALUES 
('Điện thoại'),
('Laptop'),
('Phụ kiện');

-- Dữ liệu mẫu: 5 sản phẩm
INSERT INTO products (name, price, quantity, category_id) VALUES 
('iPhone 15 Pro Max', 29500000, 10, 1),
('Samsung Galaxy S24 Ultra', 26900000, 8, 1),
('MacBook Air M3', 27800000, 5, 2),
('Dell XPS 13', 31000000, 4, 2),
('Tai nghe AirPods Pro 2', 5400000, 20, 3);

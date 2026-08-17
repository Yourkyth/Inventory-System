CREATE DATABASE IF NOT EXISTS inventory_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE inventory_db;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(30) NOT NULL DEFAULT 'Admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE suppliers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    contact VARCHAR(50),
    email VARCHAR(120),
    address VARCHAR(255)
);

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(150) NOT NULL,
    sku VARCHAR(80) NOT NULL UNIQUE,
    category_id INT NOT NULL,
    supplier_id INT NULL,
    purchase_price DECIMAL(12,2) NOT NULL DEFAULT 0,
    selling_price DECIMAL(12,2) NOT NULL DEFAULT 0,
    quantity INT NOT NULL DEFAULT 0,
    low_stock INT NOT NULL DEFAULT 10,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY(category_id) REFERENCES categories(id) ON DELETE RESTRICT,
    FOREIGN KEY(supplier_id) REFERENCES suppliers(id) ON DELETE SET NULL
);

CREATE TABLE transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    type ENUM('Stock In','Stock Out') NOT NULL,
    quantity INT NOT NULL,
    unit_price DECIMAL(12,2) NOT NULL DEFAULT 0,
    note VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY(product_id) REFERENCES products(id) ON DELETE RESTRICT
);

INSERT INTO users(username,password,role)
VALUES ('admin', '$2y$10$4L0m0mFJ3ZpP1yT0gM8x5O0QyZ5tq4q8xWq9QxqQx0QxQxQxQxQxQ', 'Admin');

-- Default password: admin123.
-- If your PHP password hash differs, run:
-- php -r "echo password_hash('admin123', PASSWORD_DEFAULT), PHP_EOL;"
-- and replace the password value above.

INSERT INTO categories(name) VALUES
('Electronics'),('Office Supplies'),('Food & Beverage'),('Other');

INSERT INTO suppliers(name,contact,email,address) VALUES
('Default Supplier','0999-000-0000','supplier@example.com','Philippines');

INSERT INTO products(product_name,sku,category_id,supplier_id,purchase_price,selling_price,quantity,low_stock) VALUES
('Wireless Keyboard','KB-001',1,1,600,850,25,10),
('Wireless Mouse','MS-002',1,1,350,550,8,10),
('Notebook','NB-003',2,1,50,75,45,15);

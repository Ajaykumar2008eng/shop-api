-- Task 4: shop_db  (import in phpMyAdmin > shop_db > Import)
CREATE DATABASE IF NOT EXISTS shop_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE shop_db;

DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('user','admin') NOT NULL DEFAULT 'user',
  token VARCHAR(64) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX (token)
);

CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL
);

CREATE TABLE products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category_id INT NOT NULL,
  name VARCHAR(150) NOT NULL,
  description TEXT,
  price DECIMAL(10,2) NOT NULL,
  stock INT NOT NULL DEFAULT 0,
  image VARCHAR(255) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES categories(id)
);

CREATE TABLE orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  total DECIMAL(10,2) NOT NULL,
  status ENUM('Pending','Shipped','Delivered','Cancelled') NOT NULL DEFAULT 'Pending',
  name VARCHAR(100) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  address TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT NULL,
  qty INT NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
);

-- Admin login: admin@shop.com / admin123
INSERT INTO users (name, email, password, role) VALUES
('Shop Admin', 'admin@shop.com', '$2y$10$abcdefghijklmnopqrstuuEZ4tpXm4W5SeJkDbuNdfJ.CF0.Wc2V2', 'admin');

INSERT INTO categories (name) VALUES ('Electronics'), ('Fashion'), ('Home'), ('Beauty');

-- Demo images use picsum.photos links. Upload real images from the admin panel any time.
INSERT INTO products (category_id, name, description, price, stock, image) VALUES
(1, 'Wireless Headphones', 'Over-ear Bluetooth headphones with deep bass, 30-hour battery and a comfortable foldable design.', 89.00, 25, 'https://picsum.photos/seed/headphones/600/600'),
(1, 'Smart Watch Series 5', 'Track steps, heart rate and sleep. Water resistant with a bright AMOLED display.', 129.00, 18, 'https://picsum.photos/seed/smartwatch/600/600'),
(1, 'Portable Speaker', 'Pocket-sized speaker with punchy sound and 12 hours of playtime.', 49.50, 40, 'https://picsum.photos/seed/speaker/600/600'),
(2, 'Classic Denim Jacket', 'Mid-weight denim jacket with a relaxed fit. Goes with everything.', 64.00, 30, 'https://picsum.photos/seed/jacket/600/600'),
(2, 'Everyday Sneakers', 'Lightweight sneakers with cushioned soles for all-day comfort.', 72.00, 22, 'https://picsum.photos/seed/sneakers/600/600'),
(2, 'Canvas Backpack', 'Roomy 20L backpack with a padded laptop sleeve and two side pockets.', 39.99, 35, 'https://picsum.photos/seed/backpack/600/600'),
(3, 'Ceramic Table Lamp', 'Soft warm light for your desk or bedside. Handmade ceramic base.', 34.00, 15, 'https://picsum.photos/seed/lamp/600/600'),
(3, 'Cotton Throw Blanket', 'Soft woven blanket that is easy to wash. Perfect for the sofa.', 27.50, 50, 'https://picsum.photos/seed/blanket/600/600'),
(4, 'Hydrating Face Serum', 'Lightweight serum with hyaluronic acid for fresh, plump skin.', 21.00, 60, 'https://picsum.photos/seed/serum/600/600'),
(4, 'Matte Lipstick Set', 'Set of 4 long-lasting matte shades in a travel case.', 18.75, 45, 'https://picsum.photos/seed/lipstick/600/600');

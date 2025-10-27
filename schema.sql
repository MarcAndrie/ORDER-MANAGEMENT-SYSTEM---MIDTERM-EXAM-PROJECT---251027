CREATE DATABASE IF NOT EXISTS pos_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE pos_db;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) UNIQUE NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  full_name VARCHAR(255) NOT NULL,
  role ENUM('root','admin','superadmin') NOT NULL DEFAULT 'root',
  status ENUM('active','suspended') NOT NULL DEFAULT 'active',
  date_added DATETIME NOT NULL
);

CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  image VARCHAR(255),
  added_by VARCHAR(100),
  date_added DATETIME NOT NULL
);

CREATE TABLE IF NOT EXISTS orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_number VARCHAR(100) NOT NULL,
  product_id INT NOT NULL,
  product_name VARCHAR(255) NOT NULL,
  quantity INT NOT NULL,
  total_price DECIMAL(10,2) NOT NULL,
  ordered_by VARCHAR(100) NOT NULL,
  date_added DATETIME NOT NULL
);

-- Create an initial superadmin account (username: super, password: admin1234)
INSERT INTO users (username, password_hash, full_name, role, status, date_added)
VALUES ('super', '$2y$10$n0ll7h8cRIJWwvwznSLO5Of.1jnTTEHfKNXRlo8SBSl5bdHgYlrfO', 'Super Admin', 'superadmin', 'active', NOW());

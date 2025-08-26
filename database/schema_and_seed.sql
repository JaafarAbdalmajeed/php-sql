-- Database Schema for PHP SQL Task
-- Customer Orders Reporting System

-- Create database
CREATE DATABASE IF NOT EXISTS php_sql_task CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE php_sql_task;

-- Drop tables if they exist
DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS customers;

-- Create customers table
CREATE TABLE customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create orders table
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    order_date DATE NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE
);

-- Create order_items table
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_name VARCHAR(100) NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);

-- Insert sample customers
-- Insert sample customers
INSERT INTO customers (name, email) VALUES
('Yousef Nasser', 'yousef@gmail.com'),
('Aisha Karim', 'aisha.karim@gmail.com'),
('Hassan Adel', 'hassan.adel@gmail.com'),
('Rania Tamer', 'rania.tamer@gmail.com'),
('Tariq Saleh', 'tariq.saleh@gmail.com'),
('Mona Sami', 'mona.sami@gmail.com'),
('Ibrahim Zaid', 'ibrahim.zaid@gmail.com'),
('Samira Lutfi', 'samira.lutfi@gmail.com'),
('Fadi Mansour', 'fadi.mansour@gmail.com'),
('Salma Jaber', 'salma.jaber@gmail.com'),
('Kamal Farid', 'kamal.farid@gmail.com'),
('Lina Nabil', 'lina.nabil@gmail.com'),
('محمد أحمد', 'mohammed.arabic@gmail.com'),
('سارة خالد', 'sara.arabic@gmail.com'),
('أحمد علي', 'ahmed.arabic@gmail.com'),
('ليلى عمر', 'layla.arabic@gmail.com'),
('خالد يوسف', 'khaled.arabic@gmail.com'),
('نور حسن', 'nour.arabic@gmail.com'),
('محمود إبراهيم', 'mahmoud.arabic@gmail.com'),
('هدى عبد الله', 'huda.arabic@gmail.com'),
('عمر سمير', 'omar.arabic@gmail.com'),
('مريم فؤاد', 'maryam.arabic@gmail.com'),
('علي حسن', 'ali.arabic@gmail.com'),
('فاطمة محمد', 'fatima.arabic@gmail.com');

-- Insert sample orders (last 12 months)
INSERT INTO orders (customer_id, order_date, total_amount) VALUES
(1, '2024-08-15', 150.00),
(1, '2024-07-20', 75.50),
(1, '2024-06-10', 200.00),
(2, '2024-08-10', 300.00),
(2, '2024-07-05', 125.00),
(3, '2024-08-01', 450.00),
(3, '2024-07-15', 180.00),
(4, '2024-08-12', 90.00),
(5, '2024-07-25', 275.00),
(6, '2024-08-05', 160.00),
(7, '2024-07-30', 320.00),
(8, '2024-08-08', 195.00),
(9, '2024-07-12', 140.00),
(10, '2024-08-03', 85.00),
(11, '2024-07-18', 220.00),
(12, '2024-08-20', 175.00),
(13, '2024-08-11', 310.00),
(13, '2024-07-22', 145.00),
(14, '2024-08-18', 260.00),
(15, '2024-07-09', 120.00),
(15, '2024-06-19', 180.00),
(16, '2024-08-14', 400.00),
(17, '2024-07-27', 210.00),
(18, '2024-08-06', 95.00),
(19, '2024-07-31', 350.00),
(20, '2024-08-09', 185.00),
(21, '2024-07-13', 270.00),
(22, '2024-08-17', 150.00),
(23, '2024-07-29', 420.00),
(24, '2024-08-21', 135.00);


-- Insert sample order items
INSERT INTO order_items (order_id, product_name, quantity, price) VALUES
(1, 'HP Laptop', 1, 150.00),
(2, 'Wireless Mouse', 2, 25.00),
(2, 'Keyboard', 1, 25.50),
(3, 'HP Printer', 1, 200.00),
(4, 'iPhone 15', 1, 300.00),
(5, 'Bluetooth Headphones', 1, 125.00),
(6, 'Samsung Galaxy', 1, 450.00),
(7, 'iPad Tablet', 1, 180.00),
(8, 'AirPods', 1, 90.00),
(9, 'MacBook Pro', 1, 275.00),
(10, 'Smart Watch', 1, 160.00),
(11, 'Canon Camera', 1, 320.00),
(12, 'Sony Headphones', 1, 195.00),
(13, 'Samsung Tablet', 1, 140.00),
(14, 'Gaming Mouse', 1, 85.00),
(15, 'Mechanical Keyboard', 1, 220.00),
(16, 'LG Monitor', 1, 175.00),
(17, 'Dell Laptop', 1, 310.00),
(18, 'Wireless Keyboard', 1, 45.00),
(18, 'USB-C Cable', 2, 25.00),
(19, 'Google Pixel Phone', 1, 260.00),
(20, 'Power Bank', 2, 60.00),
(21, 'Tablet Stylus Pen', 1, 120.00),
(22, 'HP All-in-One PC', 1, 400.00),
(23, 'JBL Speaker', 1, 210.00),
(24, 'Fitness Tracker', 1, 95.00),
(25, 'Drone Camera', 1, 350.00),
(26, 'Kindle E-Reader', 1, 185.00),
(27, 'External Hard Drive', 1, 270.00),
(28, 'Office Chair', 1, 150.00),
(29, 'Gaming Laptop', 1, 420.00),
(30, 'Wireless Earbuds', 1, 135.00);


-- Create indexes for better performance
CREATE INDEX idx_customer_name ON customers(name);
CREATE INDEX idx_customer_email ON customers(email);
CREATE INDEX idx_order_customer ON orders(customer_id);
CREATE INDEX idx_order_date ON orders(order_date);
CREATE INDEX idx_order_item_order ON order_items(order_id);

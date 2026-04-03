CREATE DATABASE IF NOT EXISTS campus_marketplace;
USE campus_marketplace;

-- Drop tables if already exist (for fresh setup)
DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS cart;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS users;

-- USERS TABLE
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- PRODUCTS TABLE
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150),
    description TEXT,
    price DECIMAL(10,2),
    image VARCHAR(255),
    stock INT DEFAULT 0,
    category VARCHAR(100) NOT NULL DEFAULT 'Electronics'
);

-- CART TABLE
CREATE TABLE cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    product_id INT,
    quantity INT DEFAULT 1,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- ORDERS TABLE
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    total_amount DECIMAL(10,2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- ORDER ITEMS TABLE
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT,
    product_id INT,
    quantity INT,
    price DECIMAL(10,2),
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- =========================
-- SAMPLE PRODUCTS DATA
-- =========================

INSERT INTO products (name, description, price, image, stock, category) VALUES

-- Electronics (10)
('Laptop', 'Powerful laptop for students', 899.00, 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853', 10, 'Electronics'),
('Smartphone', 'Modern smartphone', 699.00, 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9', 15, 'Electronics'),
('Headphones', 'Noise cancelling headphones', 199.00, 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e', 12, 'Electronics'),
('Bluetooth Speaker', 'Portable speaker', 129.00, 'https://images.unsplash.com/photo-1589003077984-894e133dabab', 18, 'Electronics'),
('Smart Watch', 'Fitness tracking watch', 249.00, 'https://images.unsplash.com/photo-1523275335684-37898b6baf30', 8, 'Electronics'),
('Gaming Mouse', 'RGB gaming mouse', 59.00, 'https://images.unsplash.com/photo-1527814050087-3793815479db', 20, 'Electronics'),
('Keyboard', 'Mechanical keyboard', 89.00, 'https://images.unsplash.com/photo-1511467687858-23d96c32e4ae', 11, 'Electronics'),
('Tablet', 'Portable tablet', 399.00, 'https://images.unsplash.com/photo-1544244015-0df4b3ffc6b0', 7, 'Electronics'),
('Camera', 'Digital camera', 549.00, 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32', 5, 'Electronics'),
('Power Bank', 'Fast charging power bank', 49.00, 'https://images.unsplash.com/photo-1583863788434-e58a36330cf0', 25, 'Electronics'),

-- Fashion (10)
('Men T-Shirt', 'Cotton t-shirt', 25.00, 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab', 20, 'Fashion'),
('Women Dress', 'Stylish dress', 45.00, 'https://images.unsplash.com/photo-1496747611176-843222e1e57c', 15, 'Fashion'),
('Jeans', 'Slim fit jeans', 50.00, 'https://images.unsplash.com/photo-1542272604-787c3835535d', 10, 'Fashion'),
('Jacket', 'Winter jacket', 80.00, 'https://images.unsplash.com/photo-1520975922203-bb9c9a0fdf8f', 8, 'Fashion'),
('Hoodie', 'Warm hoodie', 40.00, 'https://images.unsplash.com/photo-1516826957135-700dedea698c', 12, 'Fashion'),
('Shoes', 'Running shoes', 70.00, 'https://images.unsplash.com/photo-1528701800489-20be3c0d2e83', 18, 'Fashion'),
('Cap', 'Casual cap', 15.00, 'https://images.unsplash.com/photo-1519741497674-611481863552', 25, 'Fashion'),
('Sweater', 'Wool sweater', 35.00, 'https://images.unsplash.com/photo-1503341504253-dff4815485f1', 10, 'Fashion'),
('Shorts', 'Comfortable shorts', 20.00, 'https://images.unsplash.com/photo-1593030761757-71fae45fa0e7', 15, 'Fashion'),
('Formal Shirt', 'Office shirt', 30.00, 'https://images.unsplash.com/photo-1521334884684-d80222895322', 14, 'Fashion'),

-- Home (10)
('Table Lamp', 'Modern lamp', 35.00, 'https://images.unsplash.com/photo-1505691938895-1758d7feb511', 10, 'Home'),
('Sofa Cushion', 'Soft cushion', 20.00, 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7', 15, 'Home'),
('Wall Art', 'Decor painting', 50.00, 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee', 8, 'Home'),
('Clock', 'Wall clock', 25.00, 'https://images.unsplash.com/photo-1501139083538-0139583c060f', 12, 'Home'),
('Chair', 'Wooden chair', 60.00, 'https://images.unsplash.com/photo-1582582621959-48d27397dc69', 7, 'Home'),
('Table', 'Dining table', 120.00, 'https://images.unsplash.com/photo-1615874959474-d609969a20ed', 5, 'Home'),
('Curtains', 'Window curtains', 30.00, 'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85', 10, 'Home'),
('Carpet', 'Soft carpet', 70.00, 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7', 6, 'Home'),
('Bed Sheet', 'Cotton bed sheet', 40.00, 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b', 9, 'Home'),
('Shelf', 'Storage shelf', 55.00, 'https://images.unsplash.com/photo-1582582494700-0b9a0f08e6b6', 4, 'Home'),

-- Books (10)
('Rich Dad Poor Dad', 'Finance book', 15.00, 'https://images.unsplash.com/photo-1512820790803-83ca734da794', 10, 'Books'),
('Atomic Habits', 'Self improvement', 18.00, 'https://images.unsplash.com/photo-1519681393784-d120267933ba', 12, 'Books'),
('Think and Grow Rich', 'Success mindset', 14.00, 'https://images.unsplash.com/photo-1524995997946-a1c2e315a42f', 8, 'Books'),
('The Alchemist', 'Fiction novel', 16.00, 'https://images.unsplash.com/photo-1495446815901-a7297e633e8d', 9, 'Books'),
('Deep Work', 'Productivity book', 20.00, 'https://images.unsplash.com/photo-1516979187457-637abb4f9353', 7, 'Books'),
('Harry Potter', 'Fantasy novel', 25.00, 'https://images.unsplash.com/photo-1507842217343-583bb7270b66', 6, 'Books'),
('Psychology of Money', 'Finance', 17.00, 'https://images.unsplash.com/photo-1532012197267-da84d127e765', 11, 'Books'),
('Ikigai', 'Japanese philosophy', 13.00, 'https://images.unsplash.com/photo-1512820790803-83ca734da794', 10, 'Books'),
('Start With Why', 'Leadership', 19.00, 'https://images.unsplash.com/photo-1519681393784-d120267933ba', 5, 'Books'),
('The Power of Now', 'Spiritual book', 18.00, 'https://images.unsplash.com/photo-1495446815901-a7297e633e8d', 8, 'Books');

-- =============================================
-- DATABASE DONAT NS BAKERY
-- =============================================

-- Buat Database
CREATE DATABASE IF NOT EXISTS donat_ns_bakery;
USE donat_ns_bakery;

-- =============================================
-- TABEL USERS (Customer)
-- =============================================
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- =============================================
-- TABEL ADMIN
-- =============================================
CREATE TABLE admin (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- =============================================
-- TABEL CATEGORIES (Kategori Produk)
-- =============================================
CREATE TABLE categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- =============================================
-- TABEL PRODUCTS (Produk)
-- =============================================
CREATE TABLE products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    category_id INT,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    image VARCHAR(255),
    stock INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

-- =============================================
-- TABEL CART (Keranjang)
-- =============================================
CREATE TABLE cart (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- =============================================
-- TABEL ORDERS (Pesanan)
-- =============================================
CREATE TABLE orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_code VARCHAR(50) UNIQUE NOT NULL,
    user_id INT NOT NULL,
    total_price DECIMAL(10, 2) NOT NULL,
    payment_method VARCHAR(50),
    status VARCHAR(50) DEFAULT 'pending',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- =============================================
-- TABEL ORDER ITEMS (Item Pesanan)
-- =============================================
CREATE TABLE order_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    price DECIMAL(10, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- =============================================
-- TABEL REVIEWS (Ulasan/Testimoni)
-- =============================================
CREATE TABLE reviews (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    rating INT CHECK (rating >= 1 AND rating <= 5),
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- =============================================
-- DATA DUMMY - ADMIN
-- =============================================
INSERT INTO admin (name, email, password) VALUES
('Admin Utama', 'admin@donatnsbakery.com', '$2y$10$YIjlrPNo8iLca4F0eC1H.OmRy2p3Z5X9K8L4M2N1P0Q9R8S7T6U5');
-- Password: admin123

-- =============================================
-- DATA DUMMY - CATEGORIES
-- =============================================
INSERT INTO categories (name, description) VALUES
('Original', 'Donat original dengan topping gula halus'),
('Coklat', 'Donat dengan lapisan coklat lezat'),
('Filling', 'Donat dengan isian berbagai rasa'),
('Premium', 'Donat premium dengan bahan pilihan');

-- =============================================
-- DATA DUMMY - PRODUCTS
-- =============================================
INSERT INTO products (category_id, name, description, price, image, stock) VALUES
(1, 'Donat Original Gula', 'Donat klasik dengan topping gula halus yang gurih', 15000, 'donat-original.jpg', 50),
(1, 'Donat Original Coklat Putih', 'Donat original dengan kombinasi coklat dan gula putih', 15000, 'donat-coklat-putih.jpg', 45),
(2, 'Donat Coklat Premium', 'Donat lembut dengan lapisan coklat premium', 18000, 'donat-coklat-premium.jpg', 40),
(2, 'Donat Coklat Sprinkle', 'Donat coklat dengan topping sprinkle warna-warni', 16000, 'donat-coklat-sprinkle.jpg', 35),
(3, 'Donat Filling Coklat', 'Donat dengan isian coklat lelehan yang nikmat', 20000, 'donat-filling-coklat.jpg', 30),
(3, 'Donat Filling Kacang', 'Donat dengan isian kacang halus yang gurih', 20000, 'donat-filling-kacang.jpg', 28),
(4, 'Donat Premium Strawberry', 'Donat premium dengan filling strawberry segar', 25000, 'donat-strawberry.jpg', 20),
(4, 'Donat Premium Matcha', 'Donat premium dengan cita rasa matcha istimewa', 25000, 'donat-matcha.jpg', 18);

-- =============================================
-- INDEXES (Optimasi Query)
-- =============================================
CREATE INDEX idx_user_email ON users(email);
CREATE INDEX idx_admin_email ON admin(email);
CREATE INDEX idx_product_category ON products(category_id);
CREATE INDEX idx_cart_user ON cart(user_id);
CREATE INDEX idx_order_user ON orders(user_id);
CREATE INDEX idx_order_status ON orders(status);
CREATE INDEX idx_review_user ON reviews(user_id);
CREATE INDEX idx_review_product ON reviews(product_id);

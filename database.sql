DROP DATABASE IF EXISTS maroon_parfume;
CREATE DATABASE maroon_parfume;
USE maroon_parfume;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL,
    fullname VARCHAR(100),
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

    CREATE TABLE products (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(200) NOT NULL,
        description TEXT,
        price DECIMAL(10,2) NOT NULL,
        stock INT DEFAULT 0,
        image VARCHAR(255),
        category VARCHAR(100),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    );

CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    user_id INT NOT NULL,
    rating INT DEFAULT 5,
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    total_amount DECIMAL(10,2) NOT NULL,
    status VARCHAR(50) DEFAULT 'pending',
    address TEXT,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    product_name VARCHAR(200),
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id)
);

INSERT INTO products (name, description, price, stock, category, image) VALUES
('Royal Oud Parfum', 'Parfum mewah aroma kayu oud elegan dan tahan lama. Cocok untuk acara formal dan malam hari.', 450000, 10, 'Woody', 'images5.jpg'),
('Floral Bloom', 'Aroma bunga segar feminin dan menawan. Memberikan kesan elegan dan anggun.', 275000, 15, 'Floral', 'images4.jpg'),
('Citrus Fresh', 'Kesegaran jeruk dan lemon yang energik untuk aktivitas sehari-hari.', 199000, 20, 'Citrus', 'images3.webp'),
('Midnight Seduction', 'Aroma misterius vanilla dan musk untuk malam hari. Kombinasi yang memikat.', 525000, 8, 'Oriental', 'images3.jpg'),
('Ocean Breeze', 'Kesegaran laut yang maskulin dan bersih. Memberikan kesan segar sepanjang hari.', 325000, 12, 'Aquatic', 'images2.jpg');

INSERT INTO users (username, password, email, fullname, role) 
VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@maroon.com', 'Administrator', 'admin');

INSERT INTO users (username, password, email, fullname, role) 
VALUES ('user', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user@maroon.com', 'Customer User', 'user');

INSERT INTO reviews (product_id, user_id, rating, comment) VALUES 
(1, 2, 5, 'Wanginya sangat tahan lama! Recommended!'),
(2, 2, 4, 'Aromanya segar dan nyaman dipakai sehari-hari'),
(3, 2, 5, 'Suka sekali dengan aroma citrusnya!');
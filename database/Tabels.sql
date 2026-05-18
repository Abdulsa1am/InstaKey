CREATE TABLE categories (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL
);

CREATE TABLE products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    stock INT NOT NULL DEFAULT 0, 
    image VARCHAR(255) NOT NULL,
    platform VARCHAR(100),
    region VARCHAR(100),
    category_id INT,
    FOREIGN KEY (category_id) REFERENCES categories(category_id) ON DELETE SET NULL
);

CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE admins (
    admin_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE product_keys (
    key_id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT,
    key_value VARCHAR(255) NOT NULL UNIQUE,
    is_sold TINYINT(1) DEFAULT 0,
    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE
);

CREATE TABLE orders (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    total_price DECIMAL(10, 2) NOT NULL,
    status VARCHAR(50) DEFAULT 'Pending',
    order_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE RESTRICT
);

CREATE TABLE order_items (
    item_id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT,
    product_id INT,
    quantity INT NOT NULL,
    unit_price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE RESTRICT
);

INSERT INTO categories (category_name) VALUES 
('GameKeys'), ('GamePoints'), ('GiftCards'), ('SoftwareLicenses'), ('Subscription');

INSERT INTO admins (name, email, password) VALUES 
('Abdulaziz', 'admin1@instakey.com', 'admin123'),
('Faisal', 'admin2@instakey.com', 'password456');

INSERT INTO products (name, description, price, stock, image, platform, region, category_id) VALUES 
('Cyberpunk 2077', 'Open world RPG game', 110.00, 45, 'Cyberpunk_2077_box_art.jpg', 'PC', 'Global', 1),
('Forza Horizon 5', 'Racing game', 200.00, 12, 'forza.jpg', 'PC', 'Global', 1),
('Call of Duty Black Ops 7', 'FPS game', 69.99, 142, 'blackops7.jpeg', 'PC', 'Global', 1),
('Resident Evil', 'Horror survival game', 63.00, 8, 'residentreqq.jpg', 'PC', 'Global', 1),
('Minecraft Java & Bedrock', 'Sandbox game', 19.99, 95, 'minecraftjavanbedrock.jpg', 'PC', 'Global', 1),
('Steam $50 Card', 'Steam wallet code', 50.00, 210, 'steam50.jpg', 'PC', 'Global', 3),
('PlayStation Gift Card', 'PS Store wallet', 75.00, 60, 'playstation--store.jpg', 'PS', 'SA', 3),
('Windows 11 Pro', 'Operating system license', 89.99, 30, 'wind11.jpg', 'PC', 'Global', 4),
('Adobe Creative Cloud', 'All Adobe apps', 300.00, 10, 'adobe-cloud.jpg', 'PC', 'Global', 4),
('Xbox Game Pass', 'Gaming subscription', 13.00, 55, 'xboxgamepass.jpg', 'Xbox', 'Global', 5),
('Discord Nitro', 'Premium features', 80.00, 25, 'discordnitronew.jpg', 'PC', 'Global', 5);

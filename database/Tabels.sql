CREATE DATABASE IF NOT EXISTS instakey_db;
USE instakey_db;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS product_keys;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS admins;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS categories;
SET FOREIGN_KEY_CHECKS = 1;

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
('GameKeys'),
('GamePoints'),
('GiftCards'),
('SoftwareLicenses'),
('Subscription');

INSERT INTO admins (name, email, password) VALUES
('Abdulaziz', 'admin1@instakey.com', 'admin123'),
('Faisal', 'admin2@instakey.com', 'password456'),
('Student Admin', 'student5@instakey.com', 'student5123');

INSERT INTO users (name, email, password) VALUES
('Test Customer', 'customer1@instakey.com', 'test123'),
('Sara Ahmed', 'sara@instakey.com', 'sara123'),
('Khalid Saleh', 'khalid@instakey.com', 'khalid123'),
('Maha Ali', 'maha@instakey.com', 'maha123'),
('Guest Tester', 'tester@instakey.com', 'tester123');

INSERT INTO products (name, description, price, stock, image, platform, region, category_id) VALUES
('Cyberpunk 2077', 'Open world RPG game key for PC. Instant digital delivery.', 110.00, 45, 'Cyberpunk_2077_box_art.jpg', 'PC', 'Global', 1),
('Forza Horizon 5', 'Premium racing game key for PC and Xbox players.', 200.00, 12, 'forza.jpg', 'PC', 'Global', 1),
('Call of Duty Black Ops 7', 'Action FPS game key with online multiplayer support.', 69.99, 142, 'blackops7.jpeg', 'PC', 'Global', 1),
('Resident Evil Requiem', 'Horror survival game key with dark story gameplay.', 63.00, 8, 'residentreqq.jpg', 'PC', 'Global', 1),
('Minecraft Java & Bedrock', 'Minecraft Java and Bedrock Edition digital game key.', 19.99, 95, 'minecraftjavanbedrock.jpg', 'PC', 'Global', 1),
('FC Points 1050', '1050 FC Points digital code for Ultimate Team.', 9.99, 120, 'fc1050.jpg', 'PS5 | PC', 'Global', 2),
('FC Points 2800', '2800 FC Points digital code for Ultimate Team.', 24.99, 80, 'fc1050.jpg', 'PS5 | PC', 'Global', 2),
('Fortnite V-Bucks 1000', '1000 V-Bucks wallet code for Fortnite.', 10.00, 140, 'fc1050.jpg', 'PC | PS | Xbox', 'Global', 2),
('Fortnite V-Bucks 2800', '2800 V-Bucks wallet code for Fortnite.', 25.00, 75, 'fc1050.jpg', 'PC | PS | Xbox', 'Global', 2),
('Valorant Points 2050', '2050 Valorant Points code for Riot account.', 20.00, 90, 'fc1050.jpg', 'PC', 'Global', 2),
('Steam $20 Card', 'Steam wallet gift card worth 20 USD.', 20.00, 180, 'steam50.jpg', 'PC', 'Global', 3),
('Steam $50 Card', 'Steam wallet gift card worth 50 USD.', 50.00, 210, 'steam50.jpg', 'PC', 'Global', 3),
('Steam $100 Card', 'Steam wallet gift card worth 100 USD.', 100.00, 90, 'steam50.jpg', 'PC', 'Global', 3),
('PlayStation $25 Gift Card', 'PlayStation Store wallet card worth 25 USD.', 25.00, 100, 'playstation--store.jpg', 'PS', 'SA', 3),
('PlayStation $50 Gift Card', 'PlayStation Store wallet card worth 50 USD.', 50.00, 60, 'playstation--store.jpg', 'PS', 'SA', 3),
('Windows 11 Pro', 'Original Windows 11 Pro activation license.', 89.99, 30, 'wind11.jpg', 'PC', 'Global', 4),
('Microsoft Office 2021 Pro', 'Lifetime Microsoft Office 2021 Professional license.', 149.00, 24, 'wind11.jpg', 'PC', 'Global', 4),
('Adobe Creative Cloud 1 Month', 'One month Adobe Creative Cloud all apps subscription code.', 300.00, 10, 'adobe-cloud.jpg', 'PC', 'Global', 4),
('Canva Pro 1 Month', 'One month Canva Pro digital subscription code.', 29.99, 48, 'adobe-cloud.jpg', 'PC | Mobile', 'Global', 4),
('NordVPN 1 Year', 'One year NordVPN activation license.', 99.00, 35, 'wind11.jpg', 'PC | Mobile', 'Global', 4),
('Xbox Game Pass', 'One month Xbox Game Pass subscription code.', 13.00, 55, 'xboxgamepass.jpg', 'Xbox | PC', 'Global', 5),
('PlayStation Plus Essential', 'One month PlayStation Plus Essential subscription.', 29.99, 60, 'playstation--store.jpg', 'PS', 'SA', 5),
('Discord Nitro', 'One month Discord Nitro premium subscription code.', 80.00, 25, 'discordnitronew.jpg', 'PC | Mobile', 'Global', 5),
('Spotify Premium', 'One month Spotify Premium subscription code.', 19.99, 85, 'SPOTIFY.png', 'Mobile | PC', 'SA', 5),
('Netflix Standard', 'One month Netflix Standard subscription code.', 39.99, 36, 'SPOTIFY.png', 'Mobile | PC | TV', 'SA', 5);

INSERT INTO product_keys (product_id, key_value, is_sold) VALUES
(1, 'IK-001-01-2026-DEMO', 0),
(1, 'IK-001-02-2026-DEMO', 0),
(1, 'IK-001-03-2026-DEMO', 0),
(2, 'IK-002-01-2026-DEMO', 0),
(2, 'IK-002-02-2026-DEMO', 0),
(2, 'IK-002-03-2026-DEMO', 0),
(3, 'IK-003-01-2026-DEMO', 0),
(3, 'IK-003-02-2026-DEMO', 0),
(3, 'IK-003-03-2026-DEMO', 0),
(4, 'IK-004-01-2026-DEMO', 0),
(4, 'IK-004-02-2026-DEMO', 0),
(4, 'IK-004-03-2026-DEMO', 0),
(5, 'IK-005-01-2026-DEMO', 0),
(5, 'IK-005-02-2026-DEMO', 0),
(5, 'IK-005-03-2026-DEMO', 0),
(6, 'IK-006-01-2026-DEMO', 0),
(6, 'IK-006-02-2026-DEMO', 0),
(6, 'IK-006-03-2026-DEMO', 0),
(7, 'IK-007-01-2026-DEMO', 0),
(7, 'IK-007-02-2026-DEMO', 0),
(7, 'IK-007-03-2026-DEMO', 0),
(8, 'IK-008-01-2026-DEMO', 0),
(8, 'IK-008-02-2026-DEMO', 0),
(8, 'IK-008-03-2026-DEMO', 0),
(9, 'IK-009-01-2026-DEMO', 0),
(9, 'IK-009-02-2026-DEMO', 0),
(9, 'IK-009-03-2026-DEMO', 0),
(10, 'IK-010-01-2026-DEMO', 0),
(10, 'IK-010-02-2026-DEMO', 0),
(10, 'IK-010-03-2026-DEMO', 0),
(11, 'IK-011-01-2026-DEMO', 0),
(11, 'IK-011-02-2026-DEMO', 0),
(11, 'IK-011-03-2026-DEMO', 0),
(12, 'IK-012-01-2026-DEMO', 0),
(12, 'IK-012-02-2026-DEMO', 0),
(12, 'IK-012-03-2026-DEMO', 0),
(13, 'IK-013-01-2026-DEMO', 0),
(13, 'IK-013-02-2026-DEMO', 0),
(13, 'IK-013-03-2026-DEMO', 0),
(14, 'IK-014-01-2026-DEMO', 0),
(14, 'IK-014-02-2026-DEMO', 0),
(14, 'IK-014-03-2026-DEMO', 0),
(15, 'IK-015-01-2026-DEMO', 0),
(15, 'IK-015-02-2026-DEMO', 0),
(15, 'IK-015-03-2026-DEMO', 0),
(16, 'IK-016-01-2026-DEMO', 0),
(16, 'IK-016-02-2026-DEMO', 0),
(16, 'IK-016-03-2026-DEMO', 0),
(17, 'IK-017-01-2026-DEMO', 0),
(17, 'IK-017-02-2026-DEMO', 0),
(17, 'IK-017-03-2026-DEMO', 0),
(18, 'IK-018-01-2026-DEMO', 0),
(18, 'IK-018-02-2026-DEMO', 0),
(18, 'IK-018-03-2026-DEMO', 0),
(19, 'IK-019-01-2026-DEMO', 0),
(19, 'IK-019-02-2026-DEMO', 0),
(19, 'IK-019-03-2026-DEMO', 0),
(20, 'IK-020-01-2026-DEMO', 0),
(20, 'IK-020-02-2026-DEMO', 0),
(20, 'IK-020-03-2026-DEMO', 0),
(21, 'IK-021-01-2026-DEMO', 0),
(21, 'IK-021-02-2026-DEMO', 0),
(21, 'IK-021-03-2026-DEMO', 0),
(22, 'IK-022-01-2026-DEMO', 0),
(22, 'IK-022-02-2026-DEMO', 0),
(22, 'IK-022-03-2026-DEMO', 0),
(23, 'IK-023-01-2026-DEMO', 0),
(23, 'IK-023-02-2026-DEMO', 0),
(23, 'IK-023-03-2026-DEMO', 0),
(24, 'IK-024-01-2026-DEMO', 0),
(24, 'IK-024-02-2026-DEMO', 0),
(24, 'IK-024-03-2026-DEMO', 0),
(25, 'IK-025-01-2026-DEMO', 0),
(25, 'IK-025-02-2026-DEMO', 0),
(25, 'IK-025-03-2026-DEMO', 0);
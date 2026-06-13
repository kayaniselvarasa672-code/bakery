-- Baker Best database schema
CREATE DATABASE IF NOT EXISTS baker_best CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE baker_best;

-- Products table
CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  category ENUM('bread','pastry','cake','drink') NOT NULL,
  price DECIMAL(8,2) NOT NULL,
  description TEXT,
  image_url VARCHAR(255),
  featured_flag TINYINT(1) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO products (name, category, price, description, image_url, featured_flag) VALUES
('Wildflower sourdough', 'bread', 8.50, '72-hour fermented loaf with sesame crust.', 'https://images.unsplash.com/photo-1515003197210-e0cd71810b5f', 1),
('Olive fougasse', 'bread', 6.50, 'Castelvetrano olives and rosemary oil.', 'https://images.unsplash.com/photo-1499636136210-6f4ee915583e', 0),
('Butter croissant', 'pastry', 4.25, 'Cultured butter laminated pastry.', 'https://images.unsplash.com/photo-1499636136210-6f4ee915583e', 1),
('Cinnamon morning bun', 'pastry', 4.75, 'Caramelized sugar and citrus zest.', 'https://images.unsplash.com/photo-1509440159596-0249088772ff', 0),
('Salted caramel latte cake', 'cake', 42.00, 'Espresso sponge, caramel mascarpone.', 'https://images.unsplash.com/photo-1486427944299-d1955d23e34d', 1),
('Floral chiffon cake', 'cake', 48.00, 'Yuzu chiffon and berry curd.', 'https://images.unsplash.com/photo-1464349095431-e9a21285b5f3', 0),
('Cardamom latte', 'drink', 5.00, 'Single-origin espresso and cardamom syrup.', 'https://images.unsplash.com/photo-1509042239860-f550ce710b93', 1),
('Cedar chai', 'drink', 4.25, 'Cedar tips, ginger, local honey.', 'https://images.unsplash.com/photo-1509042239860-f550ce710b93', 0);

-- Orders table
CREATE TABLE IF NOT EXISTS orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_name VARCHAR(120) NOT NULL,
  email VARCHAR(160) NOT NULL,
  phone VARCHAR(60) NOT NULL,
  address VARCHAR(255),
  pickup TINYINT(1) DEFAULT 0,
  pickup_time VARCHAR(50),
  order_items JSON NOT NULL,
  special_notes TEXT,
  total DECIMAL(10,2) NOT NULL,
  status VARCHAR(30) DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Contact messages
CREATE TABLE IF NOT EXISTS contact_messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(160) NOT NULL,
  message TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


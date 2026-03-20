-- Cyclone Store Sample Data
-- Run this after importing schema.sql

-- Categories
INSERT INTO categories (name, slug) VALUES 
('Analog Watches', 'analog'),
('Digital Watches', 'digital'),
('Smart Watches', 'smart'),
('Sports Watches', 'sports'),
('Luxury Watches', 'luxury');

-- Sample Products
INSERT INTO products (name, brand, price, original_price, description, image, stock, category_id) VALUES 
-- Analog Watches
('Classic Time Analog', 'Titan', 2499.00, 2999.00, 'Elegant analog watch with leather strap and roman numerals. Perfect for formal occasions.', 'assets/images/analog-classic.jpg', 25, 1),
('Vintage Heritage', 'Casio', 1899.00, 2299.00, 'Retro design with modern reliability. Features date display and water resistance.', 'assets/images/analog-vintage.jpg', 30, 1),
('Executive Pro', 'Fossil', 4999.00, 5999.00, 'Premium business watch with stainless steel band. Swiss movement for precision.', 'assets/images/analog-executive.jpg', 15, 1),
('Minimalist Essential', 'Casio', 1299.00, 1599.00, 'Clean design with no complications. Perfect for everyday wear.', 'assets/images/analog-minimal.jpg', 40, 1),
('Chronograph Sport', 'Titan', 3499.00, 4299.00, 'Analog chronograph with stopwatch function. Sporty yet sophisticated.', 'assets/images/analog-chrono.jpg', 20, 1),

-- Digital Watches
('Sport Digital 2000', 'Casio', 1599.00, 1999.00, 'Multi-function digital watch with stopwatch, alarm, and backlight. Water resistant to 50m.', 'assets/images/digital-sport.jpg', 40, 2),
('Tech Display Pro', 'Sony', 2999.00, 3499.00, 'Advanced digital display with multiple time zones and calendar functions.', 'assets/images/digital-tech.jpg', 20, 2),
('Fitness Tracker Digital', 'Noise', 1999.00, 2499.00, 'Digital watch with step counter and heart rate monitor.', 'assets/images/digital-fitness.jpg', 35, 2),
('Retro Digital Classic', 'Casio', 999.00, 1299.00, 'Classic 80s digital design with modern features. Calculator and alarm included.', 'assets/images/digital-retro.jpg', 50, 2),

-- Smart Watches
('FitSmart Watch', 'Noise', 3999.00, 4999.00, 'Fitness tracking smartwatch with heart rate monitor, SpO2, and sleep tracking.', 'assets/images/smart-fitness.jpg', 35, 3),
('Connect Pro', 'Fire-Boltt', 4999.00, 6499.00, 'Premium smartwatch with Bluetooth calling and 1.4" AMOLED display.', 'assets/images/smart-connect.jpg', 25, 3),
('Health Tracker', 'Boat', 2499.00, 2999.00, 'Affordable health monitoring smartwatch with 7-day battery life.', 'assets/images/smart-health.jpg', 50, 3),
('Elite Smart', 'Noise', 6999.00, 8999.00, 'Flagship smartwatch with GPS, NFC payments, and premium build.', 'assets/images/smart-elite.jpg', 15, 3),
('Sport Smart', 'Fire-Boltt', 3499.00, 4499.00, 'Sports-focused smartwatch with 100+ workout modes.', 'assets/images/smart-sport.jpg', 30, 3),

-- Sports Watches
('Runner Elite', 'Garmin', 8999.00, 10999.00, 'Professional running watch with GPS, heart rate, and advanced metrics.', 'assets/images/sports-runner.jpg', 10, 4),
('Dive Master', 'Casio G-Shock', 6999.00, 8499.00, 'Water-resistant sports watch for diving. 200m water resistance.', 'assets/images/sports-dive.jpg', 12, 4),
('Training Pro', 'Timex', 3499.00, 4299.00, 'Multi-sport training watch with interval timer and lap counter.', 'assets/images/sports-training.jpg', 28, 4),
('Adventure Watch', 'Casio', 4999.00, 5999.00, 'Rugged outdoor watch with compass, thermometer, and altimeter.', 'assets/images/sports-adventure.jpg', 18, 4),
('Marathon Runner', 'Timex', 2499.00, 2999.00, 'Lightweight running watch with INDIGLO night-light.', 'assets/images/sports-marathon.jpg', 35, 4),

-- Luxury Watches
('Royal Classic', 'Titan', 12999.00, 15999.00, 'Luxury timepiece with gold plating and leather strap. Perfect for special occasions.', 'assets/images/luxury-royal.jpg', 8, 5),
('Premier Elite', 'Fossil', 9999.00, 12499.00, 'High-end luxury watch with Swiss movement and sapphire crystal.', 'assets/images/luxury-premier.jpg', 6, 5),
('Diamond Collection', 'Titan', 24999.00, 29999.00, 'Premium watch with diamond accents and mother-of-pearl dial.', 'assets/images/luxury-diamond.jpg', 3, 5),
('Executive Automatic', 'Titan', 18999.00, 22999.00, 'Automatic movement watch with exhibition case back. Limited edition.', 'assets/images/luxury-auto.jpg', 5, 5),
('Heritage Gold', 'Titan', 15999.00, 19999.00, '18k gold-plated luxury watch with genuine leather strap.', 'assets/images/luxury-heritage.jpg', 7, 5);

-- Sample Users (for testing)
INSERT INTO users (name, email, password_hash, phone) VALUES 
('Test User', 'test@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '9876543210'),
('Admin User', 'admin@cyclone.store', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '9876543211'),
('Demo Customer', 'demo@cyclone.store', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '9876543212');

-- Note: Default password for all users is 'password'

-- Sample Orders (for testing)
INSERT INTO orders (user_id, total, status, payment_method, payment_status, address, phone, created_at) VALUES 
(1, 5998.00, 'delivered', 'card', 'paid', '{"firstName":"John","lastName":"Doe","email":"test@example.com","address":"123 Main St","city":"Mumbai","state":"Maharashtra","pincode":"400001"}', '9876543210', DATE_SUB(NOW(), INTERVAL 5 DAY)),
(1, 3999.00, 'shipped', 'upi', 'paid', '{"firstName":"John","lastName":"Doe","email":"test@example.com","address":"123 Main St","city":"Mumbai","state":"Maharashtra","pincode":"400001"}', '9876543210', DATE_SUB(NOW(), INTERVAL 2 DAY)),
(2, 12999.00, 'pending', 'cod', 'pending', '{"firstName":"Admin","lastName":"User","email":"admin@cyclone.store","address":"456 Park Ave","city":"Delhi","state":"Delhi","pincode":"110001"}', '9876543211', NOW());

-- Sample Order Items
INSERT INTO order_items (order_id, product_id, qty, price, product_snapshot) VALUES 
(1, 1, 1, 2499.00, '{"name":"Classic Time Analog","brand":"Titan","original_price":2999.00}'),
(1, 2, 1, 1899.00, '{"name":"Vintage Heritage","brand":"Casio","original_price":2299.00}'),
(2, 11, 1, 3999.00, '{"name":"FitSmart Watch","brand":"Noise","original_price":4999.00}'),
(3, 21, 1, 12999.00, '{"name":"Royal Classic","brand":"Titan","original_price":15999.00}');

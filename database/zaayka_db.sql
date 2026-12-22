SET NAMES utf8mb4;
-- ==========================================================
-- ZAAYKA DESI KITCHEN - Full database (fresh install)
-- phpMyAdmin > Import > choose this file > Go
-- WARNING: this recreates every table and deletes old data.
-- To keep existing orders/customers, import upgrade_v3.sql instead.
-- ==========================================================
CREATE DATABASE IF NOT EXISTS zaayka_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE zaayka_db;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS order_items, orders, menu_items, categories, users, admins,
    reservations, catering_inquiries, branches, contact_messages, reviews, gallery, blogs, settings;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    address VARCHAR(255) NULL,
    location_note VARCHAR(255) NULL,
    latitude DECIMAL(10,7) NULL,
    longitude DECIMAL(10,7) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE admins (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role ENUM('super_admin','manager') NOT NULL DEFAULT 'manager',
    last_login DATETIME NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL,
    slug VARCHAR(80) NOT NULL UNIQUE,
    sort_order INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE menu_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_id INT UNSIGNED NOT NULL,
    name VARCHAR(120) NOT NULL,
    description VARCHAR(500) NULL,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255) NULL,
    spice_level TINYINT UNSIGNED NOT NULL DEFAULT 0,
    is_available TINYINT(1) NOT NULL DEFAULT 1,
    is_signature TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_menu_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT,
    INDEX idx_menu_category (category_id),
    INDEX idx_menu_signature (is_signature)
) ENGINE=InnoDB;

CREATE TABLE orders (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_number VARCHAR(30) NOT NULL UNIQUE,
    user_id INT UNSIGNED NULL,
    customer_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(150) NOT NULL,
    address VARCHAR(255) NOT NULL,
    location_note VARCHAR(255) NULL,
    latitude DECIMAL(10,7) NULL,
    longitude DECIMAL(10,7) NULL,
    order_notes VARCHAR(500) NULL,
    payment_method ENUM('cod','jazzcash','easypaisa') NOT NULL,
    payment_status VARCHAR(60) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    delivery_charge DECIMAL(10,2) NOT NULL DEFAULT 0,
    total DECIMAL(10,2) NOT NULL,
    status ENUM('Pending','Confirmed','Preparing','Out for Delivery','Delivered','Cancelled') NOT NULL DEFAULT 'Pending',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_orders_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_orders_status (status),
    INDEX idx_orders_user (user_id),
    INDEX idx_orders_created (created_at)
) ENGINE=InnoDB;

CREATE TABLE order_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id INT UNSIGNED NOT NULL,
    menu_item_id INT UNSIGNED NULL,
    item_name VARCHAR(120) NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    quantity INT UNSIGNED NOT NULL,
    line_total DECIMAL(10,2) NOT NULL,
    CONSTRAINT fk_items_order FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    CONSTRAINT fk_items_menu FOREIGN KEY (menu_item_id) REFERENCES menu_items(id) ON DELETE SET NULL,
    INDEX idx_items_order (order_id)
) ENGINE=InnoDB;

CREATE TABLE reservations (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    guests INT UNSIGNED NOT NULL,
    reservation_date DATE NOT NULL,
    reservation_time TIME NOT NULL,
    special_requests VARCHAR(500) NULL,
    status ENUM('Pending','Approved','Rejected') NOT NULL DEFAULT 'Pending',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_res_status (status),
    INDEX idx_res_date (reservation_date)
) ENGINE=InnoDB;

CREATE TABLE catering_inquiries (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(150) NOT NULL,
    event_type VARCHAR(60) NOT NULL,
    event_date DATE NOT NULL,
    guests INT UNSIGNED NOT NULL,
    event_location VARCHAR(255) NOT NULL,
    requirements VARCHAR(1000) NULL,
    status ENUM('New','Contacted','Closed') NOT NULL DEFAULT 'New',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE branches (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    city VARCHAR(80) NOT NULL,
    address VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    opening_hours VARCHAR(120) NOT NULL,
    map_url VARCHAR(500) NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE contact_messages (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    subject VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    is_read TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE reviews (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(100) NOT NULL,
    rating TINYINT UNSIGNED NOT NULL,
    review_text VARCHAR(500) NOT NULL,
    is_approved TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT chk_rating CHECK (rating BETWEEN 1 AND 5)
) ENGINE=InnoDB;

CREATE TABLE gallery (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category VARCHAR(40) NOT NULL,
    title VARCHAR(120) NOT NULL,
    image VARCHAR(255) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_gallery_category (category)
) ENGINE=InnoDB;

CREATE TABLE blogs (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    slug VARCHAR(160) NOT NULL UNIQUE,
    excerpt VARCHAR(300) NOT NULL,
    content TEXT NOT NULL,
    image VARCHAR(255) NULL,
    published_at DATETIME NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Site-wide details the admin can edit (phone, email, social links...)
CREATE TABLE settings (
    setting_key VARCHAR(60) NOT NULL PRIMARY KEY,
    setting_value VARCHAR(500) NOT NULL DEFAULT '',
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ==========================================================
-- SAMPLE DATA
-- ==========================================================

-- Admin login: username = admin, password = password  (change it in Admin > Settings)
INSERT INTO admins (username, password_hash, full_name, role) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Restaurant Admin', 'super_admin');

INSERT INTO settings (setting_key, setting_value) VALUES
('phone', '0300-0000000'),
('whatsapp', '923000000000'),
('email', 'info@zaayka.pk'),
('address', 'Main Boulevard, Gulberg III, Lahore'),
('opening_hours', '12:00 PM – 11:00 PM, every day'),
('delivery_charge', '150'),
('free_delivery_min', '3000'),
('facebook', 'https://facebook.com/'),
('instagram', 'https://instagram.com/'),
('announcement', 'Free delivery on orders above PKR 3,000 • Fresh charcoal BBQ every evening');

INSERT INTO categories (name, slug, sort_order) VALUES
('BBQ', 'bbq', 1),
('Chicken', 'chicken', 2),
('Mutton', 'mutton', 3),
('Handi', 'handi', 4),
('Karahi', 'karahi', 5),
('Rice & Biryani', 'rice-biryani', 6),
('Appetizers', 'appetizers', 7),
('Drinks', 'drinks', 8),
('Desserts', 'desserts', 9);

INSERT INTO menu_items (category_id, name, description, price, image, spice_level, is_available, is_signature) VALUES
(1, 'Seekh Kabab', 'Minced beef skewers seasoned with fresh herbs and grilled over charcoal.', 550, 'assets/images/food/seekh-kabab.jpg', 2, 1, 1),
(1, 'Reshmi Kabab', 'Tender, creamy chicken kababs with a soft, silky texture.', 600, 'assets/images/food/reshmi-kabab.jpg', 1, 1, 0),
(1, 'BBQ Platter (for 2)', 'Mixed kababs, tikka and naan for two. Our most-ordered sharing plate.', 2400, 'assets/images/food/bbq-platter.jpg', 2, 1, 1),
(2, 'Chicken Tikka', 'Bone-in chicken marinated in yogurt and spices, grilled to smoky perfection.', 650, 'assets/images/food/chicken-tikka.jpg', 2, 1, 1),
(2, 'Chicken Malai Boti', 'Mild, creamy chicken boti with cardamom and cream.', 700, 'assets/images/food/chicken-malai-boti.jpg', 1, 1, 0),
(3, 'Mutton Chops', 'Juicy mutton chops marinated overnight with ginger and garlic.', 950, 'assets/images/food/mutton-chops.jpg', 2, 1, 0),
(3, 'Mutton Boti', 'Bite-sized mutton pieces roasted with whole spices.', 1000, 'assets/images/food/mutton-boti.jpg', 2, 1, 0),
(4, 'Chicken Handi', 'Classic chicken simmered in a rich tomato and ginger gravy.', 1000, 'assets/images/food/chicken-handi.jpg', 2, 1, 1),
(4, 'Mutton Handi', 'Slow-cooked mutton in a bold, aromatic handi masala.', 1800, 'assets/images/food/mutton-handi.jpg', 3, 1, 0),
(5, 'Chicken Karahi (Half)', 'Fresh tomatoes, green chilies and ginger cooked in a traditional karahi.', 1100, 'assets/images/food/chicken-karahi.jpg', 3, 1, 1),
(5, 'Mutton Karahi (Half)', 'Tender mutton karahi finished with fresh coriander and ginger.', 1900, 'assets/images/food/mutton-karahi.jpg', 3, 1, 0),
(6, 'Chicken Biryani', 'Fragrant basmati rice layered with spiced chicken and saffron.', 450, 'assets/images/food/chicken-biryani.jpg', 2, 1, 1),
(6, 'Mutton Biryani', 'Long-grain rice and tender mutton, dum-cooked with whole spices.', 650, 'assets/images/food/mutton-biryani.jpg', 2, 1, 0),
(6, 'Plain Pulao', 'Light, fragrant rice cooked with whole spices.', 350, 'assets/images/food/plain-pulao.jpg', 0, 1, 0),
(7, 'Chicken Samosa (2 pcs)', 'Crispy pastry filled with spiced minced chicken.', 200, 'assets/images/food/chicken-samosa.jpg', 1, 1, 0),
(7, 'Dahi Baray', 'Soft lentil dumplings soaked in yogurt with tangy chutney.', 250, 'assets/images/food/dahi-baray.jpg', 1, 1, 0),
(8, 'Sweet Lassi', 'Chilled yogurt drink with cardamom and a hint of rose.', 200, 'assets/images/food/sweet-lassi.jpg', 0, 1, 0),
(8, 'Mint Lemonade', 'Fresh lemon, mint and a touch of black salt.', 220, 'assets/images/food/mint-lemonade.jpg', 0, 1, 0),
(9, 'Gulab Jamun (2 pcs)', 'Soft milk dumplings in warm cardamom syrup.', 180, 'assets/images/food/gulab-jamun.jpg', 0, 1, 0),
(9, 'Zarda (Sweet Rice)', 'Saffron rice with dry fruits and sugar.', 300, 'assets/images/food/zarda.jpg', 0, 1, 0),
(9, 'Kheer', 'Slow-simmered rice pudding with pistachios.', 200, 'assets/images/food/kheer.jpg', 0, 1, 0);

INSERT INTO branches (name, city, address, phone, opening_hours, map_url) VALUES
('Gulberg Branch', 'Lahore', 'Main Boulevard, Gulberg III, Lahore', '0300-0000001', '12:00 PM - 11:00 PM', 'https://www.google.com/maps/search/?api=1&query=Gulberg+III+Lahore'),
('DHA Branch', 'Lahore', 'Phase 6, DHA, Lahore', '0300-0000002', '12:00 PM - 11:30 PM', 'https://www.google.com/maps/search/?api=1&query=DHA+Phase+6+Lahore'),
('Model Town Branch', 'Lahore', 'Model Town, Lahore', '0300-0000003', '1:00 PM - 10:30 PM', 'https://www.google.com/maps/search/?api=1&query=Model+Town+Lahore');

INSERT INTO reviews (customer_name, rating, review_text, is_approved) VALUES
('Ayesha K.', 5, 'The chicken karahi tastes exactly like home. Warm, fresh and generously portioned.', 1),
('Usman R.', 5, 'Ordered the BBQ platter for a family dinner. Everyone asked for seconds.', 1),
('Sara M.', 4, 'Lovely ambience and friendly staff. The reshmi kabab was excellent.', 1),
('Hamza T.', 5, 'Best seekh kabab in Lahore, hands down. Delivery was quick and still hot.', 1);

INSERT INTO gallery (category, title, image) VALUES
('food', 'Fresh karahi, served hot', 'assets/images/food/chicken-karahi.jpg'),
('bbq', 'Seekh kababs off the grill', 'assets/images/food/seekh-kabab.jpg'),
('food', 'Dum-cooked biryani', 'assets/images/food/chicken-biryani.jpg'),
('bbq', 'Smoky chicken tikka', 'assets/images/food/chicken-tikka.jpg'),
('interior', 'Our dining hall', 'assets/images/gallery/interior.jpg'),
('catering', 'Event buffet setup', 'assets/images/gallery/catering.jpg'),
('food', 'Slow-cooked handi', 'assets/images/food/chicken-handi.jpg'),
('events', 'Fresh naan from the tandoor', 'assets/images/gallery/tandoor.jpg'),
('food', 'Gulab jamun', 'assets/images/food/gulab-jamun.jpg');

INSERT INTO blogs (title, slug, excerpt, content, image, published_at) VALUES
('The Secret Behind a Perfect Karahi', 'secret-perfect-karahi',
 'Why fresh tomatoes, patience and the right heat make all the difference.',
 'A great karahi is a lesson in patience. Our chefs start with fresh tomatoes and ginger, cook the masala slowly until the oil separates, and finish with fresh coriander and green chilies.\n\nThe heat matters too. A karahi is cooked on a high flame so the tomatoes break down quickly and the meat seals in its juices. Simple ingredients, cooked with care.',
 'assets/images/food/chicken-karahi.jpg', '2026-10-15 10:00:00'),
('Hosting a Desi Dinner at Home', 'hosting-desi-dinner-at-home',
 'Our tips for planning a memorable family dinner with traditional dishes.',
 'Plan a balance of flavors: one rich curry, one grilled dish, a fragrant rice and something cool to finish.\n\nStart the cooking early, keep chutneys fresh, and serve everything hot. And if you would rather enjoy the evening with your guests, our catering team is one call away.',
 'assets/images/food/chicken-biryani.jpg', '2026-11-02 10:00:00'),
('Why Charcoal Makes Better BBQ', 'why-charcoal-makes-better-bbq',
 'The smoky flavour of a real seekh kabab only comes from coal.',
 'Gas grills are convenient, but they cannot give you the smoky depth that charcoal does. When fat drips onto glowing coals it turns into fragrant smoke that coats the meat.\n\nThat is why every kabab at Zaayka is grilled over charcoal, turned by hand, and served straight off the seekh.',
 'assets/images/food/seekh-kabab.jpg', '2026-11-20 10:00:00');

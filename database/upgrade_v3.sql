SET NAMES utf8mb4;
-- ==========================================================
-- ZAAYKA DESI KITCHEN - Upgrade an EXISTING database to v3
-- Keeps your customers, orders, reservations and messages.
-- phpMyAdmin > select zaayka_db > Import > this file > Go
-- (XAMPP uses MariaDB, which supports "IF NOT EXISTS" below.)
-- ==========================================================
USE zaayka_db;

-- New columns
ALTER TABLE users    ADD COLUMN IF NOT EXISTS location_note VARCHAR(255) NULL AFTER address;
ALTER TABLE users    ADD COLUMN IF NOT EXISTS latitude DECIMAL(10,7) NULL;
ALTER TABLE users    ADD COLUMN IF NOT EXISTS longitude DECIMAL(10,7) NULL;
ALTER TABLE orders   ADD COLUMN IF NOT EXISTS location_note VARCHAR(255) NULL AFTER address;
ALTER TABLE orders   ADD COLUMN IF NOT EXISTS latitude DECIMAL(10,7) NULL;
ALTER TABLE orders   ADD COLUMN IF NOT EXISTS longitude DECIMAL(10,7) NULL;
ALTER TABLE orders   ADD COLUMN IF NOT EXISTS order_notes VARCHAR(500) NULL AFTER longitude;
ALTER TABLE menu_items ADD COLUMN IF NOT EXISTS spice_level TINYINT UNSIGNED NOT NULL DEFAULT 0 AFTER image;
ALTER TABLE admins   ADD COLUMN IF NOT EXISTS last_login DATETIME NULL AFTER role;
ALTER TABLE contact_messages ADD COLUMN IF NOT EXISTS is_read TINYINT(1) NOT NULL DEFAULT 0 AFTER message;

-- Old versions stored photos inside the database; v3 stores them as files.
ALTER TABLE menu_items DROP COLUMN IF EXISTS photo;
ALTER TABLE menu_items DROP COLUMN IF EXISTS photo_type;

-- Settings table
CREATE TABLE IF NOT EXISTS settings (
    setting_key VARCHAR(60) NOT NULL PRIMARY KEY,
    setting_value VARCHAR(500) NOT NULL DEFAULT '',
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT IGNORE INTO settings (setting_key, setting_value) VALUES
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

-- Real food photos for the standard dishes
UPDATE menu_items SET image = 'assets/images/food/seekh-kabab.jpg',        spice_level = 2 WHERE name = 'Seekh Kabab';
UPDATE menu_items SET image = 'assets/images/food/reshmi-kabab.jpg',       spice_level = 1 WHERE name = 'Reshmi Kabab';
UPDATE menu_items SET image = 'assets/images/food/bbq-platter.jpg',        spice_level = 2 WHERE name = 'BBQ Platter (for 2)';
UPDATE menu_items SET image = 'assets/images/food/chicken-tikka.jpg',      spice_level = 2 WHERE name = 'Chicken Tikka';
UPDATE menu_items SET image = 'assets/images/food/chicken-malai-boti.jpg', spice_level = 1 WHERE name = 'Chicken Malai Boti';
UPDATE menu_items SET image = 'assets/images/food/mutton-chops.jpg',       spice_level = 2 WHERE name = 'Mutton Chops';
UPDATE menu_items SET image = 'assets/images/food/mutton-boti.jpg',        spice_level = 2 WHERE name = 'Mutton Boti';
UPDATE menu_items SET image = 'assets/images/food/chicken-handi.jpg',      spice_level = 2 WHERE name = 'Chicken Handi';
UPDATE menu_items SET image = 'assets/images/food/mutton-handi.jpg',       spice_level = 3 WHERE name = 'Mutton Handi';
UPDATE menu_items SET image = 'assets/images/food/chicken-karahi.jpg',     spice_level = 3 WHERE name = 'Chicken Karahi (Half)';
UPDATE menu_items SET image = 'assets/images/food/mutton-karahi.jpg',      spice_level = 3 WHERE name = 'Mutton Karahi (Half)';
UPDATE menu_items SET image = 'assets/images/food/chicken-biryani.jpg',    spice_level = 2 WHERE name = 'Chicken Biryani';
UPDATE menu_items SET image = 'assets/images/food/mutton-biryani.jpg',     spice_level = 2 WHERE name = 'Mutton Biryani';
UPDATE menu_items SET image = 'assets/images/food/plain-pulao.jpg'                     WHERE name = 'Plain Pulao';
UPDATE menu_items SET image = 'assets/images/food/chicken-samosa.jpg',     spice_level = 1 WHERE name = 'Chicken Samosa (2 pcs)';
UPDATE menu_items SET image = 'assets/images/food/dahi-baray.jpg',         spice_level = 1 WHERE name = 'Dahi Baray';
UPDATE menu_items SET image = 'assets/images/food/sweet-lassi.jpg'                     WHERE name = 'Sweet Lassi';
UPDATE menu_items SET image = 'assets/images/food/mint-lemonade.jpg'                   WHERE name = 'Mint Lemonade';
UPDATE menu_items SET image = 'assets/images/food/gulab-jamun.jpg'                     WHERE name = 'Gulab Jamun (2 pcs)';
UPDATE menu_items SET image = 'assets/images/food/zarda.jpg'                           WHERE name = 'Zarda (Sweet Rice)';
UPDATE menu_items SET image = 'assets/images/food/kheer.jpg'                           WHERE name = 'Kheer';

-- Replace the old illustrated gallery with real photos
DELETE FROM gallery WHERE image LIKE '%.svg' OR image IS NULL;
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

-- Blog cover photos
UPDATE blogs SET image = 'assets/images/food/chicken-karahi.jpg' WHERE slug = 'secret-perfect-karahi' AND image IS NULL;
UPDATE blogs SET image = 'assets/images/food/chicken-biryani.jpg' WHERE slug = 'hosting-desi-dinner-at-home' AND image IS NULL;

-- Remove "(SAMPLE)" from branch names
UPDATE branches SET name = TRIM(REPLACE(name, '(SAMPLE)', '')), address = TRIM(REPLACE(address, 'Sample address:', ''));

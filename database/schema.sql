-- Voltera Garage — MySQL schema + seed data
-- Import: mysql -u root -p < database/schema.sql

CREATE DATABASE IF NOT EXISTS mnritsol_doorstep_auto_care
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE mnritsol_doorstep_auto_care;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS bookings;
DROP TABLE IF EXISTS customers;
DROP TABLE IF EXISTS inquiries;
DROP TABLE IF EXISTS testimonials;
DROP TABLE IF EXISTS service_zips;
DROP TABLE IF EXISTS services;
DROP TABLE IF EXISTS admins;

SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE admins (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE services (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  slug VARCHAR(160) NOT NULL UNIQUE,
  description TEXT NOT NULL,
  price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  duration_mins INT UNSIGNED NOT NULL DEFAULT 45,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  sort_order INT NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE customers (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL,
  phone VARCHAR(40) NOT NULL,
  address VARCHAR(255) NOT NULL,
  city VARCHAR(100) NOT NULL,
  zip VARCHAR(20) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_customers_email (email),
  INDEX idx_customers_zip (zip)
) ENGINE=InnoDB;

CREATE TABLE bookings (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  customer_id INT UNSIGNED NOT NULL,
  service_id INT UNSIGNED NOT NULL,
  vehicle_make VARCHAR(80) NOT NULL,
  vehicle_model VARCHAR(80) NOT NULL,
  vehicle_year SMALLINT UNSIGNED NOT NULL,
  preferred_date DATE NOT NULL,
  preferred_slot ENUM('morning','afternoon') NOT NULL DEFAULT 'morning',
  status ENUM('pending','confirmed','completed','cancelled') NOT NULL DEFAULT 'pending',
  notes TEXT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_bookings_customer FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE,
  CONSTRAINT fk_bookings_service FOREIGN KEY (service_id) REFERENCES services(id),
  INDEX idx_bookings_date (preferred_date),
  INDEX idx_bookings_status (status),
  INDEX idx_bookings_slot (preferred_date, preferred_slot, status)
) ENGINE=InnoDB;

CREATE TABLE testimonials (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  customer_name VARCHAR(120) NOT NULL,
  rating TINYINT UNSIGNED NOT NULL DEFAULT 5,
  quote TEXT NOT NULL,
  is_featured TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE inquiries (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL,
  phone VARCHAR(40) NULL,
  message TEXT NOT NULL,
  is_read TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_inquiries_read (is_read)
) ENGINE=InnoDB;

CREATE TABLE service_zips (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  zip_code VARCHAR(10) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- Default admin: admin@volteragarage.com / Admin@123
INSERT INTO admins (name, email, password_hash) VALUES
('Site Admin', 'admin@volteragarage.com', '$2y$10$tQvVjOlP83Kles4jw.i64.koVgAO9JBSWLBXTz.Vldgtr/p2CPzAi');

INSERT INTO services (name, slug, description, price, duration_mins, is_active, sort_order) VALUES
('Conventional Oil Change', 'conventional-oil-change',
 'Fresh conventional oil and filter replacement at your driveway. Includes fluid top-off check and trash haul-away.',
 49.99, 35, 1, 1),
('Synthetic Oil Change', 'synthetic-oil-change',
 'Full synthetic oil change with premium filter. Ideal for modern engines and extended drain intervals.',
 79.99, 40, 1, 2),
('Oil & Filter Bundle', 'oil-filter-bundle',
 'Oil change plus cabin and engine air filter inspection/replacement recommendations on-site.',
 99.99, 50, 1, 3),
('Battery Check & Replace', 'battery-check',
 'Load test your battery and charging system. Replacement available for most common sizes.',
 39.99, 30, 1, 4),
('Tire Pressure & Tread Check', 'tire-check',
 'Check and set tire pressures, inspect tread depth, and flag uneven wear or safety concerns.',
 29.99, 25, 1, 5),
('Multi-Point Safety Inspection', 'safety-inspection',
 'Visual check of belts, hoses, lights, wipers, fluids, and under-hood basics with a written summary.',
 59.99, 45, 1, 6);

INSERT INTO testimonials (customer_name, rating, quote, is_featured) VALUES
('Maria G.', 5, 'They changed my oil in the office parking lot during lunch. Fast, clean, and no waiting room.', 1),
('James T.', 5, 'Booked on my phone, tech showed up on time, and explained everything. This is how car care should work.', 1),
('Priya S.', 5, 'Great communication and fair pricing. My driveway never looked messy after they left.', 1),
('Chris L.', 4, 'Battery test saved me from a surprise no-start. Highly recommend for busy parents.', 1);

INSERT INTO service_zips (zip_code) VALUES
('10001'),('10002'),('10003'),('10011'),('10016'),
('10019'),('10022'),('10023'),('10024'),('10025'),
('11201'),('11215'),('11217'),('11238'),
('07030'),('07047'),('07302'),('07306');

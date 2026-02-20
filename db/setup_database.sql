-- Drop existing tables if they exist to start fresh
DROP TABLE IF EXISTS `payments`;
DROP TABLE IF EXISTS `order_items`;
DROP TABLE IF EXISTS `orders`;
DROP TABLE IF EXISTS `products`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `stores`;
DROP TABLE IF EXISTS `users`;

-- Create Users table (Role: 1=Admin, 2=Seller, 3=Buyer/Employee)
CREATE TABLE `users` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `username` VARCHAR(50) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` TINYINT(1) NOT NULL DEFAULT '3',
  `balance` DECIMAL(10,2) NOT NULL DEFAULT '0.00',
  `is_active` TINYINT(1) NOT NULL DEFAULT '1',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Create Stores table
CREATE TABLE `stores` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `user_id` INT(11) NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `description` TEXT,
  `rating` DECIMAL(3,2) DEFAULT '0.00',
  `status` ENUM('active', 'inactive') DEFAULT 'active',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Create Categories table
CREATE TABLE `categories` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(50) NOT NULL,
  `type` ENUM('marketplace', 'canteen') NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Insert default categories
INSERT INTO `categories` (`name`, `type`) VALUES 
('Makanan Utama', 'canteen'),
('Minuman', 'canteen'),
('Cemilan', 'canteen'),
('Barang Bekas', 'marketplace'),
('Jasa', 'marketplace'),
('Titip Beli', 'marketplace');

-- Create Products table
CREATE TABLE `products` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `store_id` INT(11) NOT NULL,
  `category_id` INT(11) NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `description` TEXT,
  `price` DECIMAL(10,2) NOT NULL,
  `stock` INT(11) NOT NULL DEFAULT '0',
  `is_preorder` TINYINT(1) NOT NULL DEFAULT '0',
  `preorder_time` TIME DEFAULT NULL, -- E.g., until 10:00 AM
  `image` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`store_id`) REFERENCES `stores`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Create Orders table
CREATE TABLE `orders` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `invoice_number` VARCHAR(50) NOT NULL,
  `user_id` INT(11) NOT NULL,
  `store_id` INT(11) NOT NULL,
  `total_amount` DECIMAL(10,2) NOT NULL,
  `payment_method` ENUM('QRIS', 'Transfer', 'Balance', 'Cash/COD') NOT NULL,
  `payment_status` ENUM('unpaid', 'paid', 'failed') NOT NULL DEFAULT 'unpaid',
  `order_status` ENUM('pending', 'processing', 'ready', 'completed', 'cancelled') NOT NULL DEFAULT 'pending',
  `pickup_time` DATETIME DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `invoice_number` (`invoice_number`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`store_id`) REFERENCES `stores`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Create Order Items table
CREATE TABLE `order_items` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `order_id` INT(11) NOT NULL,
  `product_id` INT(11) NOT NULL,
  `quantity` INT(11) NOT NULL,
  `price` DECIMAL(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Create Payments table (optional, for detailed ledger)
CREATE TABLE `payments` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `order_id` INT(11) NOT NULL,
  `amount` DECIMAL(10,2) NOT NULL,
  `method` ENUM('QRIS', 'Transfer', 'Balance', 'Cash/COD') NOT NULL,
  `status` ENUM('pending', 'success', 'failed') NOT NULL DEFAULT 'pending',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Insert default admin user
-- Password is 'password' (bcrypt hash)
INSERT INTO `users` (`name`, `username`, `email`, `password`, `role`, `balance`, `is_active`) VALUES 
('Administrator', 'admin', 'admin@smartcanteen.com', '$2y$10$tZ2cR5lW.K1V4sU8B3sR8eBc5d/P7jQ8N/I3u1c1P/aL7k3Z4hO6G', 1, 0.00, 1),
('Seller Test', 'seller', 'seller@smartcanteen.com', '$2y$10$tZ2cR5lW.K1V4sU8B3sR8eBc5d/P7jQ8N/I3u1c1P/aL7k3Z4hO6G', 2, 0.00, 1),
('Buyer Test', 'buyer', 'buyer@smartcanteen.com', '$2y$10$tZ2cR5lW.K1V4sU8B3sR8eBc5d/P7jQ8N/I3u1c1P/aL7k3Z4hO6G', 3, 50000.00, 1);

-- Insert default store for the seller
INSERT INTO `stores` (`user_id`, `name`, `description`, `rating`, `status`) VALUES 
(2, 'Canteen Store 1', 'Official Canteen Store', 5.00, 'active');

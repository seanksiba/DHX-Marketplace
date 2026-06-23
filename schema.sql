-- =========================================================================
-- 🏆 MASTER DATABASE RELATION SCHEMA — DISKI HERITAGE EXCHANGE (DHX)
-- =========================================================================

-- 👤 1. USER AUTHENTICATION & ACCESS ACCOUNT CONTROL ROLES
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `email` VARCHAR(255) NOT NULL UNIQUE,
    `password_hash` VARCHAR(255) NOT NULL, -- Holds securely encrypted user hashes
    `role` ENUM('user', 'admin') DEFAULT 'user', -- Strict state separation parameter
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 👕 2. JERSEYS MARKETPLACE C2C LISTING TABLE PROPERTIES
CREATE TABLE IF NOT EXISTS `listings` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `seller_id` INT NOT NULL, -- Maps relational listing identity context to a live user account
    `title` VARCHAR(255) NOT NULL, -- Derived fallback text combined via logic tracking values
    `description` TEXT NOT NULL, -- Bounded directly from your textarea element parameter
    `sport` ENUM('diski', 'rugby', 'cricket') NOT NULL,
    `league` VARCHAR(100) NOT NULL, -- Handles 'psl', 'bafana', 'soweto-giants', 'springboks' etc.
    `team` VARCHAR(255) NOT NULL,
    `condition` ENUM('mint', 'like-new', 'worn', 'fair') NOT NULL,
    `price` DECIMAL(10, 2) NOT NULL, -- Precise float tracking parameter to handle currency metrics
    `location` VARCHAR(255) NOT NULL,
    `status` ENUM('pending', 'approved', 'sold') DEFAULT 'pending', -- Feeds the Admin Moderation loop
    
    -- Photo Storage File Matrix Path Mapping
    `photo_cover` VARCHAR(255) NOT NULL, -- Mandatory master card grid layout thumbnail image asset
    `photo_thumb` VARCHAR(255) DEFAULT NULL, -- Optional tracking slots
    `photo_front` VARCHAR(255) DEFAULT NULL,
    `photo_back`  VARCHAR(255) DEFAULT NULL,
    `photo_close` VARCHAR(255) DEFAULT NULL,
    `photo_label` VARCHAR(255) DEFAULT NULL,
    `photo_detail` VARCHAR(255) DEFAULT NULL,
    `photo_flaws`  VARCHAR(255) DEFAULT NULL,
    
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`seller_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 🛍️ 3. SIMPLIFIED ORDERS TRACKING TABLE
CREATE TABLE IF NOT EXISTS `orders` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `buyer_id` INT NOT NULL,
    `listing_id` INT NOT NULL,
    `order_status` VARCHAR(50) DEFAULT 'Awaiting Fulfillment', -- Default fulfillment tracking string
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`buyer_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`listing_id`) REFERENCES `listings`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ❤️ 4. USER SAVED WISHLIST / SAVED ITEMS MAPPING
CREATE TABLE IF NOT EXISTS `wishlist` (
    `user_id` INT NOT NULL,
    `listing_id` INT NOT NULL,
    PRIMARY KEY (`user_id`, `listing_id`),
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`listing_id`) REFERENCES `listings`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 🏠 5. USER ADDRESS STORAGE FILE PLACEMENT BOX
CREATE TABLE IF NOT EXISTS `addresses` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `street_address` VARCHAR(255) NOT NULL,
    `suburb` VARCHAR(255) NOT NULL,
    `city` VARCHAR(255) NOT NULL,
    `postal_code` VARCHAR(20) NOT NULL,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
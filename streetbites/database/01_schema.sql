-- StreetBites: Street Food Ordering System (3NF)
-- Import this file once into a NEW, empty database named streetbites.
-- Select that database in phpMyAdmin before importing.
-- Existing tables are never dropped or replaced.
SET NAMES utf8mb4;

CREATE TABLE `CATEGORY` (
  `category_id` INT NOT NULL AUTO_INCREMENT,
  `category_name` VARCHAR(50) NOT NULL,
  PRIMARY KEY (`category_id`),
  UNIQUE KEY `uq_category_category_name` (`category_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `ADDRESS` (
  `address_id` INT NOT NULL AUTO_INCREMENT,
  `add_type` VARCHAR(20) NOT NULL,
  `city` VARCHAR(60) NOT NULL,
  `street` VARCHAR(100) NOT NULL,
  `zip_code` VARCHAR(10) NOT NULL,
  PRIMARY KEY (`address_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `CUSTOMER` (
  `cust_id` INT NOT NULL AUTO_INCREMENT,
  `cust_name` VARCHAR(80) NOT NULL,
  `address_id` INT NOT NULL,
  PRIMARY KEY (`cust_id`),
  CONSTRAINT `fk_customer_address` FOREIGN KEY (`address_id`) REFERENCES `ADDRESS` (`address_id`) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `ITEM` (
  `item_id` INT NOT NULL AUTO_INCREMENT,
  `item_name` VARCHAR(80) NOT NULL,
  `category_id` INT NOT NULL,
  `price` DECIMAL(10,2) NOT NULL,
  PRIMARY KEY (`item_id`),
  UNIQUE KEY `uq_item_item_name` (`item_name`),
  CONSTRAINT `fk_item_category` FOREIGN KEY (`category_id`) REFERENCES `CATEGORY` (`category_id`) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `ORDERS` (
  `order_id` INT NOT NULL AUTO_INCREMENT,
  `cust_id` INT NOT NULL,
  `order_date` DATE NOT NULL,
  `total_amount` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  PRIMARY KEY (`order_id`),
  CONSTRAINT `fk_orders_customer` FOREIGN KEY (`cust_id`) REFERENCES `CUSTOMER` (`cust_id`) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `ORDER_DETAILS` (
  `order_detail_id` INT NOT NULL AUTO_INCREMENT,
  `order_id` INT NOT NULL,
  `item_id` INT NOT NULL,
  `quantity` INT NOT NULL,
  `subtotal` DECIMAL(10,2) NOT NULL,
  PRIMARY KEY (`order_detail_id`),
  UNIQUE KEY `uq_order_details_order_item` (`order_id`, `item_id`),
  CONSTRAINT `fk_order_details_orders` FOREIGN KEY (`order_id`) REFERENCES `ORDERS` (`order_id`) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT `fk_order_details_item` FOREIGN KEY (`item_id`) REFERENCES `ITEM` (`item_id`) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `SHIPMENT` (
  `shipment_id` INT NOT NULL AUTO_INCREMENT,
  `order_id` INT NOT NULL,
  `ship_date` DATE NULL,
  `delivery_date` DATE NULL,
  `status` VARCHAR(20) NOT NULL,
  `tracking_no` VARCHAR(20) NULL,
  PRIMARY KEY (`shipment_id`),
  UNIQUE KEY `uq_shipment_tracking_no` (`tracking_no`),
  CONSTRAINT `fk_shipment_orders` FOREIGN KEY (`order_id`) REFERENCES `ORDERS` (`order_id`) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `PAYMENT` (
  `payment_id` INT NOT NULL AUTO_INCREMENT,
  `order_id` INT NOT NULL,
  `payment_method` VARCHAR(20) NOT NULL,
  `payment_date` DATE NULL,
  `amount` DECIMAL(10,2) NOT NULL,
  `status` VARCHAR(20) NOT NULL,
  PRIMARY KEY (`payment_id`),
  CONSTRAINT `fk_payment_orders` FOREIGN KEY (`order_id`) REFERENCES `ORDERS` (`order_id`) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

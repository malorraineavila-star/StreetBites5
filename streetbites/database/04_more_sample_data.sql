-- OPTIONAL extra StreetBites records (invented), so the dashboard and lists have more to show.
-- Import AFTER 02_sample_data.sql and BEFORE adding records on the website (it uses fixed ID numbers).
-- Order 110 has no delivery or payment yet; order 109 is still being prepared.
SET NAMES utf8mb4;
START TRANSACTION;

INSERT INTO `CATEGORY` (`category_id`, `category_name`) VALUES
(3, 'Drinks'),
(4, 'Desserts');

INSERT INTO `ADDRESS` (`address_id`, `add_type`, `city`, `street`, `zip_code`) VALUES
(3, 'Home', 'General Trias', 'Arnaldo Hwy 78', '4107'),
(4, 'Home', 'Imus', 'Nueno Ave 12', '4103'),
(5, 'Work', 'Carmona', 'Governor''s Dr 210', '4116');

INSERT INTO `CUSTOMER` (`cust_id`, `cust_name`, `address_id`) VALUES
(4, 'Paolo Reyes', 3),
(5, 'Bea Santos', 4),
(6, 'Marco Lim', 5);

INSERT INTO `ITEM` (`item_id`, `item_name`, `category_id`, `price`) VALUES
(3, 'Kikiam', 1, 40.00),
(4, 'Kwek-Kwek', 1, 45.00),
(5, 'Hotdog Sandwich', 2, 95.00),
(6, 'Pancit Canton', 2, 110.00),
(7, 'Sago''t Gulaman', 3, 35.00),
(8, 'Buko Juice', 3, 50.00),
(9, 'Halo-Halo', 4, 90.00),
(10, 'Turon', 4, 30.00);

INSERT INTO `ORDERS` (`order_id`, `cust_id`, `order_date`, `total_amount`) VALUES
(104, 4, '2026-10-17', 310.00),
(105, 5, '2026-10-18', 290.00),
(106, 1, '2026-10-20', 315.00),
(107, 6, '2026-10-22', 225.00),
(108, 2, '2026-10-24', 230.00),
(109, 3, '2026-10-25', 165.00),
(110, 5, '2026-10-25', 120.00);

INSERT INTO `ORDER_DETAILS` (`order_detail_id`, `order_id`, `item_id`, `quantity`, `subtotal`) VALUES
(4, 104, 2, 2, 240.00),
(5, 104, 7, 2, 70.00),
(6, 105, 6, 1, 110.00),
(7, 105, 9, 2, 180.00),
(8, 106, 1, 2, 170.00),
(9, 106, 4, 1, 45.00),
(10, 106, 8, 2, 100.00),
(11, 107, 5, 2, 190.00),
(12, 107, 7, 1, 35.00),
(13, 108, 2, 1, 120.00),
(14, 108, 10, 2, 60.00),
(15, 108, 8, 1, 50.00),
(16, 109, 3, 2, 80.00),
(17, 109, 1, 1, 85.00),
(18, 110, 9, 1, 90.00),
(19, 110, 10, 1, 30.00);

INSERT INTO `SHIPMENT` (`shipment_id`, `order_id`, `ship_date`, `delivery_date`, `status`, `tracking_no`) VALUES
(4, 104, '2026-10-17', '2026-10-17', 'Delivered', 'TRK004'),
(5, 105, '2026-10-18', '2026-10-18', 'Delivered', 'TRK005'),
(6, 106, '2026-10-20', '2026-10-20', 'Delivered', 'TRK006'),
(7, 107, '2026-10-22', '2026-10-22', 'Delivered', 'TRK007'),
(8, 108, '2026-10-24', NULL, 'Shipped', 'TRK008'),
(9, 109, NULL, NULL, 'Preparing', 'TRK009');

INSERT INTO `PAYMENT` (`payment_id`, `order_id`, `payment_method`, `payment_date`, `amount`, `status`) VALUES
(4, 104, 'GCash', '2026-10-17', 310.00, 'Paid'),
(5, 105, 'Cash', '2026-10-18', 290.00, 'Paid'),
(6, 106, 'Maya', '2026-10-20', 315.00, 'Paid'),
(7, 107, 'Card', '2026-10-22', 225.00, 'Paid'),
(8, 108, 'Cash', NULL, 230.00, 'Pending'),
(9, 109, 'GCash', '2026-10-25', 165.00, 'Paid');

COMMIT;

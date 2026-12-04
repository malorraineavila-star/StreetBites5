-- StreetBites sample data: the 3NF tables from the project PDF.
-- Import AFTER 01_schema.sql, once.
-- Changes from the PDF, so the data matches its own raw table:
--   * IDs are numbers (C01 -> 1, A01 -> 1, S01 -> 1, P01 -> 1); order numbers 101-103 are kept.
--   * The PDF's 3NF CUSTOMER table had only Ron (C01) and Jennifer (C02), so order 101 (Gill's in the raw data)
--     was assigned to Ron. Here: 1 = Gill, 2 = Jennifer, 3 = Ron. Gill and Ron share address 1 in Carmona.
--   * ORDER_DETAILS quantity for order 101 is 1 (the PDF showed 1899-12-31, a spreadsheet date format error).
--   * ORDER_DETAILS has its own order_detail_id key; UNIQUE (order_id, item_id) still allows each item once per order.
--   * Shipment 3 has no delivery date yet (NULL), as in the PDF.
SET NAMES utf8mb4;
START TRANSACTION;

INSERT INTO `CATEGORY` (`category_id`, `category_name`) VALUES
(1, 'Snacks'),
(2, 'Meals');

INSERT INTO `ADDRESS` (`address_id`, `add_type`, `city`, `street`, `zip_code`) VALUES
(1, 'Home', 'Carmona', 'Main St 123', '4100'),
(2, 'Home', 'Dasmariñas', 'Rizal St 456', '4114');

INSERT INTO `CUSTOMER` (`cust_id`, `cust_name`, `address_id`) VALUES
(1, 'Gill', 1),
(2, 'Jennifer', 2),
(3, 'Ron', 1);

INSERT INTO `ITEM` (`item_id`, `item_name`, `category_id`, `price`) VALUES
(1, 'Siomai', 1, 85.00),
(2, 'Burger', 2, 120.00);

INSERT INTO `ORDERS` (`order_id`, `cust_id`, `order_date`, `total_amount`) VALUES
(101, 1, '2026-10-15', 85.00),
(102, 2, '2026-10-15', 120.00),
(103, 3, '2026-10-16', 85.00);

INSERT INTO `ORDER_DETAILS` (`order_detail_id`, `order_id`, `item_id`, `quantity`, `subtotal`) VALUES
(1, 101, 1, 1, 85.00),
(2, 102, 2, 1, 120.00),
(3, 103, 1, 1, 85.00);

INSERT INTO `SHIPMENT` (`shipment_id`, `order_id`, `ship_date`, `delivery_date`, `status`, `tracking_no`) VALUES
(1, 101, '2026-10-15', '2026-10-15', 'Delivered', 'TRK001'),
(2, 102, '2026-10-15', '2026-10-15', 'Delivered', 'TRK002'),
(3, 103, '2026-10-16', NULL, 'Shipped', 'TRK003');

INSERT INTO `PAYMENT` (`payment_id`, `order_id`, `payment_method`, `payment_date`, `amount`, `status`) VALUES
(1, 101, 'Cash', '2026-10-15', 85.00, 'Paid'),
(2, 102, 'GCash', '2026-10-15', 120.00, 'Paid'),
(3, 103, 'Cash', '2026-10-16', 85.00, 'Pending');

COMMIT;

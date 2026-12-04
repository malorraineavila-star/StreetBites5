-- Run these SELECT statements in phpMyAdmin's SQL tab after importing the data.

-- 1. Record counts. Compare with only_02 (just 02_sample_data.sql) or with_04 (02 and 04 imported).
SELECT 'CATEGORY' AS table_name, COUNT(*) AS actual, 2 AS only_02, 4 AS with_04 FROM `CATEGORY` UNION ALL
SELECT 'ADDRESS' AS table_name, COUNT(*) AS actual, 2 AS only_02, 5 AS with_04 FROM `ADDRESS` UNION ALL
SELECT 'CUSTOMER' AS table_name, COUNT(*) AS actual, 3 AS only_02, 6 AS with_04 FROM `CUSTOMER` UNION ALL
SELECT 'ITEM' AS table_name, COUNT(*) AS actual, 2 AS only_02, 10 AS with_04 FROM `ITEM` UNION ALL
SELECT 'ORDERS' AS table_name, COUNT(*) AS actual, 3 AS only_02, 10 AS with_04 FROM `ORDERS` UNION ALL
SELECT 'ORDER_DETAILS' AS table_name, COUNT(*) AS actual, 3 AS only_02, 19 AS with_04 FROM `ORDER_DETAILS` UNION ALL
SELECT 'SHIPMENT' AS table_name, COUNT(*) AS actual, 3 AS only_02, 9 AS with_04 FROM `SHIPMENT` UNION ALL
SELECT 'PAYMENT' AS table_name, COUNT(*) AS actual, 3 AS only_02, 9 AS with_04 FROM `PAYMENT`;

-- 2. Every order total equals the sum of its subtotals (this should return no rows)
SELECT o.order_id, o.total_amount, COALESCE(SUM(d.subtotal), 0) AS details_total
FROM ORDERS o LEFT JOIN ORDER_DETAILS d ON d.order_id = o.order_id
GROUP BY o.order_id, o.total_amount
HAVING o.total_amount <> details_total;

-- 3. The raw table rebuilt from the 3NF tables with JOINs
SELECT o.order_id, i.item_name, k.category_name, c.cust_name, CONCAT(a.street, ', ', a.city) AS cust_address,
       s.ship_date, p.payment_method, p.amount, p.status AS payment_status, s.status AS shipment_status
FROM ORDERS o
JOIN CUSTOMER c ON c.cust_id = o.cust_id
JOIN ADDRESS a ON a.address_id = c.address_id
JOIN ORDER_DETAILS d ON d.order_id = o.order_id
JOIN ITEM i ON i.item_id = d.item_id
JOIN CATEGORY k ON k.category_id = i.category_id
LEFT JOIN SHIPMENT s ON s.order_id = o.order_id
LEFT JOIN PAYMENT p ON p.order_id = o.order_id
ORDER BY o.order_id, d.order_detail_id;

-- 4. Sales and collected payments: 290.00 and 205.00 with only 02; 1,945.00 and 1,510.00 with 04
SELECT (SELECT SUM(total_amount) FROM ORDERS) AS sales,
       (SELECT SUM(amount) FROM PAYMENT WHERE status = 'Paid') AS collected;

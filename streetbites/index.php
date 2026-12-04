<?php
declare(strict_types=1);
/* The Stall: StreetBites' dashboard. Numbers only; nothing is changed here. */
require __DIR__ . '/app/bootstrap.php';
Auth::guardPage();

$sales = (float) Database::scalar('SELECT COALESCE(SUM(total_amount), 0) FROM ORDERS');
$orders = (int) Database::scalar('SELECT COUNT(*) FROM ORDERS');
$collected = (float) Database::scalar("SELECT COALESCE(SUM(amount), 0) FROM PAYMENT WHERE status = 'Paid'");

$tracker = Database::all("SELECT o.order_id, o.order_date, o.total_amount, c.cust_name,
        COALESCE(s.status, 'Not shipped') AS stage,
        (SELECT COALESCE(SUM(p.amount), 0) FROM PAYMENT p WHERE p.order_id = o.order_id AND p.status = 'Paid') AS paid
    FROM ORDERS o
    JOIN CUSTOMER c ON c.cust_id = o.cust_id
    LEFT JOIN SHIPMENT s ON s.order_id = o.order_id
    ORDER BY o.order_date DESC, o.order_id DESC
    LIMIT 6");

$fame = Database::all('SELECT i.item_name, k.category_name, SUM(d.quantity) AS sold, SUM(d.subtotal) AS earned
    FROM ORDER_DETAILS d
    JOIN ITEM i ON i.item_id = d.item_id
    JOIN CATEGORY k ON k.category_id = i.category_id
    GROUP BY i.item_id, i.item_name, k.category_name
    ORDER BY sold DESC, earned DESC
    LIMIT 5');

$days = array_reverse(Database::all('SELECT order_date, COUNT(*) AS orders, SUM(total_amount) AS sales
    FROM ORDERS GROUP BY order_date ORDER BY order_date DESC LIMIT 7'));

$unpaid = Database::all("SELECT o.order_id, o.total_amount, c.cust_name, t.paid, o.total_amount - t.paid AS balance
    FROM ORDERS o
    JOIN CUSTOMER c ON c.cust_id = o.cust_id
    JOIN (SELECT order_id, (SELECT COALESCE(SUM(amount), 0) FROM PAYMENT p WHERE p.order_id = x.order_id AND p.status = 'Paid') AS paid
          FROM ORDERS x) t ON t.order_id = o.order_id
    WHERE o.total_amount > t.paid
    ORDER BY o.order_date, o.order_id");

View::page('stall', [
    'title' => 'The Stall',
    'nav' => 'stall',
    'sales' => $sales,
    'orders' => $orders,
    'collected' => $collected,
    'itemsSold' => (int) Database::scalar('SELECT COALESCE(SUM(quantity), 0) FROM ORDER_DETAILS'),
    'tracker' => $tracker,
    'fame' => $fame,
    'days' => $days,
    'unpaid' => $unpaid,
    'forms' => ['order'],
]);

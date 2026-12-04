<?php
declare(strict_types=1);
/* Shipments (SHIPMENT): one per order, Preparing -> Shipped -> Delivered. */
require __DIR__ . '/app/bootstrap.php';
Auth::guardPage();

$shipments = Database::all('SELECT s.*, c.cust_name, a.street, a.city FROM SHIPMENT s
    JOIN ORDERS o ON o.order_id = s.order_id
    JOIN CUSTOMER c ON c.cust_id = o.cust_id
    JOIN ADDRESS a ON a.address_id = c.address_id
    ORDER BY s.shipment_id DESC');
$waiting = Database::all('SELECT o.order_id, o.total_amount, c.cust_name FROM ORDERS o JOIN CUSTOMER c ON c.cust_id = o.cust_id
    WHERE NOT EXISTS (SELECT 1 FROM SHIPMENT s WHERE s.order_id = o.order_id) ORDER BY o.order_id');

View::page('shipments', ['title' => 'Shipments', 'nav' => 'shipments', 'shipments' => $shipments, 'waiting' => $waiting, 'forms' => ['shipment']]);

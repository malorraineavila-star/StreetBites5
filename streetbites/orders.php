<?php
declare(strict_types=1);
/* All orders, newest first, with a filter by shipment stage. */
require __DIR__ . '/app/bootstrap.php';
Auth::guardPage();

$stages = ['Not shipped', 'Preparing', 'Shipped', 'Delivered'];
$show = $_GET['show'] ?? 'all';
$orders = Database::all("SELECT o.order_id, o.order_date, o.total_amount, c.cust_name, a.city,
        COALESCE(s.status, 'Not shipped') AS stage,
        (SELECT COALESCE(SUM(d.quantity), 0) FROM ORDER_DETAILS d WHERE d.order_id = o.order_id) AS pieces,
        (SELECT COALESCE(SUM(p.amount), 0) FROM PAYMENT p WHERE p.order_id = o.order_id AND p.status = 'Paid') AS paid
    FROM ORDERS o
    JOIN CUSTOMER c ON c.cust_id = o.cust_id
    JOIN ADDRESS a ON a.address_id = c.address_id
    LEFT JOIN SHIPMENT s ON s.order_id = o.order_id
    ORDER BY o.order_date DESC, o.order_id DESC");

$counts = array_fill_keys($stages, 0) + ['unpaid' => 0];
foreach ($orders as $o) {
    $counts[$o['stage']]++;
    if ((float) $o['total_amount'] > (float) $o['paid']) {
        $counts['unpaid']++;
    }
}
$visible = array_values(array_filter($orders, function (array $o) use ($show): bool {
    if ($show === 'unpaid') {
        return (float) $o['total_amount'] > (float) $o['paid'];
    }
    return $show === 'all' || $o['stage'] === $show;
}));

View::page('orders', ['title' => 'Orders', 'nav' => 'orders', 'orders' => $visible, 'all' => count($orders),
    'counts' => $counts, 'stages' => $stages, 'show' => $show, 'forms' => ['order']]);

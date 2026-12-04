<?php
declare(strict_types=1);
/* One order: its items (ORDER_DETAILS), payments and shipment. */
require __DIR__ . '/app/bootstrap.php';
Auth::guardPage();

$id = Request::id();
$order = Database::one('SELECT o.*, c.cust_name, a.add_type, a.street, a.city, a.zip_code
    FROM ORDERS o
    JOIN CUSTOMER c ON c.cust_id = o.cust_id
    JOIN ADDRESS a ON a.address_id = c.address_id
    WHERE o.order_id = ?', [$id]);
if (!$order) {
    Request::flash('bad', "Order #$id does not exist.");
    Request::redirect('orders.php');
}
$details = Database::all('SELECT d.*, i.item_name, i.price, k.category_name FROM ORDER_DETAILS d
    JOIN ITEM i ON i.item_id = d.item_id JOIN CATEGORY k ON k.category_id = i.category_id
    WHERE d.order_id = ? ORDER BY d.order_detail_id', [$id]);
$payments = Database::all('SELECT * FROM PAYMENT WHERE order_id = ? ORDER BY payment_id', [$id]);
$shipment = Database::one('SELECT * FROM SHIPMENT WHERE order_id = ?', [$id]);
$paid = Orders::paid($id);
$covered = (float) Database::scalar('SELECT COALESCE(SUM(amount), 0) FROM PAYMENT WHERE order_id = ?', [$id]);

View::page('order', [
    'title' => "Order #$id",
    'nav' => 'orders',
    'order' => $order,
    'details' => $details,
    'payments' => $payments,
    'shipment' => $shipment,
    'paid' => $paid,
    'leftToPay' => (float) $order['total_amount'] - $covered,
    'locked' => Orders::lockedBecause(Orders::info($id)),
    'forms' => ['order', 'detail', 'payment', 'shipment'],
]);

<?php
declare(strict_types=1);
/* All payments (PAYMENT). Only Paid counts as collected. */
require __DIR__ . '/app/bootstrap.php';
Auth::guardPage();

$payments = Database::all('SELECT p.*, c.cust_name FROM PAYMENT p
    JOIN ORDERS o ON o.order_id = p.order_id JOIN CUSTOMER c ON c.cust_id = o.cust_id
    ORDER BY p.payment_id DESC');
$totals = ['Paid' => 0.0, 'Pending' => 0.0];
foreach ($payments as $p) {
    $totals[$p['status']] += (float) $p['amount'];
}
View::page('payments', ['title' => 'Payments', 'nav' => 'payments', 'payments' => $payments, 'totals' => $totals, 'forms' => ['payment']]);

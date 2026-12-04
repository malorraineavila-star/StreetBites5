<?php
declare(strict_types=1);
/* Customers (CUSTOMER) and the addresses they point to (ADDRESS). */
require __DIR__ . '/app/bootstrap.php';
Auth::guardPage();

$customers = Database::all('SELECT c.cust_id, c.cust_name, c.address_id, a.add_type, a.street, a.city, a.zip_code,
        (SELECT COUNT(*) FROM ORDERS o WHERE o.cust_id = c.cust_id) AS orders,
        (SELECT COALESCE(SUM(o.total_amount), 0) FROM ORDERS o WHERE o.cust_id = c.cust_id) AS spent
    FROM CUSTOMER c JOIN ADDRESS a ON a.address_id = c.address_id
    ORDER BY c.cust_id');
$addresses = Database::all("SELECT a.*,
        (SELECT GROUP_CONCAT(c.cust_name ORDER BY c.cust_name SEPARATOR ', ') FROM CUSTOMER c WHERE c.address_id = a.address_id) AS people
    FROM ADDRESS a ORDER BY a.address_id");

View::page('customers', ['title' => 'Customers', 'nav' => 'customers', 'customers' => $customers, 'addresses' => $addresses,
    'forms' => ['customer', 'address']]);

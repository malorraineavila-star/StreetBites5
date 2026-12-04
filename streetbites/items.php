<?php
declare(strict_types=1);
/* Items (ITEM) grouped by category (CATEGORY). */
require __DIR__ . '/app/bootstrap.php';
Auth::guardPage();

$categories = Database::all('SELECT k.category_id, k.category_name,
        (SELECT COUNT(*) FROM ITEM i WHERE i.category_id = k.category_id) AS items
    FROM CATEGORY k ORDER BY k.category_id');
$items = Database::all('SELECT i.item_id, i.item_name, i.category_id, i.price, k.category_name,
        (SELECT COALESCE(SUM(d.quantity), 0) FROM ORDER_DETAILS d WHERE d.item_id = i.item_id) AS sold
    FROM ITEM i JOIN CATEGORY k ON k.category_id = i.category_id
    ORDER BY k.category_id, i.item_name');

View::page('items', ['title' => 'Items', 'nav' => 'items', 'categories' => $categories, 'items' => $items, 'forms' => ['item', 'category']]);

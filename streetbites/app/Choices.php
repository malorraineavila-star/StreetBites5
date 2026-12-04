<?php
declare(strict_types=1);
defined('SB_ROOT') || exit;

/** Lists for the dropdowns in the pop-up forms: [id => label]. */
final class Choices
{
    public static function categories(): array
    {
        return array_column(Database::all('SELECT category_id, category_name FROM CATEGORY ORDER BY category_name'), 'category_name', 'category_id');
    }

    public static function addresses(): array
    {
        $list = [];
        foreach (Database::all('SELECT address_id, add_type, street, city, zip_code FROM ADDRESS ORDER BY city, street') as $a) {
            $list[$a['address_id']] = "{$a['add_type']}: {$a['street']}, {$a['city']} {$a['zip_code']}";
        }
        return $list;
    }

    public static function customers(): array
    {
        $list = [];
        foreach (Database::all('SELECT c.cust_id, c.cust_name, a.city FROM CUSTOMER c JOIN ADDRESS a ON a.address_id = c.address_id ORDER BY c.cust_name') as $c) {
            $list[$c['cust_id']] = "{$c['cust_name']} ({$c['city']})";
        }
        return $list;
    }

    /** Items with their price, for the order detail form (the price is also kept in data-price). */
    public static function items(): array
    {
        return Database::all('SELECT i.item_id, i.item_name, i.price, k.category_name FROM ITEM i
            JOIN CATEGORY k ON k.category_id = i.category_id ORDER BY k.category_name, i.item_name');
    }

    public static function orders(): array
    {
        $list = [];
        foreach (Database::all('SELECT o.order_id, o.order_date, o.total_amount, c.cust_name FROM ORDERS o
                JOIN CUSTOMER c ON c.cust_id = o.cust_id ORDER BY o.order_id DESC') as $o) {
            $list[$o['order_id']] = "#{$o['order_id']} · {$o['cust_name']} · " . Html::date($o['order_date'], 'M j') . ' · ' . Html::peso($o['total_amount']);
        }
        return $list;
    }

    /** The scrolling "now serving" strip under the menu: the latest orders. */
    public static function ticker(): array
    {
        return Database::all("SELECT o.order_id, o.total_amount, c.cust_name,
                COALESCE((SELECT s.status FROM SHIPMENT s WHERE s.order_id = o.order_id LIMIT 1), 'Not shipped') AS stage
            FROM ORDERS o JOIN CUSTOMER c ON c.cust_id = o.cust_id ORDER BY o.order_id DESC LIMIT 6");
    }
}

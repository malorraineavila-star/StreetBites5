<?php
declare(strict_types=1);
defined('SB_ROOT') || exit;

/**
 * ORDERS (order_id, cust_id, order_date, total_amount).
 * total_amount is never typed: it is the sum of the order's subtotals (see recalc()).
 */
final class Orders extends Table
{
    /** Order date and total, plus its shipment status (null when not shipped yet). */
    public static function info(int $orderId): ?array
    {
        return Database::one('SELECT o.order_id, o.order_date, o.total_amount,
                (SELECT s.status FROM SHIPMENT s WHERE s.order_id = o.order_id LIMIT 1) AS shipment_status
            FROM ORDERS o WHERE o.order_id = ?', [$orderId]);
    }

    /** Money received for an order (payments marked Paid). */
    public static function paid(int $orderId): float
    {
        return (float) Database::scalar("SELECT COALESCE(SUM(amount), 0) FROM PAYMENT WHERE order_id = ? AND status = 'Paid'", [$orderId]);
    }

    /** Items are locked once the order has left (shipment Shipped or Delivered). */
    public static function lockedBecause(?array $order): ?string
    {
        if ($order && in_array($order['shipment_status'], ['Shipped', 'Delivered'], true)) {
            return "Order #{$order['order_id']} is already " . strtolower($order['shipment_status']) . ', so its items are locked.';
        }
        return null;
    }

    /** ORDERS.total_amount = SUM(ORDER_DETAILS.subtotal). Runs inside the same transaction as the change. */
    public static function recalc(int $orderId): void
    {
        Database::run('UPDATE ORDERS SET total_amount =
            (SELECT COALESCE(SUM(subtotal), 0) FROM ORDER_DETAILS WHERE order_id = ?) WHERE order_id = ?', [$orderId, $orderId]);
    }

    public function save(Form $form): Result
    {
        $id = $form->editId();
        $customer = $form->existing('cust_id', 'Customer', 'CUSTOMER', 'cust_id');
        $date = $form->date('order_date', 'Order date');
        if ($id !== null && $date !== null) {
            // An order cannot be dated after it was paid or shipped.
            $firstPaid = Database::scalar('SELECT MIN(payment_date) FROM PAYMENT WHERE order_id = ?', [$id]);
            $firstShip = Database::scalar('SELECT MIN(ship_date) FROM SHIPMENT WHERE order_id = ?', [$id]);
            if ($firstPaid && $date > $firstPaid) {
                $form->error('order_date', 'This order has a payment dated ' . Html::date($firstPaid) . ', so it cannot be ordered after that.');
            } elseif ($firstShip && $date > $firstShip) {
                $form->error('order_date', 'This order shipped on ' . Html::date($firstShip) . ', so it cannot be ordered after that.');
            }
        }
        if ($form->failed()) {
            return Result::fix($form);
        }
        if ($id === null) {
            Database::run('INSERT INTO ORDERS (cust_id, order_date, total_amount) VALUES (?, ?, 0)', [$customer, $date]);
            $id = Database::lastId();
            return Result::done("Order #$id is open. Add its items!", "order.php?id=$id");
        }
        Database::run('UPDATE ORDERS SET cust_id = ?, order_date = ? WHERE order_id = ?', [$customer, $date, $id]);
        return Result::done("Order #$id updated.");
    }

    public function delete(Form $form): Result
    {
        $id = $form->editId() ?? 0;
        $left = [];
        foreach (['ORDER_DETAILS' => 'items', 'PAYMENT' => 'payments', 'SHIPMENT' => 'a shipment'] as $table => $word) {
            if ($this->count("SELECT COUNT(*) FROM `$table` WHERE order_id = ?", [$id]) > 0) {
                $left[] = $word;
            }
        }
        if ($left) {
            return Result::no("Order #$id still has " . implode(', ', $left) . '. Remove those first (ON DELETE RESTRICT).');
        }
        Database::run('DELETE FROM ORDERS WHERE order_id = ?', [$id]);
        return Result::done("Order #$id deleted.", 'orders.php');
    }
}

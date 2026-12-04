<?php
declare(strict_types=1);
defined('SB_ROOT') || exit;

/**
 * ORDER_DETAILS (order_detail_id, order_id, item_id, quantity, subtotal).
 * subtotal = quantity × the item's price when the line was added.
 * Every change also updates ORDERS.total_amount in the same transaction.
 */
final class OrderDetails extends Table
{
    /** New line or different item: today's price. Same item, new quantity: the price the customer was charged. */
    public static function unitPrice(int $itemId, ?array $oldLine): float
    {
        if ($oldLine && (int) $oldLine['item_id'] === $itemId && (int) $oldLine['quantity'] > 0) {
            return round((float) $oldLine['subtotal'] / (int) $oldLine['quantity'], 2);
        }
        return (float) Database::scalar('SELECT price FROM ITEM WHERE item_id = ?', [$itemId]);
    }

    public function save(Form $form): Result
    {
        $id = $form->editId();
        $orderId = $form->existing('order_id', 'Order', 'ORDERS', 'order_id');
        $itemId = $form->existing('item_id', 'Item', 'ITEM', 'item_id');
        $quantity = $form->whole('quantity', 'Quantity');
        if ($orderId === null) {
            return Result::fix($form);
        }
        $order = Orders::info($orderId);
        $oldLine = $id === null ? null : Database::one('SELECT * FROM ORDER_DETAILS WHERE order_detail_id = ?', [$id]);
        if ($id !== null && (!$oldLine || (int) $oldLine['order_id'] !== $orderId)) {
            return Result::no("That line is not part of order #$orderId.");
        }
        $locked = Orders::lockedBecause($order);
        if ($locked) {
            $form->error('item_id', $locked);
        } elseif ($itemId !== null && $this->count('SELECT COUNT(*) FROM ORDER_DETAILS
                WHERE order_id = ? AND item_id = ? AND order_detail_id <> ?', [$orderId, $itemId, $id ?? 0]) > 0) {
            $form->error('item_id', 'This item is already in the order. Change that line\'s quantity instead.');
        }
        if ($form->failed()) {
            return Result::fix($form);
        }
        $subtotal = round($quantity * self::unitPrice($itemId, $oldLine), 2);
        $otherLines = (float) Database::scalar('SELECT COALESCE(SUM(subtotal), 0) FROM ORDER_DETAILS
            WHERE order_id = ? AND order_detail_id <> ?', [$orderId, $id ?? 0]);
        $paid = Orders::paid($orderId);
        if ($otherLines + $subtotal < $paid) {
            $form->error('quantity', Html::peso($paid) . ' is already paid for this order, so the total cannot go below that.');
            return Result::fix($form);
        }
        Database::transaction(function () use ($id, $orderId, $itemId, $quantity, $subtotal): void {
            if ($id === null) {
                Database::run('INSERT INTO ORDER_DETAILS (order_id, item_id, quantity, subtotal) VALUES (?, ?, ?, ?)',
                    [$orderId, $itemId, $quantity, $subtotal]);
            } else {
                Database::run('UPDATE ORDER_DETAILS SET item_id = ?, quantity = ?, subtotal = ? WHERE order_detail_id = ?',
                    [$itemId, $quantity, $subtotal, $id]);
            }
            Orders::recalc($orderId);
        });
        $item = Database::scalar('SELECT item_name FROM ITEM WHERE item_id = ?', [$itemId]);
        return Result::done("$quantity × $item = " . Html::peso($subtotal) . '. Order total updated.');
    }

    public function delete(Form $form): Result
    {
        $line = Database::one('SELECT d.*, i.item_name FROM ORDER_DETAILS d JOIN ITEM i ON i.item_id = d.item_id
            WHERE d.order_detail_id = ?', [$form->editId() ?? 0]);
        if (!$line) {
            return Result::no('That line was already removed.');
        }
        $order = Orders::info((int) $line['order_id']);
        $locked = Orders::lockedBecause($order);
        if ($locked) {
            return Result::no($locked);
        }
        $paid = Orders::paid((int) $line['order_id']);
        if ((float) $order['total_amount'] - (float) $line['subtotal'] < $paid) {
            return Result::no(Html::peso($paid) . ' is already paid for this order, so this item cannot be removed.');
        }
        Database::transaction(function () use ($line): void {
            Database::run('DELETE FROM ORDER_DETAILS WHERE order_detail_id = ?', [$line['order_detail_id']]);
            Orders::recalc((int) $line['order_id']);
        });
        return Result::done("{$line['item_name']} removed from order #{$line['order_id']}.");
    }
}

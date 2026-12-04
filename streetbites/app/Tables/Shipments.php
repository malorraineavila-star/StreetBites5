<?php
declare(strict_types=1);
defined('SB_ROOT') || exit;

/** SHIPMENT (shipment_id, order_id, ship_date, delivery_date, status, tracking_no). One per order. */
final class Shipments extends Table
{
    public const STATUSES = ['Preparing', 'Shipped', 'Delivered'];

    public function save(Form $form): Result
    {
        $id = $form->editId();
        $orderId = $form->existing('order_id', 'Order', 'ORDERS', 'order_id');
        $status = $form->choice('status', 'Status', self::STATUSES);
        $shipDate = $form->date('ship_date', 'Ship date', false);
        $deliveryDate = $form->date('delivery_date', 'Delivery date', false);
        $tracking = $form->text('tracking_no', 'Tracking no.', 20, false);

        if ($orderId !== null) {
            $order = Orders::info($orderId);
            $other = Database::scalar('SELECT shipment_id FROM SHIPMENT WHERE order_id = ? AND shipment_id <> ?', [$orderId, $id ?? 0]);
            if ($other !== null) {
                $form->error('order_id', "Order #$orderId already has shipment #$other. Update that one instead.");
            } elseif ($this->count('SELECT COUNT(*) FROM ORDER_DETAILS WHERE order_id = ?', [$orderId]) === 0) {
                $form->error('order_id', "Order #$orderId has no items yet. Add its items first.");
            }
            if ($shipDate !== null && $shipDate < $order['order_date']) {
                $form->error('ship_date', 'The order was placed on ' . Html::date($order['order_date']) . ', so it cannot ship earlier.');
            }
        }
        if ($status === 'Preparing' && $shipDate !== null) {
            $form->error('ship_date', 'Still Preparing means it has not left yet, so leave the ship date empty.');
        }
        if (in_array($status, ['Shipped', 'Delivered'], true) && $shipDate === null && !$form->has('ship_date')) {
            $form->error('ship_date', "A $status order needs its ship date.");
        }
        if ($status === 'Delivered' && $deliveryDate === null && !$form->has('delivery_date')) {
            $form->error('delivery_date', 'A Delivered order needs its delivery date.');
        }
        if ($status !== null && $status !== 'Delivered' && $deliveryDate !== null) {
            $form->error('delivery_date', 'Only Delivered orders have a delivery date.');
        }
        if ($shipDate !== null && $deliveryDate !== null && $deliveryDate < $shipDate) {
            $form->error('delivery_date', 'It cannot arrive before it shipped.');
        }
        if ($tracking !== null && $this->taken('SHIPMENT', 'tracking_no', 'shipment_id', $tracking, $id)) {
            $form->error('tracking_no', "Tracking no. $tracking is already used.");
        }
        if ($form->failed()) {
            return Result::fix($form);
        }
        $values = [$orderId, $shipDate, $deliveryDate, $status, $tracking];
        if ($id === null) {
            Database::run('INSERT INTO SHIPMENT (order_id, ship_date, delivery_date, status, tracking_no) VALUES (?, ?, ?, ?, ?)', $values);
        } else {
            Database::run('UPDATE SHIPMENT SET order_id = ?, ship_date = ?, delivery_date = ?, status = ?, tracking_no = ? WHERE shipment_id = ?',
                array_merge($values, [$id]));
        }
        return Result::done("Order #$orderId is now: $status.");
    }

    public function delete(Form $form): Result
    {
        Database::run('DELETE FROM SHIPMENT WHERE shipment_id = ?', [$form->editId() ?? 0]);
        return Result::done('Shipment deleted.');
    }
}

<?php
declare(strict_types=1);
defined('SB_ROOT') || exit;

/** PAYMENT (payment_id, order_id, payment_method, payment_date, amount, status). Only Paid counts as collected. */
final class Payments extends Table
{
    public const METHODS = ['Cash', 'GCash', 'Maya', 'Card'];
    public const STATUSES = ['Pending', 'Paid'];

    public function save(Form $form): Result
    {
        $id = $form->editId();
        $orderId = $form->existing('order_id', 'Order', 'ORDERS', 'order_id');
        $method = $form->choice('payment_method', 'Payment method', self::METHODS);
        $status = $form->choice('status', 'Status', self::STATUSES);
        $amount = $form->money('amount', 'Amount');
        $date = $form->date('payment_date', 'Payment date', false);
        if ($status === 'Paid' && $date === null && !$form->has('payment_date')) {
            $form->error('payment_date', 'A Paid payment needs the date it was paid.');
        }
        if ($orderId !== null) {
            $order = Orders::info($orderId);
            if ($date !== null && $date < $order['order_date']) {
                $form->error('payment_date', 'Order #' . $orderId . ' was placed on ' . Html::date($order['order_date']) . ', so it cannot be paid earlier.');
            }
            if ($amount !== null && !$form->has('amount')) {
                // Paid and pending payments together cannot go over the order total.
                $others = (float) Database::scalar('SELECT COALESCE(SUM(amount), 0) FROM PAYMENT WHERE order_id = ? AND payment_id <> ?', [$orderId, $id ?? 0]);
                $left = (float) $order['total_amount'] - $others;
                if ((float) $amount > $left + 0.001) {
                    $form->error('amount', 'Only ' . Html::peso(max($left, 0)) . ' of the ' . Html::peso($order['total_amount']) . ' total is left to pay.');
                }
            }
        }
        if ($form->failed()) {
            return Result::fix($form);
        }
        $values = [$orderId, $method, $date, $amount, $status];
        if ($id === null) {
            Database::run('INSERT INTO PAYMENT (order_id, payment_method, payment_date, amount, status) VALUES (?, ?, ?, ?, ?)', $values);
        } else {
            Database::run('UPDATE PAYMENT SET order_id = ?, payment_method = ?, payment_date = ?, amount = ?, status = ? WHERE payment_id = ?',
                array_merge($values, [$id]));
        }
        return Result::done(Html::peso($amount) . " $method payment saved as $status.");
    }

    public function delete(Form $form): Result
    {
        Database::run('DELETE FROM PAYMENT WHERE payment_id = ?', [$form->editId() ?? 0]);
        return Result::done('Payment deleted.');
    }
}

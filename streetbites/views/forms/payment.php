<?php defined('SB_ROOT') || exit; /* Pop-up form: PAYMENT. */ ?>
<template id="form-payment">
    <form class="sticker-form" method="post" action="save.php">
        <?= Field::hidden('payment.save') ?>
        <?= Field::select('order_id', 'Order', Choices::orders(), ['required' => true, 'wide' => true]) ?>
        <?= Field::select('payment_method', 'Method', array_combine(Payments::METHODS, Payments::METHODS), ['required' => true]) ?>
        <?= Field::select('status', 'Status', array_combine(Payments::STATUSES, Payments::STATUSES), ['required' => true]) ?>
        <?= Field::input('amount', 'Amount (₱)', ['required' => true, 'inputmode' => 'decimal', 'placeholder' => '85.00']) ?>
        <?= Field::input('payment_date', 'Payment date', ['type' => 'date', 'hint' => 'Needed when Paid.']) ?>
        <div class="form-buttons"><button class="btn btn-pink" type="submit">Save payment</button><button class="btn btn-white" type="button" data-close>Cancel</button></div>
    </form>
</template>

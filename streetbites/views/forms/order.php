<?php defined('SB_ROOT') || exit; /* Pop-up form: ORDERS. The total is not typed; it comes from the order details. */ ?>
<template id="form-order">
    <form class="sticker-form" method="post" action="save.php">
        <?= Field::hidden('order.save') ?>
        <?= Field::select('cust_id', 'Customer', Choices::customers(), ['required' => true, 'wide' => true, 'hint' => 'New customer? Add them on the Customers page first.']) ?>
        <?= Field::input('order_date', 'Order date', ['type' => 'date', 'required' => true]) ?>
        <div class="form-buttons"><button class="btn btn-pink" type="submit">Save order</button><button class="btn btn-white" type="button" data-close>Cancel</button></div>
    </form>
</template>

<?php defined('SB_ROOT') || exit; /* Pop-up form: SHIPMENT. */ ?>
<template id="form-shipment">
    <form class="sticker-form" method="post" action="save.php">
        <?= Field::hidden('shipment.save') ?>
        <?= Field::select('order_id', 'Order', Choices::orders(), ['required' => true, 'wide' => true]) ?>
        <?= Field::select('status', 'Status', array_combine(Shipments::STATUSES, Shipments::STATUSES), ['required' => true]) ?>
        <?= Field::input('tracking_no', 'Tracking no.', ['max' => 20, 'placeholder' => 'TRK010']) ?>
        <?= Field::input('ship_date', 'Ship date', ['type' => 'date', 'hint' => 'Empty while Preparing.']) ?>
        <?= Field::input('delivery_date', 'Delivery date', ['type' => 'date', 'hint' => 'Only when Delivered.']) ?>
        <div class="form-buttons"><button class="btn btn-pink" type="submit">Save shipment</button><button class="btn btn-white" type="button" data-close>Cancel</button></div>
    </form>
</template>

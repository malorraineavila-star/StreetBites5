<?php defined('SB_ROOT') || exit; /* Pop-up form: CUSTOMER. Choosing "+ New address" shows the ADDRESS fields too. */ ?>
<template id="form-customer">
    <form class="sticker-form" method="post" action="save.php">
        <?= Field::hidden('customer.save') ?>
        <?= Field::input('cust_name', 'Customer name', ['required' => true, 'max' => 80, 'wide' => true]) ?>
        <?= Field::select('address_id', 'Address', Choices::addresses(), ['required' => true, 'wide' => true,
            'extra' => '<option value="new">+ New address…</option>', 'hint' => 'Family members can share one address.']) ?>
        <fieldset class="new-address" data-new-address hidden>
            <legend>New address</legend>
            <?= Field::select('add_type', 'Type', array_combine(Addresses::TYPES, Addresses::TYPES), ['required' => true]) ?>
            <?= Field::input('zip_code', 'ZIP code', ['required' => true, 'max' => 4, 'inputmode' => 'numeric', 'placeholder' => '4116']) ?>
            <?= Field::input('street', 'Street', ['required' => true, 'max' => 100, 'wide' => true, 'placeholder' => 'Main St 123']) ?>
            <?= Field::input('city', 'City', ['required' => true, 'max' => 60, 'wide' => true, 'placeholder' => 'Carmona']) ?>
        </fieldset>
        <div class="form-buttons"><button class="btn btn-pink" type="submit">Save customer</button><button class="btn btn-white" type="button" data-close>Cancel</button></div>
    </form>
</template>

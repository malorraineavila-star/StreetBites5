<?php defined('SB_ROOT') || exit; /* Pop-up form: ADDRESS. */ ?>
<template id="form-address">
    <form class="sticker-form" method="post" action="save.php">
        <?= Field::hidden('address.save') ?>
        <?= Field::select('add_type', 'Type', array_combine(Addresses::TYPES, Addresses::TYPES), ['required' => true]) ?>
        <?= Field::input('zip_code', 'ZIP code', ['required' => true, 'max' => 4, 'inputmode' => 'numeric', 'placeholder' => '4116']) ?>
        <?= Field::input('street', 'Street', ['required' => true, 'max' => 100, 'wide' => true, 'placeholder' => 'Main St 123']) ?>
        <?= Field::input('city', 'City', ['required' => true, 'max' => 60, 'wide' => true, 'placeholder' => 'Carmona']) ?>
        <div class="form-buttons"><button class="btn btn-pink" type="submit">Save address</button><button class="btn btn-white" type="button" data-close>Cancel</button></div>
    </form>
</template>

<?php defined('SB_ROOT') || exit; /* Pop-up form: ITEM. */ ?>
<template id="form-item">
    <form class="sticker-form" method="post" action="save.php">
        <?= Field::hidden('item.save') ?>
        <?= Field::input('item_name', 'Item name', ['required' => true, 'max' => 80, 'wide' => true]) ?>
        <?= Field::select('category_id', 'Category', Choices::categories(), ['required' => true]) ?>
        <?= Field::input('price', 'Price (₱)', ['required' => true, 'inputmode' => 'decimal', 'placeholder' => '85.00']) ?>
        <div class="form-buttons"><button class="btn btn-pink" type="submit">Save item</button><button class="btn btn-white" type="button" data-close>Cancel</button></div>
    </form>
</template>

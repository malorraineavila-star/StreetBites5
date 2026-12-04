<?php defined('SB_ROOT') || exit; /* Pop-up form: ORDER_DETAILS (one item in an order). */
$itemOptions = '';
foreach (Choices::items() as $i) {
    $itemOptions .= '<option value="' . (int) $i['item_id'] . '" data-price="' . Html::e($i['price']) . '">'
        . Html::e($i['item_name'] . ' — ' . Html::peso($i['price']) . ' (' . $i['category_name'] . ')') . '</option>';
}
?>
<template id="form-detail">
    <form class="sticker-form" method="post" action="save.php">
        <?= Field::hidden('detail.save', ['order_id']) ?>
        <?= Field::select('item_id', 'Item', [], ['required' => true, 'wide' => true, 'extra' => $itemOptions]) ?>
        <?= Field::input('quantity', 'Quantity', ['type' => 'number', 'min' => 1, 'step' => 1, 'required' => true]) ?>
        <div class="field"><span class="field-label">Subtotal</span><output class="live-subtotal" data-subtotal>₱0.00</output>
            <small class="field-hint">Changing only the quantity keeps the price this order was charged.</small></div>
        <div class="form-buttons"><button class="btn btn-pink" type="submit">Save item</button><button class="btn btn-white" type="button" data-close>Cancel</button></div>
    </form>
</template>

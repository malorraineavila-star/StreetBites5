<?php
defined('SB_ROOT') || exit;
$admin = Auth::check();
$colors = ['yellow', 'pink', 'teal', 'orange'];
$colorOf = [];
foreach ($categories as $n => $k) {
    $colorOf[$k['category_id']] = $colors[$n % count($colors)];
}
?>
<section class="headline">
    <div>
        <h1 class="mega">Items</h1>
        <p class="lead">Today's prices. Old orders keep the subtotal they were charged.</p>
    </div>
    <?php if ($admin): ?>
        <div class="head-buttons">
            <button class="btn btn-white btn-big" data-form="category" data-title="New category">+ Category</button>
            <button class="btn btn-pink btn-big" data-form="item" data-title="New item">+ Item</button>
        </div>
    <?php endif; ?>
</section>

<div class="filters">
    <div class="cat-stickers" aria-label="Categories">
        <?php foreach ($categories as $k): ?>
            <span class="cat-sticker cat-<?= $colorOf[$k['category_id']] ?>">
                <?= Html::e($k['category_name']) ?> <b><?= (int) $k['items'] ?></b>
                <?php if ($admin): ?>
                    <button class="tool" data-form="category" data-title="Rename category"
                            data-record="<?= Html::record(['id' => $k['category_id'], 'category_name' => $k['category_name']]) ?>" aria-label="Rename <?= Html::e($k['category_name']) ?>">✎</button>
                    <?php if ((int) $k['items'] === 0): ?>
                        <button class="tool tool-red" data-delete="category" data-id="<?= (int) $k['category_id'] ?>"
                                data-question="Delete the category <?= Html::e($k['category_name']) ?>?" aria-label="Delete <?= Html::e($k['category_name']) ?>">×</button>
                    <?php endif; ?>
                <?php endif; ?>
            </span>
        <?php endforeach; ?>
    </div>
    <input class="search" type="search" placeholder="Search items…" aria-label="Search items" data-filter="#item-grid">
</div>

<div class="item-grid" id="item-grid">
    <?php foreach ($items as $n => $i): ?>
        <article class="item-card" data-text="<?= Html::e(strtolower($i['item_name'] . ' ' . $i['category_name'])) ?>">
            <span class="cat-sticker cat-<?= $colorOf[$i['category_id']] ?> small"><?= Html::e($i['category_name']) ?></span>
            <h2 class="item-name"><?= Html::e($i['item_name']) ?></h2>
            <p class="muted"><?= (int) $i['sold'] ?> sold so far</p>
            <span class="price-tag"><?= Html::e(Html::peso($i['price'])) ?></span>
            <?php if ($admin): ?>
                <div class="tools">
                    <button class="tool" data-form="item" data-title="Edit item"
                            data-record="<?= Html::record(['id' => $i['item_id'], 'item_name' => $i['item_name'], 'category_id' => $i['category_id'], 'price' => $i['price']]) ?>">Edit</button>
                    <?php if ((int) $i['sold'] === 0): ?>
                        <button class="tool tool-red" data-delete="item" data-id="<?= (int) $i['item_id'] ?>" data-question="Delete <?= Html::e($i['item_name']) ?>?">Delete</button>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </article>
    <?php endforeach; ?>
</div>
<p class="empty" data-empty="#item-grid"<?= $items ? ' hidden' : '' ?>>No items found.</p>

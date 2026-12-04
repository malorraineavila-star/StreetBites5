<?php
defined('SB_ROOT') || exit;
$admin = Auth::check();
?>
<section class="headline">
    <div>
        <h1 class="mega">Customers</h1>
        <p class="lead">Each customer points to one address (CUSTOMER.address_id). People in one house share it.</p>
    </div>
    <?php if ($admin): ?>
        <div class="head-buttons">
            <button class="btn btn-white btn-big" data-form="address" data-title="New address" data-record="<?= Html::record(['add_type' => 'Home']) ?>">+ Address</button>
            <button class="btn btn-pink btn-big" data-form="customer" data-title="New customer">+ Customer</button>
        </div>
    <?php endif; ?>
</section>

<div class="filters">
    <span></span>
    <input class="search" type="search" placeholder="Search customers…" aria-label="Search customers" data-filter="#badges">
</div>

<div class="badges" id="badges">
    <?php foreach ($customers as $c): ?>
        <article class="name-badge" data-text="<?= Html::e(strtolower($c['cust_name'] . ' ' . $c['city'] . ' ' . $c['street'])) ?>">
            <header><b>HELLO</b> my name is</header>
            <h2 class="badge-name"><?= Html::e($c['cust_name']) ?></h2>
            <p class="badge-address"><span class="type"><?= Html::e($c['add_type']) ?></span> <?= Html::e($c['street']) ?>, <?= Html::e($c['city']) ?> <?= Html::e($c['zip_code']) ?></p>
            <p class="badge-stats"><b><?= Html::e(Html::plural((int) $c['orders'], 'order', 'orders')) ?></b> · <?= Html::e(Html::peso($c['spent'])) ?> total</p>
            <?php if ($admin): ?>
                <div class="tools">
                    <button class="tool" data-form="customer" data-title="Edit customer"
                            data-record="<?= Html::record(['id' => $c['cust_id'], 'cust_name' => $c['cust_name'], 'address_id' => $c['address_id']]) ?>">Edit</button>
                    <?php if ((int) $c['orders'] === 0): ?>
                        <button class="tool tool-red" data-delete="customer" data-id="<?= (int) $c['cust_id'] ?>" data-question="Delete <?= Html::e($c['cust_name']) ?>?">Delete</button>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </article>
    <?php endforeach; ?>
</div>
<p class="empty" data-empty="#badges"<?= $customers ? ' hidden' : '' ?>>No customers found.</p>

<section class="panel">
    <header class="panel-head"><h2 class="panel-title">Addresses</h2><span class="muted">kept in their own table, so a street is typed once (3NF)</span></header>
    <div class="table-scroll">
        <table class="chunky">
            <thead><tr><th scope="col">Type</th><th scope="col">Street</th><th scope="col">City</th><th scope="col">ZIP</th><th scope="col">Who lives here</th>
                <?php if ($admin): ?><th scope="col"><span class="sr-only">Change</span></th><?php endif; ?></tr></thead>
            <tbody>
            <?php foreach ($addresses as $a): ?>
                <tr>
                    <td><?= Html::badge($a['add_type']) ?></td>
                    <td><?= Html::e($a['street']) ?></td>
                    <td><?= Html::e($a['city']) ?></td>
                    <td><?= Html::e($a['zip_code']) ?></td>
                    <td><?= Html::e($a['people'] ?? '—') ?></td>
                    <?php if ($admin): ?>
                        <td class="tools">
                            <button class="tool" data-form="address" data-title="Edit address"
                                    data-record="<?= Html::record(['id' => $a['address_id'], 'add_type' => $a['add_type'], 'street' => $a['street'], 'city' => $a['city'], 'zip_code' => $a['zip_code']]) ?>">Edit</button>
                            <?php if ($a['people'] === null): ?>
                                <button class="tool tool-red" data-delete="address" data-id="<?= (int) $a['address_id'] ?>" data-question="Delete the address <?= Html::e($a['street']) ?>?">Delete</button>
                            <?php endif; ?>
                        </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

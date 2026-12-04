<?php
declare(strict_types=1);
defined('SB_ROOT') || exit;

/** ITEM (item_id, item_name, category_id, price) – today's price. Old orders keep their own subtotal. */
final class Items extends Table
{
    public function save(Form $form): Result
    {
        $id = $form->editId();
        $name = $form->text('item_name', 'Item name', 80);
        $category = $form->existing('category_id', 'Category', 'CATEGORY', 'category_id');
        $price = $form->money('price', 'Price');
        if ($name !== null && $this->taken('ITEM', 'item_name', 'item_id', $name, $id)) {
            $form->error('item_name', "\"$name\" is already on the list.");
        }
        if ($form->failed()) {
            return Result::fix($form);
        }
        if ($id === null) {
            Database::run('INSERT INTO ITEM (item_name, category_id, price) VALUES (?, ?, ?)', [$name, $category, $price]);
        } else {
            Database::run('UPDATE ITEM SET item_name = ?, category_id = ?, price = ? WHERE item_id = ?', [$name, $category, $price, $id]);
        }
        return Result::done("$name now costs " . Html::peso($price) . '.');
    }

    public function delete(Form $form): Result
    {
        $id = $form->editId() ?? 0;
        $orders = $this->count('SELECT COUNT(DISTINCT order_id) FROM ORDER_DETAILS WHERE item_id = ?', [$id]);
        if ($orders > 0) {
            return Result::no('This item is in ' . Html::plural($orders, 'order', 'orders') . ', so it cannot be deleted. Rename it or change its price instead.');
        }
        Database::run('DELETE FROM ITEM WHERE item_id = ?', [$id]);
        return Result::done('Item deleted.');
    }
}

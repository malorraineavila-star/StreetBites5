<?php
declare(strict_types=1);
defined('SB_ROOT') || exit;

/** CATEGORY (category_id, category_name) */
final class Categories extends Table
{
    public function save(Form $form): Result
    {
        $id = $form->editId();
        $name = $form->text('category_name', 'Category name', 50);
        if ($name !== null && $this->taken('CATEGORY', 'category_name', 'category_id', $name, $id)) {
            $form->error('category_name', "There is already a \"$name\" category.");
        }
        if ($form->failed()) {
            return Result::fix($form);
        }
        if ($id === null) {
            Database::run('INSERT INTO CATEGORY (category_name) VALUES (?)', [$name]);
        } else {
            Database::run('UPDATE CATEGORY SET category_name = ? WHERE category_id = ?', [$name, $id]);
        }
        return Result::done("Category \"$name\" saved.");
    }

    public function delete(Form $form): Result
    {
        $id = $form->editId() ?? 0;
        $items = $this->count('SELECT COUNT(*) FROM ITEM WHERE category_id = ?', [$id]);
        if ($items > 0) {
            return Result::no('This category still has ' . Html::plural($items, 'item', 'items') . '. Move or delete them first.');
        }
        Database::run('DELETE FROM CATEGORY WHERE category_id = ?', [$id]);
        return Result::done('Category deleted.');
    }
}

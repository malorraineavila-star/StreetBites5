<?php defined('SB_ROOT') || exit; /* Pop-up form: CATEGORY. */ ?>
<template id="form-category">
    <form class="sticker-form" method="post" action="save.php">
        <?= Field::hidden('category.save') ?>
        <?= Field::input('category_name', 'Category name', ['required' => true, 'max' => 50, 'wide' => true]) ?>
        <div class="form-buttons"><button class="btn btn-pink" type="submit">Save category</button><button class="btn btn-white" type="button" data-close>Cancel</button></div>
    </form>
</template>

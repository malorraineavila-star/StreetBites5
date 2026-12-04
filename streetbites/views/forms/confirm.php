<?php defined('SB_ROOT') || exit; /* "Are you sure?" pop-up for every Delete button. */ ?>
<template id="form-confirm">
    <form class="sticker-form" method="post" action="save.php">
        <?= Field::hidden('') ?>
        <p class="confirm-question"></p>
        <div class="form-buttons"><button class="btn btn-red" type="submit">Yes, delete</button><button class="btn btn-white" type="button" data-close>No, keep it</button></div>
    </form>
</template>

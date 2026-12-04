<?php defined('SB_ROOT') || exit; ?>
<section class="sticker-card bare-card">
    <span class="tape">Staff only</span>
    <h1 class="mega">Street<span>Bites</span></h1>
    <p class="lead">Admin login: add orders, take payments, ship food.</p>
    <?php if ($flash): ?><p class="toast toast-<?= Html::e($flash['type']) ?>"><?= Html::e($flash['text']) ?></p><?php endif; ?>
    <?php if ($problem): ?><p class="toast toast-bad" role="alert"><?= Html::e($problem) ?></p><?php endif; ?>
    <form method="post" class="login-form">
        <input type="hidden" name="_token" value="<?= Html::e(Auth::token()) ?>">
        <label for="username">Username</label>
        <input id="username" name="username" value="<?= Html::e($username) ?>" autocomplete="username" required>
        <label for="password">Password</label>
        <input id="password" name="password" type="password" autocomplete="current-password" required>
        <label class="peek"><input type="checkbox" data-show-password="#password"> Show password</label>
        <button class="btn btn-pink btn-big" type="submit">Log in</button>
    </form>
    <p class="small-print"><a href="index.php">← Back to the stall</a> · guests can look around without logging in.
        <?php if ($demo): ?><br>Demo on this computer: <b>admin</b> / <b><?= Html::e($demo) ?></b><?php endif; ?></p>
</section>

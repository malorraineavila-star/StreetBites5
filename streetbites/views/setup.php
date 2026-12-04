<?php defined('SB_ROOT') || exit; ?>
<section class="sticker-card bare-card">
    <span class="tape">Setup</span>
    <h1 class="mega">Admin password</h1>
    <?php if ($locked): ?>
        <p>An admin password is already set in config.php, so this page is off. To change it, empty <code>admin_hash</code> in config.php first.</p>
    <?php elseif ($line): ?>
        <p>Paste this line into <code>config.php</code> in place of the empty <code>admin_hash</code> line:</p>
        <textarea readonly rows="3" onclick="this.select()"><?= Html::e($line) ?></textarea>
        <p class="small-print">Only this hash is stored (password_hash), never the password itself.</p>
    <?php else: ?>
        <p class="lead">Choose the admin password. This page only shows its hash; nothing is saved.</p>
        <?php if ($problem): ?><p class="toast toast-bad" role="alert"><?= Html::e($problem) ?></p><?php endif; ?>
        <form method="post" class="login-form">
            <input type="hidden" name="_token" value="<?= Html::e(Auth::token()) ?>">
            <label for="password">New password</label>
            <input id="password" name="password" type="password" minlength="8" autocomplete="new-password" required>
            <label for="repeat">Same password again</label>
            <input id="repeat" name="repeat" type="password" minlength="8" autocomplete="new-password" required>
            <label class="peek"><input type="checkbox" data-show-password="#password, #repeat"> Show passwords</label>
            <button class="btn btn-pink btn-big" type="submit">Make the hash</button>
        </form>
    <?php endif; ?>
    <p class="small-print"><a href="login.php">← Admin login</a></p>
</section>

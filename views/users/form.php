<?php
// -- views/users/form.php --
// Super Admin adds Admin accounts.
// Admin adds Regular User accounts.

$form_title = ($_SESSION['role'] === 'super_admin') ? 'Add New Admin' : 'Add New User';

ob_start();
?>
<div class="header-action">
    <h1><?= escape($form_title) ?></h1>
    <a href="?action=users" class="btn btn-secondary">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
        Back
    </a>
</div>

<div class="card form-card">
    <form action="?action=users_store" method="POST" class="form">
        <input type="hidden" name="csrf_token" value="<?= generate_csrf() ?>">

        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" placeholder="Enter a unique username" required autocomplete="off">
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Enter a strong password" required autocomplete="new-password">
        </div>

        <!-- Role is determined by who is creating the user -->
        <?php if ($_SESSION['role'] === 'super_admin'): ?>
            <input type="hidden" name="role" value="admin">
        <?php elseif ($_SESSION['role'] === 'admin'): ?>
            <input type="hidden" name="role" value="regular">
        <?php endif; ?>

        <button type="submit" class="btn btn-primary btn-full"><?= escape($form_title) ?></button>
    </form>
</div>
<?php 
$content = ob_get_clean(); 
require __DIR__ . '/../layout.php'; 
?>

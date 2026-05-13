<?php ob_start(); ?>
<div class="login-wrapper">
    <div class="card login-card">
        <div class="card-header">
            <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="url(#g)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="margin-bottom:14px">
                <defs><linearGradient id="g" x1="0%" y1="0%" x2="100%" y2="100%"><stop offset="0%" stop-color="#30d158"/><stop offset="100%" stop-color="#0a84ff"/></linearGradient></defs>
                <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
            <h2>Create Account</h2>
            <p>Join the inventory management system</p>
        </div>
        <form action="?action=signup_process" method="POST" class="form">
            <input type="hidden" name="csrf_token" value="<?= generate_csrf() ?>">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" placeholder="Choose a unique username" required autofocus autocomplete="username">
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Create a strong password" required autocomplete="new-password">
            </div>
            <div class="form-group">
                <label for="confirm_password">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password" placeholder="Repeat your password" required autocomplete="new-password">
            </div>
            <button type="submit" class="btn btn-success btn-full">Sign Up</button>
            <div style="margin-top:20px; font-size:.85rem; color:var(--text-tertiary)">
                Already have an account? <a href="?action=login" style="color:var(--accent-blue); text-decoration:none">Sign In</a>
            </div>
        </form>
    </div>
</div>
<?php $content = ob_get_clean(); require __DIR__ . '/layout.php'; ?>

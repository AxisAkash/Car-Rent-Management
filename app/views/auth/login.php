<section class="auth-section">
    <div class="nv-container auth-grid">
        <div class="auth-panel reveal">
            <p class="eyebrow">Member access</p>
            <h1>Welcome back to Nordvale.</h1>
            <p>Login to reserve vehicles, finalize invoices, manage payments, or open the admin dashboard.</p>
            <div class="auth-note">
                <strong>Demo Admin</strong><span>admin@carrent.test / Admin@12345</span>
                <strong>Demo Member</strong><span>member@carrent.test / Member@12345</span>
            </div>
        </div>
        <form class="form-card reveal" method="POST" action="<?= url('/login') ?>">
            <?= Csrf::field() ?>
            <h2>Login</h2>
            <div class="form-group">
                <label class="label">Email address</label>
                <input class="input" type="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" placeholder="you@example.com" required>
                <?php if (!empty($errors['email'])): ?><small class="error-text"><?= e($errors['email']) ?></small><?php endif; ?>
            </div>
            <div class="form-group">
                <label class="label">Password</label>
                <input class="input" type="password" name="password" placeholder="Minimum 8 characters" required>
                <?php if (!empty($errors['password'])): ?><small class="error-text"><?= e($errors['password']) ?></small><?php endif; ?>
            </div>
            <label class="check-row"><input type="checkbox" name="remember" value="1"> <span>Remember this device</span></label>
            <button class="nv-btn nv-btn-primary full-btn" type="submit">Login securely</button>
            <p class="form-footer-text">New here? <a href="<?= url('/register') ?>">Create a member account</a></p>
        </form>
    </div>
</section>

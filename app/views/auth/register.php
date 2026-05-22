<section class="auth-section">
    <div class="nv-container auth-grid">
        <div class="auth-panel reveal">
            <p class="eyebrow">Create account</p>
            <h1>Join a refined rental platform.</h1>
            <p>Register as a member to book vehicles, or as admin for project demonstration and management access.</p>
            <ul class="clean-list">
                <li>Secure password hashing with PHP password_hash()</li>
                <li>Server-side validation before database insert</li>
                <li>Role-based session and navigation after signup</li>
            </ul>
        </div>

        <form class="form-card reveal" method="POST" action="<?= url('/register') ?>" id="registerForm" novalidate>
            <?= Csrf::field() ?>
            <h2>Registration</h2>

            <?php if (!empty($errors['database'])): ?>
                <div class="alert alert-error"><?= e($errors['database']) ?></div>
            <?php endif; ?>

            <div class="form-grid-2">
                <div class="form-group">
                    <label class="label" for="name">Full name</label>
                    <input id="name" class="input" name="name" value="<?= e($old['name'] ?? '') ?>" data-required data-label="Full name" autocomplete="name">
                    <small class="js-error error-text"><?= e($errors['name'] ?? '') ?></small>
                </div>

                <div class="form-group">
                    <label class="label" for="email">Email</label>
                    <input id="email" class="input" type="email" name="email" value="<?= e($old['email'] ?? '') ?>" data-required data-label="Email" autocomplete="email">
                    <small class="js-error error-text"><?= e($errors['email'] ?? '') ?></small>
                </div>

                <div class="form-group">
                    <label class="label" for="password">Password</label>
                    <input id="password" class="input" type="password" name="password" data-required data-label="Password" minlength="8" autocomplete="new-password">
                    <div class="password-meter" aria-hidden="true"><span></span></div>
                    <small class="password-hint">Use at least 8 characters with letters and numbers.</small>
                    <small class="js-error error-text"><?= e($errors['password'] ?? '') ?></small>
                </div>

                <div class="form-group">
                    <label class="label" for="password_confirmation">Confirm password</label>
                    <input id="password_confirmation" class="input" type="password" name="password_confirmation" data-required data-label="Confirm password" minlength="8" autocomplete="new-password">
                    <small class="js-error error-text"><?= e($errors['password_confirmation'] ?? '') ?></small>
                </div>

                <div class="form-group">
                    <label class="label" for="role">Role</label>
                    <select id="role" class="select" name="role">
                        <option value="member" <?= ($old['role'] ?? 'member') === 'member' ? 'selected' : '' ?>>Member</option>
                        <option value="admin" <?= ($old['role'] ?? '') === 'admin' ? 'selected' : '' ?>>Admin</option>
                    </select>
                    <small class="error-text"><?= e($errors['role'] ?? '') ?></small>
                </div>

                <div class="form-group">
                    <label class="label" for="phone">Phone</label>
                    <input id="phone" class="input" name="phone" value="<?= e($old['phone'] ?? '') ?>" data-required data-label="Phone" autocomplete="tel">
                    <small class="js-error error-text"><?= e($errors['phone'] ?? '') ?></small>
                </div>
            </div>

            <div class="form-group">
                <label class="label" for="address">Address</label>
                <input id="address" class="input" name="address" value="<?= e($old['address'] ?? '') ?>" data-required data-label="Address" autocomplete="street-address">
                <small class="js-error error-text"><?= e($errors['address'] ?? '') ?></small>
            </div>

            <button class="nv-btn nv-btn-primary full-btn" type="submit">Create account</button>
            <p class="form-footer-text">Already registered? <a href="<?= url('/login') ?>">Login here</a></p>
        </form>
    </div>
</section>

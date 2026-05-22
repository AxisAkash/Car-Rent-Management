<section class="page-hero compact-page-hero">
    <div class="nv-container reveal">
        <p class="eyebrow">Account</p>
        <h1>Profile and rental history.</h1>
        <p>Manage personal information, profile image, security, and member rental records.</p>
    </div>
</section>

<section class="nv-section section-tight">
    <div class="nv-container profile-grid">
        <form class="form-card reveal" method="POST" action="<?= url('/profile/update') ?>" enctype="multipart/form-data">
            <?= Csrf::field() ?>
            <div class="profile-head">
                <img class="avatar" src="<?= image_url($user['profile_picture'] ?? null, 'assets/images/avatar-1.svg') ?>" alt="Profile">
                <div><h2><?= e($user['name']) ?></h2><p><?= e(ucfirst($user['role'])) ?> account</p></div>
            </div>
            <div class="form-grid-2">
                <div class="form-group"><label class="label">Name</label><input class="input" name="name" value="<?= e($user['name']) ?>"><?php if(isset($errors['name'])): ?><small class="error-text"><?= e($errors['name']) ?></small><?php endif; ?></div>
                <div class="form-group"><label class="label">Email</label><input class="input" type="email" name="email" value="<?= e($user['email']) ?>"><?php if(isset($errors['email'])): ?><small class="error-text"><?= e($errors['email']) ?></small><?php endif; ?></div>
                <div class="form-group"><label class="label">Phone</label><input class="input" name="phone" value="<?= e($user['phone']) ?>"><?php if(isset($errors['phone'])): ?><small class="error-text"><?= e($errors['phone']) ?></small><?php endif; ?></div>
                <div class="form-group"><label class="label">Profile picture</label><input class="input" type="file" name="profile_picture" accept="image/png,image/jpeg"><?php if(isset($errors['profile_picture'])): ?><small class="error-text"><?= e($errors['profile_picture']) ?></small><?php endif; ?></div>
            </div>
            <div class="form-group"><label class="label">Address</label><textarea class="textarea" name="address"><?= e($user['address']) ?></textarea><?php if(isset($errors['address'])): ?><small class="error-text"><?= e($errors['address']) ?></small><?php endif; ?></div>
            <button class="nv-btn nv-btn-primary" type="submit">Save profile</button>
        </form>

        <form class="form-card reveal" method="POST" action="<?= url('/profile/password') ?>">
            <?= Csrf::field() ?>
            <h2>Security</h2>
            <p class="muted-large">Change password using your current password for account protection.</p>
            <div class="form-group"><label class="label">Current password</label><input class="input" type="password" name="current_password"><?php if(isset($passwordErrors['current_password'])): ?><small class="error-text"><?= e($passwordErrors['current_password']) ?></small><?php endif; ?></div>
            <div class="form-group"><label class="label">New password</label><input class="input" type="password" name="new_password"><?php if(isset($passwordErrors['new_password'])): ?><small class="error-text"><?= e($passwordErrors['new_password']) ?></small><?php endif; ?></div>
            <div class="form-group"><label class="label">Confirm password</label><input class="input" type="password" name="new_password_confirmation"><?php if(isset($passwordErrors['new_password_confirmation'])): ?><small class="error-text"><?= e($passwordErrors['new_password_confirmation']) ?></small><?php endif; ?></div>
            <button class="nv-btn nv-btn-secondary" type="submit">Update password</button>
        </form>
    </div>

    <?php if (Auth::isMember()): ?>
    <div class="nv-container">
        <div class="section-head section-head-row reveal"><div><p class="eyebrow">Rental history</p><h2>Your reservations.</h2></div><a class="text-link" href="<?= url('/cars') ?>">Book another car</a></div>
        <div class="table-shell reveal"><table class="data-table"><thead><tr><th>Car</th><th>Dates</th><th>Total</th><th>Status</th><th>Payment</th></tr></thead><tbody>
            <?php foreach($history as $order): ?><tr><td><strong><?= e($order['car_name']) ?></strong><span><?= e($order['car_model']) ?></span></td><td><?= e($order['start_date']) ?> → <?= e($order['end_date']) ?></td><td><?= money($order['total_cost']) ?></td><td><span class="pill <?= $order['status']==='confirmed'?'pill-ok':($order['status']==='cancelled'?'pill-danger':'pill-warn') ?>"><?= e($order['status']) ?></span></td><td><?= e($order['payment_method'] ?? '-') ?></td></tr><?php endforeach; ?>
            <?php if(!$history): ?><tr><td colspan="5">No rental history yet.</td></tr><?php endif; ?>
        </tbody></table></div>
    </div>
    <?php endif; ?>
</section>

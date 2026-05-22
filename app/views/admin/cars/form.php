<section class="admin-shell">
    <div class="nv-container dashboard-layout">
        <?php require app_path('views/admin/partials/sidebar.php'); ?>
        <div class="admin-main">
            <div class="dashboard-head reveal"><div><p class="eyebrow">Vehicle form</p><h1><?= e($title) ?></h1><p>Use validated data and optimized upload handling for each listing.</p></div><a class="nv-btn nv-btn-secondary" href="<?= url('/admin/cars') ?>">Back to fleet</a></div>
            <form class="form-card reveal" method="POST" action="<?= e($action) ?>" enctype="multipart/form-data">
                <?= Csrf::field() ?>
                <div class="form-grid-2">
                    <div class="form-group"><label class="label">Car name</label><input class="input" name="name" value="<?= e($car['name'] ?? '') ?>"><?php if(isset($errors['name'])): ?><small class="error-text"><?= e($errors['name']) ?></small><?php endif; ?></div>
                    <div class="form-group"><label class="label">Model</label><input class="input" name="model" value="<?= e($car['model'] ?? '') ?>"><?php if(isset($errors['model'])): ?><small class="error-text"><?= e($errors['model']) ?></small><?php endif; ?></div>
                    <div class="form-group"><label class="label">Type</label><select class="select" name="type"><?php foreach(Car::TYPES as $type): ?><option value="<?= e($type) ?>" <?= (($car['type'] ?? '') === $type) ? 'selected' : '' ?>><?= e($type) ?></option><?php endforeach; ?></select><?php if(isset($errors['type'])): ?><small class="error-text"><?= e($errors['type']) ?></small><?php endif; ?></div>
                    <div class="form-group"><label class="label">Price per day</label><input class="input" data-price-input type="number" min="1" step="0.01" name="price_per_day" value="<?= e($car['price_per_day'] ?? '') ?>"><small class="error-text js-error"></small><?php if(isset($errors['price_per_day'])): ?><small class="error-text"><?= e($errors['price_per_day']) ?></small><?php endif; ?></div>
                    <div class="form-group"><label class="label">Availability</label><select class="select" name="availability_status"><option value="available" <?= (($car['availability_status'] ?? '')==='available')?'selected':'' ?>>Available</option><option value="unavailable" <?= (($car['availability_status'] ?? '')==='unavailable')?'selected':'' ?>>Unavailable</option></select></div>
                    <div class="form-group"><label class="label">Car image <?= empty($car) ? '(required)' : '(optional)' ?></label><input class="input" type="file" name="image" accept="image/jpeg,image/png"><?php if(isset($errors['image'])): ?><small class="error-text"><?= e($errors['image']) ?></small><?php endif; ?></div>
                </div>
                <div class="form-group"><label class="label">Description</label><textarea class="textarea" name="description"><?= e($car['description'] ?? '') ?></textarea><?php if(isset($errors['description'])): ?><small class="error-text"><?= e($errors['description']) ?></small><?php endif; ?></div>
                <?php if(!empty($car['image_path'])): ?><img class="form-preview-img" src="<?= image_url($car['image_path']) ?>" alt="Current image"><?php endif; ?>
                <button class="nv-btn nv-btn-primary" type="submit">Save vehicle</button>
            </form>
        </div>
    </div>
</section>
<script src="<?= asset('js/admin.js') ?>"></script>

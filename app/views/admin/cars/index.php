<section class="admin-shell">
    <div class="nv-container dashboard-layout">
        <?php require app_path('views/admin/partials/sidebar.php'); ?>
        <div class="admin-main">
            <div class="dashboard-head reveal"><div><p class="eyebrow">Fleet management</p><h1>Vehicle inventory.</h1><p>Create, update, and control availability for rental listings.</p></div><a class="nv-btn nv-btn-primary" href="<?= url('/admin/cars/create') ?>">Add new car</a></div>
            <div class="table-shell reveal"><table class="data-table"><thead><tr><th>Car</th><th>Type</th><th>Price</th><th>Status</th><th>Actions</th></tr></thead><tbody>
            <?php foreach($cars as $car): ?><tr><td><div class="table-car"><img src="<?= car_image($car) ?>" alt=""><div><strong><?= e($car['name']) ?></strong><span><?= e($car['model']) ?></span></div></div></td><td><?= e($car['type']) ?></td><td><?= money($car['price_per_day']) ?></td><td><span class="pill <?= $car['availability_status']==='available'?'pill-ok':'pill-danger' ?>"><?= e($car['availability_status']) ?></span></td><td class="table-actions"><a class="nv-btn nv-btn-secondary nv-btn-small" href="<?= url('/admin/cars/' . $car['id'] . '/edit') ?>">Edit</a><form method="POST" action="<?= url('/admin/cars/' . $car['id'] . '/delete') ?>" onsubmit="return confirm('Delete this car?')"><?= Csrf::field() ?><button class="nv-btn nv-btn-danger nv-btn-small" type="submit">Delete</button></form></td></tr><?php endforeach; ?>
            <?php if(!$cars): ?><tr><td colspan="5">No cars added yet.</td></tr><?php endif; ?>
            </tbody></table></div>
        </div>
    </div>
</section>

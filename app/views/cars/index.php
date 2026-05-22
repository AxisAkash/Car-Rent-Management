<section class="page-hero compact-page-hero">
    <div class="nv-container reveal">
        <p class="eyebrow">Nordvale Fleet</p>
        <h1>Browse vehicles with calm precision.</h1>
        <p>Filter by class, compare pricing, and select the right car for your journey.</p>
    </div>
</section>

<section class="nv-section section-tight">
    <div class="nv-container">
        <form class="filter-panel reveal" method="GET" action="<?= url('/cars') ?>">
            <div class="form-group">
                <label class="label">Search fleet</label>
                <input class="input" name="search" value="<?= e($search) ?>" placeholder="Search name, model, description">
            </div>
            <div class="form-group">
                <label class="label">Category</label>
                <select class="select" name="type">
                    <option value="">All vehicle classes</option>
                    <?php foreach($types as $type): ?>
                        <option value="<?= e($type) ?>" <?= $selectedType===$type?'selected':'' ?>><?= e($type) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button class="nv-btn nv-btn-primary" type="submit">Apply filter</button>
        </form>

        <div class="fleet-grid fleet-grid-wide">
            <?php foreach ($cars as $car): ?>
                <article class="fleet-card reveal">
                    <a href="<?= url('/cars/' . $car['id']) ?>" class="fleet-image-link">
                        <img src="<?= car_image($car) ?>" alt="<?= e($car['name']) ?>">
                    </a>
                    <div class="fleet-card-body">
                        <div class="fleet-meta">
                            <span><?= e($car['type']) ?></span>
                            <span class="status-dot <?= $car['availability_status']==='available'?'status-ok':'status-off' ?>"><?= e(ucfirst($car['availability_status'])) ?></span>
                        </div>
                        <h3><?= e($car['name']) ?></h3>
                        <p><?= e($car['model']) ?></p>
                        <div class="fleet-bottom">
                            <strong><?= money($car['price_per_day']) ?><small>/day</small></strong>
                            <a href="<?= url('/cars/' . $car['id']) ?>">View details</a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
            <?php if (!$cars): ?>
                <div class="empty-state reveal"><h3>No cars found</h3><p>Try another category or remove the search keyword.</p></div>
            <?php endif; ?>
        </div>
    </div>
</section>

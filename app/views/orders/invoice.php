<section class="nv-section invoice-section">
    <div class="nv-container">
        <div class="invoice-card reveal">
            <div class="invoice-top"><span class="pill pill-warn">Invoice #<?= e($order['id']) ?></span><h1>Rental invoice</h1><p>Review the details before final payment confirmation.</p></div>
            <div class="invoice-lines">
                <div><span>Member</span><strong><?= e($order['member_name']) ?></strong></div>
                <div><span>Vehicle</span><strong><?= e($order['car_name']) ?> (<?= e($order['car_model']) ?>)</strong></div>
                <div><span>Rental period</span><strong><?= e($order['start_date']) ?> → <?= e($order['end_date']) ?></strong></div>
                <div><span>Price per day</span><strong><?= money($order['price_per_day']) ?></strong></div>
                <div class="invoice-total"><span>Total cost</span><strong><?= money($order['total_cost']) ?></strong></div>
            </div>
            <div class="action-row">
                <?php if ($order['status']==='pending'): ?>
                    <button class="nv-btn nv-btn-danger" onclick="cancelOrder('<?= url('/orders/' . $order['id'] . '/cancel') ?>')">Cancel reservation</button>
                    <a class="nv-btn nv-btn-primary" href="<?= url('/orders/' . $order['id'] . '/payment') ?>">Finalize and pay</a>
                <?php else: ?>
                    <a class="nv-btn nv-btn-secondary" href="<?= url('/profile') ?>">View history</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<section class="nv-section invoice-section">
    <div class="nv-container">
        <div class="success-card reveal">
            <span class="success-mark">✓</span>
            <p class="eyebrow">Confirmed</p>
            <h1>Booking successful.</h1>
            <p>Your reservation for <strong><?= e($order['car_name']) ?></strong> is confirmed.</p>
            <strong class="payment-amount"><?= money($order['total_cost']) ?></strong>
            <div class="action-row center-actions"><a class="nv-btn nv-btn-primary" href="<?= url('/profile') ?>">View rental history</a><a class="nv-btn nv-btn-secondary" href="<?= url('/cars') ?>">Browse more cars</a></div>
        </div>
    </div>
</section>

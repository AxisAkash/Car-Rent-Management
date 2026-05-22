<section class="nv-section invoice-section">
    <div class="nv-container payment-grid">
        <div class="invoice-card reveal">
            <div class="invoice-top"><p class="eyebrow">Payment</p><h1>Confirm reservation.</h1><p>Invoice #<?= e($order['id']) ?> • Total payable</p><strong class="payment-amount"><?= money($order['total_cost']) ?></strong></div>
        </div>
        <form class="form-card reveal" method="POST" action="<?= url('/orders/' . $order['id'] . '/payment') ?>">
            <?= Csrf::field() ?>
            <h2>Payment method</h2>
            <div class="form-group"><label class="label">Choose method</label><select class="select" name="payment_method"><option value="">Select Method</option><option value="credit_card">Credit Card</option><option value="bkash">bKash</option><option value="nagad">Nagad</option><option value="bank_transfer">Bank Transfer</option><option value="cash_on_delivery">Cash on Delivery</option></select><?php if(isset($errors['payment_method'])): ?><small class="error-text"><?= e($errors['payment_method']) ?></small><?php endif; ?></div>
            <div class="form-group"><label class="label">Transaction ID <span>(not required for Cash on Delivery)</span></label><input class="input" name="transaction_id" placeholder="Example: TRX123456"><?php if(isset($errors['transaction_id'])): ?><small class="error-text"><?= e($errors['transaction_id']) ?></small><?php endif; ?></div>
            <button class="nv-btn nv-btn-primary full-btn" type="submit">Confirm payment</button>
        </form>
    </div>
</section>

<?php if (!Auth::check()): ?>
<section class="hero-minimal">
    <div class="hero-media" aria-hidden="true">
        <img src="<?= asset('images/hero-nordic-car.svg') ?>" alt="">
    </div>
    <div class="nv-container hero-content reveal">
        <p class="eyebrow">Premium car rental platform</p>
        <h1>Luxury mobility, reserved with quiet precision.</h1>
        <p class="hero-copy"><?= BRAND_TAGLINE ?> Browse a curated fleet, place secure bookings, receive invoices, and manage every rental from a refined digital experience.</p>
        <div class="action-row">
            <a class="nv-btn nv-btn-primary" href="<?= url('/cars') ?>">Explore the fleet</a>
            <a class="nv-btn nv-btn-secondary" href="<?= url('/register') ?>">Create account</a>
        </div>
    </div>
    <div class="hero-strip nv-container" aria-label="Service highlights">
        <div><span>01</span><strong>Curated Fleet</strong></div>
        <div><span>02</span><strong>Digital Invoice</strong></div>
        <div><span>03</span><strong>Secure Payment</strong></div>
        <div><span>04</span><strong>Member History</strong></div>
    </div>
</section>

<section class="nv-section">
    <div class="nv-container split-section">
        <div class="section-kicker reveal">
            <p class="eyebrow">Brand identity</p>
            <h2>Nordvale Drive</h2>
        </div>
        <div class="section-copy reveal">
            <p>Nordvale Drive is built around Scandinavian restraint: generous whitespace, structured typography, calm motion, and premium automotive imagery. The interface avoids neon, heavy gradients, and template-style blocks, focusing instead on confident product presentation and smooth booking flow.</p>
        </div>
    </div>
</section>

<section class="nv-section section-muted">
    <div class="nv-container">
        <div class="section-head reveal">
            <p class="eyebrow">Why choose us</p>
            <h2>Everything feels simple, because the system handles the complexity.</h2>
        </div>
        <div class="feature-row">
            <article class="quiet-card reveal"><span>Secure</span><h3>Protected access</h3><p>Role-based sessions, hashed passwords, CSRF protection, validation, and prepared database queries.</p></article>
            <article class="quiet-card reveal"><span>Fast</span><h3>Clear rental flow</h3><p>Members browse cars, select rental dates, receive invoice details, finalize payment, and view history.</p></article>
            <article class="quiet-card reveal"><span>Managed</span><h3>Admin control</h3><p>Admins manage the fleet, members, order history, blog moderation, and dashboard analytics.</p></article>
        </div>
    </div>
</section>

<section class="nv-section">
    <div class="nv-container">
        <div class="section-head section-head-row reveal">
            <div>
                <p class="eyebrow">Fleet categories</p>
                <h2>Choose by journey, not by clutter.</h2>
            </div>
            <a class="text-link" href="<?= url('/cars') ?>">View full fleet</a>
        </div>
        <div class="category-pills reveal">
            <?php foreach ($types as $type): ?>
                <a href="<?= url('/cars?type=' . urlencode($type)) ?>"><?= e($type) ?></a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="nv-section section-muted">
    <div class="nv-container">
        <div class="section-head section-head-row reveal">
            <div>
                <p class="eyebrow">Selected cars</p>
                <h2>Featured vehicles, presented with purpose.</h2>
            </div>
            <a class="nv-btn nv-btn-secondary" href="<?= url('/cars') ?>">Browse all cars</a>
        </div>
        <div class="fleet-grid">
            <?php foreach (array_slice($featuredCars, 0, 3) as $car): ?>
                <article class="fleet-card reveal">
                    <a href="<?= url('/cars/' . $car['id']) ?>" class="fleet-image-link">
                        <img src="<?= car_image($car) ?>" alt="<?= e($car['name']) ?>">
                    </a>
                    <div class="fleet-card-body">
                        <div class="fleet-meta"><span><?= e($car['type']) ?></span><span><?= e(ucfirst($car['availability_status'])) ?></span></div>
                        <h3><?= e($car['name']) ?></h3>
                        <p><?= e($car['model']) ?></p>
                        <div class="fleet-bottom"><strong><?= money($car['price_per_day']) ?><small>/day</small></strong><a href="<?= url('/cars/' . $car['id']) ?>">Details</a></div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="nv-section">
    <div class="nv-container stats-band reveal">
        <div><strong data-counter="1200">0</strong><span>completed rentals</span></div>
        <div><strong data-counter="98">0</strong><span>success rate</span></div>
        <div><strong data-counter="24">0</strong><span>hour support</span></div>
        <div><strong data-counter="6">0</strong><span>fleet categories</span></div>
    </div>
</section>

<section class="nv-section section-muted">
    <div class="nv-container split-section premium-experience">
        <div class="experience-image reveal"><img src="<?= asset('images/interior-lounge.svg') ?>" alt="Premium vehicle interior"></div>
        <div class="reveal">
            <p class="eyebrow">Premium experience</p>
            <h2>Designed for business travel, events, family trips, and VIP movement.</h2>
            <p class="muted-large">Every page keeps the user focused on one clear action. The visual system uses a calm luxury palette, low-noise cards, subtle shadows, and polished micro-interactions.</p>
            <a class="nv-btn nv-btn-primary" href="<?= url('/register') ?>">Start reservation</a>
        </div>
    </div>
</section>

<section class="nv-section">
    <div class="nv-container">
        <div class="section-head reveal"><p class="eyebrow">Client trust</p><h2>Quiet confidence from booking to return.</h2></div>
        <div class="testimonial-grid">
            <article class="testimonial-card reveal"><img src="<?= asset('images/avatar-1.svg') ?>" alt="Client"><p>“The booking flow felt premium and simple. Invoice and payment confirmation were clear.”</p><strong>Mahin R.</strong><span>Business traveller</span></article>
            <article class="testimonial-card reveal"><img src="<?= asset('images/avatar-2.svg') ?>" alt="Client"><p>“The dashboard is clean. Managing cars, users, and orders feels like a real product.”</p><strong>Nadia S.</strong><span>Fleet manager</span></article>
            <article class="testimonial-card reveal"><img src="<?= asset('images/avatar-3.svg') ?>" alt="Client"><p>“The interface is elegant, responsive, and much better than a typical student project.”</p><strong>Rafi K.</strong><span>Member</span></article>
        </div>
    </div>
</section>
<?php else: ?>
<section class="member-hero">
    <div class="nv-container member-hero-grid reveal">
        <div>
            <p class="eyebrow">Welcome back</p>
            <h1><?= e(Auth::name()) ?>, your next drive is ready.</h1>
            <p class="hero-copy">Browse categories, review featured vehicles, manage your profile, and continue your premium rental journey.</p>
            <div class="action-row">
                <a class="nv-btn nv-btn-primary" href="<?= url('/cars') ?>">Reserve a car</a>
                <a class="nv-btn nv-btn-secondary" href="<?= url('/profile') ?>">View profile</a>
                <?php if (Auth::isAdmin()): ?><a class="nv-btn nv-btn-secondary" href="<?= url('/admin/dashboard') ?>">Admin dashboard</a><?php endif; ?>
            </div>
        </div>
        <img src="<?= asset('images/hero-nordic-car.svg') ?>" alt="Nordvale fleet">
    </div>
</section>

<section class="nv-section">
    <div class="nv-container">
        <div class="section-head section-head-row reveal"><div><p class="eyebrow">Categories</p><h2>Find the right class.</h2></div><a class="text-link" href="<?= url('/cars') ?>">All vehicles</a></div>
        <div class="category-grid">
            <?php foreach ($types as $type): ?>
                <a class="category-card reveal" href="<?= url('/cars?type=' . urlencode($type)) ?>"><span><?= e(substr($type, 0, 1)) ?></span><h3><?= e($type) ?></h3><p>Explore available <?= e(strtolower($type)) ?> listings.</p></a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="nv-section section-muted">
    <div class="nv-container">
        <div class="section-head section-head-row reveal"><div><p class="eyebrow">Featured fleet</p><h2>Recommended for you.</h2></div><a class="nv-btn nv-btn-secondary" href="<?= url('/cars') ?>">View all</a></div>
        <div class="fleet-grid">
            <?php foreach ($featuredCars as $car): ?>
                <article class="fleet-card reveal">
                    <a href="<?= url('/cars/' . $car['id']) ?>" class="fleet-image-link"><img src="<?= car_image($car) ?>" alt="<?= e($car['name']) ?>"></a>
                    <div class="fleet-card-body">
                        <div class="fleet-meta"><span><?= e($car['type']) ?></span><span><?= e(ucfirst($car['availability_status'])) ?></span></div>
                        <h3><?= e($car['name']) ?></h3><p><?= e($car['model']) ?></p>
                        <div class="fleet-bottom"><strong><?= money($car['price_per_day']) ?><small>/day</small></strong><a href="<?= url('/cars/' . $car['id']) ?>">Details</a></div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

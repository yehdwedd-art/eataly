<?php
require_once __DIR__ . '/../config.php';
$pageTitle = 'Contact Us — ' . SITE_NAME;
$pageDescription = 'Contact Eataly Guest Relations by phone, email, or online form for orders, stores, and events.';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <h1>Contact &amp; Guest Relations</h1>
        <p>Direct support for online orders, restaurant reservations, and cooking classes.</p>
    </div>
</section>

<section class="section">
    <div class="container grid-2">
        <div class="card">
            <div>
                <h2>Customer Support</h2>
                <p><strong>Phone:</strong> <a href="tel:+12128972895"><?= e(SUPPORT_PHONE) ?></a></p>
                <p><strong>Email:</strong> <a href="mailto:<?= e(SUPPORT_EMAIL) ?>"><?= e(SUPPORT_EMAIL) ?></a></p>
                <p><strong>Flagship Address:</strong><br><?= e(HQ_ADDRESS) ?></p>
                <p><strong>NYC Flatiron Store Phone:</strong> <?= e(FLATIRON_PHONE) ?></p>
            </div>
            <div class="card-meta">
                <span class="unit">Response time: 1 business day</span>
                <a href="index.php#inquiry-form" class="btn btn-primary btn-sm">Open Inquiry Form</a>
            </div>
        </div>

        <div class="card">
            <div>
                <h2>Quick Answers</h2>
                <p><strong>Where is my order?</strong><br>Include your order number when emailing Guest Relations for tracking updates.</p>
                <p><strong>What is your return window?</strong><br>Eligible unopened items may be returned within <?= RETURN_WINDOW_DAYS ?> days of delivery.</p>
                <p><strong>Do you offer free shipping?</strong><br>Yes, standard US shipping is free on orders over $<?= FREE_SHIPPING_THRESHOLD ?>.</p>
            </div>
            <div class="card-meta">
                <span class="unit">More details</span>
                <a href="shipping-returns.php" class="btn btn-outline btn-sm">Shipping &amp; Returns</a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

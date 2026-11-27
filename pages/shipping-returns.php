<?php
require_once __DIR__ . '/../config.php';
$pageTitle = 'Shipping & Returns Policy — ' . SITE_NAME;
$pageDescription = 'Clear US shipping rates, free shipping over $135, and 14-day return policy for Eataly.';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <h1>Shipping &amp; <?= RETURN_WINDOW_DAYS ?>-Day Returns</h1>
        <p>Clear delivery timelines and straightforward return guidelines.</p>
    </div>
</section>

<section class="section">
    <div class="container prose">
        <h2>1. US Shipping Rates</h2>
        <ul>
            <li><strong>Free Standard Shipping:</strong> Automatically applied on qualifying US orders of $<?= FREE_SHIPPING_THRESHOLD ?> or more.</li>
            <li><strong>Orders Under $<?= FREE_SHIPPING_THRESHOLD ?>:</strong> Standard ground or temperature-controlled shipping rates are displayed transparently at checkout based on destination ZIP code and item weight.</li>
            <li><strong>Perishable Items:</strong> Fresh cheeses, cured meats, and seasonal baked goods ship with insulated packaging and expedited transit where required.</li>
        </ul>

        <h2>2. <?= RETURN_WINDOW_DAYS ?>-Day Return Policy</h2>
        <p>If you are not satisfied with an eligible non-perishable pantry item, you may request a return within <strong><?= RETURN_WINDOW_DAYS ?> days</strong> of delivery provided the item is unopened and in its original packaging.</p>
        <p>If an order arrives damaged or incorrect, contact Guest Relations within 48 hours of delivery with your order number and a brief description so we can arrange a replacement or refund.</p>

        <h2>3. How to Start a Return</h2>
        <p>Email <a href="mailto:<?= e(SUPPORT_EMAIL) ?>"><?= e(SUPPORT_EMAIL) ?></a> or call <a href="tel:+12128972895"><?= e(SUPPORT_PHONE) ?></a> with your order number.</p>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

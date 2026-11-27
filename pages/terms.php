<?php
require_once __DIR__ . '/../config.php';
$pageTitle = 'Terms of Use & Sale — ' . SITE_NAME;
$pageDescription = 'Online terms and conditions, pricing transparency, and usage terms for Eataly USA.';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <h1>Terms of Use &amp; Online Sale</h1>
        <p>Transparent terms for browsing, online orders, and in-store experiences.</p>
    </div>
</section>

<section class="section">
    <div class="container prose">
        <h2>1. Pricing &amp; Product Availability</h2>
        <p>All product prices displayed on this site are in US Dollars (USD). Applicable sales tax and shipping fees are calculated and shown clearly prior to completing any purchase.</p>

        <h2>2. Shipping &amp; Returns</h2>
        <p>Orders over $<?= FREE_SHIPPING_THRESHOLD ?> qualify for free standard US shipping. Eligible unopened items may be returned within <?= RETURN_WINDOW_DAYS ?> days of delivery. See our <a href="shipping-returns.php">Shipping &amp; Returns Policy</a> for full details.</p>

        <h2>3. Cooking Classes &amp; Reservations</h2>
        <p>Class schedules and restaurant availability vary by marketplace location. Any cancellation or rescheduling terms are provided at the time of booking confirmation.</p>

        <h2>4. Customer Support</h2>
        <p>Questions about these terms can be directed to <a href="mailto:<?= e(SUPPORT_EMAIL) ?>"><?= e(SUPPORT_EMAIL) ?></a> or <?= e(SUPPORT_PHONE) ?>.</p>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

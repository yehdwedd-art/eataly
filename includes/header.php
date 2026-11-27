<?php
/**
 * Shared Header Template
 * Semantic HTML5, fast-loading, AdsBot-Google friendly, zero intrusive popups.
 */
if (!isset($pageTitle)) {
    $pageTitle = SITE_NAME . ' — ' . SITE_TAGLINE;
}
if (!isset($pageDescription)) {
    $pageDescription = 'Shop authentic Italian pantry staples, dine at Eataly restaurants, and book hands-on cooking classes. Free US shipping over $135 and 14-day returns.';
}
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($pageDescription) ?>">
    <meta name="robots" content="index, follow">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <a class="skip-link" href="#main-content">Skip to main content</a>

    <!-- Transparent Top Policy & Support Bar (No fake urgency or countdowns) -->
    <div class="top-bar">
        <div class="container top-bar-inner">
            <span>Free US standard shipping on orders over $<?= FREE_SHIPPING_THRESHOLD ?> &bull; <?= RETURN_WINDOW_DAYS ?>-day return policy</span>
            <span>Guest Relations: <a href="tel:+12128972895"><?= e(SUPPORT_PHONE) ?></a> &bull; <a href="mailto:<?= e(SUPPORT_EMAIL) ?>"><?= e(SUPPORT_EMAIL) ?></a></span>
        </div>
    </div>

    <!-- Clean, Focused Navigation (Improves Google Ads Landing Page Experience) -->
    <header class="site-header">
        <div class="container header-inner">
            <a href="index.php" class="brand-logo" aria-label="Eataly Home">
                <span class="brand-mark">EATALY</span>
                <span class="brand-sub">Italian Marketplace</span>
            </a>
            <nav class="main-nav" aria-label="Primary Navigation">
                <a href="index.php#marketplace" class="<?= $currentPage === 'index.php' ? 'active' : '' ?>">Online Shop</a>
                <a href="index.php#restaurants">Restaurants &amp; Stores</a>
                <a href="index.php#classes">Cooking Classes</a>
                <a href="shipping-returns.php" class="<?= $currentPage === 'shipping-returns.php' ? 'active' : '' ?>">Shipping &amp; Returns</a>
                <a href="contact.php" class="<?= $currentPage === 'contact.php' ? 'active' : '' ?>">Contact Us</a>
            </nav>
            <a href="index.php#inquiry-form" class="btn btn-primary btn-sm">Request Order / Table</a>
        </div>
    </header>
    <main id="main-content">

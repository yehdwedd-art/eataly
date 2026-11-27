<?php
require_once __DIR__ . '/../config.php';
$pageTitle = 'Privacy Policy — ' . SITE_NAME;
$pageDescription = 'Privacy Policy, cookie notice, and consumer data rights for Eataly USA.';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <h1>Privacy Policy</h1>
        <p>Last Updated: November 2026 &bull; <?= e(BUSINESS_LEGAL_NAME) ?></p>
    </div>
</section>

<section class="section">
    <div class="container prose">
        <h2>1. Information We Collect</h2>
        <p>When you submit an inquiry, request an order, or browse our website, <?= e(BUSINESS_LEGAL_NAME) ?> may collect contact details you voluntarily provide (such as your name, email address, and message) as well as standard technical data (browser type, device, and campaign referral parameters like UTM tags or GCLID).</p>

        <h2>2. How We Use Your Information</h2>
        <ul>
            <li>To respond to product, restaurant, catering, and cooking class inquiries.</li>
            <li>To process online orders, shipping notifications, and customer support requests.</li>
            <li>To measure advertising effectiveness in aggregate without selling personal data.</li>
        </ul>

        <h2>3. Cookies &amp; Advertising Measurement</h2>
        <p>We use essential session cookies to keep forms secure (CSRF protection) and remember your cookie notice preference. You can control or clear cookies in your browser settings at any time.</p>

        <h2>4. Your Privacy Choices (US Multi-State &amp; California Residents)</h2>
        <p>You may request access to, correction of, or deletion of your personal information by contacting Guest Relations at <a href="mailto:<?= e(SUPPORT_EMAIL) ?>"><?= e(SUPPORT_EMAIL) ?></a> or calling <a href="tel:+12128972895"><?= e(SUPPORT_PHONE) ?></a>.</p>

        <h2>5. Contact Information</h2>
        <p><?= e(BUSINESS_LEGAL_NAME) ?><br><?= e(HQ_ADDRESS) ?><br>Email: <a href="mailto:<?= e(SUPPORT_EMAIL) ?>"><?= e(SUPPORT_EMAIL) ?></a></p>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

    </main>

    <footer class="site-footer">
        <div class="container footer-grid">
            <div class="footer-col">
                <h3><?= e(BUSINESS_LEGAL_NAME) ?></h3>
                <p>Authentic Italian food marketplace, restaurants, bakery, and cooking school across the United States.</p>
                <p class="footer-contact">
                    <strong>Headquarters / Flagship:</strong><br>
                    <?= e(HQ_ADDRESS) ?><br>
                    <strong>Guest Relations:</strong> <a href="tel:+12128972895"><?= e(SUPPORT_PHONE) ?></a><br>
                    <strong>Email:</strong> <a href="mailto:<?= e(SUPPORT_EMAIL) ?>"><?= e(SUPPORT_EMAIL) ?></a>
                </p>
            </div>

            <div class="footer-col">
                <h4>Explore</h4>
                <ul>
                    <li><a href="index.php#marketplace">Online Shop</a></li>
                    <li><a href="index.php#restaurants">US Store Locations</a></li>
                    <li><a href="index.php#classes">Cooking Classes &amp; Events</a></li>
                    <li><a href="index.php#inquiry-form">Order &amp; Dining Inquiry</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Policies &amp; Support</h4>
                <ul>
                    <li><a href="shipping-returns.php">Shipping &amp; <?= RETURN_WINDOW_DAYS ?>-Day Returns</a></li>
                    <li><a href="privacy.php">Privacy Policy</a></li>
                    <li><a href="terms.php">Terms of Use &amp; Sale</a></li>
                    <li><a href="contact.php">Customer Service &amp; FAQ</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Accepted Payment Methods</h4>
                <p>Visa, Mastercard, American Express, PayPal, Apple Pay, and Google Pay.</p>
                <p class="small-note">All prices are listed in USD. Applicable taxes and shipping fees are shown clearly before checkout.</p>
            </div>
        </div>

        <div class="container footer-bottom">
            <p>&copy; <?= date('Y') ?> <?= e(BUSINESS_LEGAL_NAME) ?>. All rights reserved. Reference: <a href="<?= e(SITE_URL) ?>" target="_blank" rel="noopener noreferrer">eataly.com</a></p>
            <p class="small-note">
                <a href="privacy.php">Your Privacy Choices</a> &bull;
                <a href="terms.php">Terms</a> &bull;
                <a href="contact.php">Support</a>
            </p>
        </div>
    </footer>

    <!-- Non-intrusive Cookie Notice (Does NOT block content or violate Google Ads Destination Experience) -->
    <?php if (!isset($_COOKIE['eataly_cookie_ack'])): ?>
    <div class="cookie-banner" id="cookie-banner" role="region" aria-label="Cookie Notice">
        <div class="container cookie-inner">
            <p>We use essential cookies to keep this site working and measure ad performance. See our <a href="privacy.php">Privacy Policy</a> for details.</p>
            <button type="button" class="btn btn-outline btn-sm" onclick="document.cookie='eataly_cookie_ack=1;path=/;max-age=31536000';document.getElementById('cookie-banner').style.display='none';">Accept &amp; Close</button>
        </div>
    </div>
    <?php endif; ?>
</body>
</html>

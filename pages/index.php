<?php
require_once __DIR__ . '/../config.php';

$pageTitle = 'Eataly — Authentic Italian Marketplace, Restaurants & Cooking Classes';
$pageDescription = 'Shop authentic Italian pasta, olive oil, panettone, and gift boxes. Free US shipping over $135, 14-day returns, and hands-on cooking classes across US marketplaces.';

// Category filter (clean GET parameter, server-side filtered)
$selectedCategory = isset($_GET['category']) && is_string($_GET['category']) ? trim($_GET['category']) : 'All';
$categories = array_values(array_unique(array_column($catalog, 'category')));

$filteredCatalog = array_filter($catalog, function (array $item) use ($selectedCategory): bool {
    return $selectedCategory === 'All' || $item['category'] === $selectedCategory;
});
if (empty($filteredCatalog)) {
    $selectedCategory = 'All';
    $filteredCatalog = $catalog;
}

// Handle Inquiry / Order Request Form Submission
$formSuccess = false;
$formErrors = [];
$formData = [
    'full_name' => '',
    'email' => '',
    'request_type' => 'Online Shop Inquiry',
    'location' => 'Online Store (US Shipping)',
    'message' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_inquiry'])) {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $formErrors[] = 'Your session expired. Please refresh the page and submit again.';
    }

    $formData['full_name'] = trim((string)($_POST['full_name'] ?? ''));
    $formData['email'] = trim((string)($_POST['email'] ?? ''));
    $formData['request_type'] = trim((string)($_POST['request_type'] ?? 'Online Shop Inquiry'));
    $formData['location'] = trim((string)($_POST['location'] ?? 'Online Store (US Shipping)'));
    $formData['message'] = trim((string)($_POST['message'] ?? ''));

    if ($formData['full_name'] === '' || strlen($formData['full_name']) < 2) {
        $formErrors[] = 'Please enter your full name.';
    }
    if (!filter_var($formData['email'], FILTER_VALIDATE_EMAIL)) {
        $formErrors[] = 'Please enter a valid email address.';
    }
    if ($formData['message'] === '' || strlen($formData['message']) < 10) {
        $formErrors[] = 'Please include a brief note (at least 10 characters) so our team can help.';
    }

    if (empty($formErrors)) {
        // In production, dispatch via mail() / SMTP / CRM webhook with $adAttribution
        $formSuccess = true;
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<!-- Focused Above-the-Fold Hero (Clear Value Prop, Zero Intrusive Popups) -->
<section class="hero">
    <div class="container hero-grid">
        <div>
            <p class="hero-eyebrow">Eataly USA &bull; Since 2012</p>
            <h1>Authentic Italian Food, Restaurants &amp; Cooking Classes</h1>
            <p class="hero-lead">
                Shop imported artisanal pasta, Sicilian extra virgin olive oil, panettone, and curated Italian gift boxes online—or visit our marketplaces for wood-fired pizza, fresh pasta, and chef-led workshops.
            </p>
            <div class="hero-actions">
                <a href="#marketplace" class="btn btn-primary">Browse Online Shop</a>
                <a href="#restaurants" class="btn btn-outline">Find a US Store</a>
            </div>
        </div>
        <aside class="hero-card" aria-label="Transparent Customer Commitments">
            <h2>Clear Pricing &amp; Store Commitments</h2>
            <ul>
                <li><strong>Free US Standard Shipping:</strong> Orders over $<?= FREE_SHIPPING_THRESHOLD ?> qualify automatically.</li>
                <li><strong><?= RETURN_WINDOW_DAYS ?>-Day Return Policy:</strong> Straightforward returns on eligible online orders.</li>
                <li><strong>Direct Guest Support:</strong> Reach us at <?= e(SUPPORT_PHONE) ?> or <?= e(SUPPORT_EMAIL) ?>.</li>
                <li><strong>US Marketplaces:</strong> Flagship in NYC Flatiron (200 5th Ave) plus 12+ US locations.</li>
            </ul>
        </aside>
    </div>
</section>

<!-- Marketplace Catalog Section -->
<section class="section" id="marketplace">
    <div class="container">
        <div class="section-header">
            <h2>Curated Italian Marketplace</h2>
            <p>Transparent USD pricing with no hidden fees. Filter by category to explore our core pantry staples and seasonal gift boxes.</p>
        </div>

        <div class="filter-bar" role="navigation" aria-label="Product Categories">
            <a href="index.php?category=All#marketplace" class="filter-pill <?= $selectedCategory === 'All' ? 'active' : '' ?>">All Items</a>
            <?php foreach ($categories as $cat): ?>
                <a href="index.php?category=<?= urlencode($cat) ?>#marketplace"
                   class="filter-pill <?= $selectedCategory === $cat ? 'active' : '' ?>">
                    <?= e($cat) ?>
                </a>
            <?php endforeach; ?>
        </div>

        <div class="grid-3">
            <?php foreach ($filteredCatalog as $item): ?>
                <article class="card">
                    <div>
                        <span class="card-badge"><?= e($item['badge']) ?></span>
                        <h3><?= e($item['name']) ?></h3>
                        <p><?= e($item['description']) ?></p>
                    </div>
                    <div class="card-meta">
                        <div>
                            <div class="price">$<?= number_format($item['price'], 2) ?></div>
                            <div class="unit"><?= e($item['unit']) ?></div>
                        </div>
                        <a href="#inquiry-form" class="btn btn-outline btn-sm">Inquire / Order</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Trust & Google Ads Transparency Strip -->
<section class="section section-alt">
    <div class="container">
        <div class="trust-grid">
            <div class="trust-item">
                <h3>Verified Business Identity</h3>
                <p>Operated by <?= e(BUSINESS_LEGAL_NAME) ?>, <?= e(HQ_ADDRESS) ?>.</p>
            </div>
            <div class="trust-item">
                <h3>Upfront Shipping Terms</h3>
                <p>Free standard US shipping on orders over $<?= FREE_SHIPPING_THRESHOLD ?>. Full rates shown in <a href="shipping-returns.php">Shipping &amp; Returns</a>.</p>
            </div>
            <div class="trust-item">
                <h3><?= RETURN_WINDOW_DAYS ?>-Day Returns</h3>
                <p>Eligible unopened pantry items can be returned within <?= RETURN_WINDOW_DAYS ?> days of delivery.</p>
            </div>
            <div class="trust-item">
                <h3>Secure Checkout Options</h3>
                <p>Accepts Visa, Mastercard, Amex, PayPal, Apple Pay, and Google Pay.</p>
            </div>
        </div>
    </div>
</section>

<!-- US Store Locations & Dining -->
<section class="section" id="restaurants">
    <div class="container">
        <div class="section-header">
            <h2>Restaurants &amp; US Marketplaces</h2>
            <p>Dine at La Pizza &amp; La Pasta, visit our mozzarella and espresso counters, or pick up fresh Italian groceries in person.</p>
        </div>

        <div class="grid-2">
            <?php foreach ($stores as $store): ?>
                <article class="card">
                    <div>
                        <h3><?= e($store['city']) ?></h3>
                        <p><strong>Address:</strong> <?= e($store['address']) ?></p>
                        <p><strong>Hours:</strong> <?= e($store['hours']) ?></p>
                    </div>
                    <div class="card-meta">
                        <span class="unit">Phone: <?= e($store['phone']) ?></span>
                        <a href="#inquiry-form" class="btn btn-outline btn-sm">Table / Event Inquiry</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Cooking Classes & Experiences -->
<section class="section section-alt" id="classes">
    <div class="container">
        <div class="section-header">
            <h2>Cooking Classes &amp; Chef-Led Experiences</h2>
            <p>Learn pasta making, Neapolitan pizza, Italian baking, and wine pairing with Eataly chefs.</p>
        </div>

        <div class="grid-3">
            <?php foreach ($experiences as $exp): ?>
                <article class="card">
                    <div>
                        <h3><?= e($exp['title']) ?></h3>
                        <p><?= e($exp['detail']) ?></p>
                    </div>
                    <div class="card-meta">
                        <span class="price"><?= e($exp['price']) ?></span>
                        <a href="#inquiry-form" class="btn btn-outline btn-sm">Request Dates</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Conversion Form (CSRF Protected, Clear Consent, No Deceptive Claims) -->
<section class="section" id="inquiry-form">
    <div class="container">
        <div class="section-header">
            <h2>Order, Reservation &amp; Class Inquiry</h2>
            <p>Have a question about an online gift box, restaurant table, or cooking class? Send a direct request to our Guest Relations team.</p>
        </div>

        <div class="form-card">
            <?php if ($formSuccess): ?>
                <div class="alert alert-success" role="status">
                    <strong>Thank you, <?= e($formData['full_name']) ?>.</strong> Your <?= e($formData['request_type']) ?> has been received. Our Guest Relations team will reply to <strong><?= e($formData['email']) ?></strong> within 1 business day. For immediate assistance, call <?= e(SUPPORT_PHONE) ?>.
                </div>
            <?php endif; ?>

            <?php if (!empty($formErrors)): ?>
                <div class="alert alert-error" role="alert">
                    <strong>Please check the following:</strong>
                    <ul>
                        <?php foreach ($formErrors as $err): ?>
                            <li><?= e($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="post" action="index.php#inquiry-form" novalidate>
                <input type="hidden" name="csrf_token" value="<?= e(get_csrf_token()) ?>">

                <div class="form-row">
                    <div class="form-group">
                        <label for="full_name">Full Name *</label>
                        <input type="text" id="full_name" name="full_name" required value="<?= e($formData['full_name']) ?>" placeholder="Jane Doe">
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email" required value="<?= e($formData['email']) ?>" placeholder="jane@example.com">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="request_type">Inquiry Type</label>
                        <select id="request_type" name="request_type">
                            <?php
                            $types = ['Online Shop Inquiry', 'Restaurant Reservation', 'Cooking Class Booking', 'Private Dining / Catering'];
                            foreach ($types as $t):
                            ?>
                                <option value="<?= e($t) ?>" <?= $formData['request_type'] === $t ? 'selected' : '' ?>><?= e($t) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="location">Preferred Location</label>
                        <select id="location" name="location">
                            <?php
                            $locs = ['Online Store (US Shipping)', 'NYC Flatiron', 'NYC Downtown', 'NYC SoHo', 'Chicago', 'Boston', 'Los Angeles', 'Dallas', 'Las Vegas'];
                            foreach ($locs as $loc):
                            ?>
                                <option value="<?= e($loc) ?>" <?= $formData['location'] === $loc ? 'selected' : '' ?>><?= e($loc) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="message">Details (Products, Dates, or Party Size) *</label>
                    <textarea id="message" name="message" rows="4" required placeholder="Tell us which items, store, or dates you are interested in..."><?= e($formData['message']) ?></textarea>
                </div>

                <p class="small-note" style="color: var(--ink-muted); margin-bottom: 16px;">
                    By submitting this form, you agree that we may use your contact details solely to respond to your request in accordance with our <a href="privacy.php">Privacy Policy</a>.
                </p>

                <button type="submit" name="submit_inquiry" value="1" class="btn btn-primary">Send Request</button>
            </form>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

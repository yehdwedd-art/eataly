<?php
/**
 * Site Configuration & Google Ads Attribution Helpers
 * Eataly — Authentic Italian Marketplace, Restaurants & Cooking Classes
 */

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Security headers (Google Ads safe & modern best practices)
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');

define('SITE_NAME', 'Eataly');
define('SITE_TAGLINE', 'Authentic Italian Marketplace, Restaurants & Cooking Classes');
define('SITE_URL', 'https://www.eataly.com/');
define('BUSINESS_LEGAL_NAME', 'Eataly USA');
define('HQ_ADDRESS', '200 5th Avenue, New York, NY 10010, United States');
define('SUPPORT_PHONE', '(212) 897-2895');
define('FLATIRON_PHONE', '(212) 229-2560');
define('SUPPORT_EMAIL', 'dt-guestrelations@eataly.com');
define('FREE_SHIPPING_THRESHOLD', 135);
define('RETURN_WINDOW_DAYS', 14);

/**
 * Capture UTM & Google Ads GCLID parameters into session without altering page content (no cloaking).
 */
function capture_ad_attribution(): array {
    $keys = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'gclid'];
    if (!isset($_SESSION['ad_attribution'])) {
        $_SESSION['ad_attribution'] = [];
    }
    foreach ($keys as $key) {
        if (isset($_GET[$key]) && is_string($_GET[$key]) && $_GET[$key] !== '') {
            $_SESSION['ad_attribution'][$key] = htmlspecialchars(substr(trim($_GET[$key]), 0, 120), ENT_QUOTES, 'UTF-8');
        }
    }
    return $_SESSION['ad_attribution'];
}

/**
 * Generate or retrieve CSRF token for forms.
 */
function get_csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf_token(?string $token): bool {
    return is_string($token)
        && isset($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$adAttribution = capture_ad_attribution();

/**
 * Curated Marketplace Catalog (grounded in Eataly.com categories)
 */
$catalog = [
    [
        'id' => 'pasta-artisanal',
        'category' => 'Pasta & Sauces',
        'name' => 'Bronze-Die Artisanal Pasta & Tomato Sauce Set',
        'description' => 'Traditional Italian spaghetti, rigatoni, and paccheri paired with slow-simmered marinara and basil pesto.',
        'price' => 48.00,
        'unit' => '4-Piece Pantry Bundle',
        'badge' => 'Bestseller',
    ],
    [
        'id' => 'olive-oil-sicily',
        'category' => 'Oil & Vinegar',
        'name' => 'Sicilian Extra Virgin Olive Oil & Aged Balsamic',
        'description' => 'Cold-extracted organic Sicilian olive oil alongside aged Modena balsamic vinegar for finishing and dressings.',
        'price' => 64.00,
        'unit' => '2-Bottle Duo (500ml + 250ml)',
        'badge' => 'Organic',
    ],
    [
        'id' => 'truffle-collection',
        'category' => 'Truffle & Pistachio',
        'name' => 'Italian Truffle & Pistachio Specialty Box',
        'description' => 'Truffle olive oil, truffle pasta sauce, Sicilian pistachio spread, and crisp taralli crackers.',
        'price' => 89.00,
        'unit' => 'Curated 5-Item Gift Box',
        'badge' => 'Gift Ready',
    ],
    [
        'id' => 'panettone-bakery',
        'category' => 'Bakery & Sweets',
        'name' => 'Classic Milanese Panettone & Amaretti Tin',
        'description' => 'Slow-leavened traditional Italian panettone paired with crisp almond amaretti cookies and cantucci.',
        'price' => 56.00,
        'unit' => '1kg Panettone + 200g Tin',
        'badge' => 'Seasonal',
    ],
    [
        'id' => 'espresso-coffee',
        'category' => 'Coffee & Tea',
        'name' => '100% Arabica Italian Espresso & Biscotti Pairing',
        'description' => 'Whole-bean Italian roast crafted for moka pot or espresso machine, paired with crunchy hazelnut biscotti.',
        'price' => 38.00,
        'unit' => '500g Beans + 250g Biscotti',
        'badge' => 'Roastery',
    ],
    [
        'id' => 'gluten-free-pantry',
        'category' => 'Special Diets',
        'name' => 'Gluten-Free Italian Dinner Kit',
        'description' => 'Artisanal corn-and-rice pasta, San Marzano style tomato passata, and organic olive oil for an effortless dinner.',
        'price' => 52.00,
        'unit' => '4-Item Gluten-Free Kit',
        'badge' => 'Gluten-Free',
    ],
];

/**
 * Verified US Store Locations
 */
$stores = [
    [
        'city' => 'NYC Flatiron',
        'address' => '200 5th Avenue, New York, NY 10010',
        'hours' => 'Daily: 7:00 AM – 11:00 PM',
        'phone' => '(212) 229-2560',
    ],
    [
        'city' => 'NYC Downtown',
        'address' => '101 Liberty Street, New York, NY 10007',
        'hours' => 'Daily: 7:00 AM – 11:00 PM',
        'phone' => '(212) 897-2895',
    ],
    [
        'city' => 'Los Angeles',
        'address' => '10250 Santa Monica Blvd, Los Angeles, CA 90067',
        'hours' => 'Daily: 8:30 AM – 10:00 PM',
        'phone' => '(213) 310-8000',
    ],
    [
        'city' => 'More US Locations',
        'address' => 'NYC SoHo, Boston, Chicago, Dallas, Las Vegas, Silicon Valley, King of Prussia, Short Hills, Aventura, West Palm Beach',
        'hours' => 'Hours vary by marketplace',
        'phone' => '(212) 897-2895',
    ],
];

/**
 * Cooking Classes & Dining Experiences
 */
$experiences = [
    [
        'title' => 'Pasta & Pizza Making Classes',
        'detail' => 'Hands-on workshops led by Eataly chefs covering fresh regional pasta, Neapolitan pizza, and classic Italian baking.',
        'price' => 'From $95 / guest',
    ],
    [
        'title' => 'Authentic Italian Restaurants',
        'detail' => 'Dine in at La Pizza & La Pasta, mozzarella counters, and seasonal regional kitchens across our US marketplaces.',
        'price' => 'Walk-ins & Reservations',
    ],
    [
        'title' => 'Wine, Mixology & Private Events',
        'detail' => 'Curated wine tastings, spritz & negroni classes, corporate catering, and private chef-led dining experiences.',
        'price' => 'Custom Group Packages',
    ],
];

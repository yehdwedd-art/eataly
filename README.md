# Eataly — Google Ads Policy-Compliant PHP Website

## Overview
This PHP 8+ website is a streamlined, conversion-focused landing experience modeled on **Eataly** (`https://www.eataly.com/`), structured to align with **Google Ads Destination Requirements** and **Misrepresentation** policies.

## Key Google Ads Policy Improvements
1. **Crawlability & Speed (`Destination not accessible / working`)**: Server-side rendered PHP with semantic HTML5, zero heavy JS frameworks, and `robots.txt` explicitly permitting `AdsBot-Google`.
2. **Clean Landing Page Experience (`Destination experience`)**: Focused single-row navigation, clear above-the-fold value proposition, zero timed or intrusive popups, and a non-blocking cookie notice.
3. **Business Transparency (`Misrepresentation`)**: Visible legal business name (`Eataly USA`), physical flagship address (`200 5th Avenue, New York, NY 10010`), phone (`(212) 897-2895`), and email (`dt-guestrelations@eataly.com`).
4. **Upfront Pricing, Shipping & Returns**: Transparent USD pricing on all catalog items, clear `$135` free-shipping threshold, and dedicated `shipping-returns.php` (`14-day` return window), `privacy.php`, `terms.php`, and `contact.php` pages.
5. **Ad Attribution Ready**: `config.php` captures `utm_source`, `utm_medium`, `utm_campaign`, `utm_term`, `utm_content`, and `gclid` into the PHP session without altering visible page content (no cloaking).

## Local Setup
Run locally with PHP 8.0+:
```bash
cd eataly-php-site
php -S localhost:8000
```
Then open `http://localhost:8000/index.php`.

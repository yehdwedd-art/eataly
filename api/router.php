<?php
/**
 * Vercel Serverless Router & Local Dev Router for PHP
 * Routes all page requests to /pages/*.php so root .php files are never served as downloads.
 */

$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$requestPath = '/' . ltrim($requestPath, '/');

// Let PHP built-in server serve static assets locally
if (php_sapi_name() === 'cli-server' && preg_match('/\.(css|js|png|jpg|jpeg|gif|svg|ico|txt)$/', $requestPath)) {
    return false;
}

$routes = [
    '/' => 'index.php',
    '/index.php' => 'index.php',
    '/privacy.php' => 'privacy.php',
    '/privacy' => 'privacy.php',
    '/terms.php' => 'terms.php',
    '/terms' => 'terms.php',
    '/shipping-returns.php' => 'shipping-returns.php',
    '/shipping-returns' => 'shipping-returns.php',
    '/contact.php' => 'contact.php',
    '/contact' => 'contact.php',
];

if (!isset($routes[$requestPath])) {
    http_response_code(404);
    $targetFile = 'index.php';
} else {
    $targetFile = $routes[$requestPath];
}

$_SERVER['PHP_SELF'] = '/' . $targetFile;

require __DIR__ . '/../pages/' . $targetFile;

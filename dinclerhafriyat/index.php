<?php
/**
 * Dinçler Hafriyat - ön denetleyici (router)
 * Apache'de .htaccess tüm temiz adresleri buraya yönlendirir.
 * Yerelde test: php -S localhost:8000 index.php
 */
define('DH', true);

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$path = rawurldecode($path);

// PHP yerleşik sunucusu: gerçek dosyaları doğrudan sun
if (PHP_SAPI === 'cli-server') {
    if ($path === '/sitemap.xml') { require __DIR__ . '/sitemap.php'; return true; }
    $file = realpath(__DIR__ . $path);
    if ($path !== '/' && $file && strpos($file, __DIR__) === 0 && is_file($file)) return false;
}

require __DIR__ . '/inc/config.php';
require __DIR__ . '/inc/functions.php';
$PAGES = require __DIR__ . '/inc/pages.php';
$REDIRECTS = require __DIR__ . '/inc/redirects.php';

header('Content-Type: text/html; charset=UTF-8');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('X-Frame-Options: SAMEORIGIN');

$slug = trim($path, '/');

// Eski / alternatif adresler -> 301
if (isset($REDIRECTS[$slug])) {
    header('Location: ' . u($REDIRECTS[$slug]), true, 301);
    exit;
}

// Hacklenen WordPress'ten kalan adresler -> 410 (Google dizinden hızlı silsin)
if (preg_match('~^(wp-admin|wp-content|wp-includes|wp-json|wp-login\.php|xmlrpc\.php|feed|comments/feed|author/|category/|tag/|page/\d+|\?p=)~i', $slug)
    || preg_match('~\.(php|html?|asp|aspx|jsp|cgi|zip|txt)$~i', $slug) || isset($_GET['p']) || isset($_GET['page_id'])) {
    http_response_code(410);
    $is404 = true;
}

if (empty($is404) && isset($PAGES[$slug])) {
    // Kanonik biçim: sonda eğik çizgi
    if ($slug !== '' && substr($path, -1) !== '/') {
        $qs = $_SERVER['QUERY_STRING'] ?? '';
        header('Location: ' . u($slug) . ($qs !== '' ? '?' . $qs : ''), true, 301);
        exit;
    }
    $page = $PAGES[$slug];
} else {
    if (empty($is404)) http_response_code(404);
    $is404 = true;
    $slug = '404';
    $page = [
        'title' => 'Sayfa Bulunamadı | Dinçler Hafriyat Antalya',
        'desc' => 'Aradığınız sayfa bulunamadı. Antalya hafriyat hizmetlerimize anasayfadan ulaşabilirsiniz.',
        'h1' => 'Sayfa Bulunamadı', 'lead' => 'Aradığınız sayfa taşınmış ya da kaldırılmış olabilir. Antalya hafriyat hizmetlerimizden birini seçin ya da bizi arayın.',
        'img' => '', 'alt' => '', 'group' => 'yardimci', 'crumb' => 'Sayfa Bulunamadı', 'faq' => [], 'noindex' => true,
    ];
}

require __DIR__ . '/inc/header.php';
require __DIR__ . '/inc/layout.php';
require __DIR__ . '/inc/footer.php';

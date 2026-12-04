<?php
/** Dinamik site haritası: /sitemap.xml (pages.php'ye eklenen her sayfa otomatik girer) */
if (!defined('DH')) define('DH', true);
require_once __DIR__ . '/inc/config.php';
require_once __DIR__ . '/inc/functions.php';
$PAGES = require __DIR__ . '/inc/pages.php';
header('Content-Type: application/xml; charset=UTF-8');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">' . "\n";
foreach ($PAGES as $slug => $p) {
    if (!empty($p['noindex'])) continue;
    $f = __DIR__ . '/content/' . ($slug === '' ? 'anasayfa' : $slug) . '.php';
    $mod = is_file($f) ? date('Y-m-d', filemtime($f)) : date('Y-m-d');
    echo "  <url>\n    <loc>" . e(abs_url($slug)) . "</loc>\n    <lastmod>$mod</lastmod>\n    <priority>" . ($p['priority'] ?? '0.5') . "</priority>\n";
    if (!empty($p['img'])) {
        echo "    <image:image><image:loc>" . e(SITE_URL . '/assets/img/og/' . $p['img'] . '.jpg') . "</image:loc></image:image>\n";
    }
    echo "  </url>\n";
}
echo "</urlset>\n";

<?php
/** Ortak üst bölüm. Beklenen değişkenler: $slug, $page */
if (!defined('DH')) { http_response_code(403); exit; }
$canon = abs_url($slug);
$og_img = SITE_URL . '/assets/img/og/' . ($page['img'] ?: 'antalya-hafriyat-hero') . '.jpg';
$main = phone_main();
?><!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($page['title']) ?></title>
<meta name="description" content="<?= e($page['desc']) ?>">
<?php if (!empty($page['noindex']) || !empty($is404)): ?>
<meta name="robots" content="noindex, follow">
<?php else: ?>
<meta name="robots" content="index, follow, max-image-preview:large">
<link rel="canonical" href="<?= e($canon) ?>">
<link rel="alternate" hreflang="tr" href="<?= e($canon) ?>">
<link rel="alternate" hreflang="x-default" href="<?= e($canon) ?>">
<?php endif; ?>
<meta name="geo.region" content="TR-07">
<meta name="geo.placename" content="Antalya">
<meta property="og:type" content="<?= $slug === '' ? 'website' : 'article' ?>">
<meta property="og:locale" content="tr_TR">
<meta property="og:site_name" content="<?= e(SITE_NAME) ?>">
<meta property="og:title" content="<?= e($page['title']) ?>">
<meta property="og:description" content="<?= e($page['desc']) ?>">
<meta property="og:url" content="<?= e($canon) ?>">
<meta property="og:image" content="<?= e($og_img) ?>">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="<?= e($page['alt'] ?: $page['h1']) ?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= e($page['title']) ?>">
<meta name="twitter:description" content="<?= e($page['desc']) ?>">
<meta name="twitter:image" content="<?= e($og_img) ?>">
<meta name="theme-color" content="#C4A35A">
<link rel="icon" href="/favicon.ico" sizes="32x32">
<link rel="icon" type="image/png" href="/assets/img/favicon-32.png">
<link rel="apple-touch-icon" href="/assets/img/apple-touch-icon.png">
<link rel="preload" href="/assets/img/logo.webp" as="image" type="image/webp">
<link rel="stylesheet" href="<?= asset('css/style.css') ?>">
<?php if (empty($is404)): ?>
<script type="application/ld+json"><?= schema_for($slug, $page) ?></script>
<?php endif; ?>
</head>
<body class="g-<?= e($page['group']) ?>">
<a class="skip" href="#icerik">İçeriğe geç</a>
<div class="topbar">
  <div class="wrap">
    <span class="tb-addr">📍 <?= e($SITE['address']['full']) ?></span>
    <span class="tb-phones">
      <?php foreach ($SITE['phones'] as $ph): ?>
      <a href="tel:<?= e($ph['tel']) ?>" data-ev="call"><?= e($ph['name']) ?>: <strong><?= e($ph['display']) ?></strong></a>
      <?php endforeach; ?>
    </span>
  </div>
</div>
<header class="site-header">
  <div class="wrap hdr">
    <a class="logo" href="/" aria-label="Dinçler Hafriyat Antalya anasayfa">
      <picture><source srcset="/assets/img/logo.webp" type="image/webp"><img src="/assets/img/logo.png" width="180" height="52" alt="Dinçler Hafriyat Antalya logo"></picture>
    </a>
    <button class="nav-toggle" aria-expanded="false" aria-controls="ana-menu"><span></span><span></span><span></span><span class="sr">Menü</span></button>
    <nav class="nav" id="ana-menu" aria-label="Ana menü">
      <ul>
      <?php foreach ($NAV as $item):
          $active = ($item['slug'] === $slug) || (!empty($item['children']) && isset($item['children'][$slug])); ?>
        <li class="<?= !empty($item['children']) ? 'has-sub' : '' ?><?= $active ? ' active' : '' ?>">
          <a href="<?= u($item['slug']) ?>"<?= $item['slug'] === $slug ? ' aria-current="page"' : '' ?>><?= e($item['label']) ?></a>
          <?php if (!empty($item['children'])): ?>
          <button class="sub-toggle" aria-expanded="false" aria-label="<?= e($item['label']) ?> alt menüsü"></button>
          <ul class="sub">
            <?php foreach ($item['children'] as $cs => $cl): ?>
            <li><a href="<?= u($cs) ?>"<?= $cs === $slug ? ' aria-current="page"' : '' ?>><?= e($cl) ?></a></li>
            <?php endforeach; ?>
          </ul>
          <?php endif; ?>
        </li>
      <?php endforeach; ?>
      </ul>
    </nav>
    <a class="hdr-call" href="tel:<?= e($main['tel']) ?>" data-ev="call"><small>Hemen arayın</small><?= e($main['display']) ?></a>
  </div>
</header>
<main id="icerik">

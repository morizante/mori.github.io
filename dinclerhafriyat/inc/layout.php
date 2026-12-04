<?php
/** Sayfa düzeni: hero + içerik + yan sütun + SSS + ilgili sayfalar */
if (!defined('DH')) { http_response_code(403); exit; }

$content_file = __DIR__ . '/../content/' . ($slug === '' ? 'anasayfa' : $slug) . '.php';

if ($slug === '') { require $content_file; return; }   // Anasayfa kendi düzenini kullanır

$parent = empty($is404) ? breadcrumb_parent($slug, $page) : null;
?>
<section class="page-hero<?= $page['img'] ? '' : ' no-img' ?>">
  <div class="wrap ph-grid">
    <div class="ph-text">
      <nav class="crumbs" aria-label="Sayfa yolu">
        <a href="/">Anasayfa</a> <span aria-hidden="true">›</span>
        <?php if ($parent): ?><a href="<?= u($parent[0]) ?>"><?= e($parent[1]) ?></a> <span aria-hidden="true">›</span><?php endif; ?>
        <span aria-current="page"><?= e($page['crumb']) ?></span>
      </nav>
      <h1><?= e($page['h1']) ?></h1>
      <p class="lead"><?= e($page['lead']) ?></p>
      <div class="ph-btns"><?= call_btn() ?><?= wa_btn() ?></div>
      <ul class="ticks">
        <li>Antalya geneli hizmet</li><li>Ücretsiz keşif ve fiyat</li><li>Kendi makine ve kamyon parkı</li>
      </ul>
    </div>
    <?php if ($page['img']): ?>
    <figure class="ph-img"><?= img_tag($page['img'], $page['alt'], true) ?></figure>
    <?php endif; ?>
  </div>
</section>

<div class="wrap content-grid">
  <article class="prose">
    <?php
    if (!empty($is404)) {
        echo '<h2>Antalya hafriyat sayfalarımız</h2>' . cards(['antalya-bina-yikimi', 'antalya-temel-kazimi', 'antalya-kum-nakliye', 'iletisim']);
    } elseif (is_file($content_file)) {
        require $content_file;
    }
    echo faq_block($page['faq'] ?? [], 'Antalya ' . ($page['crumb']) . ' Hakkında Sık Sorulan Sorular');
    ?>
  </article>
  <aside class="sidebar" aria-label="Hızlı iletişim">
    <div class="side-card side-call">
      <p class="side-title">Hemen Arayın</p>
      <?php foreach ($SITE['phones'] as $ph): ?>
      <a class="side-phone" href="tel:<?= e($ph['tel']) ?>" data-ev="call"><span><?= e($ph['name']) ?></span><strong><?= e($ph['display']) ?></strong></a>
      <?php endforeach; ?>
      <?= wa_btn('WhatsApp\'tan Yazın', 'btn btn-wa btn-block') ?>
    </div>
    <div class="side-card" id="teklif">
      <p class="side-title">Ücretsiz Fiyat Teklifi</p>
      <?= quote_form('yan', true) ?>
    </div>
    <?php if (in_array($page['group'], ['hizmet', 'malzeme', 'ozel', 'bolge'], true)): ?>
    <div class="side-card">
      <p class="side-title">Diğer Antalya Hizmetleri</p>
      <ul class="side-links">
        <?php foreach (array_merge($NAV[2]['children'], $NAV[3]['children']) as $s => $l): if ($s === $slug) continue; ?>
        <li><a href="<?= u($s) ?>"><?= e($l) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <?php endif; ?>
  </aside>
</div>

<?php if (!empty($page['related'])): ?>
<section class="related">
  <div class="wrap">
    <h2>İlgili Antalya Hizmetleri</h2>
    <?= cards($page['related'], 'h3') ?>
  </div>
</section>
<?php endif;

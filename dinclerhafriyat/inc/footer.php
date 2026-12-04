<?php
if (!defined('DH')) { http_response_code(403); exit; }
?>
</main>
<section class="cta-band" aria-label="Hemen arayın">
  <div class="wrap cta-in">
    <div>
      <p class="cta-title">Antalya'da hafriyat, yıkım ya da nakliye işiniz mi var?</p>
      <p>Arayın, işinizi dinleyelim; aynı gün fiyat verelim.</p>
    </div>
    <div class="cta-btns"><?= call_btn('Hemen Ara: ' . phone_main()['display']) ?><?= wa_btn('WhatsApp\'tan Yaz') ?></div>
  </div>
</section>
<footer class="site-footer">
  <div class="wrap f-grid">
    <div class="f-about">
      <img src="/assets/img/logo-white.png" width="180" height="52" alt="Dinçler Hafriyat Antalya" loading="lazy">
      <p>Dinçler Hafriyat; Antalya Kepez merkezli hafriyat, yıkım, altyapı kazısı, lowbed nakliyat ve kum, mıcır, agrega temini yapan yerel bir firmadır.</p>
      <address>
        <?= e($SITE['address']['full']) ?><br>
        <?php foreach ($SITE['phones'] as $ph): ?>
        <a href="tel:<?= e($ph['tel']) ?>" data-ev="call"><?= e($ph['name']) ?>: <?= e($ph['display']) ?></a><br>
        <?php endforeach; ?>
        <a href="mailto:<?= e(MAIL_TO) ?>"><?= e(MAIL_TO) ?></a>
      </address>
    </div>
    <div>
      <p class="f-title">Antalya Hafriyat Hizmetleri</p>
      <ul>
        <?php foreach ($NAV[2]['children'] as $s => $l): ?><li><a href="<?= u($s) ?>"><?= e($l) ?></a></li><?php endforeach; ?>
        <li><a href="/antalya-hafriyat-fiyatlari/">Antalya Hafriyat Fiyatları</a></li>
      </ul>
    </div>
    <div>
      <p class="f-title">Antalya Malzeme Temini</p>
      <ul>
        <?php foreach ($NAV[3]['children'] as $s => $l): ?><li><a href="<?= u($s) ?>"><?= e($l) ?></a></li><?php endforeach; ?>
      </ul>
      <p class="f-title">Hizmet Bölgeleri</p>
      <ul>
        <?php foreach ($NAV[4]['children'] as $s => $l): ?><li><a href="<?= u($s) ?>"><?= e($l) ?></a></li><?php endforeach; ?>
      </ul>
    </div>
    <div>
      <p class="f-title">Kurumsal</p>
      <ul>
        <li><a href="/about-us/">Hakkımızda</a></li>
        <li><a href="/iletisim/">İletişim</a></li>
        <li><a href="/hizmetlerimiz/">Tüm Hizmetler</a></li>
        <li><a href="/kvkk-aydinlatma-metni/">KVKK Aydınlatma Metni</a></li>
      </ul>
    </div>
  </div>
  <div class="wrap f-bottom">© <?= date('Y') ?> Dinçler Hafriyat · Antalya Hafriyat Firması · Tüm hakları saklıdır.</div>
</footer>
<nav class="mobile-bar" aria-label="Hızlı iletişim">
  <a href="tel:<?= e(phone_main()['tel']) ?>" class="mb-call" data-ev="call"><svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24"><path fill="currentColor" d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25 11.4 11.4 0 0 0 3.6.57 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.57a1 1 0 0 1-.25 1z"/></svg>Hemen Ara</a>
  <a href="<?= e(wa_link()) ?>" class="mb-wa" target="_blank" rel="noopener" data-ev="whatsapp"><svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24"><path fill="currentColor" d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2z"/></svg>WhatsApp</a>
  <a href="#teklif" class="mb-form">Teklif Al</a>
</nav>
<a class="wa-float" href="<?= e(wa_link()) ?>" target="_blank" rel="noopener" aria-label="WhatsApp ile yazın" data-ev="whatsapp"><svg aria-hidden="true" width="30" height="30" viewBox="0 0 24 24"><path fill="#fff" d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm5.3 14.1c-.2.6-1.3 1.2-1.8 1.2-.5.1-1 .2-3.3-.7a11.4 11.4 0 0 1-4.4-3.9 5 5 0 0 1-1-2.7 2.9 2.9 0 0 1 .9-2.2 1 1 0 0 1 .7-.3h.5c.2 0 .4 0 .6.5l.9 2.1a.5.5 0 0 1 0 .5l-.3.5-.4.5c-.1.1-.3.3-.1.6a8.6 8.6 0 0 0 1.6 2 7.8 7.8 0 0 0 2.3 1.4c.3.1.5.1.6-.1l.9-1.1c.2-.3.4-.2.7-.1l2 1c.3.1.5.2.6.3a2.5 2.5 0 0 1-.1 1.5z"/></svg></a>
<script src="<?= asset('js/main.js') ?>" defer></script>
</body>
</html>

<?php if (!defined('DH')) { http_response_code(403); exit; } ?>
<h2>Antalya Hafriyat İçin Bize Ulaşın</h2>
<p>Antalya'daki hafriyat, yıkım, kazı ya da malzeme nakliyesi işiniz için en hızlı yol bizi doğrudan aramaktır. Aşağıdaki numaralardan birine ulaşamazsanız diğerini deneyin ya da WhatsApp'tan mesaj bırakın; en kısa sürede dönüş yapıyoruz.</p>
<div class="two-col">
  <div class="contact-box">
    <h3>Telefon</h3>
    <p>
      <?php foreach ($SITE['phones'] as $ph): ?>
      <?= e($ph['name']) ?>: <a href="tel:<?= e($ph['tel']) ?>" data-ev="call"><strong><?= e($ph['display']) ?></strong></a><br>
      <?php endforeach; ?>
    </p>
    <h3>Adres</h3>
    <p><?= e($SITE['address']['full']) ?></p>
    <h3>E-posta</h3>
    <p><a href="mailto:<?= e(MAIL_TO) ?>"><?= e(MAIL_TO) ?></a></p>
    <?= wa_btn('WhatsApp\'tan Yazın') ?>
  </div>
  <div>
    <h3>Teklif Formu</h3>
    <p>Formu doldurun, Antalya'daki işiniz için sizi arayalım.</p>
    <?= quote_form('iletisim') ?>
  </div>
</div>
<h2>Konumumuz</h2>
<p>Kepez Beşkonaklılar Mahallesi'nde, Altınova Caddesi üzerindeyiz. Yol tarifi için haritayı kullanabilirsiniz.</p>
<iframe class="map" title="Dinçler Hafriyat Antalya Kepez konum haritası" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="https://maps.google.com/maps?q=<?= rawurlencode($SITE['maps_query']) ?>&amp;z=14&amp;output=embed"></iframe>
<p><a href="https://www.google.com/maps/search/?api=1&amp;query=<?= rawurlencode($SITE['maps_query']) ?>" target="_blank" rel="noopener">Google Haritalar'da aç →</a></p>
<h2>Fiyat Alırken Hazır Bulundurun</h2>
<ul>
  <li>İşin yapılacağı ilçe ve mahalle (mümkünse konum)</li>
  <li>Yapılacak işin kısa tanımı (yıkım, kazı, moloz, malzeme vb.)</li>
  <li>Yaklaşık ölçüler veya proje bilgisi</li>
  <li>Sahadan ve giriş yolundan birkaç fotoğraf</li>
</ul>

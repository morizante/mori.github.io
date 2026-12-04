<?php if (!defined('DH')) { http_response_code(403); exit; } ?>
<h2>Antalya'da Hafriyat ve Yıkım Hizmetleri</h2>
<p>Bir yapının ömrü toprakla başlar ve toprakla biter: eski bina yıkılır, moloz kaldırılır, temel kazılır, altyapı kanalları açılır, dolgu yapılır ve son olarak bahçe toprağı serilir. Dinçler Hafriyat olarak Antalya'da bu zincirin tüm halkalarında hizmet veriyoruz.</p>
<?= cards(array_keys($NAV[2]['children']), 'h3') ?>
<h2>Antalya'da Malzeme Temini ve Taşıma</h2>
<p>Şantiyenizin ihtiyaç duyduğu kum, mıcır, agrega, stabilize ve dolgu toprağını da tedarik edip kendi kamyonlarımızla teslim ediyoruz.</p>
<?= cards(array_keys($NAV[3]['children']), 'h3') ?>
<?= inline_cta('Hangi hizmete ihtiyacınız olduğundan emin değil misiniz? Arayın, işinizi dinleyip yönlendirelim.') ?>
<h2>Fiyat Bilgisi</h2>
<p>Hizmetlerimizin fiyatı işin hacmi, zemin ve mesafeye göre belirlenir. Ayrıntılar için <a href="/antalya-hafriyat-fiyatlari/">Antalya hafriyat fiyatları</a> sayfamızı okuyabilir ya da doğrudan arayarak ücretsiz keşif isteyebilirsiniz.</p>

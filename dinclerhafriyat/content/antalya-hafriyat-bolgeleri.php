<?php if (!defined('DH')) { http_response_code(403); exit; } ?>
<h2>Antalya'da Hizmet Verdiğimiz İlçeler</h2>
<p>Merkezimiz Kepez Beşkonaklılar Mahallesi'nde, Altınova Caddesi üzerindedir. Bu konum, Antalya'nın merkez ilçelerine ve havalimanı yönündeki Aksu ile Serik'e hızlı ulaşım sağlar. Aşağıda en sık çalıştığımız ilçeleri ve bu ilçelerin kendine özgü koşullarını bulabilirsiniz.</p>
<?= cards(array_keys($NAV[4]['children']), 'h3') ?>
<h2>Listede Olmayan Bir Yerde misiniz?</h2>
<p>Konyaaltı'nın batısı, Kemer yolu, Kumluca ve Manavgat yönündeki işler için de makine ve kamyon planlıyoruz. Uzak bölgelerde makine taşıma bedeli teklife ayrıca eklenir; aynı bölgede birden fazla iş birleştirildiğinde bu maliyet azalır.</p>
<?= inline_cta('Antalya\'nın neresinde olursanız olun, işinizi anlatın, size en uygun planı yapalım.') ?>

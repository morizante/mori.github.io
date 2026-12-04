<?php if (!defined('DH')) { http_response_code(403); exit; } ?>
<section class="hero">
  <div class="wrap hero-grid">
    <div>
      <span class="eyebrow">Kepez merkezli · Antalya geneli hizmet</span>
      <h1>Antalya Hafriyat Firması <span>Dinçler Hafriyat</span></h1>
      <p class="lead"><?= e($page['lead']) ?></p>
      <div class="hero-btns"><?= call_btn('Hemen Ara: ' . phone_main()['display']) ?><?= wa_btn('WhatsApp\'tan Fiyat Al') ?></div>
      <ul class="ticks">
        <li>Ücretsiz keşif</li><li>Aynı gün fiyat</li><li>İzinli döküm sahası</li><li>Operatörlü makine</li>
      </ul>
      <div class="hero-phones">
        <?php foreach ($SITE['phones'] as $ph): ?>
        <a href="tel:<?= e($ph['tel']) ?>" data-ev="call">📞 <?= e($ph['name']) ?>: <strong><?= e($ph['display']) ?></strong></a>
        <?php endforeach; ?>
      </div>
    </div>
    <figure class="hero-img" style="margin:0"><?= img_tag('antalya-hafriyat-hero', $page['alt'], true) ?></figure>
  </div>
</section>

<div class="wrap">
  <div class="stats">
    <div class="stat"><b>Temel &amp; Kazı</b><span>Bina, bodrum, havuz</span></div>
    <div class="stat"><b>Yıkım &amp; Moloz</b><span>Ev, apartman, depo</span></div>
    <div class="stat"><b>Kum · Mıcır · Agrega</b><span>Şantiyeye teslim</span></div>
    <div class="stat"><b>Lowbed Nakliye</b><span>İş makinesi taşıma</span></div>
  </div>
</div>

<section class="section" id="hizmetler">
  <div class="wrap">
    <div class="section-head">
      <h2>Antalya Hafriyat Hizmetlerimiz</h2>
      <p>Antalya'da bir inşaatın toprakla ilgili bütün işleri bizde: eski yapının yıkılması, molozun kaldırılması, temelin kazılması, altyapı kanallarının açılması, dolgunun serilip sıkıştırılması ve bahçe toprağının getirilmesi. Her işi kendi makinemiz, kendi kamyonumuz ve kendi operatörümüzle yapıyoruz; bu sayede Antalya'daki işinizde başka firmaya bağımlı kalmadan planlanan günde başlıyoruz.</p>
    </div>
    <?= cards(array_keys($NAV[2]['children']), 'h3') ?>
  </div>
</section>

<section class="section alt" id="malzeme">
  <div class="wrap">
    <div class="section-head">
      <h2>Antalya Kum, Mıcır ve Agrega Temini</h2>
      <p>Şantiyenizin malzeme ihtiyacını da aynı firmadan karşılayın. Antalya'da inşaat kumu, farklı boyutlarda mıcır, stabilize, dolgu toprağı ve bahçe toprağını tedarik edip damperli kamyonlarımızla istediğiniz noktaya döküyoruz.</p>
    </div>
    <?= cards(array_keys($NAV[3]['children']), 'h3') ?>
  </div>
</section>

<section class="section">
  <div class="wrap two-col">
    <div class="prose">
      <h2>Neden Antalya'da Dinçler Hafriyat?</h2>
      <p>Antalya'da hafriyat firması ararken çoğu kişinin karşılaştığı sorun aynıdır: telefonla verilen fiyat sahada değişir, kamyon zamanında gelmez, toprak nereye döküldüğü belli olmayan bir yere gider. Dinçler Hafriyat olarak işi baştan net konuşuyor, sahayı görüp fiyatı öyle veriyoruz.</p>
      <p>Merkezimiz Kepez'de, Altınova Caddesi üzerinde. Antalya'nın merkez ilçeleri Kepez, Muratpaşa, Konyaaltı, Döşemealtı ve Aksu'ya kısa sürede ulaşıyor; Serik, Belek ve Lara'daki projelere de düzenli olarak makine ve kamyon gönderiyoruz.</p>
      <h3>Antalya hafriyat işinde nasıl çalışıyoruz?</h3>
      <ol class="steps">
        <li><strong>Arayın ya da yazın.</strong> İşin yerini, yaklaşık ölçüsünü ve mümkünse birkaç fotoğrafını paylaşın.</li>
        <li><strong>Keşif ve fiyat.</strong> Gerekirse yerinde bakıyor, zemini ve giriş-çıkışı görüp net fiyat veriyoruz.</li>
        <li><strong>Planlama.</strong> Makine, kamyon sayısı ve döküm sahasını belirleyip iş gününü netleştiriyoruz.</li>
        <li><strong>İş başı ve teslim.</strong> İşi bitirip sahayı temiz bırakıyor, sonraki aşamaya hazır teslim ediyoruz.</li>
      </ol>
    </div>
    <div class="why">
      <div><b>Kendi makine parkı</b>Ekskavatör, beko loder, silindir ve damperli kamyonlarımız kendimize ait; kiralık makine beklemiyoruz.</div>
      <div><b>Mevzuata uygun döküm</b>Antalya'da çıkan hafriyat ve moloz izinli döküm sahalarına taşınır; size sorun çıkaracak döküm yapılmaz.</div>
      <div><b>Tek muhatap</b>Yıkımdan malzeme teminine kadar tüm işler tek firmada; ekipler arası koordinasyonla vakit kaybetmezsiniz.</div>
      <div><b>Şeffaf fiyat</b>Fiyatı neyin belirlediğini açıkça anlatıyor, sonradan sürpriz kalem çıkarmıyoruz.</div>
    </div>
  </div>
</section>

<section class="section alt" id="bolgeler">
  <div class="wrap">
    <div class="section-head">
      <h2>Antalya'nın Her İlçesine Hafriyat Hizmeti</h2>
      <p>İlçenizi seçin; o bölgedeki zemin yapısı, sık yapılan işler ve çalışma koşulları hakkında bilgi alın.</p>
    </div>
    <ul class="areas">
      <?php foreach ($NAV[4]['children'] as $s => $l): ?><li><a href="<?= u($s) ?>">Antalya <?= e($l) ?></a></li><?php endforeach; ?>
      <li><a href="/antalya-hafriyat-bolgeleri/">Tüm bölgeler →</a></li>
    </ul>
  </div>
</section>

<section class="section">
  <div class="wrap two-col">
    <div class="prose">
      <h2>Antalya'da Hafriyat Neden Uzman İşidir?</h2>
      <p>Antalya, tek bir şehrin içinde birbirinden çok farklı zeminleri barındırır. Konyaaltı ve Döşemealtı'nın yamaçlarında kayaya, Kepez'in ovasında sıkı kil ve konglomeraya, Lara ve Kundu'da kumlu sahil zeminine, Aksu ve Serik'in tarım arazilerinde yumuşak toprağa ve yer yer yüksek yeraltı suyuna rastlanır. Aynı ekskavatör, aynı kova ve aynı iş planı her yerde işe yaramaz.</p>
      <p>Ayrıca Antalya'nın turizm sezonunda trafik yoğunluğu artar, şehir içi dar sokaklarda kamyon manevrası zorlaşır, sitelerde çalışma saatleri kısıtlanır. Deneyimli bir hafriyat firması bu koşulları önceden hesaba katar: kamyon seferlerini trafik saatlerine göre planlar, komşu yapıları korur, yolu temiz bırakır.</p>
      <p>Dinçler Hafriyat olarak Antalya'nın bu farklı koşullarını yakından tanıyoruz. İşinizi anlatın, size en uygun makine ve yöntemle en ekonomik çözümü önerelim. Fiyatları merak ediyorsanız <a href="/antalya-hafriyat-fiyatlari/">Antalya hafriyat fiyatlarını etkileyen kalemler</a> sayfamıza göz atabilirsiniz.</p>
    </div>
    <div class="side-card" id="teklif">
      <h2 style="font-size:1.4rem">Ücretsiz Fiyat Teklifi Alın</h2>
      <p>Formu doldurun, Antalya'daki işiniz için sizi hemen arayalım.</p>
      <?= quote_form('ana') ?>
    </div>
  </div>
</section>

<section class="section alt">
  <div class="wrap" style="max-width:900px">
    <?= faq_block($page['faq'], 'Antalya Hafriyat Hakkında Sık Sorulan Sorular') ?>
  </div>
</section>

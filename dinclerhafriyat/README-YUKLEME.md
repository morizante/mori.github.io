# Dinçler Hafriyat – Yükleme Rehberi (dinclerhafriyat.com)

Bu klasör sitenin tamamıdır. WordPress yoktur; sade PHP + HTML + küçük bir JS dosyasıyla çalışır.
Hiçbir veritabanı gerekmez.

## 1. Yüklemeden önce: eski (hacklenen) siteyi temizleyin
1. Hosting panelinden **tüm şifreleri değiştirin**: cPanel/Plesk, FTP, e-posta ve veritabanı.
2. `public_html` (ya da `httpdocs`) içindeki **eski WordPress dosyalarının hepsini silin** (wp-admin, wp-content, wp-includes, wp-*.php, eski .htaccess dahil). Virüslü dosya kalmaması için klasörü tamamen boşaltın.
3. Eski WordPress veritabanına artık gerek yok; yedeğini alıp silebilirsiniz.

## 2. Yükleme
1. Bu klasörün **içindeki her şeyi** (`.htaccess` dahil, gizli dosyaları göster seçeneğini açın) `public_html` içine yükleyin.
   `index.php` doğrudan `public_html/index.php` konumunda olmalı.
2. `README-YUKLEME.md` dosyasını yüklemenize gerek yok (yüklense de .htaccess erişimi engeller).
3. PHP sürümü: **PHP 8.0 veya üstü** seçin (en az 7.4).
4. **SSL (https) açık olmalı.** Panelden ücretsiz Let's Encrypt sertifikasını etkinleştirin. `.htaccess` tüm trafiği `https://dinclerhafriyat.com` adresine yönlendirir.
   SSL yoksa site açılmaz: o durumda `.htaccess` içindeki "1) HTTPS'e zorla" bölümündeki 3 satırın başına `#` koyun.

## 3. Mutlaka değiştirin: `inc/config.php`
| Ayar | Ne yapmalı |
|---|---|
| `MAIL_TO` | Teklif formlarının geleceği e-posta. Şu an `info@dinclerhafriyat.com`. Bu adresi hosting panelinden oluşturun ya da kendi adresinizi yazın. |
| `MAIL_FROM` | `noreply@dinclerhafriyat.com` gibi alan adınıza ait bir adres olmalı (yoksa e-postalar spam'e düşebilir). |
| `FORM_SECRET` | Rastgele uzun bir metinle değiştirin (örn. 40 karakter karışık harf/rakam). |
| `whatsapp` | WhatsApp butonu şu an Hüseyin Bey'in numarasına (0532 724 53 94) gidiyor. |

Telefonlar ve adres de yalnızca bu dosyadan değişir; tüm sayfalar otomatik güncellenir.

**Form çalışıyor mu?** Yükledikten sonra iletişim sayfasındaki formu bir kez doldurun. E-posta gelmezse
hostinginizin PHP `mail()` desteğini açmasını isteyin. E-posta gitmese bile talepler sunucuda
`_talepler/talepler-YYYY-AA.log` dosyasına yazılır (bu klasör dışarıdan erişime kapalıdır).

## 4. Değiştirilmesi önerilen görseller (gerçek fotoğraflar)
Sitedeki tüm görseller hafriyat temalı **çizimlerdir (SVG)**; telif sorunu yoktur ama kendi iş fotoğraflarınız
Google'da çok daha iyi sonuç verir. Değiştirmek çok kolay: **aynı adla `.webp` (ya da `.jpg`) dosyasını aynı klasöre yükleyin**,
site çizim yerine fotoğrafı otomatik kullanır. Fotoğraflar **1200×750 piksel** (yatay, 16:10) ve tercihen 200 KB altı olsun.
Dosya adlarını değiştirmeyin; adlar SEO için "antalya-..." olarak ayarlandı.

| Şu anki çizim | Yükleyeceğiniz fotoğraf |
|---|---|
| `assets/img/antalya-agrega-temini.svg` | `assets/img/antalya-agrega-temini.webp` |
| `assets/img/antalya-aksu-hafriyat.svg` | `assets/img/antalya-aksu-hafriyat.webp` |
| `assets/img/antalya-altyapi-kanal.svg` | `assets/img/antalya-altyapi-kanal.webp` |
| `assets/img/antalya-bahce-topragi.svg` | `assets/img/antalya-bahce-topragi.webp` |
| `assets/img/antalya-beko-loder-kiralama.svg` | `assets/img/antalya-beko-loder-kiralama.webp` |
| `assets/img/antalya-bina-yikimi.svg` | `assets/img/antalya-bina-yikimi.webp` |
| `assets/img/antalya-dolgu-topragi.svg` | `assets/img/antalya-dolgu-topragi.webp` |
| `assets/img/antalya-dosemealti-hafriyat.svg` | `assets/img/antalya-dosemealti-hafriyat.webp` |
| `assets/img/antalya-ekskavator-kiralama.svg` | `assets/img/antalya-ekskavator-kiralama.webp` |
| `assets/img/antalya-hafriyat-fiyatlari.svg` | `assets/img/antalya-hafriyat-fiyatlari.webp` |
| `assets/img/antalya-hafriyat-hero.svg` | `assets/img/antalya-hafriyat-hero.webp` |
| `assets/img/antalya-hafriyat-kamyonu.svg` | `assets/img/antalya-hafriyat-kamyonu.webp` |
| `assets/img/antalya-is-makinesi-kiralama.svg` | `assets/img/antalya-is-makinesi-kiralama.webp` |
| `assets/img/antalya-kepez-hafriyat.svg` | `assets/img/antalya-kepez-hafriyat.webp` |
| `assets/img/antalya-konyaalti-hafriyat.svg` | `assets/img/antalya-konyaalti-hafriyat.webp` |
| `assets/img/antalya-kum-nakliye.svg` | `assets/img/antalya-kum-nakliye.webp` |
| `assets/img/antalya-micir-nakliye.svg` | `assets/img/antalya-micir-nakliye.webp` |
| `assets/img/antalya-muratpasa-hafriyat.svg` | `assets/img/antalya-muratpasa-hafriyat.webp` |
| `assets/img/antalya-serik-hafriyat.svg` | `assets/img/antalya-serik-hafriyat.webp` |
| `assets/img/antalya-stabilize-malzeme.svg` | `assets/img/antalya-stabilize-malzeme.webp` |
| `assets/img/antalya-temel-kazimi.svg` | `assets/img/antalya-temel-kazimi.webp` |
| `assets/img/dolgu-sikistirma-tesviye.svg` | `assets/img/dolgu-sikistirma-tesviye.webp` |
| `assets/img/hakkimizda.svg` | `assets/img/hakkimizda.webp` |
| `assets/img/hizmet-bolgeleri.svg` | `assets/img/hizmet-bolgeleri.webp` |
| `assets/img/iletisim.svg` | `assets/img/iletisim.webp` |
| `assets/img/lowbed-agir-nakliyat.svg` | `assets/img/lowbed-agir-nakliyat.webp` |
| `assets/img/moloz-atimi-nakliye.svg` | `assets/img/moloz-atimi-nakliye.webp` |

Sosyal medya paylaşım görselleri `assets/img/og/` klasöründedir (1200×630 JPG). İsterseniz aynı adla kendi fotoğraflarınızla değiştirin.

**Logo:** `assets/img/logo.png`, `logo.webp` (renkli, şeffaf) ve `logo-white.png` (footer için beyaz) gönderdiğiniz logodan üretildi.
Favicon: `favicon.ico`, `assets/img/favicon-32.png`, `assets/img/apple-touch-icon.png`.

## 5. Metinleri kontrol edin
İçerikler Antalya'ya özel ve her sayfada farklı yazıldı. Lütfen bir kez okuyup **sahip olmadığınız bir makine ya da vermediğiniz bir hizmet**
geçiyorsa (ör. silindir, şehirlerarası lowbed, kırıcı) ilgili cümleyi silin. Sayfa metinleri `content/` klasöründe, başlık/açıklama/SSS'ler `inc/pages.php` dosyasındadır.
Çalışma saatlerinizi eklemek isterseniz söyleyin; Google için yapısal veriye de eklenebilir.
`content/kvkk-aydinlatma-metni.php` bir taslaktır; bir hukukçuya kontrol ettirmeniz önerilir.

## 6. Google için yapılacaklar (sıralamayı geri almak için önemli)
1. **Google Search Console** (search.google.com/search-console) → mülkünüzü açın → *Site haritaları* → `sitemap.xml` gönderin.
2. Eski hack'ten kalan spam sayfalar `410 Gone` döner (wp-*, .html, ?p= vb.); Google bunları kısa sürede dizinden düşürür.
   Search Console'da *Güvenlik sorunları* bölümünde uyarı varsa site temizlendikten sonra *İnceleme iste*'ye basın.
3. Önemli sayfalar için *URL Denetimi* → *Dizine eklenmesini iste*: anasayfa, bina yıkımı, temel kazımı, kum, mıcır, agrega.
4. **Google İşletme Profili** (business.google.com): adres, telefon ve web sitesi aynı yazılmalı:
   *Beşkonaklılar, 4407. Sokak, Altınova Cd., 07010 Kepez/Antalya – 0 532 724 53 94 – https://dinclerhafriyat.com*. İş fotoğrafları ekleyin, müşterilerden yorum isteyin.
5. (İsteğe bağlı) Google Analytics 4 kurulursa telefon ve WhatsApp tıklamaları `telefon_arama` / `whatsapp_tiklama` olayı olarak otomatik ölçülür. GA4 kodunu `inc/header.php` içinde `</head>` öncesine ekleyin.

## 7. Adres yapısı
Eski WordPress adresleri aynen korundu (sonunda `/` ile): `/iletisim/`, `/about-us/`, `/antalya-bina-yikimi/`, `/antalya-temel-kazimi/`,
`/antalya-altyapi-kazi-kanal-calismalari/`, `/dolgu-sikistirma-ve-tesviye/`, `/antalya-bahce-topragi/`, `/moloz-atimi-ve-nakliye-isleri/`,
`/lowbed-agir-nakliyat/`, `/antalya-kum-nakliye/`, `/antalya-micir-nakliye-temini/`, `/antalya-agrega-temini-nakliyat/`.
`/iletisim` gibi sonu `/` olmayan adresler 301 ile doğru adrese yönlenir. `/hakkimizda` → `/about-us/` yönlendirilir.

Yeni sayfalar: `/hizmetlerimiz/`, `/antalya-hafriyat-fiyatlari/`, `/antalya-hafriyat-kamyonu/`, `/antalya-is-makinesi-kiralama/`,
`/antalya-ekskavator-kiralama/`, `/antalya-beko-loder-kiralama/`, `/antalya-dolgu-topragi/`, `/antalya-stabilize-malzeme/`,
`/antalya-hafriyat-bolgeleri/`, `/antalya-kepez-hafriyat/`, `/antalya-muratpasa-hafriyat/`, `/antalya-konyaalti-hafriyat/`,
`/antalya-dosemealti-hafriyat/`, `/antalya-aksu-hafriyat/`, `/antalya-serik-hafriyat/`, `/kvkk-aydinlatma-metni/`.

Yeni sayfa eklemek: `inc/pages.php` içine kayıt + `content/<adres>.php` dosyası. Site haritasına otomatik girer.
Ek yönlendirmeler `inc/redirects.php` dosyasındadır.

## 8. Bilgisayarınızda denemek
PHP kuruluysa klasörde `php -S localhost:8000 index.php` çalıştırıp tarayıcıda `http://localhost:8000` açın.

## Klasör yapısı
```
.htaccess            temiz adresler, https, gzip, önbellek, güvenlik
index.php            yönlendirici (tüm sayfalar buradan çalışır)
teklif.php           teklif formu işleyici (spam korumalı)
sitemap.php          /sitemap.xml (otomatik)
robots.txt
inc/config.php       telefon, adres, e-posta, menü  ← sadece burayı düzenleyin
inc/pages.php        sayfa başlıkları, açıklamalar, SSS
inc/header.php       ortak üst kısım (menü, meta etiketleri, şema)
inc/footer.php       ortak alt kısım (iletişim, mobil arama çubuğu)
inc/layout.php       iç sayfa düzeni
content/*.php        sayfa metinleri
assets/css, js, img  stil, betik, görseller
_talepler/           form yedek kayıtları (erişime kapalı)
```

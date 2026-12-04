<?php
if (!defined('DH')) { http_response_code(403); exit; }

/** HTML kaçışlı yazdırma */
function e(?string $s): string { return htmlspecialchars((string)$s, ENT_QUOTES | ENT_HTML5, 'UTF-8'); }

/** Site içi adres: '' => '/', 'iletisim' => '/iletisim/' */
function u(string $slug = ''): string { return $slug === '' ? '/' : '/' . $slug . '/'; }

/** Tam (canonical) adres */
function abs_url(string $slug = ''): string { return SITE_URL . u($slug); }

function asset(string $path): string { return '/assets/' . $path . '?v=' . SITE_VER; }

function wa_link(): string {
    global $SITE;
    return 'https://wa.me/' . $SITE['whatsapp'] . '?text=' . rawurlencode($SITE['whatsapp_text']);
}

function phone_main(): array { global $SITE; return $SITE['phones'][0]; }

/** Sayfa başlığını menüdeki kısa etiketten bulur (ilgili sayfa kartları için) */
function page_label(string $slug): string {
    global $PAGES;
    return $PAGES[$slug]['h1'] ?? $slug;
}

/** SVG görsel etiketi (lazy, boyutlu: CLS olmaz) */
function img_tag(string $name, string $alt, bool $eager = false, string $class = ''): string {
    if ($name === '') return '';
    $attr = $eager ? 'fetchpriority="high"' : 'loading="lazy"';
    // Gerçek fotoğraf yüklendiyse (aynı adla .webp veya .jpg) otomatik onu kullan
    $ext = 'svg';
    foreach (['webp', 'jpg'] as $x) {
        if (is_file(__DIR__ . '/../assets/img/' . $name . '.' . $x)) { $ext = $x; break; }
    }
    return '<img src="/assets/img/' . e($name) . '.' . $ext . '" width="1200" height="750" alt="' . e($alt) . '" ' . $attr
        . ' decoding="async"' . ($class ? ' class="' . e($class) . '"' : '') . '>';
}

/** Arama butonu */
function call_btn(string $label = 'Hemen Ara', string $class = 'btn btn-call'): string {
    $p = phone_main();
    return '<a class="' . e($class) . '" href="tel:' . e($p['tel']) . '" data-ev="call">'
        . '<svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24"><path fill="currentColor" d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25 11.4 11.4 0 0 0 3.6.57 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.57a1 1 0 0 1-.25 1z"/></svg>'
        . '<span>' . e($label) . '</span></a>';
}

function wa_btn(string $label = 'WhatsApp', string $class = 'btn btn-wa'): string {
    return '<a class="' . e($class) . '" href="' . e(wa_link()) . '" target="_blank" rel="noopener" data-ev="whatsapp">'
        . '<svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24"><path fill="currentColor" d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm5.3 14.1c-.2.6-1.3 1.2-1.8 1.2-.5.1-1 .2-3.3-.7a11.4 11.4 0 0 1-4.4-3.9 5 5 0 0 1-1-2.7 2.9 2.9 0 0 1 .9-2.2 1 1 0 0 1 .7-.3h.5c.2 0 .4 0 .6.5l.9 2.1a.5.5 0 0 1 0 .5l-.3.5-.4.5c-.1.1-.3.3-.1.6a8.6 8.6 0 0 0 1.6 2 7.8 7.8 0 0 0 2.3 1.4c.3.1.5.1.6-.1l.9-1.1c.2-.3.4-.2.7-.1l2 1c.3.1.5.2.6.3a2.5 2.5 0 0 1-.1 1.5z"/></svg>'
        . '<span>' . e($label) . '</span></a>';
}

/** Form güvenlik jetonu: zaman damgası + HMAC */
function form_token(): array {
    $ts = (string)time();
    return [$ts, hash_hmac('sha256', $ts, FORM_SECRET)];
}

/** Sayfa için JSON-LD şeması */
function schema_for(string $slug, array $p): string {
    global $SITE, $PAGES;
    $biz = [
        '@type' => ['LocalBusiness', 'GeneralContractor'],
        '@id' => SITE_URL . '/#isletme',
        'name' => SITE_NAME,
        'alternateName' => 'Dinçler Hafriyat Antalya',
        'url' => SITE_URL . '/',
        'logo' => SITE_URL . '/assets/img/logo.png',
        'image' => SITE_URL . '/assets/img/og-antalya-hafriyat.jpg',
        'description' => 'Antalya hafriyat firması: temel kazısı, bina yıkımı, kanal kazısı, moloz atımı, lowbed nakliyat, kum, mıcır ve agrega temini.',
        'telephone' => $SITE['phones'][0]['tel'],
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => $SITE['address']['street'],
            'addressLocality' => $SITE['address']['district'],
            'addressRegion' => $SITE['address']['city'],
            'postalCode' => $SITE['address']['postal'],
            'addressCountry' => $SITE['address']['country'],
        ],
        'areaServed' => array_merge(
            [['@type' => 'City', 'name' => 'Antalya']],
            array_map(fn($a) => ['@type' => 'Place', 'name' => $a . ', Antalya'], $SITE['areas'])
        ),
        'contactPoint' => array_map(fn($ph) => [
            '@type' => 'ContactPoint', 'telephone' => $ph['tel'], 'name' => $ph['name'],
            'contactType' => 'customer service', 'areaServed' => 'TR', 'availableLanguage' => 'Turkish',
        ], $SITE['phones']),
        'hasMap' => 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($SITE['maps_query']),
    ];
    $graph = [];
    $graph[] = $slug === '' ? $biz : ['@type' => ['LocalBusiness', 'GeneralContractor'], '@id' => SITE_URL . '/#isletme', 'name' => SITE_NAME,
        'url' => SITE_URL . '/', 'telephone' => $SITE['phones'][0]['tel'], 'image' => $biz['image'], 'address' => $biz['address']];
    if ($slug === '') {
        $graph[] = ['@type' => 'WebSite', '@id' => SITE_URL . '/#site', 'url' => SITE_URL . '/', 'name' => SITE_NAME, 'inLanguage' => 'tr-TR',
            'publisher' => ['@id' => SITE_URL . '/#isletme']];
    }
    $graph[] = [
        '@type' => 'WebPage', '@id' => abs_url($slug) . '#sayfa', 'url' => abs_url($slug), 'name' => $p['title'],
        'description' => $p['desc'], 'inLanguage' => 'tr-TR', 'isPartOf' => ['@id' => SITE_URL . '/#site'],
        'about' => ['@id' => SITE_URL . '/#isletme'],
        'primaryImageOfPage' => $p['img'] ? SITE_URL . '/assets/img/og/' . $p['img'] . '.jpg' : null,
    ];
    if (!empty($p['service'])) {
        $graph[] = [
            '@type' => 'Service', 'name' => 'Antalya ' . $p['service'], 'serviceType' => $p['service'],
            'description' => $p['desc'], 'url' => abs_url($slug),
            'provider' => ['@id' => SITE_URL . '/#isletme'],
            'areaServed' => ['@type' => 'City', 'name' => !empty($p['area']) ? $p['area'] . ', Antalya' : 'Antalya'],
        ];
    }
    if ($slug !== '') {
        $items = [['@type' => 'ListItem', 'position' => 1, 'name' => 'Anasayfa', 'item' => SITE_URL . '/']];
        $parent = breadcrumb_parent($slug, $p);
        if ($parent) $items[] = ['@type' => 'ListItem', 'position' => 2, 'name' => $parent[1], 'item' => abs_url($parent[0])];
        $items[] = ['@type' => 'ListItem', 'position' => count($items) + 1, 'name' => $p['crumb'], 'item' => abs_url($slug)];
        $graph[] = ['@type' => 'BreadcrumbList', 'itemListElement' => $items];
    }
    if (!empty($p['faq'])) {
        $graph[] = ['@type' => 'FAQPage', 'mainEntity' => array_map(fn($f) => [
            '@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]],
        ], $p['faq'])];
    }
    // boş alanları at
    $graph = array_map(fn($n) => array_filter($n, fn($v) => $v !== null), $graph);
    return json_encode(['@context' => 'https://schema.org', '@graph' => $graph], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}

/** Breadcrumb'daki ara seviye: [slug, etiket] ya da null */
function breadcrumb_parent(string $slug, array $p): ?array {
    switch ($p['group']) {
        case 'hizmet': case 'ozel': return ['hizmetlerimiz', 'Hizmetlerimiz'];
        case 'malzeme': return $slug === 'antalya-agrega-temini-nakliyat' ? null : ['antalya-agrega-temini-nakliyat', 'Malzeme Temini'];
        case 'bolge': return ['antalya-hafriyat-bolgeleri', 'Hizmet Bölgeleri'];
    }
    return null;
}

/** Kart ızgarası: slug listesi */
function cards(array $slugs, string $heading_tag = 'h3'): string {
    global $PAGES;
    $out = '<div class="cards">';
    foreach ($slugs as $s) {
        if (!isset($PAGES[$s])) continue;
        $p = $PAGES[$s];
        $out .= '<article class="card"><a href="' . u($s) . '">'
            . img_tag($p['img'], $p['alt'])
            . '<' . $heading_tag . '>' . e($p['h1']) . '</' . $heading_tag . '>'
            . '<p>' . e($p['lead']) . '</p><span class="more">Detaylı bilgi →</span></a></article>';
    }
    return $out . '</div>';
}

/** SSS bloğu */
function faq_block(array $faq, string $title): string {
    if (!$faq) return '';
    $out = '<section class="faq" id="sss" aria-labelledby="sss-baslik"><h2 id="sss-baslik">' . e($title) . '</h2>';
    foreach ($faq as $i => $f) {
        $out .= '<details' . ($i === 0 ? ' open' : '') . '><summary>' . e($f[0]) . '</summary><p>' . e($f[1]) . '</p></details>';
    }
    return $out . '</section>';
}

/** Teklif formu (aynı form her sayfada kullanılır) */
function quote_form(string $id = 'teklif', bool $compact = false): string {
    global $NAV;
    [$ts, $tk] = form_token();
    $opts = '<option value="">Hizmet seçin</option>';
    foreach ([$NAV[2]['children'], $NAV[3]['children']] as $group) {
        foreach ($group as $label) $opts .= '<option>' . e($label) . '</option>';
    }
    $opts .= '<option>Diğer</option>';
    $err = isset($_GET['hata']) ? '<p class="form-err" role="alert">Form gönderilemedi. Lütfen alanları kontrol edip tekrar deneyin ya da bizi arayın.</p>' : '';
    return '<form class="quote' . ($compact ? ' quote-sm' : '') . '" action="/teklif.php" method="post" id="' . e($id) . '-form">'
        . $err
        . '<div class="f-row"><label for="' . $id . '-ad">Adınız Soyadınız</label><input id="' . $id . '-ad" name="ad" type="text" required maxlength="80" autocomplete="name"></div>'
        . '<div class="f-row"><label for="' . $id . '-tel">Telefon</label><input id="' . $id . '-tel" name="telefon" type="tel" required maxlength="20" autocomplete="tel" inputmode="tel" placeholder="05xx xxx xx xx"></div>'
        . '<div class="f-row"><label for="' . $id . '-hizmet">Hizmet</label><select id="' . $id . '-hizmet" name="hizmet">' . $opts . '</select></div>'
        . ($compact ? '' : '<div class="f-row"><label for="' . $id . '-yer">İş yeri (ilçe / mahalle)</label><input id="' . $id . '-yer" name="yer" type="text" maxlength="120" placeholder="Örn. Kepez, Varsak"></div>')
        . '<div class="f-row"><label for="' . $id . '-mesaj">Kısa açıklama</label><textarea id="' . $id . '-mesaj" name="mesaj" rows="' . ($compact ? 3 : 4) . '" maxlength="1500" placeholder="Örn. 300 m² arsada temel kazısı"></textarea></div>'
        . '<div class="hp" aria-hidden="true"><label for="' . $id . '-web">Web siteniz</label><input id="' . $id . '-web" name="website" type="text" tabindex="-1" autocomplete="off"></div>'
        . '<input type="hidden" name="ts" value="' . $ts . '"><input type="hidden" name="tk" value="' . $tk . '">'
        . '<input type="hidden" name="sayfa" value="' . e($_SERVER['REQUEST_URI'] ?? '/') . '">'
        . '<div class="f-check"><input type="checkbox" id="' . $id . '-kvkk" name="kvkk" value="1" required><label for="' . $id . '-kvkk"><a href="/kvkk-aydinlatma-metni/">KVKK Aydınlatma Metni</a>\'ni okudum, iletişime geçilmesini kabul ediyorum.</label></div>'
        . '<button class="btn btn-primary" type="submit">Ücretsiz Fiyat Teklifi Al</button>'
        . '</form>';
}

/** Metin içi arama kutusu */
function inline_cta(string $text): string {
    return '<div class="inline-cta"><p>' . e($text) . '</p><div class="cta-btns" style="margin:0">' . call_btn() . wa_btn() . '</div></div>';
}

/** Metin içi görsel (figure + figcaption) */
function figure(string $img, string $alt, string $caption): string {
    global $page;
    if (isset($page['img']) && $page['img'] === $img) return '';   // aynı görsel zaten sayfa başında
    return '<figure>' . img_tag($img, $alt) . '<figcaption>' . e($caption) . '</figcaption></figure>';
}

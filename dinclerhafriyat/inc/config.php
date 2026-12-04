<?php
/**
 * Dinçler Hafriyat - Site ayarları
 * Telefon, adres, e-posta gibi bilgileri yalnızca bu dosyadan değiştirin.
 */
if (!defined('DH')) { http_response_code(403); exit; }

const SITE_URL   = 'https://dinclerhafriyat.com';   // Sonunda / olmadan
const SITE_NAME  = 'Dinçler Hafriyat';
const SITE_VER   = '20261204';                      // CSS/JS önbellek sürümü: dosyaları değiştirince artırın

// Teklif formunun gönderileceği e-posta adresi (hostinginizde bu adresi oluşturun)
const MAIL_TO    = 'info@dinclerhafriyat.com';
// Sunucudan gönderilen e-postanın "Kimden" adresi (alan adınıza ait bir adres olmalı)
const MAIL_FROM  = 'noreply@dinclerhafriyat.com';
// Form güvenlik anahtarı: yükledikten sonra rastgele uzun bir metinle değiştirin
const FORM_SECRET = 'degistirin-7f3c9a1e5b2d4f60a8c7e9b1d3f5a7c9';

$SITE = [
    'address' => [
        'street'   => 'Beşkonaklılar Mah., 4407. Sokak, Altınova Cd.',
        'district' => 'Kepez',
        'city'     => 'Antalya',
        'postal'   => '07010',
        'country'  => 'TR',
        'full'     => 'Beşkonaklılar, 4407. Sokak, Altınova Cd., 07010 Kepez/Antalya',
    ],
    'phones' => [
        ['name' => 'Hüseyin Bey', 'display' => '0 532 724 53 94', 'tel' => '+905327245394'],
        ['name' => 'Cumali Bey',  'display' => '0 532 596 33 44', 'tel' => '+905325963344'],
        ['name' => 'Sefa Bey',    'display' => '0 532 646 07 44', 'tel' => '+905326460744'],
    ],
    // WhatsApp butonunun bağlanacağı numara (başında + olmadan)
    'whatsapp' => '905327245394',
    'whatsapp_text' => 'Merhaba, Antalya\'da hafriyat / nakliye işi için fiyat almak istiyorum.',
    'maps_query' => 'Beşkonaklılar 4407. Sokak Altınova Caddesi Kepez Antalya',
    'areas' => ['Kepez', 'Muratpaşa', 'Konyaaltı', 'Döşemealtı', 'Aksu', 'Serik', 'Lara', 'Kundu', 'Belek', 'Varsak', 'Altınova'],
];

// Menü yapısı (eski WordPress menüsü korunmuştur)
$NAV = [
    ['label' => 'Anasayfa', 'slug' => ''],
    ['label' => 'Bize Ulaşın', 'slug' => 'iletisim'],
    ['label' => 'Hizmetlerimiz', 'slug' => 'hizmetlerimiz', 'children' => [
        'antalya-bina-yikimi'                    => 'Bina Yıkımı',
        'antalya-temel-kazimi'                   => 'Temel Kazımı',
        'antalya-altyapi-kazi-kanal-calismalari' => 'Altyapı Kazı (Kanal) Çalışmaları',
        'dolgu-sikistirma-ve-tesviye'            => 'Dolgu Sıkıştırma ve Tesviye',
        'antalya-bahce-topragi'                  => 'Bahçe Toprağı',
        'moloz-atimi-ve-nakliye-isleri'          => 'Moloz Atımı ve Nakliye İşleri',
        'lowbed-agir-nakliyat'                   => 'Lowbed Ağır Nakliyat',
        'antalya-hafriyat-kamyonu'               => 'Hafriyat Kamyonu',
        'antalya-is-makinesi-kiralama'           => 'İş Makinesi Kiralama',
        'antalya-ekskavator-kiralama'            => 'Ekskavatör Kiralama',
        'antalya-beko-loder-kiralama'            => 'Beko Loder Kiralama',
    ]],
    ['label' => 'Malzeme Temin Taşıma', 'slug' => 'antalya-agrega-temini-nakliyat', 'children' => [
        'antalya-kum-nakliye'            => 'Kum',
        'antalya-micir-nakliye-temini'   => 'Mıcır',
        'antalya-agrega-temini-nakliyat' => 'Agrega',
        'antalya-dolgu-topragi'          => 'Dolgu Toprağı',
        'antalya-stabilize-malzeme'      => 'Stabilize',
    ]],
    ['label' => 'Bölgeler', 'slug' => 'antalya-hafriyat-bolgeleri', 'children' => [
        'antalya-kepez-hafriyat'      => 'Kepez Hafriyat',
        'antalya-muratpasa-hafriyat'  => 'Muratpaşa Hafriyat',
        'antalya-konyaalti-hafriyat'  => 'Konyaaltı Hafriyat',
        'antalya-dosemealti-hafriyat' => 'Döşemealtı Hafriyat',
        'antalya-aksu-hafriyat'       => 'Aksu Hafriyat',
        'antalya-serik-hafriyat'      => 'Serik Hafriyat',
    ]],
    ['label' => 'Hakkımızda', 'slug' => 'about-us'],
];

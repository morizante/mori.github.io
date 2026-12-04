<?php
/**
 * Teklif formu işleyici
 * Spam koruması: gizli tuzak alan (honeypot) + imzalı zaman damgası + IP başına sınır + KVKK onayı
 */
if (!defined('DH')) define('DH', true);
require __DIR__ . '/inc/config.php';

function back_with_error(): void {
    $ref = strtok((string)($_POST['sayfa'] ?? '/'), '?#');
    $ref = (is_string($ref) && preg_match('~^/[a-z0-9\-/]*$~i', $ref)) ? $ref : '/';
    header('Location: ' . $ref . '?hata=1#teklif', true, 303);
    exit;
}
function clean(string $k, int $max): string {
    $v = isset($_POST[$k]) && is_string($_POST[$k]) ? $_POST[$k] : '';
    $v = trim(preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $v));
    return mb_substr($v, 0, $max);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: /iletisim/', true, 303); exit; }

// 1) Tuzak alan dolu ise bot: sessizce teşekkür sayfasına gönder
if (!empty($_POST['website'])) { header('Location: /tesekkurler/', true, 303); exit; }

// 2) İmzalı zaman damgası: en az 3 sn, en fazla 6 saat
$ts = (string)($_POST['ts'] ?? '');
$tk = (string)($_POST['tk'] ?? '');
if (!ctype_digit($ts) || !hash_equals(hash_hmac('sha256', $ts, FORM_SECRET), $tk)) back_with_error();
$age = time() - (int)$ts;
if ($age < 3 || $age > 21600) back_with_error();

// 3) Alanlar
$ad     = clean('ad', 80);
$tel    = clean('telefon', 20);
$hizmet = clean('hizmet', 80);
$yer    = clean('yer', 120);
$mesaj  = clean('mesaj', 1500);
$kvkk   = !empty($_POST['kvkk']);
$digits = preg_replace('/\D/', '', $tel);
if ($ad === '' || strlen($digits) < 10 || strlen($digits) > 13 || !$kvkk) back_with_error();
// Bağlantı (link) içeren mesajlar spam kabul edilir
if (preg_match('~https?://|www\.|\[url~i', $ad . $mesaj . $yer)) back_with_error();

// 4) IP başına saatte en fazla 5 gönderim
$ipHash = hash('sha256', ($_SERVER['REMOTE_ADDR'] ?? '') . FORM_SECRET);
$rlFile = sys_get_temp_dir() . '/dh_rl_' . substr($ipHash, 0, 24);
$hits = [];
if (is_file($rlFile)) $hits = array_filter(array_map('intval', explode(',', (string)file_get_contents($rlFile))), fn($t) => $t > time() - 3600);
if (count($hits) >= 5) back_with_error();
$hits[] = time();
@file_put_contents($rlFile, implode(',', $hits), LOCK_EX);

// 5) E-posta
$sayfa = clean('sayfa', 200);
$body = "Web sitesinden yeni teklif talebi (Antalya)\n\n"
      . "Ad Soyad : $ad\n"
      . "Telefon  : $tel\n"
      . "Hizmet   : " . ($hizmet ?: '-') . "\n"
      . "İş yeri  : " . ($yer ?: '-') . "\n"
      . "Sayfa    : " . SITE_URL . $sayfa . "\n"
      . "Tarih    : " . date('d.m.Y H:i') . "\n\n"
      . "Açıklama:\n" . ($mesaj ?: '-') . "\n";
$subject = '=?UTF-8?B?' . base64_encode('Teklif talebi: ' . ($hizmet ?: 'Hafriyat') . ' - ' . $ad) . '?=';
$headers = [
    'From: Dinçler Hafriyat Web <' . MAIL_FROM . '>',
    'Reply-To: ' . MAIL_FROM,
    'MIME-Version: 1.0',
    'Content-Type: text/plain; charset=UTF-8',
    'Content-Transfer-Encoding: 8bit',
    'X-Mailer: PHP',
];
$ok = @mail(MAIL_TO, $subject, $body, implode("\r\n", $headers), '-f' . MAIL_FROM);

// Yedek: e-posta gitmese de talep kaybolmasın (web erişimine kapalı klasör)
$logDir = __DIR__ . '/_talepler';
if (!is_dir($logDir)) @mkdir($logDir, 0750, true);
@file_put_contents($logDir . '/talepler-' . date('Y-m') . '.log',
    date('c') . ' | ' . ($ok ? 'mail-ok' : 'mail-HATA') . ' | ' . str_replace(["\r", "\n"], ' ', "$ad | $tel | $hizmet | $yer | $mesaj") . "\n",
    FILE_APPEND | LOCK_EX);

header('Location: /tesekkurler/', true, 303);
exit;

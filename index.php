<?php
/**
 * Ön denetleyici — tüm istekler buradan geçer.
 * Akış: kurulum kontrolü → API → gizli giriş → önbellek → sayfa render.
 */
declare(strict_types=1);

require __DIR__ . '/sistem/yardimcilar.php';
require __DIR__ . '/sistem/Icerik.php';
require __DIR__ . '/sistem/Onbellek.php';
require __DIR__ . '/sistem/Oturum.php';
require __DIR__ . '/sistem/Api.php';
require __DIR__ . '/sistem/Basvuru.php';

config_yukle();
Oturum::baslat();

/* --- URL çözümleme --- */
$istek = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/';
$taban = taban_url();
if ($taban !== '' && str_starts_with($istek, $taban)) {
    $istek = substr($istek, strlen($taban));
}
$yol = trim($istek, '/');

/* --- İlk kurulum: kullanıcı dosyası yoksa kurulum sihirbazı --- */
if (!is_file(VERI . '/kullanici.json')) {
    require __DIR__ . '/sistem/kurulum.php';
    exit;
}

/* --- API uçları --- */
if (str_starts_with($yol, 'api/')) {
    Api::isle(substr($yol, 4));
}

/* --- Gizli yönetici girişi --- */
$gizliSlug = Oturum::kullanici()['gizli_slug'] ?? '';
if ($gizliSlug !== '' && $yol === $gizliSlug) {
    require __DIR__ . '/sistem/giris.php';
    exit;
}
if ($yol === 'cikis') {
    Oturum::cikis();
    header('Location: ' . ($taban ?: '/'));
    exit;
}

/* --- Panel (yalnızca girişli) --- */
if ($yol === 'panel' || str_starts_with($yol, 'panel/')) {
    if (!Oturum::girisliMi()) { http_response_code(404); exit('Sayfa bulunamadı'); }
    require __DIR__ . '/sistem/panel.php';
    exit;
}

/* --- Sayfa çözümleme --- */
$slug = $yol === '' ? 'anasayfa' : preg_replace('/[^a-z0-9\-_]/', '', $yol);
Baglam::$duzenlemeModu = Oturum::girisliMi();

/* Ziyaretçi + GET → önbellekten sun */
if (!Baglam::$duzenlemeModu && $_SERVER['REQUEST_METHOD'] === 'GET') {
    Onbellek::sunmayiDene($slug);
}

$sayfa = Icerik::sayfaOku($slug);
if ($sayfa === null || (!($sayfa['aktif'] ?? true) && !Baglam::$duzenlemeModu)) {
    http_response_code(404);
    $sayfa = ['baslik' => 'Sayfa Bulunamadı', 'sablon' => '404', 'bloklar' => []];
    $slug = '404';
}
Baglam::$sayfa = $sayfa;
Baglam::$sayfaSlug = $slug;

/* --- Render --- */
$temaDizin = __DIR__ . '/tema/' . config('tema_adi', 'cizgi');
$sablon = preg_replace('/[^a-z0-9\-_]/', '', $sayfa['sablon'] ?? 'icerik');
$sablonYolu = $temaDizin . '/sayfa-' . $sablon . '.php';
if (!is_file($sablonYolu)) $sablonYolu = $temaDizin . '/sayfa-icerik.php';

/* Şablonlar yalıtılmış kapsamda çalışır: şablon değişkenleri buradaki
   $slug gibi değişkenleri ezemez (önbellek dosya adı güvenliği). */
$render = static function (string $temaDizin, string $sablonYolu): string {
    ob_start();
    require $temaDizin . '/yerlesim.php';
    return ob_get_clean();
};
$html = $render($temaDizin, $sablonYolu);

/* Ziyaretçi çıktısını önbelleğe yaz (404 hariç) */
if (!Baglam::$duzenlemeModu && $_SERVER['REQUEST_METHOD'] === 'GET' && http_response_code() === 200) {
    Onbellek::yaz(Baglam::$sayfaSlug, $html);
}
echo $html;

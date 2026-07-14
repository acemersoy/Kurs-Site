<?php
/**
 * Genel yardımcı fonksiyonlar ve uygulama bağlamı.
 * Tüm istekler index.php üzerinden buraya uğrar.
 */

define('KOK', dirname(__DIR__));
define('VERI', KOK . '/veri');
define('ONBELLEK', KOK . '/onbellek');
define('YUKLEME', KOK . '/yukleme');

/** Uygulama bağlamı (global durum tek yerde toplanır). */
final class Baglam
{
    public static array $config = [];
    public static array $sayfa = [];      // aktif sayfanın verisi
    public static string $sayfaSlug = '';
    public static bool $duzenlemeModu = false;
}

/** config.json'u yükler; yoksa varsayılanı kopyalar. */
function config_yukle(): array
{
    $yol = VERI . '/config.json';
    if (!is_file($yol)) {
        copy(VERI . '/config.ornek.json', $yol);
    }
    Baglam::$config = json_decode(file_get_contents($yol), true) ?: [];
    return Baglam::$config;
}

function config(string $anahtar, $varsayilan = '')
{
    return Baglam::$config[$anahtar] ?? $varsayilan;
}

function config_kaydet(array $config): void
{
    Baglam::$config = $config;
    json_yaz(VERI . '/config.json', $config);
}

/** JSON dosyasını atomik yazar (yarım dosya kalmasın). */
function json_yaz(string $yol, array $veri): void
{
    // JSON_INVALID_UTF8_SUBSTITUTE: bozuk bayt tüm kaydı düşürmesin (yerine U+FFFD yazılır)
    $json = json_encode($veri, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_INVALID_UTF8_SUBSTITUTE);
    if ($json === false) {
        error_log('json_yaz: kodlama hatası (' . json_last_error_msg() . '): ' . $yol);
        return; // mevcut dosyayı boş içerikle ezme
    }
    $gecici = $yol . '.tmp';
    if (file_put_contents($gecici, $json, LOCK_EX) === false) {
        error_log('json_yaz: geçici dosya yazılamadı: ' . $gecici);
        return;
    }
    rename($gecici, $yol);
}

function json_oku(string $yol): array
{
    if (!is_file($yol)) return [];
    return json_decode(file_get_contents($yol), true) ?: [];
}

/** HTML kaçışlama kısayolu. */
function h(?string $s): string
{
    return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * İçerik bloğu döndürür (sınırlı HTML'e izin verilir — kaydederken temizlenir).
 * Şablonlarda: <?= ic('slider.0.baslik') ?>
 */
function ic(string $anahtar, string $varsayilan = ''): string
{
    return (string)(Baglam::$sayfa['bloklar'][$anahtar] ?? $varsayilan);
}

/** Genel (sayfadan bağımsız) blok: header/footer metinleri config'ten değil genel.json'dan gelir. */
function gnl(string $anahtar, string $varsayilan = ''): string
{
    static $genel = null;
    if ($genel === null) $genel = json_oku(VERI . '/genel.json');
    return (string)($genel['bloklar'][$anahtar] ?? $varsayilan);
}

/** Liste bloğu (hizmet kartları, slaytlar, yorumlar...). */
function liste(string $anahtar): array
{
    $v = Baglam::$sayfa['bloklar'][$anahtar] ?? [];
    return is_array($v) ? $v : [];
}

/**
 * Görsel yolu çözer: "yukleme/..." ile başlıyorsa yüklenen dosya,
 * aksi halde tema varlığı.
 */
function gorsel_url(string $deger): string
{
    if ($deger === '') return '';
    if (str_starts_with($deger, 'yukleme/') || str_starts_with($deger, 'http')) return taban_url() . '/' . ltrim($deger, '/');
    return taban_url() . '/tema/' . config('tema_adi', 'cizgi') . '/assets/' . ltrim($deger, '/');
}

function taban_url(): string
{
    $yol = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
    return $yol === '' ? '' : $yol;
}

function varlik(string $yol): string
{
    return taban_url() . '/tema/' . config('tema_adi', 'cizgi') . '/assets/' . ltrim($yol, '/');
}

/* ---- Düzenleme modu işaretleyicileri ----
 * Ziyaretçiye tamamen boş string basılır; markup birebir orijinal kalır.
 * Giriş yapılmışsa data öznitelikleri eklenir, duzenleyici.js bunları bulup
 * kalem ikonlarını yerleştirir.
 */

/** Metin bloğu işareti: <h2<?= dz('anahtar') ?>>...</h2> */
function dz(string $anahtar): string
{
    return Baglam::$duzenlemeModu ? ' data-dz="' . h($anahtar) . '"' : '';
}

/** Görsel işareti: <img<?= dzg('anahtar') ?> src="..."> */
function dzg(string $anahtar): string
{
    return Baglam::$duzenlemeModu ? ' data-dzg="' . h($anahtar) . '"' : '';
}

/** Arka plan görseli işareti (section style background-image). */
function dzgbg(string $anahtar): string
{
    return Baglam::$duzenlemeModu ? ' data-dzg-bg="' . h($anahtar) . '"' : '';
}

/** Liste öğesi işareti: ekle/sil kontrolleri için. */
function dzl(string $anahtar, int $indeks): string
{
    return Baglam::$duzenlemeModu ? ' data-dz-liste="' . h($anahtar) . '" data-dz-indeks="' . $indeks . '"' : '';
}

/** Genel (sayfa-dışı) blok işareti. */
function dzn(string $anahtar): string
{
    return Baglam::$duzenlemeModu ? ' data-dz-genel="' . h($anahtar) . '"' : '';
}

/**
 * Kaydedilen zengin metni temizler: yalnızca zararsız satır içi etiketler kalır,
 * olay öznitelikleri ve javascript: adresleri ayıklanır.
 */
function html_temizle(string $html): string
{
    $html = strip_tags($html, '<span><strong><em><b><i><u><br><a><p><ul><ol><li>');
    // on* olay öznitelikleri ve javascript: şemaları
    $html = preg_replace('/\son\w+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/iu', '', $html);
    $html = preg_replace('/(href|src)\s*=\s*(["\']?)\s*javascript:[^"\'>\s]*/iu', '$1=$2#', $html);
    // style yalnızca span'da kalsın demiyoruz; tamamen kaldırmak daha güvenli
    $html = preg_replace('/\sstyle\s*=\s*("[^"]*"|\'[^\']*\')/iu', '', $html);
    return trim($html);
}

/** Slug üretir (sayfa adlarından URL). */
function slug_uret(string $metin): string
{
    $tr = ['ş'=>'s','Ş'=>'s','ı'=>'i','İ'=>'i','ç'=>'c','Ç'=>'c','ü'=>'u','Ü'=>'u','ö'=>'o','Ö'=>'o','ğ'=>'g','Ğ'=>'g'];
    $metin = strtr($metin, $tr);
    $metin = strtolower(trim($metin));
    $metin = preg_replace('/[^a-z0-9]+/', '-', $metin);
    return trim($metin, '-');
}

/**
 * Hizmet kartı ikonu — satır içi SVG döndürür.
 * 1em boyut + currentColor: tema rengi ve yazı boyutuna otomatik uyar.
 */
function kurs_ikon(string $ad): string
{
    $yollar = [
        'araba'      => '<path d="M5 11l1.6-4.2A2 2 0 0 1 8.5 5.5h7a2 2 0 0 1 1.9 1.3L19 11m-14 0h14m-14 0a2 2 0 0 0-2 2v4h2m14-6a2 2 0 0 1 2 2v4h-2m-14 0v1.5h2.5V17m11.5 0v1.5H19V17m-14 0h14M7.5 14h.01M16.5 14h.01" stroke="currentColor" stroke-width="1.7" fill="none" stroke-linecap="round" stroke-linejoin="round"/>',
        'motosiklet' => '<path d="M5.5 17.5a2.8 2.8 0 1 0 0-5.6 2.8 2.8 0 0 0 0 5.6zm13 0a2.8 2.8 0 1 0 0-5.6 2.8 2.8 0 0 0 0 5.6zM5.5 14.7 9 9.5h4.5l2.5 5.2m-6-8.2h2.8l.9 3M14 6.5h2.5l1 2.5" stroke="currentColor" stroke-width="1.7" fill="none" stroke-linecap="round" stroke-linejoin="round"/>',
        'kamyon'     => '<path d="M2.5 6.5h11v9h-11zM13.5 9.5h4l3 3.5v2.5h-7M5 18a1.8 1.8 0 1 0 0-3.6A1.8 1.8 0 0 0 5 18zm12 0a1.8 1.8 0 1 0 0-3.6 1.8 1.8 0 0 0 0 3.6z" stroke="currentColor" stroke-width="1.7" fill="none" stroke-linecap="round" stroke-linejoin="round"/>',
        'direksiyon' => '<circle cx="12" cy="12" r="8.5" stroke="currentColor" stroke-width="1.7" fill="none"/><circle cx="12" cy="12" r="2.4" fill="currentColor"/><path d="M3.6 12h5.9M14.5 12h5.9M12 14.5V20" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>',
        'monitor'    => '<rect x="3" y="4.5" width="18" height="12" rx="1.6" stroke="currentColor" stroke-width="1.7" fill="none"/><path d="M9 20h6m-3-3.5V20M7 9h6M7 12.2h8.5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>',
        'beyin'      => '<path d="M12 4.5a3 3 0 0 0-3 3v9a3 3 0 0 0 6 0v-9a3 3 0 0 0-3-3zM9 8.5H7.2A2.7 2.7 0 0 0 6 13.6M9 12.5H7.5M15 8.5h1.8A2.7 2.7 0 0 1 18 13.6M15 12.5h1.5" stroke="currentColor" stroke-width="1.7" fill="none" stroke-linecap="round" stroke-linejoin="round"/>',
        'koni'       => '<path d="M10 5.5h4l3.5 12h-11zM8.8 12.5h6.4M4.5 17.5h15" stroke="currentColor" stroke-width="1.7" fill="none" stroke-linecap="round" stroke-linejoin="round"/>',
        'belge'      => '<path d="M7 3.5h7l4 4v13H7zM14 3.5v4h4M10 12h5M10 15.5h5" stroke="currentColor" stroke-width="1.7" fill="none" stroke-linecap="round" stroke-linejoin="round"/>',
    ];
    $yol = $yollar[$ad] ?? $yollar['direksiyon'];
    return '<svg viewBox="0 0 24 24" width="1em" height="1em" style="vertical-align:middle" aria-hidden="true">' . $yol . '</svg>';
}

/** JSON API yanıtı basıp çıkar. */
function json_yanit(array $veri, int $kod = 200): never
{
    http_response_code($kod);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($veri, JSON_UNESCAPED_UNICODE);
    exit;
}

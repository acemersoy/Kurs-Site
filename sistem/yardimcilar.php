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
    $gecici = $yol . '.tmp';
    file_put_contents($gecici, json_encode($veri, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), LOCK_EX);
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

/** JSON API yanıtı basıp çıkar. */
function json_yanit(array $veri, int $kod = 200): never
{
    http_response_code($kod);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($veri, JSON_UNESCAPED_UNICODE);
    exit;
}

<?php
/**
 * Oturum ve kimlik doğrulama.
 * Tek yönetici hesabı: veri/kullanici.json → { eposta, sifre_hash, gizli_slug }
 * Giriş yalnızca gizli slug üzerinden yapılır: site.com/{gizli_slug}
 */
final class Oturum
{
    private const CEREZ = 'ks_oturum';
    private const DENEME_SINIRI = 5;      // 10 dakikada en fazla 5 deneme / IP
    private const DENEME_PENCERESI = 600;

    public static function baslat(): void
    {
        session_name(self::CEREZ);
        session_set_cookie_params([
            'httponly' => true,
            'samesite' => 'Lax',
            'secure'   => !empty($_SERVER['HTTPS']),
        ]);
        // Ziyaretçilere gereksiz oturum açma: yalnızca çerez zaten varsa
        // veya giriş/panel sayfalarındaysak başlat.
        if (isset($_COOKIE[self::CEREZ])) {
            session_start();
        }
    }

    public static function oturumZorla(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
    }

    public static function girisliMi(): bool
    {
        return session_status() === PHP_SESSION_ACTIVE && !empty($_SESSION['girisli']);
    }

    public static function kullanici(): array
    {
        return json_oku(VERI . '/kullanici.json');
    }

    public static function kullaniciKaydet(array $k): void
    {
        json_yaz(VERI . '/kullanici.json', $k);
    }

    /** E-posta + şifre doğrular; başarılıysa oturumu açar. */
    public static function girisDene(string $eposta, string $sifre): bool
    {
        if (self::ipEngelliMi()) return false;

        $k = self::kullanici();
        $dogru = $k
            && hash_equals(strtolower($k['eposta'] ?? ''), strtolower(trim($eposta)))
            && password_verify($sifre, $k['sifre_hash'] ?? '');

        if (!$dogru) {
            self::denemeKaydet();
            return false;
        }

        self::oturumZorla();
        session_regenerate_id(true);
        $_SESSION['girisli'] = true;
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
        return true;
    }

    public static function cikis(): void
    {
        self::oturumZorla();
        $_SESSION = [];
        session_destroy();
        setcookie(self::CEREZ, '', time() - 3600, '/');
    }

    public static function csrfToken(): string
    {
        return $_SESSION['csrf'] ?? '';
    }

    public static function csrfDogrula(?string $token): bool
    {
        return self::girisliMi()
            && is_string($token) && $token !== ''
            && hash_equals($_SESSION['csrf'] ?? '', $token);
    }

    /* ---- Kaba kuvvet koruması (dosya tabanlı) ---- */

    private static function ipEngelliMi(): bool
    {
        $kayitlar = json_oku(VERI . '/girisler.json');
        $ip = $_SERVER['REMOTE_ADDR'] ?? '?';
        $simdi = time();
        $sayac = 0;
        foreach ($kayitlar[$ip] ?? [] as $zaman) {
            if ($simdi - $zaman < self::DENEME_PENCERESI) $sayac++;
        }
        return $sayac >= self::DENEME_SINIRI;
    }

    private static function denemeKaydet(): void
    {
        $kayitlar = json_oku(VERI . '/girisler.json');
        $ip = $_SERVER['REMOTE_ADDR'] ?? '?';
        $simdi = time();
        // eski kayıtları buda
        foreach ($kayitlar as $kip => $zamanlar) {
            $kayitlar[$kip] = array_values(array_filter($zamanlar, fn($z) => $simdi - $z < self::DENEME_PENCERESI));
            if ($kayitlar[$kip] === []) unset($kayitlar[$kip]);
        }
        $kayitlar[$ip][] = $simdi;
        json_yaz(VERI . '/girisler.json', $kayitlar);
    }
}

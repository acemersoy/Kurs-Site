<?php
/**
 * Sayfa içerik deposu — her sayfa veri/sayfalar/<slug>.json dosyasında yaşar.
 * Yapı: { "baslik", "sablon", "aktif", "menude", "sira", "bloklar": {...} }
 */
final class Icerik
{
    public static function sayfaYolu(string $slug): string
    {
        // Yol enjeksiyonuna karşı yalnızca güvenli karakterler
        $slug = preg_replace('/[^a-z0-9\-_]/', '', $slug);
        return VERI . '/sayfalar/' . $slug . '.json';
    }

    public static function sayfaOku(string $slug): ?array
    {
        $yol = self::sayfaYolu($slug);
        if (!is_file($yol)) return null;
        return json_oku($yol);
    }

    public static function sayfaYaz(string $slug, array $sayfa): void
    {
        json_yaz(self::sayfaYolu($slug), $sayfa);
        Onbellek::temizle();
    }

    /** Tüm sayfaları listeler (menü ve panel için). */
    public static function tumSayfalar(): array
    {
        $sayfalar = [];
        foreach (glob(VERI . '/sayfalar/*.json') as $dosya) {
            $slug = basename($dosya, '.json');
            $s = json_oku($dosya);
            $s['slug'] = $slug;
            $sayfalar[$slug] = $s;
        }
        uasort($sayfalar, fn($a, $b) => ($a['sira'] ?? 99) <=> ($b['sira'] ?? 99));
        return $sayfalar;
    }

    /** Menüde görünecek aktif sayfalar. */
    public static function menu(): array
    {
        return array_filter(self::tumSayfalar(), fn($s) => ($s['aktif'] ?? true) && ($s['menude'] ?? true));
    }

    /** Blokları günceller (yalnızca gönderilen anahtarlar değişir). */
    public static function bloklariGuncelle(string $slug, array $bloklar): bool
    {
        $sayfa = self::sayfaOku($slug);
        if ($sayfa === null) return false;
        foreach ($bloklar as $anahtar => $deger) {
            if (is_array($deger)) {
                // Liste bloğu: her öğenin string alanları temizlenir
                $sayfa['bloklar'][$anahtar] = self::listeTemizle($deger);
            } else {
                $sayfa['bloklar'][$anahtar] = html_temizle((string)$deger);
            }
        }
        self::sayfaYaz($slug, $sayfa);
        return true;
    }

    /** Genel blokları (header/footer) günceller. */
    public static function genelGuncelle(array $bloklar): void
    {
        $genel = json_oku(VERI . '/genel.json');
        foreach ($bloklar as $anahtar => $deger) {
            $genel['bloklar'][$anahtar] = is_array($deger)
                ? self::listeTemizle($deger)
                : html_temizle((string)$deger);
        }
        json_yaz(VERI . '/genel.json', $genel);
        Onbellek::temizle();
    }

    private static function listeTemizle(array $liste): array
    {
        foreach ($liste as $i => $oge) {
            if (is_array($oge)) {
                foreach ($oge as $k => $v) {
                    if (is_string($v)) $liste[$i][$k] = html_temizle($v);
                }
            } elseif (is_string($oge)) {
                $liste[$i] = html_temizle($oge);
            }
        }
        return array_values($liste);
    }

    /** Liste bloğuna yeni öğe ekler (ilk öğeyi şablon alır, metinleri boşaltmaz). */
    public static function listeOgeEkle(string $slug, string $anahtar): bool
    {
        $sayfa = self::sayfaOku($slug);
        if ($sayfa === null) return false;
        $liste = $sayfa['bloklar'][$anahtar] ?? null;
        if (!is_array($liste) || $liste === []) return false;
        $liste[] = $liste[count($liste) - 1]; // son öğenin kopyası
        $sayfa['bloklar'][$anahtar] = array_values($liste);
        self::sayfaYaz($slug, $sayfa);
        return true;
    }

    public static function listeOgeSil(string $slug, string $anahtar, int $indeks): bool
    {
        $sayfa = self::sayfaOku($slug);
        if ($sayfa === null) return false;
        $liste = $sayfa['bloklar'][$anahtar] ?? null;
        if (!is_array($liste) || !isset($liste[$indeks]) || count($liste) <= 1) return false;
        unset($liste[$indeks]);
        $sayfa['bloklar'][$anahtar] = array_values($liste);
        self::sayfaYaz($slug, $sayfa);
        return true;
    }
}

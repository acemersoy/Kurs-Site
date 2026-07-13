<?php
/**
 * Statik HTML önbelleği — ziyaretçilere render edilmiş sayfa dosyadan sunulur.
 * Her içerik kaydında tamamı temizlenir (sayfa sayısı az, maliyet sıfıra yakın).
 */
final class Onbellek
{
    public static function yolu(string $slug): string
    {
        $slug = preg_replace('/[^a-z0-9\-_]/', '', $slug) ?: 'anasayfa';
        return ONBELLEK . '/' . $slug . '.html';
    }

    /** Önbellekte varsa sunar ve çıkar. Yalnızca oturumsuz GET istekleri için çağrılır. */
    public static function sunmayiDene(string $slug): void
    {
        $yol = self::yolu($slug);
        if (is_file($yol)) {
            header('Content-Type: text/html; charset=utf-8');
            header('X-Onbellek: HIT');
            readfile($yol);
            exit;
        }
    }

    public static function yaz(string $slug, string $html): void
    {
        if (!is_dir(ONBELLEK)) mkdir(ONBELLEK, 0755, true);
        $gecici = self::yolu($slug) . '.tmp';
        file_put_contents($gecici, $html, LOCK_EX);
        rename($gecici, self::yolu($slug));
    }

    public static function temizle(): void
    {
        foreach (glob(ONBELLEK . '/*.html') as $dosya) {
            @unlink($dosya);
        }
    }
}

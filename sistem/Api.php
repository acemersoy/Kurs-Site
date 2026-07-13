<?php
/**
 * JSON API — düzenleyici arayüzünün konuştuğu uç noktalar.
 * Tümü giriş + CSRF ister (basvuru-gonder hariç: o ziyaretçiye açık, ayrı korunur).
 */
final class Api
{
    public static function isle(string $uc): void
    {
        // Öğrenci başvurusu ziyaretçiye açık
        if ($uc === 'basvuru-gonder') {
            Basvuru::gonderimIsle();
        }

        Oturum::oturumZorla();
        $token = $_SERVER['HTTP_X_CSRF'] ?? ($_POST['csrf'] ?? null);
        if (!Oturum::csrfDogrula($token)) {
            json_yanit(['hata' => 'Yetkisiz istek'], 403);
        }

        match ($uc) {
            'kaydet'        => self::kaydet(),
            'genel-kaydet'  => self::genelKaydet(),
            'gorsel'        => self::gorselYukle(),
            'liste-ekle'    => self::listeEkle(),
            'liste-sil'     => self::listeSil(),
            'ayar-kaydet'   => self::ayarKaydet(),
            'sayfa-ekle'    => self::sayfaEkle(),
            'sayfa-durum'   => self::sayfaDurum(),
            'sifre-degistir'=> self::sifreDegistir(),
            'basvuru-ayar'  => self::basvuruAyar(),
            'basvuru-durum' => self::basvuruDurum(),
            default         => json_yanit(['hata' => 'Bilinmeyen uç: ' . $uc], 404),
        };
    }

    private static function govde(): array
    {
        $ham = file_get_contents('php://input');
        return json_decode($ham, true) ?: [];
    }

    /**
     * Tek "Kaydet" ile tüm değişiklikler:
     * { sayfa, bloklar:{a:d}, liste_yamalar:{anahtar:{indeks:{alan:deger}}}, genel:{a:d}, ayarlar:{a:d} }
     */
    private static function kaydet(): void
    {
        $g = self::govde();
        $slug = (string)($g['sayfa'] ?? '');
        $degisti = false;

        $bloklar = $g['bloklar'] ?? [];
        if ($slug !== '' && is_array($bloklar) && $bloklar !== []) {
            if (!Icerik::bloklariGuncelle($slug, $bloklar)) json_yanit(['hata' => 'Sayfa bulunamadı'], 404);
            $degisti = true;
        }

        $yamalar = $g['liste_yamalar'] ?? [];
        if ($slug !== '' && is_array($yamalar) && $yamalar !== []) {
            $sayfa = Icerik::sayfaOku($slug);
            if ($sayfa === null) json_yanit(['hata' => 'Sayfa bulunamadı'], 404);
            foreach ($yamalar as $anahtar => $indeksler) {
                if (!is_array($indeksler)) continue;
                foreach ($indeksler as $indeks => $alanlar) {
                    if (!is_array($alanlar) || !isset($sayfa['bloklar'][$anahtar][(int)$indeks])) continue;
                    foreach ($alanlar as $alan => $deger) {
                        $sayfa['bloklar'][$anahtar][(int)$indeks][$alan] = html_temizle((string)$deger);
                    }
                }
            }
            Icerik::sayfaYaz($slug, $sayfa);
            $degisti = true;
        }

        $genel = $g['genel'] ?? [];
        if (is_array($genel) && $genel !== []) {
            Icerik::genelGuncelle($genel);
            $degisti = true;
        }

        $ayarlar = $g['ayarlar'] ?? [];
        if (is_array($ayarlar) && $ayarlar !== []) {
            $izinli = ['telefon', 'whatsapp', 'eposta', 'adres', 'adres_ilce'];
            $cfg = Baglam::$config;
            foreach ($izinli as $a) {
                if (array_key_exists($a, $ayarlar)) $cfg[$a] = html_temizle(strip_tags((string)$ayarlar[$a]));
            }
            config_kaydet($cfg);
            Onbellek::temizle();
            $degisti = true;
        }

        if (!$degisti) json_yanit(['hata' => 'Kaydedilecek değişiklik yok'], 400);
        json_yanit(['tamam' => true]);
    }

    /** Header/footer gibi sayfa-dışı blokları kaydeder. */
    private static function genelKaydet(): void
    {
        $g = self::govde();
        $bloklar = $g['bloklar'] ?? [];
        if (!is_array($bloklar) || $bloklar === []) json_yanit(['hata' => 'Eksik veri'], 400);
        Icerik::genelGuncelle($bloklar);
        json_yanit(['tamam' => true]);
    }

    /**
     * Görsel yükleme (multipart): dosya + hedef (sayfa|genel|config) + anahtar [+ indeks + alan]
     * GD ile yeniden boyutlandırılır; WebP desteklenirse WebP, yoksa JPEG yazılır.
     */
    private static function gorselYukle(): void
    {
        if (empty($_FILES['dosya']) || $_FILES['dosya']['error'] !== UPLOAD_ERR_OK) {
            json_yanit(['hata' => 'Dosya yüklenemedi'], 400);
        }
        $dosya = $_FILES['dosya'];
        if ($dosya['size'] > 10 * 1024 * 1024) json_yanit(['hata' => 'Dosya 10 MB sınırını aşıyor'], 400);

        $bilgi = @getimagesize($dosya['tmp_name']);
        $izinli = [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP, IMAGETYPE_GIF];
        if (!$bilgi || !in_array($bilgi[2], $izinli, true)) {
            json_yanit(['hata' => 'Yalnızca JPEG/PNG/WebP/GIF yüklenebilir'], 400);
        }

        $kaynak = match ($bilgi[2]) {
            IMAGETYPE_JPEG => imagecreatefromjpeg($dosya['tmp_name']),
            IMAGETYPE_PNG  => imagecreatefrompng($dosya['tmp_name']),
            IMAGETYPE_WEBP => imagecreatefromwebp($dosya['tmp_name']),
            IMAGETYPE_GIF  => imagecreatefromgif($dosya['tmp_name']),
        };
        if (!$kaynak) json_yanit(['hata' => 'Görsel işlenemedi'], 500);

        // En fazla 1920px genişlik — oran korunur
        $g = imagesx($kaynak); $y = imagesy($kaynak);
        $maks = 1920;
        if ($g > $maks) {
            $oran = $maks / $g;
            $yeni = imagecreatetruecolor($maks, (int)($y * $oran));
            imagealphablending($yeni, false); imagesavealpha($yeni, true);
            imagecopyresampled($yeni, $kaynak, 0, 0, 0, 0, $maks, (int)($y * $oran), $g, $y);
            imagedestroy($kaynak);
            $kaynak = $yeni;
        }

        if (!is_dir(YUKLEME)) mkdir(YUKLEME, 0755, true);
        $ad = date('Ymd-His') . '-' . bin2hex(random_bytes(4));
        $webpVar = function_exists('imagewebp');
        $yol = 'yukleme/' . $ad . ($webpVar ? '.webp' : '.jpg');
        $tamam = $webpVar
            ? imagewebp($kaynak, KOK . '/' . $yol, 85)
            : imagejpeg($kaynak, KOK . '/' . $yol, 88);
        imagedestroy($kaynak);
        if (!$tamam) json_yanit(['hata' => 'Görsel kaydedilemedi'], 500);

        // Bloğa yaz
        $hedef  = $_POST['hedef']  ?? 'sayfa';
        $anahtar= $_POST['anahtar'] ?? '';
        $slug   = $_POST['sayfa']  ?? '';
        $indeks = isset($_POST['indeks']) && $_POST['indeks'] !== '' ? (int)$_POST['indeks'] : null;
        $alan   = $_POST['alan'] ?? 'resim';

        if ($anahtar !== '') {
            if ($hedef === 'config') {
                $cfg = Baglam::$config;
                $cfg[$anahtar] = $yol;
                config_kaydet($cfg);
                Onbellek::temizle();
            } elseif ($hedef === 'genel') {
                $genel = json_oku(VERI . '/genel.json');
                $genel['bloklar'][$anahtar] = $yol;
                json_yaz(VERI . '/genel.json', $genel);
                Onbellek::temizle();
            } else {
                $sayfa = Icerik::sayfaOku($slug);
                if ($sayfa === null) json_yanit(['hata' => 'Sayfa bulunamadı'], 404);
                if ($indeks !== null) {
                    $sayfa['bloklar'][$anahtar][$indeks][$alan] = $yol;
                } else {
                    $sayfa['bloklar'][$anahtar] = $yol;
                }
                Icerik::sayfaYaz($slug, $sayfa);
            }
        }
        json_yanit(['tamam' => true, 'url' => gorsel_url($yol), 'yol' => $yol]);
    }

    private static function listeEkle(): void
    {
        $g = self::govde();
        if (!Icerik::listeOgeEkle((string)($g['sayfa'] ?? ''), (string)($g['anahtar'] ?? ''))) {
            json_yanit(['hata' => 'Öğe eklenemedi'], 400);
        }
        json_yanit(['tamam' => true]);
    }

    private static function listeSil(): void
    {
        $g = self::govde();
        if (!Icerik::listeOgeSil((string)($g['sayfa'] ?? ''), (string)($g['anahtar'] ?? ''), (int)($g['indeks'] ?? -1))) {
            json_yanit(['hata' => 'Öğe silinemedi (son öğe silinemez)'], 400);
        }
        json_yanit(['tamam' => true]);
    }

    /** Panel ayarları: kurum adı, tema rengi, iletişim, sosyal medya, GokWeb. */
    private static function ayarKaydet(): void
    {
        $g = self::govde();
        $izinli = ['site_adi','slogan','tema_rengi','telefon','whatsapp','eposta','adres','adres_ilce',
                   'harita_embed','instagram','facebook','youtube','twitter','gokweb_url','gokweb_anahtar',
                   'kurum_turu','basvuru_eposta_bildirim'];
        $cfg = Baglam::$config;
        foreach ($izinli as $a) {
            if (array_key_exists($a, $g)) $cfg[$a] = html_temizle((string)$g[$a]);
        }
        config_kaydet($cfg);
        Onbellek::temizle();
        json_yanit(['tamam' => true]);
    }

    /** Opsiyonel sayfa ekleme (Vizyon/Misyon vb.) — icerik şablonuyla oluşur. */
    private static function sayfaEkle(): void
    {
        $g = self::govde();
        $baslik = trim((string)($g['baslik'] ?? ''));
        if ($baslik === '') json_yanit(['hata' => 'Başlık gerekli'], 400);
        $slug = slug_uret($baslik);
        if ($slug === '' || Icerik::sayfaOku($slug) !== null) {
            json_yanit(['hata' => 'Bu adla bir sayfa zaten var'], 400);
        }
        Icerik::sayfaYaz($slug, [
            'baslik' => $baslik,
            'sablon' => 'icerik',
            'aktif'  => true,
            'menude' => true,
            'sira'   => 50,
            'bloklar'=> [
                'ust_baslik' => $baslik,
                'govde' => '<p>Bu sayfanın içeriğini düzenlemek için metnin üzerine gelip kalem simgesine tıklayın.</p>',
            ],
        ]);
        json_yanit(['tamam' => true, 'slug' => $slug]);
    }

    /** Sayfa aktif/pasif/menüde/sıra güncelleme + silme. */
    private static function sayfaDurum(): void
    {
        $g = self::govde();
        $slug = (string)($g['sayfa'] ?? '');
        $sayfa = Icerik::sayfaOku($slug);
        if ($sayfa === null) json_yanit(['hata' => 'Sayfa bulunamadı'], 404);

        if (!empty($g['sil'])) {
            if (in_array($slug, ['anasayfa', 'iletisim', 'basvuru'], true)) {
                json_yanit(['hata' => 'Bu sayfa silinemez, pasif yapabilirsiniz'], 400);
            }
            @unlink(Icerik::sayfaYolu($slug));
            Onbellek::temizle();
            json_yanit(['tamam' => true]);
        }
        foreach (['aktif', 'menude'] as $a) {
            if (array_key_exists($a, $g)) $sayfa[$a] = (bool)$g[$a];
        }
        if (isset($g['sira'])) $sayfa['sira'] = (int)$g['sira'];
        if (isset($g['baslik']) && trim($g['baslik']) !== '') $sayfa['baslik'] = html_temizle($g['baslik']);
        Icerik::sayfaYaz($slug, $sayfa);
        json_yanit(['tamam' => true]);
    }

    /** Başvuru formu yapılandırması: açık alanlar, evraklar, sınıf seçenekleri. */
    private static function basvuruAyar(): void
    {
        $g = self::govde();
        $ayar = Basvuru::formAyarlari();
        if (isset($g['aktif_alanlar']) && is_array($g['aktif_alanlar'])) {
            $ayar['aktif_alanlar'] = array_values(array_intersect(array_keys(Basvuru::ALANLAR), $g['aktif_alanlar']));
            // Sabit alanlar kapatılamaz
            foreach (Basvuru::ALANLAR as $ad => $tanim) {
                if (!empty($tanim['sabit']) && !in_array($ad, $ayar['aktif_alanlar'], true)) $ayar['aktif_alanlar'][] = $ad;
            }
        }
        if (isset($g['aktif_evraklar']) && is_array($g['aktif_evraklar'])) {
            $ayar['aktif_evraklar'] = array_values(array_intersect(array_keys(Basvuru::EVRAKLAR), $g['aktif_evraklar']));
        }
        if (isset($g['sinif_secenekleri']) && is_array($g['sinif_secenekleri'])) {
            $secenekler = array_values(array_filter(array_map(fn($s) => trim(strip_tags((string)$s)), $g['sinif_secenekleri'])));
            if ($secenekler !== []) $ayar['sinif_secenekleri'] = $secenekler;
        }
        if (isset($g['kvkk_metni']) && trim($g['kvkk_metni']) !== '') {
            $ayar['kvkk_metni'] = strip_tags((string)$g['kvkk_metni']);
        }
        Basvuru::formAyarKaydet($ayar);
        json_yanit(['tamam' => true]);
    }

    /** Başvuru durumu: okundu işaretle / sil. */
    private static function basvuruDurum(): void
    {
        $g = self::govde();
        $id = preg_replace('/[^a-zA-Z0-9\-]/', '', (string)($g['id'] ?? ''));
        $yol = VERI . '/basvurular/' . $id . '.json';
        if ($id === '' || !is_file($yol)) json_yanit(['hata' => 'Başvuru bulunamadı'], 404);

        if (!empty($g['sil'])) {
            $b = json_oku($yol);
            foreach ($b['evraklar'] ?? [] as $evrakYolu) {
                @unlink(KOK . '/' . $evrakYolu);
            }
            @rmdir(YUKLEME . '/basvuru/' . $id);
            @unlink($yol);
            json_yanit(['tamam' => true]);
        }
        $b = json_oku($yol);
        $b['durum'] = in_array($g['durum'] ?? '', ['yeni', 'okundu', 'tamamlandi'], true) ? $g['durum'] : $b['durum'];
        json_yaz($yol, $b);
        json_yanit(['tamam' => true]);
    }

    private static function sifreDegistir(): void
    {
        $g = self::govde();
        $k = Oturum::kullanici();
        if (!password_verify((string)($g['eski'] ?? ''), $k['sifre_hash'] ?? '')) {
            json_yanit(['hata' => 'Mevcut şifre hatalı'], 400);
        }
        $yeni = (string)($g['yeni'] ?? '');
        if (strlen($yeni) < 8) json_yanit(['hata' => 'Yeni şifre en az 8 karakter olmalı'], 400);
        $k['sifre_hash'] = password_hash($yeni, PASSWORD_DEFAULT);
        if (!empty($g['eposta']) && filter_var($g['eposta'], FILTER_VALIDATE_EMAIL)) {
            $k['eposta'] = strtolower(trim($g['eposta']));
        }
        Oturum::kullaniciKaydet($k);
        json_yanit(['tamam' => true]);
    }
}

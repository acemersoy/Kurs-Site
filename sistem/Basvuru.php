<?php
/**
 * Öğrenci başvuruları: form gönderimi, evrak yükleme, listeleme ve GokWeb'e iletim.
 * Başvurular veri/basvurular/<id>.json + yukleme/basvuru/<id>/ altında tutulur.
 */
final class Basvuru
{
    /** Panelde açılıp kapatılabilen form alanları (kurum kendisi belirler). */
    public const ALANLAR = [
        'ad_soyad'     => ['etiket' => 'Ad Soyad',            'tip' => 'text',  'zorunlu' => true,  'sabit' => true],
        'tc_no'        => ['etiket' => 'T.C. Kimlik No',      'tip' => 'text',  'zorunlu' => true,  'sabit' => true],
        'telefon'      => ['etiket' => 'Telefon',             'tip' => 'tel',   'zorunlu' => true,  'sabit' => true],
        'eposta'       => ['etiket' => 'E-posta',             'tip' => 'email', 'zorunlu' => false],
        'dogum_tarihi' => ['etiket' => 'Doğum Tarihi',        'tip' => 'date',  'zorunlu' => false],
        'sinif'        => ['etiket' => 'Almak İstediği Belge/Sınıf', 'tip' => 'select', 'zorunlu' => true, 'sabit' => true],
        'mesaj'        => ['etiket' => 'Eklemek İstedikleriniz', 'tip' => 'textarea', 'zorunlu' => false],
    ];

    public const EVRAKLAR = [
        'kimlik'         => 'Nüfus Cüzdanı / Kimlik Fotokopisi',
        'ogrenim_belgesi'=> 'Öğrenim Belgesi (Diploma)',
        'saglik_raporu'  => 'Sağlık Raporu',
        'fotograf'       => 'Biyometrik Fotoğraf',
        'ehliyet'        => 'Mevcut Ehliyet (SRC için)',
        'adli_sicil'     => 'Adli Sicil Kaydı',
    ];

    private const IZINLI_UZANTILAR = ['jpg', 'jpeg', 'png', 'webp', 'pdf'];
    private const DOSYA_SINIRI = 10 * 1024 * 1024;

    /** Form yapılandırması: hangi alanlar/evraklar açık, sınıf seçenekleri. */
    public static function formAyarlari(): array
    {
        $varsayilan = [
            'aktif_alanlar'  => ['ad_soyad', 'tc_no', 'telefon', 'eposta', 'sinif', 'mesaj'],
            'aktif_evraklar' => ['kimlik', 'ogrenim_belgesi', 'saglik_raporu', 'fotograf'],
            'sinif_secenekleri' => ['B Sınıfı (Otomobil)', 'A Sınıfı (Motosiklet)', 'A1 / A2', 'SRC 1', 'SRC 2', 'SRC 3', 'SRC 4'],
            'kvkk_metni' => 'Kişisel verilerimin başvurumun değerlendirilmesi amacıyla işlenmesini kabul ediyorum.',
        ];
        return array_merge($varsayilan, json_oku(VERI . '/basvuru-ayar.json'));
    }

    public static function formAyarKaydet(array $ayar): void
    {
        json_yaz(VERI . '/basvuru-ayar.json', $ayar);
        Onbellek::temizle();
    }

    /** Ziyaretçiden gelen başvuru gönderimini işler (API: basvuru-gonder). */
    public static function gonderimIsle(): never
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_yanit(['hata' => 'Geçersiz istek'], 405);

        // Basit bot tuzağı: gizli alan doluysa sessizce kabul etmiş gibi yap
        if (!empty($_POST['web_sitesi'])) json_yanit(['tamam' => true]);

        // Hız sınırı: aynı IP'den dakikada 1 başvuru
        $kilitDosya = VERI . '/basvurular/.son-' . md5($_SERVER['REMOTE_ADDR'] ?? '?');
        if (is_file($kilitDosya) && time() - filemtime($kilitDosya) < 60) {
            json_yanit(['hata' => 'Çok sık başvuru gönderildi, lütfen biraz bekleyin.'], 429);
        }

        // İletişim formu: evrak/TC istemez, kayıt "iletisim" tipiyle düşer
        if (($_POST['kaynak'] ?? '') === 'iletisim') {
            self::iletisimIsle($kilitDosya);
        }

        $ayar = self::formAyarlari();
        $veri = [];
        foreach ($ayar['aktif_alanlar'] as $alan) {
            $tanim = self::ALANLAR[$alan] ?? null;
            if (!$tanim) continue;
            $deger = trim((string)($_POST[$alan] ?? ''));
            if ($tanim['zorunlu'] && $deger === '') {
                json_yanit(['hata' => $tanim['etiket'] . ' alanı zorunludur.'], 400);
            }
            $veri[$alan] = mb_substr(strip_tags($deger), 0, 1000);
        }
        if (isset($veri['tc_no']) && !preg_match('/^\d{11}$/', $veri['tc_no'])) {
            json_yanit(['hata' => 'T.C. Kimlik No 11 haneli olmalıdır.'], 400);
        }
        if (empty($_POST['kvkk'])) {
            json_yanit(['hata' => 'KVKK onayı gereklidir.'], 400);
        }

        $id = date('Ymd-His') . '-' . bin2hex(random_bytes(3));
        $evrakDizin = YUKLEME . '/basvuru/' . $id;

        // Evrak dosyaları
        $evraklar = [];
        foreach ($ayar['aktif_evraklar'] as $evrak) {
            if (empty($_FILES[$evrak]) || $_FILES[$evrak]['error'] === UPLOAD_ERR_NO_FILE) continue;
            $d = $_FILES[$evrak];
            if ($d['error'] !== UPLOAD_ERR_OK) json_yanit(['hata' => 'Dosya yüklenemedi: ' . self::EVRAKLAR[$evrak]], 400);
            if ($d['size'] > self::DOSYA_SINIRI) json_yanit(['hata' => 'Dosya 10 MB sınırını aşıyor: ' . self::EVRAKLAR[$evrak]], 400);
            $uzanti = strtolower(pathinfo($d['name'], PATHINFO_EXTENSION));
            if (!in_array($uzanti, self::IZINLI_UZANTILAR, true)) {
                json_yanit(['hata' => 'Yalnızca JPG/PNG/WebP/PDF yüklenebilir: ' . self::EVRAKLAR[$evrak]], 400);
            }
            // İçerik doğrulaması: resim ise getimagesize, pdf ise imza kontrolü
            if ($uzanti === 'pdf') {
                $bas = file_get_contents($d['tmp_name'], false, null, 0, 5);
                if ($bas !== '%PDF-') json_yanit(['hata' => 'Geçersiz PDF dosyası'], 400);
            } elseif (!@getimagesize($d['tmp_name'])) {
                json_yanit(['hata' => 'Geçersiz görsel dosyası'], 400);
            }
            if (!is_dir($evrakDizin)) mkdir($evrakDizin, 0755, true);
            $hedef = $evrakDizin . '/' . $evrak . '.' . $uzanti;
            move_uploaded_file($d['tmp_name'], $hedef);
            $evraklar[$evrak] = 'yukleme/basvuru/' . $id . '/' . $evrak . '.' . $uzanti;
        }

        $basvuru = [
            'id'      => $id,
            'tarih'   => date('c'),
            'veri'    => $veri,
            'evraklar'=> $evraklar,
            'durum'   => 'yeni',
            'gokweb'  => null,
        ];
        if (!is_dir(VERI . '/basvurular')) mkdir(VERI . '/basvurular', 0755, true);
        json_yaz(VERI . '/basvurular/' . $id . '.json', $basvuru);
        touch($kilitDosya);

        // GokWeb'e ilet (yapılandırılmışsa) — hata başvuruyu düşürmez
        $basvuru['gokweb'] = self::gokwebeIlet($basvuru);
        json_yaz(VERI . '/basvurular/' . $id . '.json', $basvuru);

        // Kuruma e-posta bildirimi (hosting mail() destekliyorsa)
        self::bildirimGonder($basvuru);

        json_yanit(['tamam' => true, 'mesaj' => 'Başvurunuz alındı. En kısa sürede sizinle iletişime geçeceğiz.']);
    }

    /** İletişim formu gönderimi: ad + telefon yeterli, evrak ve GokWeb iletimi yok. */
    private static function iletisimIsle(string $kilitDosya): never
    {
        $veri = [];
        foreach (['ad_soyad', 'eposta', 'telefon', 'sinif', 'mesaj'] as $alan) {
            $veri[$alan] = mb_substr(strip_tags(trim((string)($_POST[$alan] ?? ''))), 0, 1000);
        }
        if ($veri['ad_soyad'] === '' || $veri['telefon'] === '') {
            json_yanit(['hata' => 'Ad Soyad ve Telefon zorunludur.'], 400);
        }
        if (empty($_POST['kvkk'])) {
            json_yanit(['hata' => 'KVKK onayı gereklidir.'], 400);
        }
        $id = date('Ymd-His') . '-' . bin2hex(random_bytes(3));
        if (!is_dir(VERI . '/basvurular')) mkdir(VERI . '/basvurular', 0755, true);
        $kayit = ['id' => $id, 'tarih' => date('c'), 'tip' => 'iletisim', 'veri' => $veri, 'evraklar' => [], 'durum' => 'yeni'];
        json_yaz(VERI . '/basvurular/' . $id . '.json', $kayit);
        touch($kilitDosya);
        self::bildirimGonder($kayit);
        json_yanit(['tamam' => true, 'mesaj' => 'Mesajınız alındı.']);
    }

    /** Başvuruyu GokWeb kayıt sistemine POST'lar. */
    public static function gokwebeIlet(array $basvuru): array
    {
        $url = rtrim(config('gokweb_url'), '/');
        $anahtar = config('gokweb_anahtar');
        if ($url === '' || $anahtar === '') {
            return ['durum' => 'yapilandirilmadi', 'zaman' => date('c')];
        }

        $govde = json_encode([
            'kaynak'   => 'tanitim-sitesi',
            'basvuru'  => $basvuru['veri'],
            // array_values: JSON'da nesne değil liste olmalı (GokWeb List<> bağlaması)
            'evraklar' => array_values(array_map(
                fn($yol) => ['ad' => basename($yol), 'icerik' => base64_encode(file_get_contents(KOK . '/' . $yol))],
                $basvuru['evraklar']
            )),
        ], JSON_UNESCAPED_UNICODE);

        $ch = curl_init($url . '/api/basvuru');
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $govde,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'X-Api-Anahtar: ' . $anahtar,
            ],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 20,
        ]);
        $yanit = curl_exec($ch);
        $kod = curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        curl_close($ch);

        return [
            'durum' => ($kod >= 200 && $kod < 300) ? 'iletildi' : 'hata',
            'kod'   => $kod,
            'yanit' => is_string($yanit) ? mb_substr($yanit, 0, 500) : null,
            'zaman' => date('c'),
        ];
    }

    private static function bildirimGonder(array $basvuru): void
    {
        $alici = config('basvuru_eposta_bildirim') ?: (Oturum::kullanici()['eposta'] ?? '');
        if ($alici === '' || !function_exists('mail')) return;
        $konu = '=?UTF-8?B?' . base64_encode('Yeni Kurs Başvurusu — ' . ($basvuru['veri']['ad_soyad'] ?? '')) . '?=';
        $satirlar = [];
        foreach ($basvuru['veri'] as $k => $v) {
            $etiket = self::ALANLAR[$k]['etiket'] ?? $k;
            $satirlar[] = $etiket . ': ' . $v;
        }
        $satirlar[] = '';
        $satirlar[] = 'Evraklar: ' . (count($basvuru['evraklar']) ?: 'yok');
        $satirlar[] = 'Panelden görüntüleyin: ' . (($_SERVER['HTTPS'] ?? '') ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? '') . taban_url() . '/panel';
        @mail($alici, $konu, implode("\r\n", $satirlar), "Content-Type: text/plain; charset=UTF-8\r\n");
    }

    /** Panel: tüm başvurular (yeniden eskiye). */
    public static function tumu(): array
    {
        $liste = [];
        foreach (glob(VERI . '/basvurular/*.json') as $dosya) {
            $liste[] = json_oku($dosya);
        }
        usort($liste, fn($a, $b) => strcmp($b['tarih'] ?? '', $a['tarih'] ?? ''));
        return $liste;
    }
}

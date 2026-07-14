<?php
/**
 * Yönetim paneli — tek dosya, sekmeli arayüz.
 * Sekmeler: Başvurular · Sayfalar · Site Ayarları · Başvuru Formu · Hesap
 */
Oturum::oturumZorla();
$csrf = Oturum::csrfToken();
$basvurular = Basvuru::tumu();
$sayfalar = Icerik::tumSayfalar();
$formAyar = Basvuru::formAyarlari();
$cfg = Baglam::$config;
// Tema paletleri (arac/tema_uret.py ile üretilir) — anahtar, css/color-themes/<ad>-theme.css dosyasına karşılık gelir
$renkler = [
    'default'     => '#e81b45',
    'gece-mavisi' => '#1d4ed8',
    'deniz'       => '#0369a1',
    'zumrut'      => '#059669',
    'orman'       => '#166534',
    'nar'         => '#dc2626',
    'gunbatimi'   => '#ea580c',
    'mor'         => '#7c3aed',
    'petrol'      => '#0f766e',
    'bordo'       => '#9f1239',
    'antrasit'    => '#334155',
];
$yeniSayisi = count(array_filter($basvurular, fn($b) => ($b['durum'] ?? '') === 'yeni'));
?><!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="robots" content="noindex, nofollow">
<title>Yönetim Paneli — <?= h(config('site_adi')) ?></title>
<style>
    *{box-sizing:border-box}
    body{margin:0;font-family:system-ui,-apple-system,'Segoe UI',sans-serif;background:#f1f3f8;color:#22283e}
    header{background:#1b2033;color:#fff;padding:0 24px;display:flex;align-items:center;gap:18px;height:52px}
    header .marka{font-weight:700}
    header a{color:#cdd2e4;text-decoration:none;font-size:13px}
    header a:hover{color:#fff}
    header .sag{margin-left:auto;display:flex;gap:16px}
    nav.sekmeler{background:#fff;border-bottom:1px solid #e1e5f0;padding:0 24px;display:flex;gap:4px}
    nav.sekmeler button{border:0;background:none;padding:14px 16px;font-size:14px;cursor:pointer;color:#5b6178;border-bottom:2.5px solid transparent}
    nav.sekmeler button.aktif{color:#ff5e14;border-bottom-color:#ff5e14;font-weight:600}
    nav.sekmeler .rozet{background:#ff5e14;color:#fff;border-radius:10px;font-size:11px;padding:1px 7px;margin-left:5px}
    main{max-width:1060px;margin:24px auto;padding:0 20px}
    .sekme{display:none}
    .sekme.aktif{display:block}
    .kart{background:#fff;border-radius:10px;padding:22px;margin-bottom:18px;box-shadow:0 1px 4px rgba(20,25,50,.06)}
    .kart h2{margin:0 0 16px;font-size:17px}
    label{display:block;font-size:13px;font-weight:600;margin:14px 0 5px;color:#39405c}
    input[type=text],input[type=email],input[type=password],input[type=url],input[type=number],textarea,select{width:100%;padding:9px 11px;border:1px solid #d6d9e4;border-radius:7px;font-size:14px}
    textarea{min-height:70px}
    .satir{display:grid;grid-template-columns:1fr 1fr;gap:0 18px}
    .buton{background:#ff5e14;color:#fff;border:0;border-radius:7px;padding:10px 20px;font-size:14px;font-weight:600;cursor:pointer;margin-top:16px}
    .buton:hover{background:#e65210}
    .buton.ikincil{background:#e8ebf4;color:#39405c}
    .buton.tehlike{background:#d64545}
    table{width:100%;border-collapse:collapse;font-size:14px}
    th{font-size:12px;text-transform:uppercase;letter-spacing:.4px;color:#8a90a8;text-align:left;padding:8px 10px;border-bottom:1px solid #e8ebf4}
    td{padding:10px;border-bottom:1px solid #f0f2f8;vertical-align:middle}
    tr:hover td{background:#fafbff}
    .durum{border-radius:10px;font-size:11px;font-weight:700;padding:2px 9px}
    .durum.yeni{background:#ffe9dd;color:#c2410c}
    .durum.okundu{background:#e0ecff;color:#1d4ed8}
    .durum.tamamlandi{background:#dcf5e4;color:#15803d}
    .renkler{display:flex;gap:10px;margin-top:6px;flex-wrap:wrap}
    .renk{width:34px;height:34px;border-radius:50%;cursor:pointer;border:3px solid transparent}
    .renk.secili{border-color:#22283e}
    .kucuk{font-size:12px;color:#8a90a8}
    .onay-kutulari{display:grid;grid-template-columns:repeat(auto-fill,minmax(230px,1fr));gap:8px;margin-top:8px}
    .onay-kutulari label{display:flex;align-items:center;gap:8px;font-weight:400;margin:0;padding:8px 10px;background:#f7f8fc;border-radius:7px;cursor:pointer}
    #bildirim{position:fixed;bottom:22px;left:50%;transform:translateX(-50%);background:#1b2033;color:#fff;border-radius:8px;padding:11px 22px;font-size:14px;display:none;z-index:99}
    #bildirim.goster{display:block}
    #bildirim.hata{background:#b42318}
    details.basvuru-detay{margin:4px 0}
    details.basvuru-detay summary{cursor:pointer;color:#1d4ed8;font-size:13px}
    .detay-icerik{background:#f7f8fc;border-radius:8px;padding:12px 14px;margin-top:8px;font-size:13px}
    .detay-icerik div{margin:3px 0}
    .evrak-link{display:inline-block;background:#e0ecff;color:#1d4ed8;border-radius:6px;padding:3px 10px;margin:3px 4px 0 0;text-decoration:none;font-size:12px}
</style>
</head>
<body>
<header>
    <span class="marka">⚙ Yönetim Paneli</span>
    <span style="color:#8a90a8;font-size:13px"><?= h(config('site_adi')) ?></span>
    <div class="sag">
        <a href="<?= taban_url() ?>/">← Siteye Dön (düzenleme modu)</a>
        <a href="<?= taban_url() ?>/cikis">Çıkış</a>
    </div>
</header>

<nav class="sekmeler">
    <button data-sekme="basvurular" class="aktif">Başvurular<?= $yeniSayisi ? '<span class="rozet">' . $yeniSayisi . '</span>' : '' ?></button>
    <button data-sekme="sayfalar">Sayfalar</button>
    <button data-sekme="ayarlar">Site Ayarları</button>
    <button data-sekme="form">Başvuru Formu</button>
    <button data-sekme="hesap">Hesap</button>
</nav>

<main>

<!-- ======== BAŞVURULAR ======== -->
<section class="sekme aktif" id="sekme-basvurular">
    <div class="kart">
        <h2>Öğrenci Başvuruları ve Mesajlar</h2>
        <?php if (!$basvurular): ?>
        <p class="kucuk">Henüz başvuru yok. Başvuru formu: <a href="<?= taban_url() ?>/basvuru" target="_blank"><?= h(($_SERVER['HTTP_HOST'] ?? '')) ?>/basvuru</a></p>
        <?php else: ?>
        <table>
            <tr><th>Tarih</th><th>Ad Soyad</th><th>Telefon</th><th>Sınıf/Belge</th><th>Tip</th><th>GokWeb</th><th>Durum</th><th></th></tr>
            <?php foreach ($basvurular as $b): $v = $b['veri'] ?? []; ?>
            <tr id="bas-<?= h($b['id']) ?>">
                <td><?= h(date('d.m.Y H:i', strtotime($b['tarih'] ?? 'now'))) ?></td>
                <td>
                    <strong><?= h($v['ad_soyad'] ?? '-') ?></strong>
                    <details class="basvuru-detay"><summary>Detay</summary>
                        <div class="detay-icerik">
                            <?php foreach ($v as $k => $deger): if ($deger === '') continue; ?>
                            <div><strong><?= h(Basvuru::ALANLAR[$k]['etiket'] ?? ucfirst($k)) ?>:</strong> <?= h($deger) ?></div>
                            <?php endforeach; ?>
                            <?php if (!empty($b['evraklar'])): ?>
                            <div style="margin-top:8px"><strong>Evraklar:</strong><br>
                                <?php foreach ($b['evraklar'] as $ek => $ey): ?>
                                <a class="evrak-link" href="<?= taban_url() ?>/<?= h($ey) ?>" target="_blank"><?= h(Basvuru::EVRAKLAR[$ek] ?? $ek) ?></a>
                                <?php endforeach; ?>
                            </div>
                            <?php endif; ?>
                        </div>
                    </details>
                </td>
                <td><?= h($v['telefon'] ?? '-') ?></td>
                <td><?= h($v['sinif'] ?? '-') ?></td>
                <td><?= ($b['tip'] ?? '') === 'iletisim' ? 'Mesaj' : 'Başvuru' ?></td>
                <td class="kucuk"><?php
                    $gw = $b['gokweb']['durum'] ?? null;
                    echo $gw === 'iletildi' ? '✓ iletildi' : ($gw === 'hata' ? '⚠ hata' : ($gw === 'yapilandirilmadi' ? '—' : '—'));
                ?></td>
                <td><span class="durum <?= h($b['durum'] ?? 'yeni') ?>"><?= h($b['durum'] ?? 'yeni') ?></span></td>
                <td style="white-space:nowrap">
                    <?php if (($b['durum'] ?? '') === 'yeni'): ?>
                    <button class="buton ikincil" style="margin:0;padding:5px 10px;font-size:12px" onclick="basvuruDurum('<?= h($b['id']) ?>','okundu')">Okundu</button>
                    <?php endif; ?>
                    <button class="buton tehlike" style="margin:0;padding:5px 10px;font-size:12px" onclick="basvuruSil('<?= h($b['id']) ?>', this)">Sil</button>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
</section>

<!-- ======== SAYFALAR ======== -->
<section class="sekme" id="sekme-sayfalar">
    <div class="kart">
        <h2>Sayfalar</h2>
        <p class="kucuk">Pasif sayfalar ziyaretçilere görünmez ve menüden kalkar. İçerik düzenlemek için sayfayı açıp metnin üzerindeki kaleme tıklayın.</p>
        <table>
            <tr><th>Sayfa</th><th>Adres</th><th>Sıra</th><th>Aktif</th><th>Menüde</th><th></th></tr>
            <?php foreach ($sayfalar as $slug => $s): ?>
            <tr>
                <td><strong><?= h($s['baslik'] ?? $slug) ?></strong></td>
                <td class="kucuk">/<?= h($slug === 'anasayfa' ? '' : $slug) ?></td>
                <td><input type="number" value="<?= (int)($s['sira'] ?? 50) ?>" style="width:64px" onchange="sayfaGuncelle('<?= h($slug) ?>',{sira:parseInt(this.value)||50})"></td>
                <td><input type="checkbox" <?= ($s['aktif'] ?? true) ? 'checked' : '' ?> onchange="sayfaGuncelle('<?= h($slug) ?>',{aktif:this.checked})"></td>
                <td><input type="checkbox" <?= ($s['menude'] ?? true) ? 'checked' : '' ?> onchange="sayfaGuncelle('<?= h($slug) ?>',{menude:this.checked})"></td>
                <td style="white-space:nowrap">
                    <a class="buton ikincil" style="margin:0;padding:5px 10px;font-size:12px;text-decoration:none" href="<?= taban_url() ?>/<?= $slug === 'anasayfa' ? '' : h($slug) ?>" target="_blank">Aç & Düzenle</a>
                    <?php if (!in_array($slug, ['anasayfa', 'iletisim', 'basvuru'], true)): ?>
                    <button class="buton tehlike" style="margin:0;padding:5px 10px;font-size:12px" onclick="sayfaSil('<?= h($slug) ?>', this)">Sil</button>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
    <div class="kart">
        <h2>Yeni Sayfa Ekle</h2>
        <p class="kucuk">Vizyon, Misyon, Kadromuz gibi opsiyonel sayfalar ekleyebilirsiniz.</p>
        <div class="satir">
            <div>
                <label>Sayfa Başlığı</label>
                <input type="text" id="yeni-sayfa-baslik" placeholder="Örn: Vizyon & Misyon">
            </div>
        </div>
        <button class="buton" onclick="sayfaEkle()">Sayfa Ekle</button>
    </div>
</section>

<!-- ======== SİTE AYARLARI ======== -->
<section class="sekme" id="sekme-ayarlar">
    <div class="kart">
        <h2>Kurum Bilgileri</h2>
        <div class="satir">
            <div><label>Kurum / Site Adı</label><input type="text" id="a-site_adi" value="<?= h($cfg['site_adi'] ?? '') ?>"></div>
            <div><label>Slogan</label><input type="text" id="a-slogan" value="<?= h($cfg['slogan'] ?? '') ?>"></div>
            <div><label>Telefon</label><input type="text" id="a-telefon" value="<?= h($cfg['telefon'] ?? '') ?>"></div>
            <div><label>WhatsApp</label><input type="text" id="a-whatsapp" value="<?= h($cfg['whatsapp'] ?? '') ?>"></div>
            <div><label>E-posta</label><input type="text" id="a-eposta" value="<?= h($cfg['eposta'] ?? '') ?>"></div>
            <div><label>İlçe / İl</label><input type="text" id="a-adres_ilce" value="<?= h($cfg['adres_ilce'] ?? '') ?>"></div>
        </div>
        <label>Adres</label><input type="text" id="a-adres" value="<?= h($cfg['adres'] ?? '') ?>">
        <label>Harita Embed Adresi <span class="kucuk">(Google Maps → Paylaş → Harita yerleştir → iframe içindeki src adresi)</span></label>
        <input type="url" id="a-harita_embed" value="<?= h($cfg['harita_embed'] ?? '') ?>" placeholder="https://www.google.com/maps/embed?pb=...">
    </div>

    <div class="kart">
        <h2>Tema Rengi</h2>
        <div class="renkler">
            <?php foreach ($renkler as $ad => $hex): ?>
            <div class="renk <?= ($cfg['tema_rengi'] ?? 'default') === $ad ? 'secili' : '' ?>" data-renk="<?= h($ad) ?>" style="background:<?= h($hex) ?>" title="<?= h($ad) ?>"></div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="kart">
        <h2>Logo</h2>
        <div style="display:flex;gap:26px;align-items:center;flex-wrap:wrap">
            <div>
                <div class="kucuk" style="margin-bottom:6px">Ana Logo</div>
                <img src="<?= gorsel_url($cfg['logo'] ?? '') ?>" alt="logo" style="max-height:60px;background:#1b2033;padding:8px;border-radius:6px"><br>
                <input type="file" id="logo-dosya" accept="image/*" style="margin-top:8px">
                <button class="buton ikincil" style="margin-top:8px" onclick="logoYukle('logo','logo-dosya')">Yükle</button>
            </div>
            <div>
                <div class="kucuk" style="margin-bottom:6px">Küçük Logo (yapışkan menü)</div>
                <img src="<?= gorsel_url($cfg['logo_kucuk'] ?? ($cfg['logo'] ?? '')) ?>" alt="logo" style="max-height:44px;background:#1b2033;padding:8px;border-radius:6px"><br>
                <input type="file" id="logo-kucuk-dosya" accept="image/*" style="margin-top:8px">
                <button class="buton ikincil" style="margin-top:8px" onclick="logoYukle('logo_kucuk','logo-kucuk-dosya')">Yükle</button>
            </div>
        </div>
    </div>

    <div class="kart">
        <h2>Sosyal Medya</h2>
        <div class="satir">
            <div><label>Instagram</label><input type="url" id="a-instagram" value="<?= h($cfg['instagram'] ?? '') ?>" placeholder="https://instagram.com/..."></div>
            <div><label>Facebook</label><input type="url" id="a-facebook" value="<?= h($cfg['facebook'] ?? '') ?>"></div>
            <div><label>YouTube</label><input type="url" id="a-youtube" value="<?= h($cfg['youtube'] ?? '') ?>"></div>
            <div><label>X / Twitter</label><input type="url" id="a-twitter" value="<?= h($cfg['twitter'] ?? '') ?>"></div>
        </div>
    </div>

    <div class="kart">
        <h2>Kayıt Sistemi Entegrasyonu (GokWeb / E-Sınav)</h2>
        <p class="kucuk">Doldurulursa başvurular kayıt otomasyonuna otomatik iletilir. Boş bırakılırsa başvurular yalnızca bu panelde listelenir.</p>
        <div class="satir">
            <div><label>GokWeb Adresi</label><input type="url" id="a-gokweb_url" value="<?= h($cfg['gokweb_url'] ?? '') ?>" placeholder="https://esinavtest.com"></div>
            <div><label>API Anahtarı</label><input type="text" id="a-gokweb_anahtar" value="<?= h($cfg['gokweb_anahtar'] ?? '') ?>"></div>
            <div><label>Kurum Türü</label>
                <select id="a-kurum_turu">
                    <option value="MTSK" <?= ($cfg['kurum_turu'] ?? '') === 'MTSK' ? 'selected' : '' ?>>MTSK (Sürücü Kursu)</option>
                    <option value="SRC" <?= ($cfg['kurum_turu'] ?? '') === 'SRC' ? 'selected' : '' ?>>SRC (Mesleki Yeterlilik)</option>
                </select>
            </div>
            <div><label>Başvuru Bildirimi E-postası</label><input type="email" id="a-basvuru_eposta_bildirim" value="<?= h($cfg['basvuru_eposta_bildirim'] ?? '') ?>" placeholder="Boşsa yönetici e-postası kullanılır"></div>
        </div>
    </div>

    <button class="buton" onclick="ayarlariKaydet()">Ayarları Kaydet</button>
</section>

<!-- ======== BAŞVURU FORMU ======== -->
<section class="sekme" id="sekme-form">
    <div class="kart">
        <h2>Formda Sorulacak Bilgiler</h2>
        <p class="kucuk">Ad Soyad, T.C. No, Telefon ve Sınıf alanları zorunludur, kapatılamaz.</p>
        <div class="onay-kutulari">
            <?php foreach (Basvuru::ALANLAR as $ad => $tanim): $sabit = !empty($tanim['sabit']); ?>
            <label><input type="checkbox" class="f-alan" value="<?= h($ad) ?>" <?= in_array($ad, $formAyar['aktif_alanlar'], true) ? 'checked' : '' ?> <?= $sabit ? 'disabled checked' : '' ?>> <?= h($tanim['etiket']) ?><?= $sabit ? ' 🔒' : '' ?></label>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="kart">
        <h2>İstenecek Evraklar</h2>
        <div class="onay-kutulari">
            <?php foreach (Basvuru::EVRAKLAR as $ad => $etiket): ?>
            <label><input type="checkbox" class="f-evrak" value="<?= h($ad) ?>" <?= in_array($ad, $formAyar['aktif_evraklar'], true) ? 'checked' : '' ?>> <?= h($etiket) ?></label>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="kart">
        <h2>Sınıf / Belge Seçenekleri</h2>
        <p class="kucuk">Her satıra bir seçenek yazın.</p>
        <textarea id="f-sinif" style="min-height:130px"><?= h(implode("\n", $formAyar['sinif_secenekleri'])) ?></textarea>
        <label>KVKK Onay Metni</label>
        <textarea id="f-kvkk"><?= h($formAyar['kvkk_metni']) ?></textarea>
    </div>
    <button class="buton" onclick="formAyarKaydet()">Form Ayarlarını Kaydet</button>
</section>

<!-- ======== HESAP ======== -->
<section class="sekme" id="sekme-hesap">
    <div class="kart">
        <h2>Giriş Bilgileri</h2>
        <p class="kucuk">Gizli giriş adresiniz: <strong><?= h(($_SERVER['HTTP_HOST'] ?? '')) ?>/<?= h(Oturum::kullanici()['gizli_slug'] ?? '') ?></strong> — bu adresi not alın, sitede hiçbir yerde görünmez.</p>
        <div class="satir">
            <div><label>E-posta</label><input type="email" id="h-eposta" value="<?= h(Oturum::kullanici()['eposta'] ?? '') ?>"></div>
            <div></div>
            <div><label>Mevcut Şifre</label><input type="password" id="h-eski" autocomplete="current-password"></div>
            <div><label>Yeni Şifre (en az 8 karakter)</label><input type="password" id="h-yeni" autocomplete="new-password"></div>
        </div>
        <button class="buton" onclick="sifreDegistir()">Bilgileri Güncelle</button>
    </div>
</section>

</main>
<div id="bildirim"></div>

<script>
var CSRF = <?= json_encode($csrf) ?>;
var TABAN = <?= json_encode(taban_url()) ?>;

/* Sekme geçişi */
document.querySelectorAll('nav.sekmeler button').forEach(function (b) {
    b.addEventListener('click', function () {
        document.querySelectorAll('nav.sekmeler button').forEach(function (x) { x.classList.remove('aktif'); });
        document.querySelectorAll('.sekme').forEach(function (x) { x.classList.remove('aktif'); });
        b.classList.add('aktif');
        document.getElementById('sekme-' + b.dataset.sekme).classList.add('aktif');
    });
});

function bildir(mesaj, hata) {
    var b = document.getElementById('bildirim');
    b.textContent = mesaj;
    b.className = 'goster' + (hata ? ' hata' : '');
    clearTimeout(b._z);
    b._z = setTimeout(function () { b.className = ''; }, 3000);
}

function api(uc, govde) {
    return fetch(TABAN + '/api/' + uc, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF': CSRF },
        body: JSON.stringify(govde)
    }).then(function (r) { return r.json(); });
}

/* Başvurular */
function basvuruDurum(id, durum) {
    api('basvuru-durum', { id: id, durum: durum }).then(function (j) {
        if (j.tamam) location.reload(); else bildir(j.hata, true);
    });
}
function basvuruSil(id, buton) {
    if (buton.dataset.onay !== '1') { buton.dataset.onay = '1'; buton.textContent = 'Emin misin?'; return; }
    api('basvuru-durum', { id: id, sil: true }).then(function (j) {
        if (j.tamam) { document.getElementById('bas-' + id).remove(); bildir('Başvuru silindi'); }
        else bildir(j.hata, true);
    });
}

/* Sayfalar */
function sayfaGuncelle(slug, degisim) {
    degisim.sayfa = slug;
    api('sayfa-durum', degisim).then(function (j) {
        if (j.tamam) bildir('Güncellendi ✓'); else bildir(j.hata, true);
    });
}
function sayfaSil(slug, buton) {
    if (buton.dataset.onay !== '1') { buton.dataset.onay = '1'; buton.textContent = 'Emin misin?'; return; }
    api('sayfa-durum', { sayfa: slug, sil: true }).then(function (j) {
        if (j.tamam) location.reload(); else bildir(j.hata, true);
    });
}
function sayfaEkle() {
    var baslik = document.getElementById('yeni-sayfa-baslik').value.trim();
    if (!baslik) { bildir('Başlık girin', true); return; }
    api('sayfa-ekle', { baslik: baslik }).then(function (j) {
        if (j.tamam) location.reload(); else bildir(j.hata, true);
    });
}

/* Ayarlar */
function ayarlariKaydet() {
    var govde = {};
    ['site_adi','slogan','telefon','whatsapp','eposta','adres','adres_ilce','harita_embed',
     'instagram','facebook','youtube','twitter','gokweb_url','gokweb_anahtar','kurum_turu','basvuru_eposta_bildirim']
        .forEach(function (a) {
            var el = document.getElementById('a-' + a);
            if (el) govde[a] = el.value;
        });
    govde.tema_rengi = seciliRenk;
    api('ayar-kaydet', govde).then(function (j) {
        if (j.tamam) bildir('Ayarlar kaydedildi ✓'); else bildir(j.hata, true);
    });
}

var seciliRenk = <?= json_encode($cfg['tema_rengi'] ?? 'default') ?>;
document.querySelectorAll('.renk').forEach(function (r) {
    r.addEventListener('click', function () {
        document.querySelectorAll('.renk').forEach(function (x) { x.classList.remove('secili'); });
        r.classList.add('secili');
        seciliRenk = r.dataset.renk;
    });
});

function logoYukle(anahtar, girdiId) {
    var girdi = document.getElementById(girdiId);
    if (!girdi.files[0]) { bildir('Önce dosya seçin', true); return; }
    var fd = new FormData();
    fd.append('dosya', girdi.files[0]);
    fd.append('csrf', CSRF);
    fd.append('hedef', 'config');
    fd.append('anahtar', anahtar);
    fetch(TABAN + '/api/gorsel', { method: 'POST', headers: { 'X-CSRF': CSRF }, body: fd })
        .then(function (r) { return r.json(); })
        .then(function (j) {
            if (j.tamam) { bildir('Logo güncellendi ✓'); setTimeout(function () { location.reload(); }, 700); }
            else bildir(j.hata, true);
        });
}

/* Form ayarları */
function formAyarKaydet() {
    var alanlar = [], evraklar = [];
    document.querySelectorAll('.f-alan:checked').forEach(function (k) { alanlar.push(k.value); });
    document.querySelectorAll('.f-evrak:checked').forEach(function (k) { evraklar.push(k.value); });
    api('basvuru-ayar', {
        aktif_alanlar: alanlar,
        aktif_evraklar: evraklar,
        sinif_secenekleri: document.getElementById('f-sinif').value.split('\n'),
        kvkk_metni: document.getElementById('f-kvkk').value
    }).then(function (j) {
        if (j.tamam) bildir('Form ayarları kaydedildi ✓'); else bildir(j.hata, true);
    });
}

/* Hesap */
function sifreDegistir() {
    api('sifre-degistir', {
        eposta: document.getElementById('h-eposta').value,
        eski: document.getElementById('h-eski').value,
        yeni: document.getElementById('h-yeni').value
    }).then(function (j) {
        if (j.tamam) bildir('Bilgiler güncellendi ✓'); else bildir(j.hata, true);
    });
}
</script>
</body>
</html>

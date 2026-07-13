# Kurs Sitesi — Sürücü Kursları için Düzenlenebilir Tanıtım Sitesi

MTSK / SRC kurslarına satılmak üzere hazırlanan, **veritabanı gerektirmeyen** (flat-file JSON),
paylaşımlı PHP hosting'de çalışan, yerinde düzenlenebilir tanıtım sitesi şablonu.

## Özellikler

- **Aşırı hızlı:** Ziyaretçilere render edilmiş statik HTML önbelleğinden sunulur (`X-Onbellek: HIT`).
  İçerik her kaydedildiğinde önbellek otomatik tazelenir.
- **Yerinde düzenleme:** Site sahibi gizli adresinden giriş yapınca her metnin ve görselin
  sağ üstünde kalem/kamera simgesi belirir. Metinler yerinde düzenlenir, görseller tıklayıp
  yüklenir (GD ile otomatik boyutlandırma + WebP dönüşümü). Tek **Kaydet** düğmesi tüm
  değişiklikleri işler.
- **Yönetim paneli** (`/panel`): başvurular, sayfa ekle/sil/aktif-pasif, tema rengi (8 hazır renk),
  logo, iletişim/sosyal medya bilgileri, başvuru formu alan/evrak yapılandırması, şifre değişimi.
- **Öğrenci başvuru formu:** kurum hangi bilgilerin ve evrakların isteneceğini panelden seçer.
  Başvurular panelde listelenir, kuruma e-posta bildirimi gider ve yapılandırılmışsa
  **GokWeb kayıt otomasyonuna** otomatik iletilir.
- **Opsiyonel sayfalar:** Vizyon/Misyon gibi sayfalar panelden eklenir, aktif/pasif yapılır;
  menü otomatik güncellenir.

## Gereksinimler

- PHP 8.0+ (paylaşımlı hosting yeterli), `mod_rewrite`, GD eklentisi (WebP desteği önerilir).
- Veritabanı **gerekmez**.

## Yeni müşteri kurulumu

1. Proje dosyalarını müşterinin hosting'ine (genelde `public_html/`) yükleyin.
   `veri/`, `onbellek/`, `yukleme/` klasörlerinin yazılabilir olduğundan emin olun (0755/0775).
2. Alan adını tarayıcıda açın → **kurulum sihirbazı** otomatik gelir:
   kurum adı, yönetici e-posta/şifre ve **gizli giriş adresi** belirlenir.
3. Gizli giriş adresiyle (`alanadi.com/yonetim-xxxxxx`) giriş yapın.
4. Panelden logo, renk, iletişim bilgileri ve GokWeb API bilgilerini girin.
5. Sayfaları gezerek metin ve görselleri kalem simgesiyle kuruma göre düzenleyin.

## Mimari

```
index.php            Ön denetleyici: yönlendirme, önbellek, render
.htaccess            Rewrite + korumalı klasörler + tarayıcı önbelleği
sistem/              PHP çekirdeği
  yardimcilar.php    Bağlam, config, içerik/görsel yardımcıları, HTML temizleme
  Icerik.php         Sayfa içerik deposu (veri/sayfalar/*.json)
  Onbellek.php       Statik HTML önbelleği (onbellek/*.html)
  Oturum.php         Gizli slug + e-posta/şifre girişi, CSRF, kaba kuvvet koruması
  Api.php            Düzenleyici/panel JSON API'si
  Basvuru.php        Başvuru formu, evrak yükleme, GokWeb iletimi
  kurulum.php        İlk kurulum sihirbazı (veri/kullanici.json yokken)
  giris.php          Giriş ekranı
  panel.php          Yönetim paneli
tema/cizgi/          Şablon 1 (cizgisoft düzeni) — yeni şablonlar tema/<ad>/ olarak eklenir
duzenleyici/         Yerinde düzenleme JS/CSS (yalnızca girişli kullanıcıya yüklenir)
veri/                JSON içerik + yapılandırma (dışarıdan erişime kapalı)
```

- Yeni şablon eklemek: `tema/cizgi` klasörünü kopyalayıp görselleri/CSS'i değiştirin,
  `config.json` içindeki `tema_adi` değerini yeni klasör adına çekin. İçerik ve panel katmanı ortaktır.
- İçerik blokları `veri/sayfalar/<slug>.json` içindedir; şablonlar `ic()`, `liste()`, `gorsel_url()`
  yardımcıları ile okur. Düzenleme modunda `dz()/dzg()/dzl()` işaretleri kalem simgelerini üretir.

## GokWeb entegrasyonu

Başvurular, panelde tanımlanan `GokWeb Adresi` + `API Anahtarı` ile
`POST {gokweb_url}/api/basvuru` ucuna JSON olarak iletilir (`X-Api-Anahtar` başlığı).
Evraklar base64 olarak gövdeye eklenir. GokWeb tarafındaki uç nokta ayrıca eklenecektir
(bkz. gokweb projesi). İletim başarısız olsa bile başvuru panelde saklanır ve
`gokweb.durum` alanında `hata` olarak işaretlenir.

## Yerel test (Docker)

```powershell
docker run -d --name kurs-site-test -p 8090:80 -v "${PWD}:/var/www/html" php:8.2-apache `
  bash -c "a2enmod rewrite > /dev/null; sed -i 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf; apache2-foreground"
# GD (görsel yükleme testi için):
docker exec kurs-site-test bash -c "apt-get update -qq && apt-get install -y -qq libpng-dev libjpeg-dev libwebp-dev && docker-php-ext-configure gd --with-jpeg --with-webp && docker-php-ext-install gd" ; docker restart kurs-site-test
```

http://localhost:8090 → kurulum sihirbazı.

## Güvenlik notları

- `veri/`, `sistem/`, `onbellek/` `.htaccess` ile dışarıya kapalıdır; `yukleme/` içinde PHP çalıştırılamaz.
- Giriş: kuruluma özel gizli slug + `password_hash`, IP başına 10 dakikada 5 deneme sınırı.
- Tüm yazma API'leri CSRF başlığı ister; kaydedilen HTML sınırlı etiket listesiyle temizlenir.
- Başvuru formu: bot tuzağı alanı + IP başına dakikada 1 gönderim + dosya tür/boyut/içerik doğrulaması.

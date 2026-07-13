<?php
/**
 * İlk kurulum sihirbazı — veri/kullanici.json yokken bir kez çalışır.
 * Kurum adı, yönetici e-posta/şifre ve gizli giriş adresini belirler.
 */

$hata = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $siteAdi = trim($_POST['site_adi'] ?? '');
    $eposta  = strtolower(trim($_POST['eposta'] ?? ''));
    $sifre   = (string)($_POST['sifre'] ?? '');
    $slug    = slug_uret($_POST['gizli_slug'] ?? '');

    if ($siteAdi === '' || !filter_var($eposta, FILTER_VALIDATE_EMAIL)) {
        $hata = 'Kurum adı ve geçerli bir e-posta gerekli.';
    } elseif (strlen($sifre) < 8) {
        $hata = 'Şifre en az 8 karakter olmalı.';
    } elseif (strlen($slug) < 6) {
        $hata = 'Gizli giriş adresi en az 6 karakter olmalı (örn: yonetim-a7k2x9).';
    } else {
        Oturum::kullaniciKaydet([
            'eposta'     => $eposta,
            'sifre_hash' => password_hash($sifre, PASSWORD_DEFAULT),
            'gizli_slug' => $slug,
        ]);
        $cfg = Baglam::$config;
        $cfg['site_adi'] = html_temizle($siteAdi);
        config_kaydet($cfg);
        Onbellek::temizle();

        // Kurulum bitti → girişe yönlendir
        header('Location: ' . (taban_url() ?: '') . '/' . $slug);
        exit;
    }
}

// Rastgele slug önerisi
$oneri = 'yonetim-' . substr(bin2hex(random_bytes(4)), 0, 6);
?><!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="robots" content="noindex, nofollow">
<title>Site Kurulumu</title>
<style>
  body{margin:0;font-family:system-ui,-apple-system,'Segoe UI',sans-serif;background:#1b2033;display:flex;align-items:center;justify-content:center;min-height:100vh}
  .kutu{background:#fff;border-radius:12px;padding:38px 34px;width:400px;box-shadow:0 20px 60px rgba(0,0,0,.35)}
  h1{font-size:20px;margin:0 0 6px;color:#1b2033}
  p{margin:0 0 22px;color:#7a7f92;font-size:13px;line-height:1.5}
  label{display:block;font-size:13px;font-weight:600;color:#39405c;margin:0 0 6px}
  input{width:100%;box-sizing:border-box;padding:11px 12px;margin:0 0 16px;border:1px solid #d6d9e4;border-radius:8px;font-size:14px}
  input:focus{outline:2px solid #ff5e14;border-color:transparent}
  button{width:100%;padding:12px;background:#ff5e14;color:#fff;border:0;border-radius:8px;font-size:15px;font-weight:600;cursor:pointer}
  button:hover{background:#e65210}
  .hata{background:#fde8e8;color:#b42318;border-radius:8px;padding:10px 12px;font-size:13px;margin-bottom:16px}
  .ipucu{font-size:12px;color:#9aa0b5;margin:-10px 0 16px}
</style>
</head>
<body>
  <form class="kutu" method="post" autocomplete="off">
    <h1>Siteni Kur</h1>
    <p>Bu ekran yalnızca ilk kurulumda görünür. Bilgileri belirledikten sonra site yayına hazır olur.</p>
    <?php if ($hata): ?><div class="hata"><?= h($hata) ?></div><?php endif; ?>

    <label for="site_adi">Kurum Adı</label>
    <input type="text" id="site_adi" name="site_adi" placeholder="Örnek Sürücü Kursu" required value="<?= h($_POST['site_adi'] ?? '') ?>">

    <label for="eposta">Yönetici E-posta</label>
    <input type="email" id="eposta" name="eposta" required value="<?= h($_POST['eposta'] ?? '') ?>">

    <label for="sifre">Yönetici Şifresi</label>
    <input type="password" id="sifre" name="sifre" minlength="8" required>
    <div class="ipucu">En az 8 karakter.</div>

    <label for="gizli_slug">Gizli Giriş Adresi</label>
    <input type="text" id="gizli_slug" name="gizli_slug" value="<?= h($_POST['gizli_slug'] ?? $oneri) ?>" required>
    <div class="ipucu">Yönetici girişi yalnızca <strong>siteniz.com/<span id="slugGoster"><?= h($oneri) ?></span></strong> adresinden yapılır. Not alın!</div>

    <button type="submit">Kurulumu Tamamla</button>
  </form>
  <script>
    document.getElementById('gizli_slug').addEventListener('input', function () {
      document.getElementById('slugGoster').textContent = this.value;
    });
  </script>
</body>
</html>

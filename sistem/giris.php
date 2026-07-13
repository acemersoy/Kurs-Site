<?php
/** Gizli giriş ekranı — yalnızca kuruluma özel slug üzerinden erişilir. */

$hata = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Oturum::oturumZorla();
    if (Oturum::girisDene($_POST['eposta'] ?? '', $_POST['sifre'] ?? '')) {
        header('Location: ' . (taban_url() ?: '/'));
        exit;
    }
    $hata = 'E-posta veya şifre hatalı ya da çok fazla deneme yapıldı. 10 dakika sonra tekrar deneyin.';
}
if (Oturum::girisliMi()) {
    header('Location: ' . (taban_url() ?: '/'));
    exit;
}
?><!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="robots" content="noindex, nofollow">
<title>Yönetici Girişi</title>
<style>
  body{margin:0;font-family:system-ui,-apple-system,'Segoe UI',sans-serif;background:#1b2033;display:flex;align-items:center;justify-content:center;min-height:100vh}
  .kutu{background:#fff;border-radius:12px;padding:38px 34px;width:340px;box-shadow:0 20px 60px rgba(0,0,0,.35)}
  h1{font-size:20px;margin:0 0 6px;color:#1b2033}
  p{margin:0 0 22px;color:#7a7f92;font-size:13px}
  label{display:block;font-size:13px;font-weight:600;color:#374;color:#39405c;margin:0 0 6px}
  input{width:100%;box-sizing:border-box;padding:11px 12px;margin:0 0 16px;border:1px solid #d6d9e4;border-radius:8px;font-size:14px}
  input:focus{outline:2px solid #ff5e14;border-color:transparent}
  button{width:100%;padding:12px;background:#ff5e14;color:#fff;border:0;border-radius:8px;font-size:15px;font-weight:600;cursor:pointer}
  button:hover{background:#e65210}
  .hata{background:#fde8e8;color:#b42318;border-radius:8px;padding:10px 12px;font-size:13px;margin-bottom:16px}
</style>
</head>
<body>
  <form class="kutu" method="post" autocomplete="off">
    <h1>Yönetici Girişi</h1>
    <p><?= h(config('site_adi', 'Site')) ?> — içerik yönetimi</p>
    <?php if ($hata): ?><div class="hata"><?= h($hata) ?></div><?php endif; ?>
    <label for="eposta">E-posta</label>
    <input type="email" id="eposta" name="eposta" required autofocus>
    <label for="sifre">Şifre</label>
    <input type="password" id="sifre" name="sifre" required>
    <button type="submit">Giriş Yap</button>
  </form>
</body>
</html>

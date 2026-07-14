<?php
/** Ana yerleşim — head, header, sayfa gövdesi ($sablonYolu), footer, betikler. */
$sayfaBasligi = (Baglam::$sayfaSlug === 'anasayfa' ? '' : (Baglam::$sayfa['baslik'] ?? '') . ' | ') . config('site_adi');
$menu = Icerik::menu();
$temaRengi = preg_replace('/[^a-z\-]/', '', config('tema_rengi', 'default')) ?: 'default';
?><!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="utf-8">
<title><?= h($sayfaBasligi) ?></title>
<meta name="description" content="<?= h(config('site_adi') . ' — ' . config('slogan')) ?>">
<link href="<?= varlik('css/bootstrap.css') ?>" rel="stylesheet">
<?php if ((Baglam::$sayfa['sablon'] ?? '') === 'anasayfa'): ?>
<link href="<?= varlik('plugins/revolution/css/settings.css') ?>" rel="stylesheet">
<link href="<?= varlik('plugins/revolution/css/layers.css') ?>" rel="stylesheet">
<link href="<?= varlik('plugins/revolution/css/navigation.css') ?>" rel="stylesheet">
<?php endif; ?>
<link href="<?= varlik('css/style.css') ?>" rel="stylesheet">
<link href="<?= varlik('css/responsive.css') ?>" rel="stylesheet">
<link id="theme-color-file" href="<?= varlik('css/color-themes/' . $temaRengi . '-theme.css') ?>" rel="stylesheet">
<link rel="shortcut icon" href="<?= gorsel_url(config('favicon', 'images/favicon.png')) ?>" type="image/x-icon">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php if (Baglam::$duzenlemeModu): ?>
<link href="<?= taban_url() ?>/duzenleyici/duzenleyici.css" rel="stylesheet">
<?php endif; ?>
</head>

<body>

<div class="page-wrapper">

    <!-- Preloader -->
    <div class="preloader"></div>

    <!-- Main Header -->
    <header class="main-header header-style-two">

        <!-- Header Top Two-->
        <div class="header-top-two">
            <div class="auto-container">
                <div class="clearfix">
                    <div class="top-left">
                        <ul class="links clearfix">
                            <li><a href="<?= taban_url() ?>/iletisim"><span class="icon fa fa-home"></span><span<?= dzn('ust_adres') ?>><?= gnl('ust_adres', config('adres_ilce', 'Yenimahalle / Ankara')) ?></span></a></li>
                            <li><a href="mailto:<?= h(config('eposta')) ?>"><span class="icon fa fa-envelope"></span><?= h(config('eposta')) ?></a></li>
                        </ul>
                    </div>
                    <div class="top-right clearfix">
                        <ul class="clearfix">
                            <li><a href="<?= taban_url() ?>/iletisim" class="advisor"><span<?= dzn('ust_iletisim_metni') ?>><?= gnl('ust_iletisim_metni', 'Bizimle İletişime Geçin') ?></span> <span class="fa fa-angle-double-right"></span></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Box -->
        <div class="main-box">
            <div class="auto-container">
                <div class="outer-container clearfix">
                    <div class="logo-box">
                        <div class="logo"><a href="<?= taban_url() ?>/"><img<?= Baglam::$duzenlemeModu ? ' data-dzg="logo" data-dzg-hedef="config"' : '' ?> src="<?= gorsel_url(config('logo')) ?>" alt="<?= h(config('site_adi')) ?>"></a></div>
                    </div>

                    <div class="nav-outer clearfix">
                        <nav class="main-menu">
                            <div class="navbar-header">
                                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
                                    <span class="icon-bar"></span>
                                    <span class="icon-bar"></span>
                                    <span class="icon-bar"></span>
                                </button>
                            </div>
                            <div class="navbar-collapse collapse clearfix">
                                <ul class="navigation clearfix">
                                    <?php foreach ($menu as $menuSlug => $menuSayfa): ?>
                                    <li class="<?= $menuSlug === Baglam::$sayfaSlug ? 'current' : '' ?>"><a href="<?= taban_url() ?>/<?= $menuSlug === 'anasayfa' ? '' : h($menuSlug) ?>"><?= h($menuSayfa['baslik'] ?? $menuSlug) ?></a></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </nav>
                    </div>
                </div>
            </div>
        </div>

        <!--Sticky Header-->
        <div class="sticky-header">
            <div class="auto-container clearfix">
                <div class="logo pull-left">
                    <a href="<?= taban_url() ?>/" class="img-responsive"><img src="<?= gorsel_url(config('logo_kucuk', config('logo'))) ?>" alt="<?= h(config('site_adi')) ?>"></a>
                </div>
                <div class="right-col pull-right">
                    <nav class="main-menu">
                        <div class="navbar-header">
                            <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
                                <span class="icon-bar"></span>
                                <span class="icon-bar"></span>
                                <span class="icon-bar"></span>
                            </button>
                        </div>
                        <div class="navbar-collapse collapse clearfix">
                            <ul class="navigation clearfix">
                                <?php foreach ($menu as $menuSlug => $menuSayfa): ?>
                                <li class="<?= $menuSlug === Baglam::$sayfaSlug ? 'current' : '' ?>"><a href="<?= taban_url() ?>/<?= $menuSlug === 'anasayfa' ? '' : h($menuSlug) ?>"><?= h($menuSayfa['baslik'] ?? $menuSlug) ?></a></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </nav>
                </div>
            </div>
        </div>

    </header>
    <!--End Main Header -->

    <?php require $sablonYolu; ?>

    <!--Call To Action Two-->
    <section class="call-to-action-section-two" style="background-image:url(<?= varlik('images/kurs/arkaplan-cta.svg') ?>)">
        <div class="auto-container">
            <div class="row clearfix">
                <div class="column col-md-7 col-sm-12 col-xs-12">
                    <h2<?= dzn('cagri_baslik') ?>><?= gnl('cagri_baslik') ?></h2>
                    <div class="text"<?= dzn('cagri_metin') ?>><?= gnl('cagri_metin') ?></div>
                </div>
                <div class="btn-column col-md-5 col-sm-12 col-xs-12">
                    <div class="number"><?= h(config('telefon')) ?>
                        <span class="theme_color"> ve </span> <a href="<?= taban_url() ?>/basvuru" class="theme-btn btn-style-five">Online Başvuru</a></div>
                </div>
            </div>
        </div>
    </section>

    <!--Footer Style Two-->
    <footer class="footer-style-two" style="background-image:url(<?= varlik('images/kurs/arkaplan-footer.svg') ?>)">
        <div class="auto-container">

            <!--Upper Box-->
            <div class="upper-box">
                <div class="row clearfix">
                    <ul class="list-style-three">
                        <li><span class="icon flaticon-home-1"></span> <strong>Bizi Ziyaret Et</strong><span<?= Baglam::$duzenlemeModu ? ' data-dz-ayar="adres"' : '' ?>><?= h(config('adres')) ?></span><span<?= Baglam::$duzenlemeModu ? ' data-dz-ayar="adres_ilce"' : '' ?>><?= h(config('adres_ilce')) ?></span></li>
                        <li><span class="icon flaticon-technology-2"></span> <strong>Bizi Arayın</strong>Bilgi Alın<span<?= Baglam::$duzenlemeModu ? ' data-dz-ayar="telefon"' : '' ?>><?= h(config('telefon')) ?></span></li>
                        <li><span class="icon flaticon-note"></span> <strong>Mail Gönderin</strong>Bu Adrese Gönderin<span<?= Baglam::$duzenlemeModu ? ' data-dz-ayar="eposta"' : '' ?>><?= h(config('eposta')) ?></span></li>
                    </ul>
                </div>
            </div>

            <!--Widgets Section-->
            <div class="widgets-section">
                <div class="row clearfix">

                    <div class="footer-column col-md-4 col-sm-4 col-xs-12">
                        <div class="footer-widget about-widget">
                            <h2<?= dzn('footer_hakkinda_baslik') ?>><?= gnl('footer_hakkinda_baslik', 'Hakkımızda') ?></h2>
                            <div class="text"<?= dzn('footer_hakkinda_metin') ?>><?= gnl('footer_hakkinda_metin') ?></div>
                        </div>
                    </div>

                    <div class="footer-column col-md-4 col-sm-4 col-xs-12">
                        <div class="footer-widget links-widget">
                            <h2<?= dzn('footer_linkler_baslik') ?>><?= gnl('footer_linkler_baslik', 'Sayfalar') ?></h2>
                            <div class="row clearfix">
                                <?php $menuParcalari = array_chunk($menu, (int)ceil(max(count($menu), 1) / 2), true); ?>
                                <?php foreach ($menuParcalari as $parca): ?>
                                <div class="column col-md-6 col-sm-6 col-xs-12">
                                    <ul class="nav-list">
                                        <?php foreach ($parca as $menuSlug => $menuSayfa): ?>
                                        <li><a href="<?= taban_url() ?>/<?= $menuSlug === 'anasayfa' ? '' : h($menuSlug) ?>"><?= h($menuSayfa['baslik'] ?? $menuSlug) ?></a></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <div class="footer-column col-md-4 col-sm-4 col-xs-12">
                        <div class="footer-widget services-widget">
                            <h2<?= dzn('footer_hizmetler_baslik') ?>><?= gnl('footer_hizmetler_baslik', 'Eğitimlerimiz') ?></h2>
                            <ul class="services-list">
                                <?php $fh = json_oku(VERI . '/genel.json')['bloklar']['footer_hizmetler'] ?? []; ?>
                                <?php foreach ($fh as $i => $eh): ?>
                                <li><a href="<?= taban_url() ?>/hizmetler"><?= $eh ?></a></li>
                                <?php endforeach; ?>
                                <li><a href="<?= taban_url() ?>/gizlilik-politikasi">Gizlilik Politikası</a></li>
                            </ul>
                        </div>
                    </div>

                </div>
            </div>

            <!--Lower Box-->
            <div class="lower-box">
                <div class="row clearfix">
                    <div class="social-column col-md-5 col-sm-12 col-xs-12">
                        <ul class="social-icon-three">
                            <li><span<?= dzn('takip_metni') ?>><?= gnl('takip_metni', 'Bizi Takip Edin') ?></span></li>
                            <?php if (config('instagram')): ?><li><a href="<?= h(config('instagram')) ?>" target="_blank" rel="noopener"><span class="fa fa-instagram"></span></a></li><?php endif; ?>
                            <?php if (config('facebook')): ?><li><a href="<?= h(config('facebook')) ?>" target="_blank" rel="noopener"><span class="fa fa-facebook"></span></a></li><?php endif; ?>
                            <?php if (config('youtube')): ?><li><a href="<?= h(config('youtube')) ?>" target="_blank" rel="noopener"><span class="fa fa-youtube-play"></span></a></li><?php endif; ?>
                            <?php if (config('twitter')): ?><li><a href="<?= h(config('twitter')) ?>" target="_blank" rel="noopener"><span class="fa fa-twitter"></span></a></li><?php endif; ?>
                        </ul>
                    </div>
                    <div class="subscriber-column col-md-7 col-sm-12 col-xs-12">
                        <div class="row clearfix">
                            <div class="col-md-3 col-sm-12 col-xs-12">
                                <h3<?= dzn('bulten_baslik') ?>><?= gnl('bulten_baslik', 'Haber Bültenine Kayıt Ol') ?></h3>
                            </div>
                            <div class="col-md-9 col-sm-12 col-xs-12">
                                <div class="subscribe-form">
                                    <form method="post" action="#" onsubmit="return false">
                                        <div class="form-group">
                                            <input type="email" name="email" value="" placeholder="E-posta adresiniz" required>
                                            <button type="submit" class="theme-btn">Abone Ol</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="copyright">Tüm hakları saklıdır. &copy; <?= date('Y') ?> <a href="<?= taban_url() ?>/"><?= h(config('site_adi')) ?></a></div>

        </div>
    </footer>

</div>
<!--End pagewrapper-->

<!--Scroll to top-->
<div class="scroll-to-top scroll-to-target" data-target="html"><span class="icon fa fa-angle-double-up"></span></div>

<script src="<?= varlik('js/jquery.js') ?>"></script>
<?php if ((Baglam::$sayfa['sablon'] ?? '') === 'anasayfa'): ?>
<script src="<?= varlik('plugins/revolution/js/jquery.themepunch.revolution.min.js') ?>"></script>
<script src="<?= varlik('plugins/revolution/js/jquery.themepunch.tools.min.js') ?>"></script>
<?php foreach (['actions','carousel','kenburn','layeranimation','migration','navigation','parallax','slideanims','video'] as $eklenti): ?>
<script src="<?= varlik('plugins/revolution/js/extensions/revolution.extension.' . $eklenti . '.min.js') ?>"></script>
<?php endforeach; ?>
<script src="<?= varlik('js/main-slider-script.js') ?>"></script>
<?php endif; ?>
<script src="<?= varlik('js/bootstrap.min.js') ?>"></script>
<script src="<?= varlik('js/jquery.fancybox.js') ?>"></script>
<script src="<?= varlik('js/owl.js') ?>"></script>
<script src="<?= varlik('js/appear.js') ?>"></script>
<script src="<?= varlik('js/wow.js') ?>"></script>
<script src="<?= varlik('js/script.js') ?>"></script>
<?php if (Baglam::$duzenlemeModu): ?>
<script>
window.KS = {
    tabanUrl: <?= json_encode(taban_url()) ?>,
    sayfa: <?= json_encode(Baglam::$sayfaSlug) ?>,
    csrf: <?= json_encode(Oturum::csrfToken()) ?>
};
</script>
<script src="<?= taban_url() ?>/duzenleyici/duzenleyici.js"></script>
<?php endif; ?>
</body>
</html>

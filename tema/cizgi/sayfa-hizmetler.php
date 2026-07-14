<?php /** Eğitimler/Hizmetler sayfası — görselli kartlar. */ ?>
<?php require __DIR__ . '/bolumler/sayfa-baslik.php'; ?>

<section class="services-section-two">
    <div class="auto-container">
        <div class="sec-title centered">
            <div class="title"<?= dz('giris') ?>><?= ic('giris') ?></div>
        </div>
        <div class="row clearfix">
            <?php foreach (liste('hizmetler') as $i => $hizmet): ?>
            <div class="services-block-two col-lg-6 col-md-6 col-sm-6 col-xs-12"<?= Baglam::$duzenlemeModu ? ' data-dz-oge="hizmetler" data-dz-oge-indeks="' . $i . '"' : '' ?>>
                <div class="inner-box">
                    <figure style="margin:0 0 20px">
                        <img src="<?= gorsel_url($hizmet['resim'] ?? '') ?>" alt="" style="width:100%;border-radius:4px"<?= Baglam::$duzenlemeModu ? ' data-dzg="hizmetler" data-dzg-indeks="' . $i . '" data-dzg-alan="resim"' : '' ?> />
                    </figure>
                    <div class="upper-box">
                        <div class="icon-box"><span><?= kurs_ikon($hizmet['ikon'] ?? 'direksiyon') ?></span></div>
                        <h3<?= dzl('hizmetler', $i) ?> data-dz-alan="baslik"><?= $hizmet['baslik'] ?? '' ?></h3>
                    </div>
                    <div class="text"<?= dzl('hizmetler', $i) ?> data-dz-alan="metin"><?= $hizmet['metin'] ?? '' ?></div>
                    <a href="<?= taban_url() ?>/basvuru" class="read-more">Başvuru Yap <span class="fa fa-angle-right"></span></a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

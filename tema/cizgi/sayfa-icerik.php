<?php /** Genel içerik sayfası — Hakkında, Vizyon/Misyon, E-Sınav, sözleşme metinleri vb. */ ?>
<?php require __DIR__ . '/bolumler/sayfa-baslik.php'; ?>

<section class="success-section">
    <div class="auto-container">
        <div class="row clearfix">

            <?php if (ic('resim') !== ''): ?>
            <div class="image-column col-md-5 col-sm-12 col-xs-12">
                <div class="inner-column">
                    <div class="image">
                        <img src="<?= gorsel_url(ic('resim')) ?>" alt=""<?= dzg('resim') ?> />
                    </div>
                </div>
            </div>
            <div class="content-column col-md-7 col-sm-12 col-xs-12">
            <?php else: ?>
            <div class="content-column col-md-12 col-sm-12 col-xs-12">
            <?php endif; ?>
                <div class="inner-column">
                    <div class="text"<?= dz('govde') ?>><?= ic('govde') ?></div>
                    <?php if (ic('buton_metin') !== ''): ?>
                    <a href="<?= h(config('esinav_url', '#')) ?>" target="_blank" rel="noopener" class="theme-btn btn-style-one" style="margin-top:25px"<?= dz('buton_metin') ?>><?= ic('buton_metin') ?></a>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>
</section>

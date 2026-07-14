<?php /** İç sayfa başlık bandı — tüm alt sayfalarda ortak. */ ?>
<section class="page-title" style="background-image:url(<?= varlik('images/kurs/arkaplan-baslik.svg') ?>)">
    <div class="auto-container">
        <div class="clearfix">
            <div class="pull-left">
                <h1<?= dz('ust_baslik') ?>><?= ic('ust_baslik', Baglam::$sayfa['baslik'] ?? '') ?></h1>
            </div>
            <div class="pull-right">
                <ul class="page-breadcrumb">
                    <li><a href="<?= taban_url() ?>/">Anasayfa</a></li>
                    <li><?= h(Baglam::$sayfa['baslik'] ?? '') ?></li>
                </ul>
            </div>
        </div>
        <div class="contact-number text-center"><span class="icon flaticon-phone-call"></span>Whatsapp: <?= h(config('whatsapp')) ?></div>
    </div>
</section>

<?php /** Ana sayfa: slider, tanıtım+sayaçlar, hizmetler, SSS+yorumlar, galeri, fiyatlar, duyurular. */ ?>

<!--Main Slider-->
<section class="main-slider">
    <div class="rev_slider_wrapper fullwidthbanner-container" id="rev_slider_one_wrapper" data-source="gallery">
        <div class="rev_slider fullwidthabanner" id="rev_slider_one" data-version="5.4.1">
            <ul>
            <?php foreach (liste('slider') as $i => $slayt): ?>
                <li data-description="" data-easein="default" data-easeout="default" data-fsmasterspeed="1500" data-fsslotamount="7" data-fstransition="fade" data-hideafterloop="0" data-hideslideonmobile="off" data-index="rs-<?= 1687 + $i ?>" data-masterspeed="default" data-rotate="0" data-saveperformance="off" data-slotamount="default" data-thumb="<?= gorsel_url($slayt['resim'] ?? '') ?>" data-title="" data-transition="parallaxvertical">
                <img alt="" class="rev-slidebg" data-bgfit="cover" data-bgparallax="10" data-bgposition="center center" data-bgrepeat="no-repeat" data-no-retina src="<?= gorsel_url($slayt['resim'] ?? '') ?>"<?= Baglam::$duzenlemeModu ? ' data-dzg="slider" data-dzg-indeks="' . $i . '" data-dzg-alan="resim"' : '' ?>>

                <div class="tp-caption"
                data-paddingbottom="[0,0,0,0]" data-paddingleft="[0,0,0,0]" data-paddingright="[0,0,0,0]" data-paddingtop="[0,0,0,0]"
                data-responsive_offset="on" data-type="text" data-height="none" data-width="['720','700','650','550']" data-whitespace="normal"
                data-hoffset="['15','15','15','15']" data-voffset="['-130','-120','-110','-90']"
                data-x="['left','left','left','left']" data-y="['middle','middle','middle','middle']" data-textalign="['top','top','top','top']"
                data-frames='[{"from":"y:[100%];z:0;rX:0deg;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;","mask":"x:0px;y:0px;s:inherit;e:inherit;","speed":1500,"to":"o:1;","delay":1000,"ease":"Power3.easeInOut"},{"delay":"wait","speed":1000,"to":"auto:auto;","mask":"x:0;y:0;s:inherit;e:inherit;","ease":"Power3.easeInOut"}]'>
                    <div class="title"<?= dzl('slider', $i) ?><?= Baglam::$duzenlemeModu ? ' data-dz-alan="ust_baslik"' : '' ?>><?= $slayt['ust_baslik'] ?? '' ?></div>
                </div>

                <div class="tp-caption"
                data-paddingbottom="[0,0,0,0]" data-paddingleft="[0,0,0,0]" data-paddingright="[0,0,0,0]" data-paddingtop="[0,0,0,0]"
                data-responsive_offset="on" data-type="text" data-height="none" data-width="['720','700','650','550']" data-whitespace="normal"
                data-hoffset="['15','15','15','15']" data-voffset="['-60','-50','-40','-30']"
                data-x="['left','left','left','left']" data-y="['middle','middle','middle','middle']" data-textalign="['top','top','top','top']"
                data-frames='[{"from":"y:[100%];z:0;rX:0deg;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;","mask":"x:0px;y:0px;s:inherit;e:inherit;","speed":1500,"to":"o:1;","delay":1000,"ease":"Power3.easeInOut"},{"delay":"wait","speed":1000,"to":"auto:auto;","mask":"x:0;y:0;s:inherit;e:inherit;","ease":"Power3.easeInOut"}]'>
                    <h2 class="alternate"<?= dzl('slider', $i) ?><?= Baglam::$duzenlemeModu ? ' data-dz-alan="baslik"' : '' ?>><?= $slayt['baslik'] ?? '' ?></h2>
                </div>

                <div class="tp-caption tp-resizeme"
                data-paddingbottom="[0,0,0,0]" data-paddingleft="[0,0,0,0]" data-paddingright="[0,0,0,0]" data-paddingtop="[0,0,0,0]"
                data-responsive_offset="on" data-type="text" data-height="none" data-whitespace="normal" data-width="['720','700','650','550']"
                data-hoffset="['15','15','15','15']" data-voffset="['20','25','20','25']"
                data-x="['left','left','left','left']" data-y="['middle','middle','middle','middle']" data-textalign="['top','top','top','top']"
                data-frames='[{"from":"x:[-100%];z:0;rX:0deg;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;","mask":"x:0px;y:0px;s:inherit;e:inherit;","speed":1500,"to":"o:1;","delay":1000,"ease":"Power3.easeInOut"},{"delay":"wait","speed":1000,"to":"auto:auto;","mask":"x:0;y:0;s:inherit;e:inherit;","ease":"Power3.easeInOut"}]'>
                    <div class="text"<?= dzl('slider', $i) ?><?= Baglam::$duzenlemeModu ? ' data-dz-alan="alt_metin"' : '' ?>><?= $slayt['alt_metin'] ?? '' ?></div>
                </div>

                <div class="tp-caption tp-resizeme"
                data-paddingbottom="[0,0,0,0]" data-paddingleft="[0,0,0,0]" data-paddingright="[0,0,0,0]" data-paddingtop="[0,0,0,0]"
                data-responsive_offset="on" data-type="text" data-height="none" data-width="['720','700','650','550']" data-whitespace="normal"
                data-hoffset="['15','15','15','15']" data-voffset="['110','115','90','105']"
                data-x="['left','left','left','left']" data-y="['middle','middle','middle','middle']" data-textalign="['top','top','top','top']"
                data-frames='[{"from":"y:[100%];z:0;rX:0deg;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;","mask":"x:0px;y:0px;s:inherit;e:inherit;","speed":1500,"to":"o:1;","delay":1000,"ease":"Power3.easeInOut"},{"delay":"wait","speed":1000,"to":"auto:auto;","mask":"x:0;y:0;s:inherit;e:inherit;","ease":"Power3.easeInOut"}]'>
                    <a href="<?= taban_url() ?>/<?= h($slayt['buton_url'] ?? 'basvuru') ?>" class="theme-btn btn-style-one"<?= dzl('slider', $i) ?><?= Baglam::$duzenlemeModu ? ' data-dz-alan="buton_metin"' : '' ?>><?= $slayt['buton_metin'] ?? 'Hemen Başvur' ?></a>
                </div>

                </li>
            <?php endforeach; ?>
            </ul>
        </div>
    </div>
    <div class="contact-number"><span class="icon flaticon-phone-call"></span>Whatsapp: <?= h(config('whatsapp')) ?></div>
</section>
<!--End Main Slider-->

<!--Success Section-->
<section class="success-section">
    <div class="auto-container">
        <div class="row clearfix">

            <!--Image Column-->
            <div class="image-column col-md-5 col-sm-12 col-xs-12">
                <div class="inner-column">
                    <div class="image">
                        <img src="<?= gorsel_url(ic('tanitim_resim_buyuk')) ?>" alt=""<?= dzg('tanitim_resim_buyuk') ?> />
                    </div>
                    <div class="small-img">
                        <img src="<?= gorsel_url(ic('tanitim_resim_kucuk')) ?>" alt=""<?= dzg('tanitim_resim_kucuk') ?> />
                    </div>
                </div>
            </div>

            <!--Content Column-->
            <div class="content-column col-md-7 col-sm-12 col-xs-12">
                <div class="inner-column">
                    <div class="since-year clearfix">
                        <span class="title"<?= dz('tanitim_ust') ?>><?= ic('tanitim_ust') ?></span>
                        <div class="year-img"><img src="<?= gorsel_url(ic('tanitim_yil_gorsel')) ?>" alt=""<?= dzg('tanitim_yil_gorsel') ?> /></div>
                        <div class="work"<?= dz('tanitim_yil_metin') ?>><?= ic('tanitim_yil_metin') ?></div>
                    </div>
                    <div class="text"<?= dz('tanitim_metin') ?>><?= ic('tanitim_metin') ?></div>

                    <div class="fact-counter">
                        <div class="row clearfix">
                            <?php foreach (liste('sayaclar') as $i => $sayac): ?>
                            <div class="column counter-column col-md-3 col-sm-6 col-xs-12">
                                <div class="inner">
                                    <div class="count-outer count-box">
                                        <span class="count-text" data-speed="3000" data-stop="<?= h($sayac['deger'] ?? '0') ?>">0</span>
                                        <h4 class="counter-title"<?= dzl('sayaclar', $i) ?> data-dz-alan="etiket"><?= $sayac['etiket'] ?? '' ?></h4>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>
<!--End Success Section-->

<!--Services Section Two-->
<section class="services-section-two" style="background-image:url(<?= varlik('images/kurs/arkaplan-hizmetler.svg') ?>)">
    <div class="auto-container">
        <div class="sec-title centered">
            <div class="title"<?= dz('hizmetler_ust') ?>><?= ic('hizmetler_ust') ?></div>
            <h2<?= dz('hizmetler_baslik') ?>><?= ic('hizmetler_baslik') ?></h2>
        </div>
        <div class="row clearfix">
            <?php foreach (liste('hizmetler') as $i => $hizmet): ?>
            <!--Services Block Two-->
            <div class="services-block-two col-lg-4 col-md-6 col-sm-6 col-xs-12"<?= Baglam::$duzenlemeModu ? ' data-dz-oge="hizmetler" data-dz-oge-indeks="' . $i . '"' : '' ?>>
                <div class="inner-box">
                    <div class="upper-box">
                        <div class="icon-box">
                            <span><?= kurs_ikon($hizmet['ikon'] ?? 'direksiyon') ?></span>
                        </div>
                        <h3><a href="<?= taban_url() ?>/<?= h($hizmet['url'] ?? 'hizmetler') ?>"<?= dzl('hizmetler', $i) ?> data-dz-alan="baslik"><?= $hizmet['baslik'] ?? '' ?></a></h3>
                    </div>
                    <div class="text"<?= dzl('hizmetler', $i) ?> data-dz-alan="metin"><?= $hizmet['metin'] ?? '' ?></div>
                    <a href="<?= taban_url() ?>/<?= h($hizmet['url'] ?? 'hizmetler') ?>" class="read-more">Daha Fazla Oku <span class="fa fa-angle-right"></span></a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<!--End Services Section Two-->

<!--Default Section-->
<section class="default-section">
    <div class="auto-container">
        <div class="row clearfix">

            <!--Accordian Column-->
            <div class="accordian-column col-md-6 col-sm-12 col-xs-12">
                <div class="inner-column">
                    <div class="sec-title">
                        <div class="title"<?= dz('sss_ust') ?>><?= ic('sss_ust') ?></div>
                        <h2<?= dz('sss_baslik') ?>><?= ic('sss_baslik') ?></h2>
                    </div>

                    <!--Accordian Box-->
                    <ul class="accordion-box">
                        <?php foreach (liste('sss') as $i => $madde): ?>
                        <li class="accordion block<?= $i === 0 ? ' active-block' : '' ?>"<?= Baglam::$duzenlemeModu ? ' data-dz-oge="sss" data-dz-oge-indeks="' . $i . '"' : '' ?>>
                            <div class="acc-btn<?= $i === 0 ? ' active' : '' ?>"><div class="icon-outer"><span class="icon icon-plus fa fa-plus"></span> <span class="icon icon-minus fa fa-minus"></span></div><span<?= dzl('sss', $i) ?> data-dz-alan="soru"><?= $madde['soru'] ?? '' ?></span></div>
                            <div class="acc-content<?= $i === 0 ? ' current' : '' ?>">
                                <div class="content">
                                    <div class="text"<?= dzl('sss', $i) ?> data-dz-alan="cevap"><?= $madde['cevap'] ?? '' ?></div>
                                </div>
                            </div>
                        </li>
                        <?php endforeach; ?>
                    </ul>

                </div>
            </div>

            <!--Testimonial Column-->
            <div class="testimonial-column col-md-6 col-sm-12 col-xs-12">
                <div class="inner-column">

                    <div class="sec-title">
                        <div class="title"<?= dz('yorumlar_ust') ?>><?= ic('yorumlar_ust') ?></div>
                        <h2<?= dz('yorumlar_baslik') ?>><?= ic('yorumlar_baslik') ?></h2>
                    </div>

                    <div class="single-item-carousel owl-carousel owl-theme">
                        <?php foreach (liste('yorumlar') as $i => $yorum): ?>
                        <!--Testimonial Block-->
                        <div class="testimonial-block-two"<?= Baglam::$duzenlemeModu ? ' data-dz-oge="yorumlar" data-dz-oge-indeks="' . $i . '"' : '' ?>>
                            <div class="inner-box">
                                <div class="upper-box">
                                    <div class="quote-icon">
                                        <span class="icon flaticon-quote-left"></span>
                                    </div>
                                    <div class="text"<?= dzl('yorumlar', $i) ?> data-dz-alan="metin"><?= $yorum['metin'] ?? '' ?></div>
                                </div>
                                <div class="lower-box">
                                    <div class="author-box">
                                        <div class="author-inner">
                                            <div class="image">
                                                <img src="<?= gorsel_url($yorum['resim'] ?? '') ?>" alt=""<?= Baglam::$duzenlemeModu ? ' data-dzg="yorumlar" data-dzg-indeks="' . $i . '" data-dzg-alan="resim"' : '' ?> />
                                            </div>
                                            <h3<?= dzl('yorumlar', $i) ?> data-dz-alan="ad"><?= $yorum['ad'] ?? '' ?></h3>
                                            <div class="designation"<?= dzl('yorumlar', $i) ?> data-dz-alan="unvan"><?= $yorum['unvan'] ?? '' ?></div>
                                        </div>
                                    </div>
                                    <div class="rating">
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>
<!--End Default Section-->

<!--Project Section Two (Galeri)-->
<section class="project-section-two" style="background-image:url(<?= varlik('images/kurs/arkaplan-galeri.svg') ?>)">
    <div class="auto-container">
        <div class="project-tab">
            <div class="sec-title light">
                <div class="clearfix">
                    <div class="pull-left">
                        <div class="title"<?= dz('galeri_ust') ?>><?= ic('galeri_ust') ?></div>
                        <h2<?= dz('galeri_baslik') ?>><?= ic('galeri_baslik') ?></h2>
                    </div>
                </div>
            </div>

            <div class="p-tabs-content">
                <div class="p-tab active-tab" id="p-tab-1">
                    <div class="project-carousel owl-theme owl-carousel">
                        <?php foreach (liste('galeri') as $i => $kare): ?>
                        <!--Gallery Block Two-->
                        <div class="gallery-block-two"<?= Baglam::$duzenlemeModu ? ' data-dz-oge="galeri" data-dz-oge-indeks="' . $i . '"' : '' ?>>
                            <div class="inner-box">
                                <figure class="image-box">
                                    <img src="<?= gorsel_url($kare['resim'] ?? '') ?>" alt=""<?= Baglam::$duzenlemeModu ? ' data-dzg="galeri" data-dzg-indeks="' . $i . '" data-dzg-alan="resim"' : '' ?>>
                                    <div class="overlay-box">
                                        <div class="overlay-inner">
                                            <div class="content">
                                                <ul class="clearfix">
                                                    <li><a href="<?= gorsel_url($kare['resim'] ?? '') ?>" data-fancybox="images" data-caption="" class="link"><span class="icon flaticon-picture-gallery"></span></a></li>
                                                </ul>
                                                <div class="content-text">
                                                    <h3<?= dzl('galeri', $i) ?> data-dz-alan="baslik"><?= $kare['baslik'] ?? '' ?></h3>
                                                    <div class="category"<?= dzl('galeri', $i) ?> data-dz-alan="kategori"><?= $kare['kategori'] ?? '' ?></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </figure>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
<!--End Project Section Two-->

<!--Price Section-->
<section class="price-section">
    <div class="auto-container">
        <div class="sec-title centered">
            <div class="title"<?= dz('fiyat_ust') ?>><?= ic('fiyat_ust') ?></div>
            <h2<?= dz('fiyat_baslik') ?>><?= ic('fiyat_baslik') ?></h2>
        </div>
        <div class="row clearfix">
            <?php foreach (liste('fiyatlar') as $i => $paket): ?>
            <div class="price-block col-md-4 col-sm-6 col-xs-12"<?= Baglam::$duzenlemeModu ? ' data-dz-oge="fiyatlar" data-dz-oge-indeks="' . $i . '"' : '' ?>>
                <div class="inner-box">
                    <div class="upper-box">
                        <div class="title"<?= dzl('fiyatlar', $i) ?> data-dz-alan="baslik"><?= $paket['baslik'] ?? '' ?></div>
                        <?php if (!empty($paket['eski_fiyat'])): ?>
                        <div class="price" style="font-size: 20px; text-decoration:line-through"<?= dzl('fiyatlar', $i) ?> data-dz-alan="eski_fiyat"><?= $paket['eski_fiyat'] ?></div>
                        <?php endif; ?>
                        <div class="price" style="font-size: <?= mb_strlen(strip_tags($paket['fiyat'] ?? '')) > 12 ? '24' : '40' ?>px;"<?= dzl('fiyatlar', $i) ?> data-dz-alan="fiyat"><?= $paket['fiyat'] ?? '' ?></div>
                        <div class="months"<?= dzl('fiyatlar', $i) ?> data-dz-alan="donem"><?= $paket['donem'] ?? '' ?></div>
                    </div>
                    <ul>
                        <?php foreach (($paket['ozellikler'] ?? []) as $oi => $ozellik): ?>
                        <li><?= $ozellik ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <a href="<?= taban_url() ?>/<?= h($paket['buton_url'] ?? 'basvuru') ?>" class="theme-btn btn-style-five"<?= dzl('fiyatlar', $i) ?> data-dz-alan="buton_metin"><?= $paket['buton_metin'] ?? 'Başvur' ?></a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<!--End Price Section-->

<!--News Section Two-->
<section class="news-section-two">
    <div class="auto-container">
        <div class="sec-title">
            <div class="title"<?= dz('haberler_ust') ?>><?= ic('haberler_ust') ?></div>
            <h2<?= dz('haberler_baslik') ?>><?= ic('haberler_baslik') ?></h2>
        </div>
        <div class="two-item-carousel owl-carousel owl-theme">
            <?php foreach (liste('haberler') as $i => $haber): ?>
            <!--News Block-->
            <div class="news-block-two"<?= Baglam::$duzenlemeModu ? ' data-dz-oge="haberler" data-dz-oge-indeks="' . $i . '"' : '' ?>>
                <div class="inner-box">
                    <div class="clearfix">
                        <div class="image-column col-lg-6 col-md-12 col-sm-12 col-xs-12">
                            <div class="image">
                                <img src="<?= gorsel_url($haber['resim'] ?? '') ?>" alt=""<?= Baglam::$duzenlemeModu ? ' data-dzg="haberler" data-dzg-indeks="' . $i . '" data-dzg-alan="resim"' : '' ?> />
                                <div class="post-date"<?= dzl('haberler', $i) ?> data-dz-alan="gun"><?= $haber['gun'] ?? '' ?></div>
                                <a href="#" class="overlay-box" onclick="return false">
                                    <span class="icon fa fa-link"></span>
                                </a>
                            </div>
                        </div>
                        <div class="content-column col-lg-6 col-md-12 col-sm-12 col-xs-12">
                            <div class="content-box">
                                <h3><a href="#" onclick="return false"<?= dzl('haberler', $i) ?> data-dz-alan="baslik"><?= $haber['baslik'] ?? '' ?></a></h3>
                                <div class="text"<?= dzl('haberler', $i) ?> data-dz-alan="metin"><?= $haber['metin'] ?? '' ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<!--End News Section Two-->

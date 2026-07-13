<?php /** İletişim sayfası — iletişim bilgileri + harita (Google Maps embed). */ ?>
<?php require __DIR__ . '/bolumler/sayfa-baslik.php'; ?>

<section class="contact-section">
    <div class="auto-container">

        <h2><span class="theme_color">İletişime</span> Geçin</h2>
        <div class="text"<?= dz('giris') ?>><?= ic('giris') ?></div>
        <div class="row clearfix">
            <div class="form-column col-lg-9 col-md-8 col-sm-12 col-xs-12">
                <div class="inner-column">

                    <!--İletişim Formu: mesajlar başvuru sistemine "iletişim" olarak düşer-->
                    <div class="contact-form style-two">
                        <form method="post" id="iletisim-form" onsubmit="return ksIletisimGonder(this)">
                            <div class="row clearfix">
                                <div class="form-group col-md-6 col-sm-6 co-xs-12">
                                    <input type="text" name="ad_soyad" value="" placeholder="Ad-Soyad" required>
                                </div>
                                <div class="form-group col-md-6 col-sm-6 co-xs-12">
                                    <input type="email" name="eposta" value="" placeholder="E-posta">
                                </div>
                                <div class="form-group col-md-6 col-sm-6 co-xs-12">
                                    <input type="text" name="telefon" value="" placeholder="Telefon" required>
                                </div>
                                <div class="form-group col-md-6 col-sm-6 co-xs-12">
                                    <input type="text" name="sinif" value="" placeholder="İlgilendiğiniz Eğitim">
                                </div>
                                <div class="form-group col-md-12 col-sm-12 co-xs-12">
                                    <textarea name="mesaj" placeholder="Mesajınız"></textarea>
                                </div>
                                <input type="text" name="web_sitesi" value="" style="display:none" tabindex="-1" autocomplete="off">
                                <div class="form-group col-md-12 col-sm-12 co-xs-12">
                                    <label style="font-weight:400;font-size:13px"><input type="checkbox" name="kvkk" value="1" required> Kişisel verilerimin iletişim amacıyla işlenmesini kabul ediyorum.</label>
                                </div>
                                <div class="form-group col-md-12 col-sm-12 co-xs-12">
                                    <button type="submit" class="theme-btn btn-style-one">Mesaj Gönder</button>
                                    <span id="iletisim-sonuc" style="margin-left:15px"></span>
                                </div>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
            <div class="info-column col-lg-3 col-md-4 col-sm-12 col-xs-12">

                <ul class="list-style-two">
                    <li><span class="icon flaticon-home-1"></span><strong><?= h(config('adres_ilce')) ?></strong><?= h(config('adres')) ?></li>
                    <li><span class="icon flaticon-envelope-1"></span><strong>Mail Gönderin</strong><a href="mailto:<?= h(config('eposta')) ?>"><?= h(config('eposta')) ?></a></li>
                    <li><span class="icon flaticon-technology-2"></span><strong>Sorunuz Varsa</strong><?= h(config('telefon')) ?></li>
                    <li><span class="icon flaticon-clock-1"></span><strong>Çalışma Saatleri</strong><span<?= dz('calisma_saatleri') ?>><?= ic('calisma_saatleri', 'PZT-CMT: 09.00 - 18.00') ?></span></li>
                </ul>

            </div>
        </div>
    </div>
</section>

<!--Map Section-->
<?php if (config('harita_embed') !== ''): ?>
<section class="map-section">
    <div class="map-outer" style="height:460px">
        <iframe src="<?= h(config('harita_embed')) ?>" style="width:100%;height:460px;border:0" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
</section>
<?php elseif (Baglam::$duzenlemeModu): ?>
<section class="map-section">
    <div class="auto-container" style="padding:40px 15px;text-align:center;color:#999">
        Harita eklemek için panelden "Harita Embed" alanına Google Maps paylaşım iframe adresini yapıştırın.
    </div>
</section>
<?php endif; ?>

<script>
function ksIletisimGonder(form) {
    var sonuc = document.getElementById('iletisim-sonuc');
    var fd = new FormData(form);
    fd.append('kaynak', 'iletisim');
    fetch('<?= taban_url() ?>/api/basvuru-gonder', { method: 'POST', body: fd })
        .then(function (r) { return r.json(); })
        .then(function (j) {
            sonuc.textContent = j.tamam ? 'Mesajınız alındı, teşekkürler.' : (j.hata || 'Bir hata oluştu.');
            sonuc.style.color = j.tamam ? 'green' : 'red';
            if (j.tamam) form.reset();
        })
        .catch(function () { sonuc.textContent = 'Bağlantı hatası, lütfen tekrar deneyin.'; sonuc.style.color = 'red'; });
    return false;
}
</script>

<?php /** Online başvuru sayfası — alanlar ve evraklar panelden yapılandırılır. */
$ayar = Basvuru::formAyarlari();
?>
<?php require __DIR__ . '/bolumler/sayfa-baslik.php'; ?>

<section class="contact-section">
    <div class="auto-container">

        <h2><span class="theme_color">Online</span> Başvuru</h2>
        <div class="text"<?= dz('giris') ?>><?= ic('giris') ?></div>

        <div class="row clearfix">
            <div class="form-column col-lg-9 col-md-8 col-sm-12 col-xs-12">
                <div class="inner-column">

                    <div class="contact-form style-two">
                        <form method="post" id="basvuru-form" enctype="multipart/form-data" onsubmit="return ksBasvuruGonder(this)">
                            <div class="row clearfix">

                                <?php foreach ($ayar['aktif_alanlar'] as $alan):
                                    $tanim = Basvuru::ALANLAR[$alan] ?? null;
                                    if (!$tanim) continue;
                                    $zorunlu = $tanim['zorunlu'] ? ' required' : '';
                                ?>
                                <?php if ($tanim['tip'] === 'textarea'): ?>
                                <div class="form-group col-md-12 col-sm-12 co-xs-12">
                                    <textarea name="<?= h($alan) ?>" placeholder="<?= h($tanim['etiket']) ?>"<?= $zorunlu ?>></textarea>
                                </div>
                                <?php elseif ($tanim['tip'] === 'select'): ?>
                                <div class="form-group col-md-6 col-sm-6 co-xs-12">
                                    <select name="<?= h($alan) ?>" class="custom-select-box"<?= $zorunlu ?>>
                                        <option value=""><?= h($tanim['etiket']) ?> Seçin</option>
                                        <?php foreach ($ayar['sinif_secenekleri'] as $secenek): ?>
                                        <option value="<?= h($secenek) ?>"><?= h($secenek) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <?php else: ?>
                                <div class="form-group col-md-6 col-sm-6 co-xs-12">
                                    <input type="<?= h($tanim['tip']) ?>" name="<?= h($alan) ?>" value="" placeholder="<?= h($tanim['etiket']) ?><?= $tanim['zorunlu'] ? ' *' : '' ?>"<?= $zorunlu ?><?= $alan === 'tc_no' ? ' pattern="\d{11}" maxlength="11" inputmode="numeric"' : '' ?>>
                                </div>
                                <?php endif; ?>
                                <?php endforeach; ?>

                                <?php if ($ayar['aktif_evraklar']): ?>
                                <div class="form-group col-md-12 col-sm-12 co-xs-12">
                                    <h3 style="font-size:18px;margin:15px 0 5px">Evrak Yükleme</h3>
                                    <p style="font-size:13px;color:#888">JPG, PNG veya PDF — en fazla 10 MB. Evraklarınızı sonradan kuruma elden de teslim edebilirsiniz.</p>
                                </div>
                                <?php foreach ($ayar['aktif_evraklar'] as $evrak): if (!isset(Basvuru::EVRAKLAR[$evrak])) continue; ?>
                                <div class="form-group col-md-6 col-sm-6 co-xs-12">
                                    <label style="font-weight:600;font-size:14px;display:block;margin-bottom:5px"><?= h(Basvuru::EVRAKLAR[$evrak]) ?></label>
                                    <input type="file" name="<?= h($evrak) ?>" accept=".jpg,.jpeg,.png,.webp,.pdf" style="padding:10px;border:1px dashed #ccc;width:100%">
                                </div>
                                <?php endforeach; endif; ?>

                                <input type="text" name="web_sitesi" value="" style="display:none" tabindex="-1" autocomplete="off">

                                <div class="form-group col-md-12 col-sm-12 co-xs-12">
                                    <label style="font-weight:400;font-size:13px"><input type="checkbox" name="kvkk" value="1" required> <?= h($ayar['kvkk_metni']) ?> <a href="<?= taban_url() ?>/gizlilik-politikasi" target="_blank">Aydınlatma metni</a></label>
                                </div>
                                <div class="form-group col-md-12 col-sm-12 co-xs-12">
                                    <button type="submit" class="theme-btn btn-style-one" id="basvuru-buton">Başvuruyu Gönder</button>
                                    <span id="basvuru-sonuc" style="margin-left:15px"></span>
                                </div>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
            <div class="info-column col-lg-3 col-md-4 col-sm-12 col-xs-12">
                <ul class="list-style-two">
                    <li><span class="icon flaticon-technology-2"></span><strong>Sorunuz mu var?</strong><?= h(config('telefon')) ?></li>
                    <li><span class="icon flaticon-note"></span><strong>WhatsApp</strong><?= h(config('whatsapp')) ?></li>
                    <li><span class="icon flaticon-clock-1"></span><strong>Başvuru Sonrası</strong>Kaydınız onaylandığında e-sınav sistemine erişiminiz açılır.</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<script>
function ksBasvuruGonder(form) {
    var sonuc = document.getElementById('basvuru-sonuc');
    var buton = document.getElementById('basvuru-buton');
    buton.disabled = true;
    sonuc.textContent = 'Gönderiliyor...';
    sonuc.style.color = '#888';
    fetch('<?= taban_url() ?>/api/basvuru-gonder', { method: 'POST', body: new FormData(form) })
        .then(function (r) { return r.json(); })
        .then(function (j) {
            sonuc.textContent = j.tamam ? (j.mesaj || 'Başvurunuz alındı.') : (j.hata || 'Bir hata oluştu.');
            sonuc.style.color = j.tamam ? 'green' : 'red';
            if (j.tamam) form.reset();
            buton.disabled = false;
        })
        .catch(function () {
            sonuc.textContent = 'Bağlantı hatası, lütfen tekrar deneyin.';
            sonuc.style.color = 'red';
            buton.disabled = false;
        });
    return false;
}
</script>

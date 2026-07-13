/**
 * Yerinde düzenleme arayüzü.
 * Sayfadaki data-dz* öznitelikli öğeleri bulur, üzerlerine gelince kalem ikonu
 * gösterir, metinleri contenteditable ile düzenletir, görselleri değiştirtir.
 * Tüm değişiklikler tek "Kaydet" ile api/kaydet ucuna gönderilir.
 */
(function () {
    'use strict';

    var KS = window.KS || { tabanUrl: '', sayfa: '', csrf: '' };

    /* Bekleyen değişiklikler */
    var degisiklikler = {
        bloklar: {},        // data-dz          → sayfa bloğu
        liste_yamalar: {},  // data-dz-liste    → {anahtar: {indeks: {alan: deger}}}
        genel: {},          // data-dz-genel    → genel bloklar
        ayarlar: {}         // data-dz-ayar     → config (telefon, adres...)
    };
    var kirli = false;

    var KALEM_SVG = '<svg viewBox="0 0 24 24"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04a1 1 0 0 0 0-1.41l-2.34-2.34a1 1 0 0 0-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/></svg>';
    var KAMERA_SVG = '<svg viewBox="0 0 24 24"><path d="M12 15.2a3.2 3.2 0 1 0 0-6.4 3.2 3.2 0 0 0 0 6.4zM9 2 7.17 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2h-3.17L15 2H9z"/></svg>';

    /* ---------- Üst çubuk ---------- */
    function cubukKur() {
        document.body.classList.add('ks-duzenleme');
        var cubuk = document.createElement('div');
        cubuk.id = 'ks-cubuk';
        cubuk.innerHTML =
            '<span class="ks-rozet">DÜZENLEME MODU</span>' +
            '<span style="color:#9aa0b5">Metnin/görselin üzerine gelin, kaleme tıklayın.</span>' +
            '<div class="ks-sag">' +
            '<span id="ks-durum"></span>' +
            '<a href="' + KS.tabanUrl + '/panel">⚙ Panel</a>' +
            '<button id="ks-kaydet">Kaydet</button>' +
            '<a href="' + KS.tabanUrl + '/cikis">Çıkış</a>' +
            '</div>';
        document.body.appendChild(cubuk);
        document.getElementById('ks-kaydet').addEventListener('click', kaydet);

        window.addEventListener('beforeunload', function (e) {
            if (kirli) { e.preventDefault(); e.returnValue = ''; }
        });
    }

    function kirliYap() {
        kirli = true;
        document.getElementById('ks-kaydet').classList.add('ks-aktif');
        document.getElementById('ks-durum').textContent = 'Kaydedilmemiş değişiklik var';
    }

    function bildir(mesaj, hata) {
        var b = document.getElementById('ks-bildirim');
        if (!b) {
            b = document.createElement('div');
            b.id = 'ks-bildirim';
            document.body.appendChild(b);
        }
        b.textContent = mesaj;
        b.className = 'ks-goster' + (hata ? ' ks-hata' : '');
        clearTimeout(b._zaman);
        b._zaman = setTimeout(function () { b.className = ''; }, 3200);
    }

    /* ---------- API ---------- */
    function api(uc, govde) {
        return fetch(KS.tabanUrl + '/api/' + uc, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF': KS.csrf },
            body: JSON.stringify(govde)
        }).then(function (r) { return r.json(); });
    }

    function kaydet() {
        var govde = {
            sayfa: KS.sayfa,
            bloklar: degisiklikler.bloklar,
            liste_yamalar: degisiklikler.liste_yamalar,
            genel: degisiklikler.genel,
            ayarlar: degisiklikler.ayarlar
        };
        document.getElementById('ks-durum').textContent = 'Kaydediliyor...';
        api('kaydet', govde).then(function (j) {
            if (j.tamam) {
                kirli = false;
                degisiklikler = { bloklar: {}, liste_yamalar: {}, genel: {}, ayarlar: {} };
                document.getElementById('ks-kaydet').classList.remove('ks-aktif');
                document.getElementById('ks-durum').textContent = '';
                bildir('Değişiklikler kaydedildi ✓');
            } else {
                document.getElementById('ks-durum').textContent = '';
                bildir(j.hata || 'Kaydedilemedi', true);
            }
        }).catch(function () { bildir('Bağlantı hatası', true); });
    }

    /* ---------- Değişiklik toplama ---------- */
    function degisiklikKaydet(el) {
        var html = el.innerHTML.trim();
        if (el.hasAttribute('data-dz')) {
            degisiklikler.bloklar[el.getAttribute('data-dz')] = html;
        } else if (el.hasAttribute('data-dz-genel')) {
            degisiklikler.genel[el.getAttribute('data-dz-genel')] = html;
        } else if (el.hasAttribute('data-dz-ayar')) {
            degisiklikler.ayarlar[el.getAttribute('data-dz-ayar')] = el.textContent.trim();
        } else if (el.hasAttribute('data-dz-liste')) {
            var anahtar = el.getAttribute('data-dz-liste');
            var indeks = el.getAttribute('data-dz-indeks');
            var alan = el.getAttribute('data-dz-alan') || 'metin';
            if (!degisiklikler.liste_yamalar[anahtar]) degisiklikler.liste_yamalar[anahtar] = {};
            if (!degisiklikler.liste_yamalar[anahtar][indeks]) degisiklikler.liste_yamalar[anahtar][indeks] = {};
            degisiklikler.liste_yamalar[anahtar][indeks][alan] = html;
        }
        kirliYap();
    }

    /* ---------- Metin düzenleme ---------- */
    function metinDuzenle(el) {
        if (el.isContentEditable) return;
        el.setAttribute('contenteditable', 'true');
        el.classList.add('ks-duzenleniyor');
        el.focus();
        // İmleci sona taşı
        var secim = window.getSelection();
        var aralik = document.createRange();
        aralik.selectNodeContents(el);
        aralik.collapse(false);
        secim.removeAllRanges();
        secim.addRange(aralik);

        function bitir() {
            el.removeAttribute('contenteditable');
            el.classList.remove('ks-duzenleniyor');
            el.removeEventListener('blur', bitir);
            el.removeEventListener('keydown', tusla);
            degisiklikKaydet(el);
        }
        function tusla(e) {
            // Tek satırlık alanlarda Enter düzenlemeyi bitirir
            if (e.key === 'Enter' && !e.shiftKey && el.tagName !== 'DIV' && el.tagName !== 'P') {
                e.preventDefault();
                el.blur();
            }
            if (e.key === 'Escape') el.blur();
        }
        el.addEventListener('blur', bitir);
        el.addEventListener('keydown', tusla);
    }

    /* ---------- Görsel değiştirme ---------- */
    var dosyaGirdi = null;
    function gorselDegistir(el) {
        if (!dosyaGirdi) {
            dosyaGirdi = document.createElement('input');
            dosyaGirdi.type = 'file';
            dosyaGirdi.accept = 'image/jpeg,image/png,image/webp,image/gif';
            dosyaGirdi.style.display = 'none';
            document.body.appendChild(dosyaGirdi);
        }
        dosyaGirdi.onchange = function () {
            var dosya = dosyaGirdi.files[0];
            if (!dosya) return;
            var fd = new FormData();
            fd.append('dosya', dosya);
            fd.append('csrf', KS.csrf);
            fd.append('anahtar', el.getAttribute('data-dzg'));
            fd.append('hedef', el.getAttribute('data-dzg-hedef') || 'sayfa');
            fd.append('sayfa', KS.sayfa);
            if (el.hasAttribute('data-dzg-indeks')) fd.append('indeks', el.getAttribute('data-dzg-indeks'));
            if (el.hasAttribute('data-dzg-alan')) fd.append('alan', el.getAttribute('data-dzg-alan'));

            bildir('Görsel yükleniyor...');
            fetch(KS.tabanUrl + '/api/gorsel', { method: 'POST', headers: { 'X-CSRF': KS.csrf }, body: fd })
                .then(function (r) { return r.json(); })
                .then(function (j) {
                    if (j.tamam) {
                        bildir('Görsel güncellendi ✓ Sayfa yenileniyor...');
                        setTimeout(function () { location.reload(); }, 800);
                    } else {
                        bildir(j.hata || 'Görsel yüklenemedi', true);
                    }
                })
                .catch(function () { bildir('Bağlantı hatası', true); });
            dosyaGirdi.value = '';
        };
        dosyaGirdi.click();
    }

    /* ---------- Kalem ikonları ---------- */
    var aktifKalem = null;

    function kalemGoster(el, tur) {
        kalemKaldir();
        var kalem = document.createElement('div');
        kalem.className = 'ks-kalem' + (tur === 'gorsel' ? ' ks-gorsel-kalem' : '');
        kalem.innerHTML = tur === 'gorsel' ? KAMERA_SVG : KALEM_SVG;
        kalem.title = tur === 'gorsel' ? 'Görseli değiştir' : 'Metni düzenle';
        document.body.appendChild(kalem);

        var kutu = el.getBoundingClientRect();
        kalem.style.top = (window.scrollY + kutu.top - 10) + 'px';
        kalem.style.left = (window.scrollX + kutu.right - 16) + 'px';

        kalem.addEventListener('mousedown', function (e) {
            e.preventDefault();
            e.stopPropagation();
            kalemKaldir();
            if (tur === 'gorsel') gorselDegistir(el);
            else metinDuzenle(el);
        });
        el.classList.add('ks-vurgu');
        aktifKalem = { kalem: kalem, el: el };
    }

    function kalemKaldir() {
        if (aktifKalem) {
            aktifKalem.kalem.remove();
            aktifKalem.el.classList.remove('ks-vurgu');
            aktifKalem = null;
        }
    }

    /* ---------- Liste öğesi ekle/sil ---------- */
    var aktifArac = null;

    function ogeAracGoster(el) {
        ogeAracKaldir();
        var anahtar = el.getAttribute('data-dz-oge');
        var indeks = parseInt(el.getAttribute('data-dz-oge-indeks'), 10);
        var arac = document.createElement('div');
        arac.className = 'ks-oge-arac';
        arac.innerHTML =
            '<button class="ks-ekle" title="Yeni öğe ekle">+</button>' +
            '<button class="ks-sil" title="Bu öğeyi sil">×</button>';
        document.body.appendChild(arac);

        var kutu = el.getBoundingClientRect();
        arac.style.top = (window.scrollY + kutu.top + 6) + 'px';
        arac.style.left = (window.scrollX + kutu.left + 6) + 'px';

        arac.querySelector('.ks-ekle').addEventListener('mousedown', function (e) {
            e.preventDefault(); e.stopPropagation();
            api('liste-ekle', { sayfa: KS.sayfa, anahtar: anahtar }).then(function (j) {
                if (j.tamam) { bildir('Öğe eklendi ✓'); setTimeout(function () { location.reload(); }, 500); }
                else bildir(j.hata || 'Eklenemedi', true);
            });
        });
        arac.querySelector('.ks-sil').addEventListener('mousedown', function (e) {
            e.preventDefault(); e.stopPropagation();
            // İki adımlı onay: ilk tıklamada buton kırmızıdan koyulaşır ve onay ister
            var buton = e.target;
            if (buton.dataset.onay !== '1') {
                buton.dataset.onay = '1';
                buton.textContent = '✓';
                buton.title = 'Silmeyi onaylamak için tekrar tıklayın';
                bildir('Silmek için tekrar tıklayın');
                return;
            }
            api('liste-sil', { sayfa: KS.sayfa, anahtar: anahtar, indeks: indeks }).then(function (j) {
                if (j.tamam) { bildir('Öğe silindi'); setTimeout(function () { location.reload(); }, 500); }
                else bildir(j.hata || 'Silinemedi', true);
            });
        });
        aktifArac = arac;
    }

    function ogeAracKaldir() {
        if (aktifArac) { aktifArac.remove(); aktifArac = null; }
    }

    /* ---------- Olay bağlama (event delegation: carousel klonları da çalışır) ---------- */
    document.addEventListener('mouseover', function (e) {
        var metin = e.target.closest('[data-dz],[data-dz-genel],[data-dz-ayar],[data-dz-liste]');
        var gorsel = e.target.closest('[data-dzg]');
        var oge = e.target.closest('[data-dz-oge]');

        if (gorsel) kalemGoster(gorsel, 'gorsel');
        else if (metin && !metin.isContentEditable) kalemGoster(metin, 'metin');
        else if (!e.target.closest('.ks-kalem')) kalemKaldir();

        if (oge) ogeAracGoster(oge);
        else if (!e.target.closest('.ks-oge-arac')) ogeAracKaldir();
    });

    /* Çift tıkla da düzenleme açılır (kaleme alternatif) */
    document.addEventListener('dblclick', function (e) {
        var metin = e.target.closest('[data-dz],[data-dz-genel],[data-dz-ayar],[data-dz-liste]');
        if (metin && !metin.isContentEditable) {
            e.preventDefault();
            metinDuzenle(metin);
        }
    });

    /* Düzenleme modunda link tıklamaları düzenlenebilir öğelerde engellenir */
    document.addEventListener('click', function (e) {
        var a = e.target.closest('a[data-dz],a[data-dz-liste],a[data-dz-genel]');
        if (a) e.preventDefault();
    }, true);

    cubukKur();
})();

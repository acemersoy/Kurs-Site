# -*- coding: utf-8 -*-
"""
Sürücü kursu şablonu için özgün SVG varlık üretici.
Tüm illüstrasyonlar geometrik/özgün çizimdir; foto/stok içermez.
Çalıştır: python arac/gorsel_uret.py  (proje kökünden)
"""
import os

HEDEF = os.path.join(os.path.dirname(__file__), "..", "tema", "cizgi", "assets", "images", "kurs")

# Ortak palet (tema renginden bağımsız, nötr kurumsal ton)
NAVY1, NAVY2, NAVY3 = "#141a2f", "#1d2647", "#27325c"
LINE = "#3a4677"
AMBER = "#f5a623"
BEYAZ = "#eef1fa"
GRI = "#9aa3c0"
ACIK = "#f4f6fb"

def yaz(ad, icerik):
    yol = os.path.join(HEDEF, ad)
    os.makedirs(os.path.dirname(yol), exist_ok=True)
    with open(yol, "w", encoding="utf-8") as f:
        f.write(icerik)
    print("yazildi:", ad)

def svg(w, h, govde, arkaplan=None):
    bg = f'<rect width="{w}" height="{h}" fill="{arkaplan}"/>' if arkaplan else ""
    return (f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 {w} {h}" '
            f'width="{w}" height="{h}">{bg}{govde}</svg>')

def grad(gid, r1, r2, aci="0"):
    x2, y2 = ("0", "1") if aci == "90" else ("1", "0")
    return (f'<defs><linearGradient id="{gid}" x1="0" y1="0" x2="{x2}" y2="{y2}">'
            f'<stop offset="0" stop-color="{r1}"/><stop offset="1" stop-color="{r2}"/>'
            f'</linearGradient></defs>')

def direksiyon(cx, cy, r, renk, kalinlik=None):
    k = kalinlik or max(3, r * 0.16)
    ic = r * 0.32
    return (f'<g stroke="{renk}" fill="none" stroke-width="{k}" stroke-linecap="round">'
            f'<circle cx="{cx}" cy="{cy}" r="{r}"/>'
            f'<circle cx="{cx}" cy="{cy}" r="{ic}" fill="{renk}" stroke="none"/>'
            f'<line x1="{cx - r + k/2}" y1="{cy}" x2="{cx - ic}" y2="{cy}"/>'
            f'<line x1="{cx + ic}" y1="{cy}" x2="{cx + r - k/2}" y2="{cy}"/>'
            f'<line x1="{cx}" y1="{cy + ic}" x2="{cx}" y2="{cy + r - k/2}"/></g>')

def araba(x, y, s, renk, cam="#bdd2ee"):
    """Yandan otomobil; (x,y) = sol-alt köşe, s = ölçek (1 → ~220px genişlik)."""
    return f'''<g transform="translate({x},{y}) scale({s})">
      <path d="M8 -32 Q10 -50 34 -54 L62 -58 Q84 -76 118 -76 Q152 -76 168 -58 L196 -52 Q214 -48 214 -34 Q214 -22 202 -22 L18 -22 Q8 -22 8 -32 Z" fill="{renk}"/>
      <path d="M70 -58 Q86 -70 114 -70 L114 -58 Z" fill="{cam}"/>
      <path d="M122 -70 Q146 -70 158 -58 L122 -58 Z" fill="{cam}"/>
      <circle cx="56" cy="-22" r="15" fill="#1a2138"/><circle cx="56" cy="-22" r="7" fill="{GRI}"/>
      <circle cx="166" cy="-22" r="15" fill="#1a2138"/><circle cx="166" cy="-22" r="7" fill="{GRI}"/>
      <rect x="206" y="-44" width="8" height="7" rx="3" fill="{AMBER}"/>
    </g>'''

def otobus(x, y, s, renk):
    return f'''<g transform="translate({x},{y}) scale({s})">
      <rect x="0" y="-84" width="250" height="62" rx="10" fill="{renk}"/>
      <rect x="14" y="-72" width="38" height="24" rx="4" fill="#bdd2ee"/>
      <rect x="62" y="-72" width="38" height="24" rx="4" fill="#bdd2ee"/>
      <rect x="110" y="-72" width="38" height="24" rx="4" fill="#bdd2ee"/>
      <rect x="158" y="-72" width="38" height="24" rx="4" fill="#bdd2ee"/>
      <rect x="206" y="-72" width="32" height="40" rx="4" fill="#bdd2ee"/>
      <circle cx="52" cy="-20" r="14" fill="#1a2138"/><circle cx="52" cy="-20" r="6" fill="{GRI}"/>
      <circle cx="196" cy="-20" r="14" fill="#1a2138"/><circle cx="196" cy="-20" r="6" fill="{GRI}"/>
    </g>'''

def kamyon(x, y, s, renk):
    return f'''<g transform="translate({x},{y}) scale({s})">
      <rect x="0" y="-92" width="150" height="66" rx="8" fill="{BEYAZ}" opacity=".92"/>
      <path d="M150 -70 L188 -70 Q206 -70 210 -54 L214 -34 Q214 -26 206 -26 L150 -26 Z" fill="{renk}"/>
      <rect x="158" y="-64" width="30" height="20" rx="4" fill="#bdd2ee"/>
      <circle cx="42" cy="-24" r="15" fill="#1a2138"/><circle cx="42" cy="-24" r="7" fill="{GRI}"/>
      <circle cx="108" cy="-24" r="15" fill="#1a2138"/><circle cx="108" cy="-24" r="7" fill="{GRI}"/>
      <circle cx="184" cy="-24" r="15" fill="#1a2138"/><circle cx="184" cy="-24" r="7" fill="{GRI}"/>
    </g>'''

def koni(x, y, s):
    return (f'<g transform="translate({x},{y}) scale({s})">'
            f'<path d="M14 0 L22 -34 Q24 -40 28 -34 L36 0 Z" fill="{AMBER}"/>'
            f'<rect x="17" y="-22" width="16" height="6" fill="{BEYAZ}"/>'
            f'<rect x="6" y="-2" width="38" height="6" rx="3" fill="#c07c12"/></g>')

def yol_serit(w, y, h):
    """Yatay yol bandı + kesikli orta çizgi."""
    return (f'<rect x="0" y="{y}" width="{w}" height="{h}" fill="#2a3457"/>'
            f'<line x1="0" y1="{y + h/2}" x2="{w}" y2="{y + h/2}" stroke="{BEYAZ}" '
            f'stroke-width="4" stroke-dasharray="34 26" opacity=".75"/>')

# ---------------------------------------------------------------- LOGO
def logo():
    g = grad("lg", AMBER, "#f7c04a")
    d = direksiyon(35, 35, 24, "url(#lg)", 5)
    metin = ('<text x="72" y="32" font-family="Segoe UI, Arial, sans-serif" font-size="23" '
             f'font-weight="700" fill="{BEYAZ}">SÜRÜCÜ KURSU</text>'
             '<text x="73" y="54" font-family="Segoe UI, Arial, sans-serif" font-size="13" '
             f'letter-spacing="4" fill="{AMBER}">MTSK · SRC</text>')
    yaz("logo.svg", svg(240, 70, g + d + metin))
    # Sticky (beyaz zemin) için koyu sürüm
    d2 = direksiyon(27, 25, 18, NAVY2, 4)
    metin2 = ('<text x="54" y="24" font-family="Segoe UI, Arial, sans-serif" font-size="17" '
              f'font-weight="700" fill="{NAVY1}">SÜRÜCÜ KURSU</text>'
              '<text x="55" y="41" font-family="Segoe UI, Arial, sans-serif" font-size="10" '
              f'letter-spacing="3" fill="#c07c12">MTSK · SRC</text>')
    yaz("logo-kucuk.svg", svg(180, 50, d2 + metin2))
    yaz("favicon.svg", svg(64, 64,
        f'<rect width="64" height="64" rx="14" fill="{NAVY2}"/>' + direksiyon(32, 32, 20, AMBER, 4)))

# ---------------------------------------------------------------- SLIDER (1920x1100, koyu)
def slider_taban(gid):
    return (grad(gid, NAVY1, NAVY3, "90")
            + f'<rect width="1920" height="1100" fill="url(#{gid})"/>'
            + f'<circle cx="1560" cy="220" r="300" fill="{NAVY3}" opacity=".35"/>'
            + f'<circle cx="1700" cy="160" r="60" fill="{AMBER}" opacity=".85"/>'
            + f'<g stroke="{LINE}" stroke-width="1" opacity=".35">'
            + ''.join(f'<line x1="{x}" y1="0" x2="{x}" y2="1100"/>' for x in range(160, 1920, 320))
            + '</g>')

def sliderlar():
    # 1 — B sınıfı: yolda otomobil
    s1 = slider_taban("s1") + yol_serit(1920, 860, 150)
    s1 += araba(1150, 870, 1.9, AMBER)
    s1 += f'<circle cx="330" cy="935" r="4" fill="{BEYAZ}" opacity=".5"/>'
    yaz("slider-1.svg", svg(1920, 1100, s1))
    # 2 — SRC: otoyolda kamyon + otobüs
    s2 = slider_taban("s2") + yol_serit(1920, 850, 170)
    s2 += kamyon(1380, 1000, 1.6, AMBER) + otobus(880, 995, 1.35, "#4a5residue")
    s2 = s2.replace("#4a5residue", "#44518a")
    yaz("slider-2.svg", svg(1920, 1100, s2))
    # 3 — E-sınav: monitör + soru kartı + saat
    s3 = slider_taban("s3")
    s3 += f'''<g transform="translate(1160,380)">
      <rect x="0" y="0" width="560" height="360" rx="18" fill="#0f1526" stroke="{LINE}" stroke-width="3"/>
      <rect x="34" y="40" width="330" height="22" rx="11" fill="{GRI}" opacity=".8"/>
      <rect x="34" y="92" width="480" height="14" rx="7" fill="{LINE}"/>
      <rect x="34" y="126" width="440" height="14" rx="7" fill="{LINE}"/>
      <g font-family="Segoe UI, Arial" font-size="20" font-weight="700">
        <circle cx="52" cy="192" r="16" fill="{AMBER}"/><text x="46" y="199" fill="#20283f">A</text>
        <rect x="84" y="182" width="240" height="18" rx="9" fill="{LINE}"/>
        <circle cx="52" cy="244" r="16" fill="{LINE}"/><text x="46" y="251" fill="{GRI}">B</text>
        <rect x="84" y="234" width="200" height="18" rx="9" fill="{LINE}"/>
        <circle cx="52" cy="296" r="16" fill="{LINE}"/><text x="46" y="303" fill="{GRI}">C</text>
        <rect x="84" y="286" width="270" height="18" rx="9" fill="{LINE}"/>
      </g>
      <rect x="230" y="360" width="100" height="46" fill="#0f1526"/>
      <rect x="150" y="404" width="260" height="16" rx="8" fill="#0f1526"/>
    </g>
    <g transform="translate(980,300)">
      <circle cx="0" cy="0" r="86" fill="{NAVY2}" stroke="{AMBER}" stroke-width="8"/>
      <line x1="0" y1="0" x2="0" y2="-52" stroke="{BEYAZ}" stroke-width="8" stroke-linecap="round"/>
      <line x1="0" y1="0" x2="36" y2="18" stroke="{BEYAZ}" stroke-width="8" stroke-linecap="round"/>
    </g>'''
    yaz("slider-3.svg", svg(1920, 1100, s3))

# ---------------------------------------------------------------- TANITIM + ROZET
def tanitim():
    # Büyük: derslik — tahtada trafik işaretleri
    g = grad("t1", "#f0f3fa", "#dde4f2", "90")
    t = g + '<rect width="744" height="1014" fill="url(#t1)"/>'
    t += f'''<rect x="72" y="90" width="600" height="360" rx="14" fill="{NAVY2}"/>
      <rect x="92" y="110" width="560" height="320" rx="8" fill="#243057"/>
      <circle cx="220" cy="220" r="58" fill="{BEYAZ}" stroke="#d23c3c" stroke-width="12"/>
      <text x="220" y="238" text-anchor="middle" font-family="Segoe UI, Arial" font-size="52" font-weight="800" fill="{NAVY1}">50</text>
      <path d="M420 160 L480 264 L360 264 Z" fill="{AMBER}" stroke="{BEYAZ}" stroke-width="8" stroke-linejoin="round"/>
      <text x="420" y="252" text-anchor="middle" font-size="44" font-weight="800" font-family="Segoe UI" fill="{NAVY1}">!</text>
      <rect x="520" y="170" width="96" height="96" rx="14" fill="#2f7fd1"/>
      <path d="M544 218 L568 242 L596 194" stroke="{BEYAZ}" stroke-width="12" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
      <line x1="130" y1="330" x2="640" y2="330" stroke="{GRI}" stroke-width="6" opacity=".5"/>
      <line x1="130" y1="370" x2="540" y2="370" stroke="{GRI}" stroke-width="6" opacity=".5"/>'''
    for i, sx in enumerate((120, 300, 480)):
        t += (f'<g transform="translate({sx},560)">'
              f'<rect x="0" y="60" width="150" height="16" rx="8" fill="{NAVY2}"/>'
              f'<rect x="12" y="76" width="12" height="90" fill="{NAVY3}"/>'
              f'<rect x="126" y="76" width="12" height="90" fill="{NAVY3}"/>'
              f'<circle cx="75" cy="10" r="26" fill="{GRI}"/>'
              f'<path d="M40 60 Q75 30 110 60 Z" fill="{"#d23c3c" if i == 1 else NAVY3}"/></g>')
    t += direksiyon(372, 880, 70, AMBER, 12)
    yaz("tanitim-1.svg", svg(744, 1014, t))

    # Küçük: önden araç
    g2 = grad("t2", NAVY2, NAVY3, "90")
    k = g2 + '<rect width="384" height="468" rx="0" fill="url(#t2)"/>'
    k += f'''<g transform="translate(48,120)">
      <path d="M20 200 Q20 150 44 140 L58 92 Q64 72 86 72 L202 72 Q224 72 230 92 L244 140 Q268 150 268 200 L268 236 Q268 252 252 252 L36 252 Q20 252 20 236 Z" fill="{AMBER}"/>
      <path d="M70 132 L80 96 Q82 88 92 88 L196 88 Q206 88 208 96 L218 132 Z" fill="#bdd2ee"/>
      <rect x="34" y="196" width="52" height="26" rx="13" fill="{BEYAZ}"/>
      <rect x="202" y="196" width="52" height="26" rx="13" fill="{BEYAZ}"/>
      <rect x="104" y="204" width="80" height="34" rx="6" fill="{BEYAZ}"/>
      <text x="144" y="229" text-anchor="middle" font-family="Segoe UI, Arial" font-size="22" font-weight="700" fill="{NAVY1}">SÜRÜCÜ</text>
      <rect x="8" y="252" width="272" height="18" rx="9" fill="#10162a"/>
    </g>
    <text x="192" y="420" text-anchor="middle" font-family="Segoe UI, Arial" font-size="24" font-weight="600" fill="{BEYAZ}" opacity=".85">Güvenli sürüşün adresi</text>'''
    yaz("tanitim-2.svg", svg(384, 468, k))

    # Yıl rozeti
    r = f'''<g font-family="Segoe UI, Arial">
      <circle cx="54" cy="54" r="46" fill="{AMBER}"/>
      <circle cx="54" cy="54" r="38" fill="none" stroke="{BEYAZ}" stroke-width="3" stroke-dasharray="6 5"/>
      <text x="54" y="66" text-anchor="middle" font-size="34" font-weight="800" fill="{NAVY1}">20</text>
      <text x="118" y="46" font-size="26" font-weight="700" fill="{NAVY1}">YIL</text>
      <text x="118" y="76" font-size="15" fill="#5b6480">deneyim</text>
    </g>'''
    yaz("rozet-yil.svg", svg(231, 108, r))

# ---------------------------------------------------------------- GALERİ (540x400)
def galeri():
    def taban(gid):
        return grad(gid, NAVY2, NAVY3, "90") + f'<rect width="540" height="400" fill="url(#{gid})"/>'
    # 1 Derslik
    g1 = taban("g1") + f'''<rect x="90" y="60" width="360" height="180" rx="10" fill="#243057" stroke="{LINE}" stroke-width="4"/>
      <circle cx="180" cy="130" r="34" fill="{BEYAZ}" stroke="#d23c3c" stroke-width="8"/>
      <path d="M300 92 L336 156 L264 156 Z" fill="{AMBER}"/>
      <rect x="380" y="100" width="52" height="52" rx="8" fill="#2f7fd1"/>
      <rect x="120" y="196" width="260" height="8" rx="4" fill="{GRI}" opacity=".6"/>'''
    for sx in (120, 250, 380):
        g1 += f'<rect x="{sx}" y="290" width="90" height="14" rx="7" fill="{NAVY1}"/><rect x="{sx+10}" y="304" width="8" height="46" fill="{NAVY1}"/><rect x="{sx+72}" y="304" width="8" height="46" fill="{NAVY1}"/>'
    yaz("galeri-1.svg", svg(540, 400, g1))
    # 2 Araç filosu
    g2 = taban("g2") + yol_serit(540, 300, 70)
    g2 += araba(30, 306, 0.85, AMBER) + araba(230, 306, 0.85, "#44518a") + araba(-90, 372, 0.85, "#5a67a3")
    g2 += araba(300, 372, 0.85, "#d23c3c")
    yaz("galeri-2.svg", svg(540, 400, g2))
    # 3 E-sınav salonu
    g3 = taban("g3")
    for i, (sx, sy) in enumerate(((70, 120), (230, 120), (390, 120), (150, 250), (310, 250))):
        g3 += (f'<g transform="translate({sx},{sy})">'
               f'<rect width="110" height="72" rx="8" fill="#0f1526" stroke="{LINE}" stroke-width="3"/>'
               f'<rect x="12" y="12" width="60" height="8" rx="4" fill="{AMBER if i == 1 else GRI}"/>'
               f'<rect x="12" y="30" width="86" height="6" rx="3" fill="{LINE}"/>'
               f'<rect x="12" y="44" width="70" height="6" rx="3" fill="{LINE}"/>'
               f'<rect x="42" y="72" width="26" height="12" fill="#0f1526"/>'
               f'<rect x="28" y="84" width="54" height="6" rx="3" fill="#0f1526"/></g>')
    yaz("galeri-3.svg", svg(540, 400, g3))
    # 4 Direksiyon eğitim alanı
    g4 = taban("g4") + yol_serit(540, 280, 90)
    g4 += koni(60, 270, 1.1) + koni(160, 270, 1.1) + koni(260, 270, 1.1) + koni(360, 270, 1.1) + koni(460, 270, 1.1)
    g4 += araba(150, 385, 1.0, AMBER)
    g4 += f'<circle cx="450" cy="90" r="40" fill="{BEYAZ}" opacity=".95"/><text x="450" y="103" text-anchor="middle" font-family="Segoe UI" font-size="34" font-weight="800" fill="#d23c3c">P</text>'
    yaz("galeri-4.svg", svg(540, 400, g4))

# ---------------------------------------------------------------- AVATAR + DUYURU
def avatar_ve_duyuru():
    for ad, harf, renk in (("avatar-1", "A", "#2f7fd1"), ("avatar-2", "M", "#3f9d6b"), ("avatar-3", "Z", "#c05299")):
        a = (f'<circle cx="70" cy="70" r="70" fill="{renk}"/>'
             f'<circle cx="70" cy="54" r="24" fill="{BEYAZ}" opacity=".92"/>'
             f'<path d="M26 122 Q40 88 70 88 Q100 88 114 122 Q94 140 70 140 Q46 140 26 122 Z" fill="{BEYAZ}" opacity=".92"/>'
             f'<text x="70" y="80" text-anchor="middle" font-family="Segoe UI, Arial" font-size="40" font-weight="800" fill="{renk}">{harf}</text>')
        # baş harfi gövde üstüne değil rozet olarak koy
        a = (f'<circle cx="70" cy="70" r="70" fill="{renk}"/>'
             f'<text x="70" y="92" text-anchor="middle" font-family="Segoe UI, Arial" font-size="62" font-weight="800" fill="{BEYAZ}">{harf}</text>')
        yaz(ad + ".svg", svg(140, 140, a))

    def dtaban(gid):
        return grad(gid, NAVY2, NAVY3) + f'<rect width="540" height="478" fill="url(#{gid})"/>'
    # 1 megafon (duyuru)
    d1 = dtaban("d1") + f'''<g transform="translate(120,140)">
      <path d="M0 90 L40 70 L200 0 L200 200 L40 130 L0 110 Z" fill="{AMBER}"/>
      <rect x="200" y="60" width="26" height="80" rx="10" fill="{BEYAZ}"/>
      <rect x="36" y="128" width="44" height="70" rx="10" fill="#c07c12"/>
      <path d="M258 60 Q300 100 258 140 M282 30 Q350 100 282 170" stroke="{BEYAZ}" stroke-width="14" fill="none" stroke-linecap="round"/>
    </g>'''
    yaz("duyuru-1.svg", svg(540, 478, d1))
    # 2 e-sınav (monitör + tik)
    d2 = dtaban("d2") + f'''<g transform="translate(120,110)">
      <rect width="300" height="200" rx="14" fill="#0f1526" stroke="{LINE}" stroke-width="4"/>
      <circle cx="150" cy="100" r="56" fill="{AMBER}"/>
      <path d="M124 100 L142 120 L180 76" stroke="{NAVY1}" stroke-width="14" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
      <rect x="120" y="200" width="60" height="24" fill="#0f1526"/>
      <rect x="80" y="224" width="140" height="12" rx="6" fill="#0f1526"/>
    </g>'''
    yaz("duyuru-2.svg", svg(540, 478, d2))
    # 3 takvim + direksiyon (hafta sonu grubu)
    d3 = dtaban("d3") + f'''<g transform="translate(130,110)">
      <rect width="280" height="230" rx="14" fill="{BEYAZ}"/>
      <rect width="280" height="54" rx="14" fill="#d23c3c"/>
      <rect x="0" y="28" width="280" height="26" fill="#d23c3c"/>
      <rect x="40" y="-16" width="18" height="40" rx="9" fill="{NAVY2}"/>
      <rect x="222" y="-16" width="18" height="40" rx="9" fill="{NAVY2}"/>'''
    for r_i in range(2):
        for c_i in range(5):
            dolu = (r_i == 1 and c_i >= 3)
            d3 += f'<rect x="{26 + c_i * 48}" y="{78 + r_i * 62}" width="36" height="36" rx="8" fill="{AMBER if dolu else "#dde4f2"}"/>'
    d3 += '</g>'
    yaz("duyuru-3.svg", svg(540, 478, d3))

# ---------------------------------------------------------------- ARKA PLANLAR
def arkaplanlar():
    # Hizmetler bölümü: AÇIK zemin (kartların koyu metni var)
    a1 = grad("a1", "#f6f8fc", "#eaeef7", "90") + '<rect width="1920" height="914" fill="url(#a1)"/>'
    a1 += f'<g stroke="#dfe5f1" stroke-width="2" fill="none">'
    a1 += ''.join(f'<circle cx="1760" cy="140" r="{r}"/>' for r in (60, 110, 160, 210))
    a1 += ''.join(f'<circle cx="140" cy="800" r="{r}"/>' for r in (60, 110, 160))
    a1 += '</g>'
    yaz("arkaplan-hizmetler.svg", svg(1920, 914, a1))

    # Galeri bölümü (üzerine koyu overlay biner; desen yeterli)
    a2 = grad("a2", NAVY1, NAVY3) + '<rect width="1918" height="630" fill="url(#a2)"/>' + yol_serit(1918, 420, 120)
    yaz("arkaplan-galeri.svg", svg(1918, 630, a2))

    # Footer
    a3 = grad("a3", "#10162a", NAVY2, "90") + '<rect width="1919" height="728" fill="url(#a3)"/>'
    a3 += direksiyon(1700, 560, 130, "#222c50", 20)
    yaz("arkaplan-footer.svg", svg(1919, 728, a3))

    # Çağrı bandı (CTA)
    a4 = grad("a4", NAVY2, "#33406f") + '<rect width="1918" height="478" fill="url(#a4)"/>'
    a4 += yol_serit(1918, 380, 70) + araba(1500, 388, 1.1, AMBER)
    yaz("arkaplan-cta.svg", svg(1918, 478, a4))

    # İç sayfa başlık bandı
    a5 = grad("a5", NAVY1, NAVY3) + '<rect width="1920" height="290" fill="url(#a5)"/>'
    a5 += yol_serit(1920, 210, 60) + direksiyon(1720, 130, 70, "#2b365f", 12)
    yaz("arkaplan-baslik.svg", svg(1920, 290, a5))

if __name__ == "__main__":
    logo()
    sliderlar()
    tanitim()
    galeri()
    avatar_ve_duyuru()
    arkaplanlar()
    print("tamam")

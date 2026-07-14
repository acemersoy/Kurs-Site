# -*- coding: utf-8 -*-
"""
10 uyumlu renk teması üretir: default-theme.css'i temel alır,
birincil (#e81b45) ve ikincil (#fbb908) renk belirteçlerini paletle değiştirir.
Çalıştır: python arac/tema_uret.py
"""
import io, os

DIZIN = os.path.join(os.path.dirname(__file__), "..", "tema", "cizgi", "assets", "css", "color-themes")
BIRINCIL, IKINCIL = "#e81b45", "#fbb908"

# ad → (birincil, ikincil-vurgu) — her çift birbiriyle uyumlu seçildi
PALETLER = {
    "gece-mavisi": ("#1d4ed8", "#f59e0b"),  # koyu mavi + amber
    "deniz":       ("#0369a1", "#fbbf24"),  # okyanus mavisi + altın
    "zumrut":      ("#059669", "#f59e0b"),  # zümrüt yeşili + amber
    "orman":       ("#166534", "#eab308"),  # koyu yeşil + hardal
    "nar":         ("#dc2626", "#fbbf24"),  # nar kırmızısı + altın
    "gunbatimi":   ("#ea580c", "#facc15"),  # turuncu + sarı
    "mor":         ("#7c3aed", "#f59e0b"),  # menekşe + amber
    "petrol":      ("#0f766e", "#f97316"),  # petrol yeşili + turuncu
    "bordo":       ("#9f1239", "#f59e0b"),  # bordo + amber
    "antrasit":    ("#334155", "#f97316"),  # antrasit + turuncu
}

with io.open(os.path.join(DIZIN, "default-theme.css"), encoding="utf-8") as f:
    taban = f.read()

for ad, (birincil, ikincil) in PALETLER.items():
    icerik = taban.replace(BIRINCIL, birincil).replace(IKINCIL, ikincil)
    hedef = os.path.join(DIZIN, ad + "-theme.css")
    with io.open(hedef, "w", encoding="utf-8") as f:
        f.write("/* Tema: %s — birincil %s, vurgu %s */\n" % (ad, birincil, ikincil))
        f.write(icerik)
    print("yazildi:", ad + "-theme.css")
print("tamam")

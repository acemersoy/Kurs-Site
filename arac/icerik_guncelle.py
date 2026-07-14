# -*- coding: utf-8 -*-
"""Varsayılan içerik JSON'larındaki görsel yollarını kurs SVG setine çevirir."""
import json, os

KOK = os.path.join(os.path.dirname(__file__), "..")

ESLEME = {
    "images/main-slider/image-3.jpg": "images/kurs/slider-1.svg",
    "images/main-slider/image-6.jpg": "images/kurs/slider-2.svg",
    "images/main-slider/image-7.jpg": "images/kurs/slider-3.svg",
    "images/resource/success-1.jpg":  "images/kurs/tanitim-1.svg",
    "images/resource/success-2.jpg":  "images/kurs/tanitim-2.svg",
    "images/resource/year.png":       "images/kurs/rozet-yil.svg",
    "images/gallery/7.jpg":           "images/kurs/galeri-1.svg",
    "images/gallery/8.jpg":           "images/kurs/galeri-2.svg",
    "images/gallery/9.jpg":           "images/kurs/galeri-3.svg",
    "images/gallery/10.jpg":          "images/kurs/galeri-4.svg",
    "images/resource/author-2.jpg":   "images/kurs/avatar-1.svg",
    "images/resource/author-4.jpg":   "images/kurs/avatar-2.svg",
    "images/resource/author-6.jpg":   "images/kurs/avatar-3.svg",
    "images/resource/youtube.jpg":    "images/kurs/duyuru-1.svg",
    "images/resource/esinav.jpg":     "images/kurs/duyuru-2.svg",
    "images/resource/news-4.jpg":     "images/kurs/duyuru-3.svg",
}

def gez(v):
    if isinstance(v, str):
        return ESLEME.get(v, v)
    if isinstance(v, list):
        return [gez(x) for x in v]
    if isinstance(v, dict):
        return {k: gez(x) for k, x in v.items()}
    return v

import glob
for dosya in glob.glob(os.path.join(KOK, "veri", "sayfalar", "*.json")):
    with open(dosya, encoding="utf-8") as f:
        veri = json.load(f)
    yeni = gez(veri)
    if yeni != veri:
        with open(dosya, "w", encoding="utf-8") as f:
            json.dump(yeni, f, ensure_ascii=False, indent=4)
        print("guncellendi:", os.path.basename(dosya))
print("tamam")

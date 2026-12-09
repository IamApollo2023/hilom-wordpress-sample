"""Turns herbarium scans (assets-src/raw) into leaf-green cutouts with real transparency.

Usage: python scripts/make-prints.py   (needs numpy, scipy, Pillow)
Writes theme/hilom/assets/img/plant-*.webp
"""
from pathlib import Path

import numpy as np
from PIL import Image, ImageDraw
from scipy import ndimage as ndi

ROOT = Path(__file__).resolve().parent.parent
RAW, OUT = ROOT / "assets-src/raw", ROOT / "theme/hilom/assets/img"
DARK, LIGHT = np.array([27, 62, 42]), np.array([66, 122, 84])  # shadow and highlight greens


def cutout(src, name, keep, drop=(), lo=0.60, hi=0.76, channel=None, speck=900, width=1400, bridges=(), dark=DARK, light=LIGHT):
    """keep/drop are polygons in 640px-wide coordinates; lo/hi set how dark a pixel must be to count as plant."""
    im = Image.open(RAW / src).convert("RGB")
    k = im.width / 640
    rgb = np.asarray(im).astype(float)
    tone = rgb[..., channel] if channel is not None else rgb.mean(axis=2)
    small = np.asarray(Image.fromarray(tone.astype("uint8")).resize((im.width // 8, im.height // 8)))
    paper = ndi.gaussian_filter(ndi.percentile_filter(small, 85, size=61), 12)
    paper = np.asarray(Image.fromarray(paper.astype("uint8")).resize(im.size, Image.BILINEAR)).astype(float)
    ratio = ndi.gaussian_filter(tone / np.maximum(paper, 1), 0.8)
    alpha = np.clip((hi - ratio) / (hi - lo), 0, 1)

    region = Image.new("L", im.size, 0)
    d = ImageDraw.Draw(region)
    d.polygon([(x * k, y * k) for x, y in keep], fill=255)
    for poly in drop:
        d.polygon([(x * k, y * k) for x, y in poly], fill=0)
    alpha *= np.asarray(region) / 255
    for x1, y1, x2, y2, w in bridges:  # stem hidden under a paper strap
        b = Image.new("L", im.size, 0)
        ImageDraw.Draw(b).line([(x1 * k, y1 * k), (x2 * k, y2 * k)], fill=255, width=int(w * k))
        alpha = np.maximum(alpha, ndi.gaussian_filter(np.asarray(b) / 255, 1))

    labels, n = ndi.label(alpha > 0.35, structure=np.ones((3, 3)))
    size = ndi.sum_labels(np.ones_like(labels), labels, range(n + 1))
    solid = size > speck
    solid[0] = False
    alpha *= ndi.binary_dilation(solid[labels], iterations=2)

    plant = alpha > 0.6
    p5, p95 = np.percentile(tone[plant], [5, 95])
    t = np.clip((tone - p5) / (p95 - p5), 0, 1)[..., None]
    colour = np.array(dark) + (np.array(light) - np.array(dark)) * t
    out = np.dstack([colour, alpha * 255]).astype("uint8")
    ys, xs = np.where(alpha > 0.2)
    out = Image.fromarray(out).crop((xs.min(), ys.min(), xs.max() + 1, ys.max() + 1))
    if out.width > width:
        out = out.resize((width, round(out.height * width / out.width)), Image.LANCZOS)
    out.save(OUT / f"plant-{name}.webp", quality=72, alpha_quality=80, method=6)
    print(name, out.size, (OUT / f"plant-{name}.webp").stat().st_size // 1024, "KB")


cutout("lagundi.jpg", "lagundi", [(50, 110), (520, 110), (520, 500), (300, 640), (130, 725), (50, 700)], lo=0.55, hi=0.72, speck=250)
cutout("lagundi.jpg", "lagundi-bright", [(50, 110), (520, 110), (520, 500), (300, 640), (130, 725), (50, 700)],
       lo=0.55, hi=0.72, speck=250, width=1100, dark=(52, 118, 66), light=(158, 212, 120))
cutout("luya.jpg", "luya", [(30, 55), (510, 55), (510, 330), (440, 345), (378, 418), (345, 480), (345, 720), (200, 720), (200, 600), (30, 400)],
       channel=2, lo=0.54, hi=0.68, speck=6000, bridges=[(291, 361, 291, 379, 3), (293.8, 531, 288.8, 701, 2.6)])
cutout("luya.jpg", "luya-dahon", [(610, 335), (610, 480), (500, 480), (480, 490), (430, 600), (345, 600), (350, 470), (382, 424), (445, 348)],
       channel=2, speck=4000, bridges=[(366, 512, 365.5, 528, 4.6), (569, 404, 567, 423, 5)])
cutout("luya.jpg", "luya-usbong", [(300, 905), (300, 720), (420, 640), (470, 490), (560, 490), (560, 640), (400, 760), (345, 905)],
       channel=2, speck=4000, bridges=[(317.8, 796, 317.3, 814, 3.6)])


def mounted(name, size, box):
    """Place a cutout on cream paper for the framed prints used inside pages."""
    plant = Image.open(OUT / f"plant-{name}.webp").convert("RGBA")
    plant.thumbnail(box, Image.LANCZOS)
    sheet = Image.new("RGB", size, (240, 234, 216))
    sheet.paste(plant, ((size[0] - plant.width) // 2, (size[1] - plant.height) // 2), plant)
    sheet.save(OUT / f"print-{name}.webp", quality=76, method=6)
    print("print", name, (OUT / f"print-{name}.webp").stat().st_size // 1024, "KB")


mounted("luya", (1200, 1419), (1080, 1290))
mounted("lagundi", (1200, 1419), (1080, 1290))

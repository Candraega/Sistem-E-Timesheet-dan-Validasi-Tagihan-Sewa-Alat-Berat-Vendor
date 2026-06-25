from __future__ import annotations

import os
import shutil
import zipfile
from pathlib import Path
from xml.sax.saxutils import escape

from PIL import Image, ImageDraw, ImageFont, ImageFilter


ROOT = Path(__file__).resolve().parents[1]
MEDIA = ROOT / "tmp_docx_media"
OUT_DIR = ROOT / "generated_ppt"
SLIDE_DIR = OUT_DIR / "slides"
PPTX_PATH = ROOT / "PPT_E-Timesheet_Validasi_Tagihan_Modern.pptx"

W, H = 1920, 1080
EMU_W, EMU_H = 12192000, 6858000

COLORS = {
    "ink": "#17212B",
    "muted": "#697586",
    "paper": "#F7F8F6",
    "white": "#FFFFFF",
    "teal": "#008E89",
    "mint": "#C9F3EA",
    "amber": "#F6A623",
    "coral": "#E85D75",
    "blue": "#375C9D",
    "line": "#DDE4E8",
    "dark": "#102027",
}


def font(size: int, weight: str = "regular") -> ImageFont.FreeTypeFont:
    candidates = {
        "regular": [
            r"C:\Windows\Fonts\segoeui.ttf",
            r"C:\Windows\Fonts\aptos.ttf",
            r"C:\Windows\Fonts\calibri.ttf",
        ],
        "semibold": [
            r"C:\Windows\Fonts\seguisb.ttf",
            r"C:\Windows\Fonts\aptos-semibold.ttf",
            r"C:\Windows\Fonts\calibrib.ttf",
        ],
        "bold": [
            r"C:\Windows\Fonts\segoeuib.ttf",
            r"C:\Windows\Fonts\aptos-bold.ttf",
            r"C:\Windows\Fonts\calibrib.ttf",
        ],
    }
    for item in candidates.get(weight, []) + candidates["regular"]:
        if Path(item).exists():
            return ImageFont.truetype(item, size)
    return ImageFont.load_default()


F = {
    "hero": font(72, "bold"),
    "h1": font(54, "bold"),
    "h2": font(38, "bold"),
    "h3": font(27, "semibold"),
    "body": font(25),
    "body_bold": font(25, "semibold"),
    "small": font(20),
    "tiny": font(17),
}


def rgb(hex_color: str) -> tuple[int, int, int]:
    hex_color = hex_color.strip("#")
    return tuple(int(hex_color[i : i + 2], 16) for i in (0, 2, 4))


def new_slide(title: str | None = None, subtitle: str | None = None, dark: bool = False):
    bg = COLORS["dark"] if dark else COLORS["paper"]
    im = Image.new("RGB", (W, H), rgb(bg))
    d = ImageDraw.Draw(im)
    if not dark:
        d.rectangle([0, 0, W, 14], fill=COLORS["teal"])
        d.rectangle([W - 520, 0, W, 14], fill=COLORS["amber"])
    else:
        d.rectangle([0, 0, W, 14], fill=COLORS["mint"])
        d.rectangle([W - 520, 0, W, 14], fill=COLORS["coral"])
    if title:
        d.text((110, 76), title, fill=COLORS["white"] if dark else COLORS["ink"], font=F["h1"])
    if subtitle:
        d.text((112, 148), subtitle, fill="#B8C7C9" if dark else COLORS["muted"], font=F["body"])
    return im, d


def wrap_text(draw: ImageDraw.ImageDraw, text: str, font_obj, max_width: int) -> list[str]:
    words = text.split()
    lines, cur = [], ""
    for word in words:
        test = word if not cur else f"{cur} {word}"
        if draw.textbbox((0, 0), test, font=font_obj)[2] <= max_width:
            cur = test
        else:
            if cur:
                lines.append(cur)
            cur = word
    if cur:
        lines.append(cur)
    return lines


def paragraph(draw, xy, text, font_obj, fill, width, line_gap=10, max_lines=None):
    x, y = xy
    lines = wrap_text(draw, text, font_obj, width)
    if max_lines:
        lines = lines[:max_lines]
    for line in lines:
        draw.text((x, y), line, fill=fill, font=font_obj)
        y += font_obj.size + line_gap
    return y


def rounded(draw, box, radius=28, fill="#FFFFFF", outline=None, width=1):
    draw.rounded_rectangle(box, radius=radius, fill=fill, outline=outline, width=width)


def card(draw, box, title, body, accent=COLORS["teal"], icon=None):
    x1, y1, x2, y2 = box
    rounded(draw, box, 24, COLORS["white"], COLORS["line"])
    draw.rounded_rectangle([x1, y1, x1 + 14, y2], radius=7, fill=accent)
    if icon:
        draw.text((x1 + 42, y1 + 30), icon, fill=accent, font=F["h2"])
        tx = x1 + 108
    else:
        tx = x1 + 42
    draw.text((tx, y1 + 34), title, fill=COLORS["ink"], font=F["h3"])
    paragraph(draw, (tx, y1 + 82), body, F["small"], COLORS["muted"], x2 - tx - 36, 8)


def paste_image(canvas, path, box, radius=20, crop=False):
    img = Image.open(path).convert("RGB")
    x1, y1, x2, y2 = box
    bw, bh = x2 - x1, y2 - y1
    if crop:
        scale = max(bw / img.width, bh / img.height)
    else:
        scale = min(bw / img.width, bh / img.height)
    nw, nh = int(img.width * scale), int(img.height * scale)
    img = img.resize((nw, nh), Image.LANCZOS)
    bg = Image.new("RGB", (bw, bh), "white")
    bg.paste(img, ((bw - nw) // 2, (bh - nh) // 2))
    mask = Image.new("L", (bw, bh), 0)
    ImageDraw.Draw(mask).rounded_rectangle([0, 0, bw, bh], radius=radius, fill=255)
    shadow = Image.new("RGBA", (bw + 42, bh + 42), (0, 0, 0, 0))
    sh_mask = Image.new("L", (bw, bh), 0)
    ImageDraw.Draw(sh_mask).rounded_rectangle([0, 0, bw, bh], radius=radius, fill=95)
    shadow.paste((30, 45, 50, 45), (21, 21), sh_mask)
    shadow = shadow.filter(ImageFilter.GaussianBlur(14))
    canvas.paste(shadow.convert("RGB"), (x1 - 21, y1 - 14))
    canvas.paste(bg, (x1, y1), mask)


def footer(draw, n):
    draw.text((110, 1025), "Rancang Bangun Sistem E-timesheet dan Validasi Tagihan Sewa Alat Berat Vendor", fill="#8A96A3", font=F["tiny"])
    draw.text((1770, 1025), f"{n:02d}", fill="#8A96A3", font=F["tiny"])


def slide_1():
    im, d = new_slide(dark=True)
    d.rectangle([0, 14, W, H], fill=COLORS["dark"])
    paste_image(im, MEDIA / "image30.png", (1250, 170, 1745, 575), 34, crop=True)
    d.rounded_rectangle([1230, 620, 1765, 850], radius=28, fill="#17343A")
    d.text((1280, 660), "PT Krakatau Pipe Industries", fill=COLORS["mint"], font=F["h3"])
    paragraph(d, (1280, 710), "Digitalisasi timesheet, validasi lokasi, dan rekonsiliasi tagihan vendor alat berat.", F["body"], "#D7E7E6", 410, 10)
    d.text((110, 150), "Rancang Bangun", fill="#B8E7DD", font=F["h2"])
    paragraph(d, (110, 215), "Sistem E-timesheet dan Validasi Tagihan Sewa Alat Berat Vendor", F["hero"], COLORS["white"], 980, 6)
    d.text((112, 540), "Studi Kasus: PT Krakatau Pipe Industries", fill="#D7E7E6", font=F["h3"])
    d.text((112, 700), "Candra Wahyu Perdana · 233140701111043", fill="#FFFFFF", font=F["body_bold"])
    d.text((112, 738), "D3 Teknologi Informasi · Fakultas Vokasi · Universitas Brawijaya · 2026", fill="#B8C7C9", font=F["small"])
    return im


def slide_2():
    im, d = new_slide("Alur Presentasi", "Cerita singkat dari masalah lapangan sampai hasil implementasi")
    items = [
        ("01", "Konteks & masalah", "Timesheet kertas, validasi jam, dan tagihan vendor."),
        ("02", "Solusi sistem", "E-timesheet berbasis web dengan geofencing dan QR E-Sign."),
        ("03", "Rancang bangun", "Prototype, UML, database, role, dan workflow approval."),
        ("04", "Hasil & evaluasi", "Implementasi Laravel, pengujian black box, kesimpulan."),
    ]
    for i, (num, title, body) in enumerate(items):
        y = 275 + i * 165
        d.rounded_rectangle([160, y, 330, y + 96], 28, fill=[COLORS["teal"], COLORS["amber"], COLORS["blue"], COLORS["coral"]][i])
        d.text((205, y + 24), num, fill="white", font=F["h2"])
        d.text((380, y + 8), title, fill=COLORS["ink"], font=F["h2"])
        d.text((382, y + 62), body, fill=COLORS["muted"], font=F["body"])
        if i < 3:
            d.line([245, y + 108, 245, y + 150], fill=COLORS["line"], width=5)
    footer(d, 2)
    return im


def slide_3():
    im, d = new_slide("Kondisi Awal", "Masalah utama pada timesheet manual alat berat")
    paste_image(im, MEDIA / "image31.png", (1140, 245, 1740, 760), 28, crop=True)
    cards = [
        ("Dokumen fisik", "Rentan hilang, rusak, kotor, dan sulit ditelusuri saat rekap bulanan.", COLORS["coral"]),
        ("Validitas jam kerja", "Sulit membedakan jam efektif, standby, dan storing sehingga rawan overbilling.", COLORS["amber"]),
        ("Approval lambat", "Persetujuan antar peran masih manual dan menunda proses administrasi tagihan.", COLORS["blue"]),
    ]
    for i, data in enumerate(cards):
        card(d, (150, 260 + i * 185, 1035, 405 + i * 185), *data)
    footer(d, 3)
    return im


def slide_4():
    im, d = new_slide("Tujuan Penelitian", "Output yang ingin dicapai dari rancang bangun sistem")
    goals = [
        ("Digitalisasi", "Mengubah pencatatan timesheet harian menjadi sistem web terpusat."),
        ("Integrasi", "Menghubungkan data lapangan dengan monitoring tagihan vendor."),
        ("Validasi", "Menerapkan geofencing dan QR Code E-Sign untuk menjaga akurasi data."),
        ("Pengujian", "Memastikan fungsi utama berjalan baik melalui Black Box Testing."),
    ]
    for i, (title, body) in enumerate(goals):
        x = 150 + (i % 2) * 820
        y = 270 + (i // 2) * 260
        rounded(d, [x, y, x + 720, y + 190], 30, COLORS["white"], COLORS["line"])
        d.ellipse([x + 42, y + 42, x + 118, y + 118], fill=[COLORS["teal"], COLORS["blue"], COLORS["amber"], COLORS["coral"]][i])
        d.text((x + 65, y + 53), str(i + 1), fill="white", font=F["h3"])
        d.text((x + 150, y + 38), title, fill=COLORS["ink"], font=F["h2"])
        paragraph(d, (x + 150, y + 92), body, F["body"], COLORS["muted"], 500, 8)
    footer(d, 4)
    return im


def slide_5():
    im, d = new_slide("Solusi yang Dibangun", "Sistem E-timesheet dan validasi tagihan vendor berbasis web")
    d.rounded_rectangle([130, 285, 1790, 735], 36, fill="#FFFFFF", outline=COLORS["line"])
    nodes = [
        ("Foreman", "Input timesheet\n+ bukti lapangan", COLORS["teal"]),
        ("SPV", "Verifikasi data\noperasional", COLORS["blue"]),
        ("Manager", "Final approval\n+ validasi PO", COLORS["amber"]),
        ("Output", "PDF/Excel\n+ QR E-Sign", COLORS["coral"]),
    ]
    for i, (title, body, color) in enumerate(nodes):
        x = 205 + i * 410
        d.rounded_rectangle([x, 390, x + 280, 575], 32, fill=color)
        d.text((x + 32, 420), title, fill="white", font=F["h3"])
        paragraph(d, (x + 32, 468), body, F["small"], "white", 220, 6)
        if i < 3:
            d.line([x + 300, 480, x + 385, 480], fill=COLORS["ink"], width=5)
            d.polygon([(x + 385, 480), (x + 360, 466), (x + 360, 494)], fill=COLORS["ink"])
    d.text((170, 805), "Nilai utama:", fill=COLORS["ink"], font=F["h3"])
    paragraph(d, (170, 850), "pengisian real-time, clash validation, auto-calculation jam bersih, approval berjenjang, dan audit trail dokumen.", F["body"], COLORS["muted"], 1510, 8)
    footer(d, 5)
    return im


def slide_6():
    im, d = new_slide("Metode Pengembangan", "Pendekatan Prototype untuk kebutuhan lapangan yang iteratif")
    paste_image(im, MEDIA / "image3.png", (145, 275, 1775, 690), 30, crop=False)
    labels = [
        ("Analisis", "Observasi & wawancara"),
        ("Perencanaan", "UML, ERD, UI"),
        ("Implementasi", "Laravel + MySQL"),
        ("Uji coba", "Black Box Testing"),
        ("Perawatan", "Backup & data master"),
    ]
    for i, (title, body) in enumerate(labels):
        x = 170 + i * 340
        d.text((x, 785), title, fill=COLORS["ink"], font=F["h3"])
        d.text((x, 825), body, fill=COLORS["muted"], font=F["small"])
    footer(d, 6)
    return im


def slide_7():
    im, d = new_slide("Pengguna & Hak Akses", "Role-Based Access Control menjaga integritas proses")
    roles = [
        ("Foreman", "Membuat dan mengubah timesheet harian sesuai aktivitas lapangan.", COLORS["teal"]),
        ("Supervisor", "Memverifikasi laporan dan memantau aktivitas operasional.", COLORS["blue"]),
        ("Manager", "Memberi persetujuan akhir, validasi PO, dan membaca analytics.", COLORS["amber"]),
        ("Vendor", "Memantau unit, operator, dan dokumen pendukung.", COLORS["coral"]),
        ("Developer", "Mengelola akun dan pemeliharaan data pengguna.", "#6B7280"),
    ]
    for i, (title, body, color) in enumerate(roles):
        x = 135 + (i % 3) * 585
        y = 250 + (i // 3) * 285
        rounded(d, [x, y, x + 520, y + 210], 28, COLORS["white"], COLORS["line"])
        d.rounded_rectangle([x + 32, y + 34, x + 112, y + 114], 24, fill=color)
        d.text((x + 61, y + 51), title[0], fill="white", font=F["h3"])
        d.text((x + 138, y + 35), title, fill=COLORS["ink"], font=F["h3"])
        paragraph(d, (x + 138, y + 82), body, F["small"], COLORS["muted"], 325, 7)
    footer(d, 7)
    return im


def slide_8():
    im, d = new_slide("Fitur Utama", "Fitur yang langsung menjawab risiko operasional dan administratif")
    features = [
        ("Geofencing", "Submit hanya valid di area proyek."),
        ("Clash Validation", "Mencegah unit/operator dipakai bersamaan."),
        ("Storing Proof", "Pencatatan breakdown dengan foto bukti."),
        ("Auto-Calculation", "Menghitung jam kerja bersih otomatis."),
        ("Tiered Approval", "Alur Foreman, SPV, Manager."),
        ("QR E-Sign", "Dokumen tercetak punya audit trail."),
    ]
    for i, (title, body) in enumerate(features):
        x = 135 + (i % 3) * 585
        y = 260 + (i // 3) * 270
        accent = [COLORS["teal"], COLORS["blue"], COLORS["amber"], COLORS["coral"], "#6B8E23", "#7B61FF"][i]
        rounded(d, [x, y, x + 515, y + 205], 26, COLORS["white"], COLORS["line"])
        d.rectangle([x, y, x + 515, y + 12], fill=accent)
        d.text((x + 36, y + 38), title, fill=COLORS["ink"], font=F["h3"])
        paragraph(d, (x + 36, y + 92), body, F["body"], COLORS["muted"], 420, 8)
    footer(d, 8)
    return im


def slide_9():
    im, d = new_slide("Desain Sistem", "Pemodelan proses dan struktur data")
    paste_image(im, MEDIA / "image32.png", (125, 245, 830, 890), 24, crop=False)
    paste_image(im, MEDIA / "image49.png", (920, 245, 1790, 690), 24, crop=False)
    d.text((180, 910), "Use Case: interaksi multi-aktor", fill=COLORS["muted"], font=F["small"])
    d.text((980, 735), "ERD: timesheet, detail, alat berat, operator, vendor, PO", fill=COLORS["muted"], font=F["small"])
    paragraph(d, (930, 790), "Arsitektur Laravel MVC memisahkan View, Controller, dan Model sehingga validasi bisnis, akses data, dan antarmuka lebih mudah dipelihara.", F["body"], COLORS["ink"], 780, 8)
    footer(d, 9)
    return im


def slide_10():
    im, d = new_slide("Hasil Implementasi", "Antarmuka sistem berbasis Laravel dan MySQL")
    paste_image(im, MEDIA / "image51.png", (120, 230, 920, 680), 24, crop=True)
    paste_image(im, MEDIA / "image52.png", (1000, 230, 1800, 680), 24, crop=True)
    d.text((140, 710), "Dashboard utama", fill=COLORS["ink"], font=F["h3"])
    d.text((1020, 710), "Input laporan harian", fill=COLORS["ink"], font=F["h3"])
    paragraph(d, (140, 770), "Dashboard memberi ringkasan status dokumen dan statistik jam kerja alat. Form input dipakai Foreman untuk mencatat unit, operator, serta jam operasional.", F["body"], COLORS["muted"], 1540, 8)
    footer(d, 10)
    return im


def slide_11():
    im, d = new_slide("Verifikasi & Analytics", "Dari approval dokumen sampai insight manajemen")
    paste_image(im, MEDIA / "image53.png", (120, 235, 900, 675), 24, crop=True)
    paste_image(im, MEDIA / "image54.png", (1010, 235, 1800, 675), 24, crop=True)
    card(d, (150, 750, 880, 930), "Approval berjenjang", "SPV dan Manager meninjau detail laporan, memberi catatan, lalu menyetujui atau menolak dokumen.", COLORS["blue"])
    card(d, (1035, 750, 1765, 930), "Executive analytics", "Manager membaca tren operasional dan kinerja vendor untuk mendukung keputusan strategis.", COLORS["teal"])
    footer(d, 11)
    return im


def slide_12():
    im, d = new_slide("Pengujian Sistem", "Black Box Testing pada fungsi utama")
    tests = [
        ("Login & role access", "Valid", COLORS["teal"]),
        ("Input timesheet", "Valid", COLORS["teal"]),
        ("Geofencing", "Valid", COLORS["teal"]),
        ("Clash validation", "Valid", COLORS["teal"]),
        ("Approval flow", "Valid", COLORS["teal"]),
        ("Export PDF/Excel", "Valid", COLORS["teal"]),
    ]
    d.rounded_rectangle([150, 250, 1770, 840], 30, fill=COLORS["white"], outline=COLORS["line"])
    for i, (name, status, color) in enumerate(tests):
        y = 310 + i * 78
        d.text((220, y), name, fill=COLORS["ink"], font=F["body_bold"])
        d.rounded_rectangle([1380, y - 5, 1585, y + 42], 20, fill=color)
        d.text((1432, y + 3), status, fill="white", font=F["small"])
        if i < len(tests) - 1:
            d.line([220, y + 60, 1690, y + 60], fill=COLORS["line"], width=2)
    d.text((220, 780), "Hasil:", fill=COLORS["ink"], font=F["h3"])
    d.text((315, 782), "seluruh fungsi utama terverifikasi valid dan berjalan dengan baik.", fill=COLORS["muted"], font=F["body"])
    footer(d, 12)
    return im


def slide_13():
    im, d = new_slide("Kesimpulan", "Sistem menjawab kebutuhan digitalisasi timesheet alat berat")
    conclusions = [
        "Sistem dirancang dengan UML dan ERD untuk memodelkan proses multi-aktor dan struktur data.",
        "Aplikasi berhasil dibangun menggunakan PHP, Laravel, MySQL, geofencing, dan QR Token.",
        "Pengujian Black Box menunjukkan fungsi utama seperti input, approval, dan export berjalan valid.",
    ]
    for i, text in enumerate(conclusions):
        y = 260 + i * 175
        d.ellipse([170, y, 245, y + 75], fill=[COLORS["teal"], COLORS["blue"], COLORS["amber"]][i])
        d.text((196, y + 16), str(i + 1), fill="white", font=F["h3"])
        paragraph(d, (285, y + 8), text, F["h3"], COLORS["ink"], 1350, 8)
    d.rounded_rectangle([170, 810, 1750, 930], 28, fill="#EAF8F5")
    d.text((215, 840), "Pengembangan lanjut:", fill=COLORS["teal"], font=F["body_bold"])
    d.text((475, 840), "aplikasi mobile, integrasi IoT GPS/hour meter, dan tanda tangan elektronik tersertifikasi.", fill=COLORS["ink"], font=F["body"])
    footer(d, 13)
    return im


def slide_14():
    im, d = new_slide(dark=True)
    d.text((110, 180), "Terima Kasih", fill=COLORS["white"], font=F["hero"])
    paragraph(d, (114, 300), "Diskusi dan tanya jawab", F["h2"], COLORS["mint"], 1000, 8)
    d.rounded_rectangle([112, 470, 1060, 690], 32, fill="#17343A")
    paragraph(d, (160, 520), "Rancang Bangun Sistem E-timesheet dan Validasi Tagihan Sewa Alat Berat Vendor", F["h3"], COLORS["white"], 820, 8)
    d.text((160, 625), "Candra Wahyu Perdana · Universitas Brawijaya", fill="#B8C7C9", font=F["small"])
    paste_image(im, MEDIA / "image30.png", (1265, 210, 1715, 660), 34, crop=True)
    return im


def save_slides():
    if SLIDE_DIR.exists():
        shutil.rmtree(SLIDE_DIR)
    SLIDE_DIR.mkdir(parents=True)
    slides = [
        slide_1(),
        slide_2(),
        slide_3(),
        slide_4(),
        slide_5(),
        slide_6(),
        slide_7(),
        slide_8(),
        slide_9(),
        slide_10(),
        slide_11(),
        slide_12(),
        slide_13(),
        slide_14(),
    ]
    for idx, im in enumerate(slides, 1):
        im.save(SLIDE_DIR / f"slide{idx}.png", quality=95)
    return len(slides)


def xml_rels_root():
    return """<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="ppt/presentation.xml"/>
</Relationships>"""


def content_types(n):
    overrides = "\n".join(
        f'  <Override PartName="/ppt/slides/slide{i}.xml" ContentType="application/vnd.openxmlformats-officedocument.presentationml.slide+xml"/>'
        for i in range(1, n + 1)
    )
    return f"""<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">
  <Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>
  <Default Extension="xml" ContentType="application/xml"/>
  <Default Extension="png" ContentType="image/png"/>
  <Override PartName="/docProps/core.xml" ContentType="application/vnd.openxmlformats-package.core-properties+xml"/>
  <Override PartName="/docProps/app.xml" ContentType="application/vnd.openxmlformats-officedocument.extended-properties+xml"/>
  <Override PartName="/ppt/presentation.xml" ContentType="application/vnd.openxmlformats-officedocument.presentationml.presentation.main+xml"/>
  <Override PartName="/ppt/slideMasters/slideMaster1.xml" ContentType="application/vnd.openxmlformats-officedocument.presentationml.slideMaster+xml"/>
  <Override PartName="/ppt/slideLayouts/slideLayout1.xml" ContentType="application/vnd.openxmlformats-officedocument.presentationml.slideLayout+xml"/>
  <Override PartName="/ppt/theme/theme1.xml" ContentType="application/vnd.openxmlformats-officedocument.theme+xml"/>
{overrides}
</Types>"""


def presentation_xml(n):
    sld_ids = "\n".join(
        f'    <p:sldId id="{255 + i}" r:id="rId{i + 1}"/>' for i in range(1, n + 1)
    )
    return f"""<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<p:presentation xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships" xmlns:p="http://schemas.openxmlformats.org/presentationml/2006/main">
  <p:sldMasterIdLst><p:sldMasterId id="2147483648" r:id="rId1"/></p:sldMasterIdLst>
  <p:sldIdLst>
{sld_ids}
  </p:sldIdLst>
  <p:sldSz cx="{EMU_W}" cy="{EMU_H}" type="wide"/>
  <p:notesSz cx="6858000" cy="9144000"/>
</p:presentation>"""


def presentation_rels(n):
    rels = ['  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/slideMaster" Target="slideMasters/slideMaster1.xml"/>']
    for i in range(1, n + 1):
        rels.append(f'  <Relationship Id="rId{i + 1}" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/slide" Target="slides/slide{i}.xml"/>')
    rels.append(f'  <Relationship Id="rId{n + 2}" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/theme" Target="theme/theme1.xml"/>')
    return "<?xml version=\"1.0\" encoding=\"UTF-8\" standalone=\"yes\"?>\n<Relationships xmlns=\"http://schemas.openxmlformats.org/package/2006/relationships\">\n" + "\n".join(rels) + "\n</Relationships>"


def slide_xml(idx):
    name = escape(f"Slide {idx}")
    return f"""<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<p:sld xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships" xmlns:p="http://schemas.openxmlformats.org/presentationml/2006/main">
  <p:cSld name="{name}">
    <p:spTree>
      <p:nvGrpSpPr><p:cNvPr id="1" name=""/><p:cNvGrpSpPr/><p:nvPr/></p:nvGrpSpPr>
      <p:grpSpPr><a:xfrm><a:off x="0" y="0"/><a:ext cx="0" cy="0"/><a:chOff x="0" y="0"/><a:chExt cx="0" cy="0"/></a:xfrm></p:grpSpPr>
      <p:pic>
        <p:nvPicPr><p:cNvPr id="2" name="slide{idx}.png"/><p:cNvPicPr><a:picLocks noChangeAspect="1"/></p:cNvPicPr><p:nvPr/></p:nvPicPr>
        <p:blipFill><a:blip r:embed="rId1"/><a:stretch><a:fillRect/></a:stretch></p:blipFill>
        <p:spPr><a:xfrm><a:off x="0" y="0"/><a:ext cx="{EMU_W}" cy="{EMU_H}"/></a:xfrm><a:prstGeom prst="rect"><a:avLst/></a:prstGeom></p:spPr>
      </p:pic>
    </p:spTree>
  </p:cSld>
  <p:clrMapOvr><a:masterClrMapping/></p:clrMapOvr>
</p:sld>"""


def slide_rels(idx):
    return f"""<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/image" Target="../media/slide{idx}.png"/>
</Relationships>"""


def master_xml():
    return """<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<p:sldMaster xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships" xmlns:p="http://schemas.openxmlformats.org/presentationml/2006/main">
  <p:cSld><p:spTree><p:nvGrpSpPr><p:cNvPr id="1" name=""/><p:cNvGrpSpPr/><p:nvPr/></p:nvGrpSpPr><p:grpSpPr><a:xfrm><a:off x="0" y="0"/><a:ext cx="0" cy="0"/><a:chOff x="0" y="0"/><a:chExt cx="0" cy="0"/></a:xfrm></p:grpSpPr></p:spTree></p:cSld>
  <p:clrMap bg1="lt1" tx1="dk1" bg2="lt2" tx2="dk2" accent1="accent1" accent2="accent2" accent3="accent3" accent4="accent4" accent5="accent5" accent6="accent6" hlink="hlink" folHlink="folHlink"/>
  <p:sldLayoutIdLst><p:sldLayoutId id="2147483649" r:id="rId1"/></p:sldLayoutIdLst>
  <p:txStyles><p:titleStyle/><p:bodyStyle/><p:otherStyle/></p:txStyles>
</p:sldMaster>"""


def master_rels():
    return """<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/slideLayout" Target="../slideLayouts/slideLayout1.xml"/>
  <Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/theme" Target="../theme/theme1.xml"/>
</Relationships>"""


def layout_xml():
    return """<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<p:sldLayout xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships" xmlns:p="http://schemas.openxmlformats.org/presentationml/2006/main" type="blank" preserve="1">
  <p:cSld name="Blank"><p:spTree><p:nvGrpSpPr><p:cNvPr id="1" name=""/><p:cNvGrpSpPr/><p:nvPr/></p:nvGrpSpPr><p:grpSpPr><a:xfrm><a:off x="0" y="0"/><a:ext cx="0" cy="0"/><a:chOff x="0" y="0"/><a:chExt cx="0" cy="0"/></a:xfrm></p:grpSpPr></p:spTree></p:cSld>
  <p:clrMapOvr><a:masterClrMapping/></p:clrMapOvr>
</p:sldLayout>"""


def layout_rels():
    return """<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/slideMaster" Target="../slideMasters/slideMaster1.xml"/>
</Relationships>"""


def theme_xml():
    return """<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<a:theme xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main" name="Modern Timesheet">
  <a:themeElements>
    <a:clrScheme name="Modern">
      <a:dk1><a:srgbClr val="17212B"/></a:dk1><a:lt1><a:srgbClr val="FFFFFF"/></a:lt1>
      <a:dk2><a:srgbClr val="102027"/></a:dk2><a:lt2><a:srgbClr val="F7F8F6"/></a:lt2>
      <a:accent1><a:srgbClr val="008E89"/></a:accent1><a:accent2><a:srgbClr val="F6A623"/></a:accent2>
      <a:accent3><a:srgbClr val="E85D75"/></a:accent3><a:accent4><a:srgbClr val="375C9D"/></a:accent4>
      <a:accent5><a:srgbClr val="C9F3EA"/></a:accent5><a:accent6><a:srgbClr val="697586"/></a:accent6>
      <a:hlink><a:srgbClr val="008E89"/></a:hlink><a:folHlink><a:srgbClr val="375C9D"/></a:folHlink>
    </a:clrScheme>
    <a:fontScheme name="Segoe UI"><a:majorFont><a:latin typeface="Segoe UI"/></a:majorFont><a:minorFont><a:latin typeface="Segoe UI"/></a:minorFont></a:fontScheme>
    <a:fmtScheme name="Default"><a:fillStyleLst><a:solidFill><a:schemeClr val="phClr"/></a:solidFill></a:fillStyleLst><a:lnStyleLst><a:ln w="6350"><a:solidFill><a:schemeClr val="phClr"/></a:solidFill></a:ln></a:lnStyleLst><a:effectStyleLst><a:effectStyle><a:effectLst/></a:effectStyle></a:effectStyleLst><a:bgFillStyleLst><a:solidFill><a:schemeClr val="phClr"/></a:solidFill></a:bgFillStyleLst></a:fmtScheme>
  </a:themeElements>
</a:theme>"""


def app_xml(n):
    return f"""<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Properties xmlns="http://schemas.openxmlformats.org/officeDocument/2006/extended-properties" xmlns:vt="http://schemas.openxmlformats.org/officeDocument/2006/docPropsVTypes">
  <Application>Codex</Application><PresentationFormat>On-screen Show (16:9)</PresentationFormat><Slides>{n}</Slides>
</Properties>"""


def core_xml():
    return """<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<cp:coreProperties xmlns:cp="http://schemas.openxmlformats.org/package/2006/metadata/core-properties" xmlns:dc="http://purl.org/dc/elements/1.1/" xmlns:dcterms="http://purl.org/dc/terms/" xmlns:dcmitype="http://purl.org/dc/dcmitype/" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance">
  <dc:title>PPT E-Timesheet dan Validasi Tagihan</dc:title>
  <dc:creator>Codex</dc:creator>
  <cp:lastModifiedBy>Codex</cp:lastModifiedBy>
  <dcterms:created xsi:type="dcterms:W3CDTF">2026-05-02T00:00:00Z</dcterms:created>
  <dcterms:modified xsi:type="dcterms:W3CDTF">2026-05-02T00:00:00Z</dcterms:modified>
</cp:coreProperties>"""


def build_pptx(n):
    if PPTX_PATH.exists():
        PPTX_PATH.unlink()
    with zipfile.ZipFile(PPTX_PATH, "w", zipfile.ZIP_DEFLATED) as z:
        z.writestr("[Content_Types].xml", content_types(n))
        z.writestr("_rels/.rels", xml_rels_root())
        z.writestr("docProps/app.xml", app_xml(n))
        z.writestr("docProps/core.xml", core_xml())
        z.writestr("ppt/presentation.xml", presentation_xml(n))
        z.writestr("ppt/_rels/presentation.xml.rels", presentation_rels(n))
        z.writestr("ppt/slideMasters/slideMaster1.xml", master_xml())
        z.writestr("ppt/slideMasters/_rels/slideMaster1.xml.rels", master_rels())
        z.writestr("ppt/slideLayouts/slideLayout1.xml", layout_xml())
        z.writestr("ppt/slideLayouts/_rels/slideLayout1.xml.rels", layout_rels())
        z.writestr("ppt/theme/theme1.xml", theme_xml())
        for i in range(1, n + 1):
            z.writestr(f"ppt/slides/slide{i}.xml", slide_xml(i))
            z.writestr(f"ppt/slides/_rels/slide{i}.xml.rels", slide_rels(i))
            z.write(SLIDE_DIR / f"slide{i}.png", f"ppt/media/slide{i}.png")


def main():
    missing = [p for p in ["image3.png", "image30.png", "image31.png", "image32.png", "image49.png", "image51.png", "image52.png", "image53.png", "image54.png"] if not (MEDIA / p).exists()]
    if missing:
        raise SystemExit(f"Missing media files: {missing}")
    count = save_slides()
    build_pptx(count)
    print(PPTX_PATH)
    print(f"slides={count}")


if __name__ == "__main__":
    main()

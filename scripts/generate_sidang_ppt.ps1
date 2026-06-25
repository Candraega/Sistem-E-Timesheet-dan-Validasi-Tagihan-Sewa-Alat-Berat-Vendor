$ErrorActionPreference = 'Stop'

$root = 'D:\TUGAS-AKHIR\ta-timesheet-kpi'
$outputPath = Join-Path $root 'PPT_Sidang_Tugas_Akhir_Candra_Wahyu_Perdana.pptx'
$logoPath = Join-Path $root 'public\image\logo-kpi.png'
$imgField = Join-Path $root 'tmp_docx_media\image25.png'
$imgManual = Join-Path $root 'tmp_docx_media\image26.png'
$imgUseCase = Join-Path $root 'tmp_docx_media\image27.png'

$ppLayoutTitle = 1
$ppLayoutText = 2
$ppLayoutBlank = 12
$msoTrue = -1
$msoFalse = 0
$msoTextOrientationHorizontal = 1
$msoShapeRectangle = 1
$msoShapeRoundedRectangle = 5
$msoShapeChevron = 52
$msoShapePentagon = 51
$msoShapeLine = 9
$ppAlignLeft = 1
$ppAlignCenter = 2
$ppAlignJustify = 4

function Set-Fill {
    param($shape, [int]$rgb, [double]$transparency = 0)
    $shape.Fill.Visible = $msoTrue
    $shape.Fill.ForeColor.RGB = $rgb
    $shape.Fill.Transparency = $transparency
    $shape.Line.Visible = $msoFalse
}

function Set-Line {
    param($shape, [int]$rgb, [double]$weight = 1.5)
    $shape.Line.Visible = $msoTrue
    $shape.Line.ForeColor.RGB = $rgb
    $shape.Line.Weight = $weight
}

function Set-TextStyle {
    param(
        $textRange,
        [string]$fontName = 'Aptos',
        [int]$fontSize = 20,
        [int]$rgb = 0x1F2937,
        [int]$bold = 0,
        [int]$alignment = $ppAlignLeft
    )
    $textRange.Font.Name = $fontName
    $textRange.Font.Size = $fontSize
    $textRange.Font.Color.RGB = $rgb
    $textRange.Font.Bold = $bold
    $textRange.ParagraphFormat.Alignment = $alignment
}

function Add-Title {
    param($slide, [string]$title)
    $tb = $slide.Shapes.AddTextbox($msoTextOrientationHorizontal, 0.45 * 72, 0.30 * 72, 12.0 * 72, 0.6 * 72)
    $tb.TextFrame.TextRange.Text = $title
    Set-TextStyle -textRange $tb.TextFrame.TextRange -fontName 'Aptos Display' -fontSize 26 -rgb 0x0F172A -bold $msoTrue
    return $tb
}

function Add-SubtitleBar {
    param($slide, [string]$text)
    $bar = $slide.Shapes.AddShape($msoShapeRoundedRectangle, 0.45 * 72, 0.95 * 72, 3.3 * 72, 0.38 * 72)
    Set-Fill -shape $bar -rgb 0xD97706
    $bar.TextFrame.TextRange.Text = $text
    Set-TextStyle -textRange $bar.TextFrame.TextRange -fontName 'Aptos' -fontSize 12 -rgb 0xFFFFFF -bold $msoTrue -alignment $ppAlignCenter
}

function Add-BulletCard {
    param($slide, [double]$left, [double]$top, [double]$width, [double]$height, [string[]]$bullets)
    $card = $slide.Shapes.AddShape($msoShapeRoundedRectangle, $left * 72, $top * 72, $width * 72, $height * 72)
    Set-Fill -shape $card -rgb 0xF8FAFC
    Set-Line -shape $card -rgb 0xCBD5E1 -weight 1
    $card.TextFrame.MarginLeft = 10
    $card.TextFrame.MarginRight = 10
    $card.TextFrame.MarginTop = 8
    $card.TextFrame.MarginBottom = 8
    $text = [string]::Join("`r", ($bullets | ForEach-Object { [char]0x2022 + ' ' + $_ }))
    $card.TextFrame.TextRange.Text = $text
    Set-TextStyle -textRange $card.TextFrame.TextRange -fontName 'Aptos' -fontSize 16 -rgb 0x1F2937
    return $card
}

function Add-Label {
    param($slide, [double]$left, [double]$top, [double]$width, [double]$height, [string]$text, [int]$fillRgb, [int]$textRgb = 0xFFFFFF)
    $shape = $slide.Shapes.AddShape($msoShapeRoundedRectangle, $left * 72, $top * 72, $width * 72, $height * 72)
    Set-Fill -shape $shape -rgb $fillRgb
    $shape.TextFrame.TextRange.Text = $text
    Set-TextStyle -textRange $shape.TextFrame.TextRange -fontName 'Aptos' -fontSize 14 -rgb $textRgb -bold $msoTrue -alignment $ppAlignCenter
    return $shape
}

function Add-SectionHeader {
    param($slide, [double]$left, [double]$top, [double]$width, [string]$text)
    $tb = $slide.Shapes.AddTextbox($msoTextOrientationHorizontal, $left * 72, $top * 72, $width * 72, 0.35 * 72)
    $tb.TextFrame.TextRange.Text = $text
    Set-TextStyle -textRange $tb.TextFrame.TextRange -fontName 'Aptos Display' -fontSize 18 -rgb 0x0F172A -bold $msoTrue
    return $tb
}

function Add-Footer {
    param($slide, [string]$text = 'Sidang Tugas Akhir - Candra Wahyu Perdana')
    $line = $slide.Shapes.AddLine(0.45 * 72, 7.10 * 72, 12.85 * 72, 7.10 * 72)
    Set-Line -shape $line -rgb 0xCBD5E1 -weight 1
    $tb = $slide.Shapes.AddTextbox($msoTextOrientationHorizontal, 0.45 * 72, 7.12 * 72, 5.5 * 72, 0.25 * 72)
    $tb.TextFrame.TextRange.Text = $text
    Set-TextStyle -textRange $tb.TextFrame.TextRange -fontName 'Aptos' -fontSize 9 -rgb 0x64748B
}

function Add-Background {
    param($slide)
    $slide.FollowMasterBackground = $msoFalse
    $slide.Background.Fill.Visible = $msoTrue
    $slide.Background.Fill.ForeColor.RGB = 0xFFFFFF
}

function Add-ImageFit {
    param($slide, [string]$path, [double]$left, [double]$top, [double]$maxWidth, [double]$maxHeight)
    if (-not (Test-Path $path)) { return $null }
    $pic = $slide.Shapes.AddPicture($path, $msoFalse, $msoTrue, $left * 72, $top * 72, -1, -1)
    $ratioW = ($maxWidth * 72) / $pic.Width
    $ratioH = ($maxHeight * 72) / $pic.Height
    $ratio = [Math]::Min($ratioW, $ratioH)
    $pic.Width = $pic.Width * $ratio
    $pic.Height = $pic.Height * $ratio
    $pic.Left = $left * 72 + (($maxWidth * 72) - $pic.Width) / 2
    $pic.Top = $top * 72 + (($maxHeight * 72) - $pic.Height) / 2
    return $pic
}

function Add-NoteText {
    param($slide, [double]$left, [double]$top, [double]$width, [string]$text, [int]$fontSize = 12)
    $tb = $slide.Shapes.AddTextbox($msoTextOrientationHorizontal, $left * 72, $top * 72, $width * 72, 0.4 * 72)
    $tb.TextFrame.TextRange.Text = $text
    Set-TextStyle -textRange $tb.TextFrame.TextRange -fontName 'Aptos' -fontSize $fontSize -rgb 0x475569
    return $tb
}

$ppt = $null
$presentation = $null

try {
    $ppt = New-Object -ComObject PowerPoint.Application
    $ppt.Visible = $msoTrue
    try { $ppt.DisplayAlerts = 1 } catch {}
    $presentation = $ppt.Presentations.Add()
    $presentation.PageSetup.SlideSize = 1

    # Slide 1 - Cover
    $slide = $presentation.Slides.Add(1, $ppLayoutBlank)
    Add-Background $slide
    $band = $slide.Shapes.AddShape($msoShapeRectangle, 0, 0, 13.333 * 72, 1.2 * 72)
    Set-Fill -shape $band -rgb 0x0F3D5E
    if (Test-Path $logoPath) {
        $logo = $slide.Shapes.AddPicture($logoPath, $msoFalse, $msoTrue, 10.9 * 72, 0.18 * 72, -1, -1)
        $logo.Width = 1.6 * 72
        $logo.Height = 0.8 * 72
    }
    $title = $slide.Shapes.AddTextbox($msoTextOrientationHorizontal, 0.8 * 72, 1.55 * 72, 8.5 * 72, 1.8 * 72)
    $title.TextFrame.TextRange.Text = "Rancang Bangun Sistem E-timesheet dan Validasi Tagihan Sewa Alat Berat Vendor"
    Set-TextStyle -textRange $title.TextFrame.TextRange -fontName 'Aptos Display' -fontSize 25 -rgb 0x0F172A -bold $msoTrue
    $sub = $slide.Shapes.AddTextbox($msoTextOrientationHorizontal, 0.8 * 72, 3.2 * 72, 7.6 * 72, 0.45 * 72)
    $sub.TextFrame.TextRange.Text = "Studi Kasus: PT Krakatau Pipe Industries"
    Set-TextStyle -textRange $sub.TextFrame.TextRange -fontName 'Aptos' -fontSize 18 -rgb 0xB45309 -bold $msoTrue
    $identity = $slide.Shapes.AddShape($msoShapeRoundedRectangle, 0.8 * 72, 4.05 * 72, 5.2 * 72, 1.55 * 72)
    Set-Fill -shape $identity -rgb 0xEFF6FF
    Set-Line -shape $identity -rgb 0xBFDBFE -weight 1
    $identity.TextFrame.TextRange.Text = "Disusun oleh:`rCandra Wahyu Perdana`rNIM 233140701111043`rD3 Teknologi Informasi - Universitas Brawijaya"
    Set-TextStyle -textRange $identity.TextFrame.TextRange -fontName 'Aptos' -fontSize 16 -rgb 0x1E3A8A
    $accent = $slide.Shapes.AddShape($msoShapeRoundedRectangle, 6.9 * 72, 1.65 * 72, 5.55 * 72, 4.8 * 72)
    Set-Fill -shape $accent -rgb 0xF8FAFC
    Set-Line -shape $accent -rgb 0xCBD5E1 -weight 1
    Add-ImageFit -slide $slide -path $imgField -left 7.1 -top 1.9 -maxWidth 5.15 -maxHeight 4.3 | Out-Null
    Add-NoteText -slide $slide -left 7.15 -top 6.15 -width 5.0 -text 'Objek penelitian: pengelolaan operasional alat berat vendor di PT KPI.'

    # Slide 2 - Latar Belakang
    $slide = $presentation.Slides.Add(2, $ppLayoutBlank)
    Add-Background $slide
    Add-Title $slide 'Latar Belakang'
    Add-SubtitleBar $slide 'Permasalahan Utama'
    Add-BulletCard $slide 0.55 1.45 6.2 4.95 @(
        'Pencatatan timesheet alat berat vendor masih berbasis formulir kertas dan rekap manual.',
        'Sering terjadi salah tulis jam kerja, typo nomor PO, serta keterlambatan rekapitulasi tagihan.',
        'Pengisian tidak selalu real-time di lokasi kerja sehingga membuka celah ketidaksesuaian data.',
        'Diperlukan sistem digital yang mampu memvalidasi operasional sekaligus mendukung proses penagihan.'
    ) | Out-Null
    Add-ImageFit -slide $slide -path $imgManual -left 7.1 -top 1.45 -maxWidth 5.7 -maxHeight 3.8 | Out-Null
    Add-NoteText -slide $slide -left 7.2 -top 5.35 -width 5.1 -text 'Contoh bukti fisik daily timesheet manual yang menjadi sumber masalah administrasi.'
    Add-Label $slide 7.2 5.95 2.2 0.4 'Dampak Bisnis' 0x0F3D5E | Out-Null
    Add-BulletCard $slide 7.1 6.35 5.1 0.65 @(
        'Risiko overbilling, dokumen hilang, dan proses approval lambat.'
    ) | Out-Null
    Add-Footer $slide

    # Slide 3 - Rumusan dan Tujuan
    $slide = $presentation.Slides.Add(3, $ppLayoutBlank)
    Add-Background $slide
    Add-Title $slide 'Rumusan Masalah dan Tujuan'
    Add-SectionHeader $slide 0.55 1.2 5.5 'Rumusan Masalah' | Out-Null
    Add-BulletCard $slide 0.55 1.55 5.8 4.1 @(
        'Bagaimana merancang sistem monitoring dan validasi tagihan sewa alat berat vendor berbasis web di PT KPI?',
        'Bagaimana mengintegrasikan data timesheet lapangan dengan proses billing dan validasi lokasi geofencing?',
        'Bagaimana memastikan seluruh fungsi dan fitur keamanan sistem berjalan sesuai kebutuhan pengguna?'
    ) | Out-Null
    Add-SectionHeader $slide 6.75 1.2 5.5 'Tujuan Penelitian' | Out-Null
    Add-BulletCard $slide 6.75 1.55 5.85 4.1 @(
        'Membangun sistem E-timesheet terintegrasi untuk digitalisasi operasional alat berat.',
        'Menerapkan geofencing, validasi PO, dan QR Code E-Sign untuk akurasi serta keamanan dokumen.',
        'Menguji sistem dengan Black Box Testing agar seluruh fitur berfungsi optimal.'
    ) | Out-Null
    Add-Label $slide 0.55 6.05 2.4 0.42 'Output Penelitian' 0xD97706 | Out-Null
    Add-NoteText -slide $slide -left 0.65 -top 6.55 -width 11.8 -text 'Hasil akhirnya adalah sistem web Laravel + MySQL yang mendukung input timesheet, approval berjenjang, monitoring, dan validasi invoice.'
    Add-Footer $slide

    # Slide 4 - Batasan dan Manfaat
    $slide = $presentation.Slides.Add(4, $ppLayoutBlank)
    Add-Background $slide
    Add-Title $slide 'Batasan Masalah dan Manfaat'
    Add-SectionHeader $slide 0.55 1.2 5.5 'Batasan Masalah' | Out-Null
    Add-BulletCard $slide 0.55 1.55 5.9 4.9 @(
        'Fokus pada pencatatan, verifikasi, approval, dan pelaporan timesheet alat berat berbasis web.',
        'Pengguna inti: Foreman, Supervisor, Manager; data meliputi unit, operator, vendor, storing, dan PO.',
        'Validasi finansial dibatasi pada verifikasi nomor PO, bukan proses pembayaran.',
        'Keamanan dokumen menggunakan QR Code E-Sign; output laporan berupa PDF dan Excel.'
    ) | Out-Null
    Add-SectionHeader $slide 6.75 1.2 5.0 'Manfaat' | Out-Null
    Add-BulletCard $slide 6.75 1.55 5.75 4.9 @(
        'Staff logistik lebih mudah merekap data tanpa input ulang dari kertas.',
        'Manajemen memperoleh data operasional yang lebih akurat untuk mencegah overbilling.',
        'Vendor mendapatkan transparansi aktivitas unit dan dasar tagihan yang lebih jelas.',
        'Institusi pendidikan memperoleh contoh implementasi solusi digital berbasis kebutuhan industri.'
    ) | Out-Null
    Add-Footer $slide

    # Slide 5 - Metodologi
    $slide = $presentation.Slides.Add(5, $ppLayoutBlank)
    Add-Background $slide
    Add-Title $slide 'Metode Penyelesaian'
    Add-SubtitleBar $slide 'Prototype'
    $steps = @(
        @{L=0.65; T=2.0; W=2.0; H=0.8; C=0x0F3D5E; X='Analisis'; D='Identifikasi masalah dan kebutuhan pengguna'},
        @{L=2.9; T=2.0; W=2.0; H=0.8; C=0x2563EB; X='Prototype'; D='Rancang alur sistem dan antarmuka awal'},
        @{L=5.15; T=2.0; W=2.0; H=0.8; C=0x0EA5E9; X='Evaluasi'; D='Validasi rancangan bersama pengguna'},
        @{L=7.4; T=2.0; W=2.0; H=0.8; C=0x10B981; X='Implementasi'; D='Pembangunan sistem dengan Laravel + MySQL'},
        @{L=9.65; T=2.0; W=2.0; H=0.8; C=0xD97706; X='Pengujian'; D='Black Box Testing seluruh fungsi utama'}
    )
    foreach ($step in $steps) {
        Add-Label $slide $step.L $step.T $step.W $step.H $step.X $step.C | Out-Null
        Add-NoteText -slide $slide -left ($step.L + 0.05) -top 2.92 -width 1.9 -text $step.D -fontSize 11 | Out-Null
    }
    for ($i = 0; $i -lt 4; $i++) {
        $arrow = $slide.Shapes.AddShape($msoShapeChevron, (2.45 + ($i * 2.25)) * 72, 2.18 * 72, 0.35 * 72, 0.42 * 72)
        Set-Fill -shape $arrow -rgb 0xCBD5E1
    }
    Add-BulletCard $slide 0.8 4.2 5.1 1.8 @(
        'Pengambilan data melalui observasi lapangan dan wawancara di PT KPI.',
        'Perancangan sistem divisualisasikan dengan UML dan ERD.'
    ) | Out-Null
    Add-BulletCard $slide 6.25 4.2 5.3 1.8 @(
        'Perangkat lunak utama: Laravel, MySQL, Laragon, VS Code, Figma, dan Draw.io.',
        'Periode penelitian: November 2025 sampai April 2026.'
    ) | Out-Null
    Add-Footer $slide

    # Slide 6 - Users and features
    $slide = $presentation.Slides.Add(6, $ppLayoutBlank)
    Add-Background $slide
    Add-Title $slide 'Aktor dan Fitur Utama Sistem'
    Add-SectionHeader $slide 0.55 1.2 5.5 'Aktor Sistem' | Out-Null
    Add-BulletCard $slide 0.55 1.55 5.7 4.7 @(
        'Foreman: input, ubah, lihat, dan hapus timesheet operasional harian.',
        'Supervisor: verifikasi pengajuan, memantau aktivitas, dan kelola data master unit.',
        'Manager: final approval, validasi purchase order, serta monitoring dashboard analitik.',
        'Vendor: memantau unit, operator, dan dokumen pendukung terkait alat miliknya.',
        'Developer/Admin: kelola akun dan hak akses pengguna.'
    ) | Out-Null
    Add-SectionHeader $slide 6.7 1.2 5.5 'Fitur Kunci' | Out-Null
    Add-BulletCard $slide 6.7 1.55 5.8 4.7 @(
        'Login berbasis role untuk seluruh pengguna.',
        'Input timesheet dengan validasi GPS/geofencing dan pencegahan bentrok unit.',
        'Approval berjenjang: Pending SPV, Pending Manager, Approve/Reject.',
        'Validasi nomor PO dan ekspor rekap PDF/Excel.',
        'QR Token / E-Sign pada dokumen hasil final approval.'
    ) | Out-Null
    Add-Footer $slide

    # Slide 7 - Rancangan Sistem
    $slide = $presentation.Slides.Add(7, $ppLayoutBlank)
    Add-Background $slide
    Add-Title $slide 'Rancangan Sistem'
    Add-SubtitleBar $slide 'Use Case dan Alur Proses'
    Add-ImageFit -slide $slide -path $imgUseCase -left 0.55 -top 1.45 -maxWidth 5.8 -maxHeight 5.3 | Out-Null
    Add-BulletCard $slide 6.7 1.55 5.55 4.9 @(
        'Autentikasi menjadi pintu masuk seluruh role pengguna.',
        'Foreman mengirim timesheet harian lengkap dengan jam kerja, alat, operator, dan lokasi.',
        'Supervisor melakukan verifikasi serta memberi catatan apabila perlu revisi.',
        'Manager melakukan final approval, validasi PO, lalu sistem membangkitkan QR Token untuk dokumen akhir.',
        'Dashboard monitoring mendukung pemantauan status dokumen dan performa operasional.'
    ) | Out-Null
    Add-Footer $slide

    # Slide 8 - Implementasi
    $slide = $presentation.Slides.Add(8, $ppLayoutBlank)
    Add-Background $slide
    Add-Title $slide 'Implementasi Sistem'
    Add-SectionHeader $slide 0.55 1.2 4.0 'Stack Teknologi' | Out-Null
    Add-BulletCard $slide 0.55 1.55 3.9 4.55 @(
        'Backend: PHP Laravel',
        'Database: MySQL',
        'Arsitektur: MVC',
        'Keamanan dokumen: QR Token / E-Sign',
        'Validasi lokasi: Location Based Service (LBS)'
    ) | Out-Null
    Add-SectionHeader $slide 4.75 1.2 4.0 'Modul Implementasi' | Out-Null
    Add-BulletCard $slide 4.75 1.55 4.0 4.55 @(
        'Halaman Login untuk autentikasi.',
        'Dashboard utama untuk ringkasan status dokumen dan statistik jam kerja.',
        'Input timesheet harian oleh Foreman.',
        'Verifikasi dan approval oleh SPV serta Manager.',
        'Executive analytics untuk monitoring kinerja vendor.'
    ) | Out-Null
    Add-SectionHeader $slide 9.0 1.2 3.2 'Nilai Tambah' | Out-Null
    Add-BulletCard $slide 9.0 1.55 3.3 4.55 @(
        'Menggantikan proses manual.',
        'Meningkatkan akurasi data lapangan.',
        'Mempercepat approval dan validasi billing.',
        'Meningkatkan transparansi dokumen vendor.'
    ) | Out-Null
    Add-Footer $slide

    # Slide 9 - Testing
    $slide = $presentation.Slides.Add(9, $ppLayoutBlank)
    Add-Background $slide
    Add-Title $slide 'Hasil Pengujian'
    Add-SubtitleBar $slide 'Black Box Testing'
    Add-BulletCard $slide 0.55 1.55 5.7 4.5 @(
        'Metode pengujian yang digunakan adalah Black Box Testing.',
        'Fokus pengujian: autentikasi login, validasi login gagal, input timesheet, verifikasi SPV, final approval + generate QR, reject dokumen, dan kelola data master.',
        'Seluruh skenario pada Tabel 4.7 memperoleh hasil Valid.'
    ) | Out-Null
    $metric1 = Add-Label $slide 6.9 1.9 2.1 1.2 '7' 0x0F3D5E
    $metric1.TextFrame.TextRange.Text = "7`rSkenario"
    Set-TextStyle -textRange $metric1.TextFrame.TextRange -fontName 'Aptos Display' -fontSize 20 -rgb 0xFFFFFF -bold $msoTrue -alignment $ppAlignCenter
    $metric2 = Add-Label $slide 9.25 1.9 2.1 1.2 '100%' 0x10B981
    $metric2.TextFrame.TextRange.Text = "100%`rValid"
    Set-TextStyle -textRange $metric2.TextFrame.TextRange -fontName 'Aptos Display' -fontSize 20 -rgb 0xFFFFFF -bold $msoTrue -alignment $ppAlignCenter
    Add-BulletCard $slide 6.75 3.55 5.55 2.5 @(
        'Sistem berhasil mengarahkan user sesuai role setelah login.',
        'Data timesheet tersimpan dengan status yang tepat pada alur approval.',
        'Export PDF menampilkan QR Token sebagai autentikasi dokumen.'
    ) | Out-Null
    Add-Footer $slide

    # Slide 10 - Kesimpulan
    $slide = $presentation.Slides.Add(10, $ppLayoutBlank)
    Add-Background $slide
    Add-Title $slide 'Kesimpulan dan Saran'
    Add-SectionHeader $slide 0.55 1.2 5.0 'Kesimpulan' | Out-Null
    Add-BulletCard $slide 0.55 1.55 5.85 4.9 @(
        'Sistem E-timesheet berhasil dirancang menggunakan pendekatan berorientasi objek dengan UML dan ERD.',
        'Implementasi Laravel + MySQL mampu mendukung digitalisasi timesheet, approval berjenjang, validasi PO, geofencing, dan QR Token.',
        'Pengujian Black Box menunjukkan seluruh fungsi utama berjalan valid sesuai kebutuhan pengguna.'
    ) | Out-Null
    Add-SectionHeader $slide 6.75 1.2 5.0 'Saran Pengembangan' | Out-Null
    Add-BulletCard $slide 6.75 1.55 5.7 4.9 @(
        'Pengembangan aplikasi mobile agar Foreman lebih mudah mengakses sistem di lapangan.',
        'Integrasi IoT seperti GPS tracker dan hour meter agar pencatatan mesin lebih otomatis.',
        'Peningkatan QR Token menjadi tanda tangan elektronik tersertifikasi untuk memperkuat legalitas dokumen.'
    ) | Out-Null
    Add-Footer $slide

    # Slide 11 - Closing
    $slide = $presentation.Slides.Add(11, $ppLayoutBlank)
    Add-Background $slide
    $block = $slide.Shapes.AddShape($msoShapeRoundedRectangle, 1.4 * 72, 1.5 * 72, 10.5 * 72, 3.9 * 72)
    Set-Fill -shape $block -rgb 0x0F3D5E
    $block.Line.Visible = $msoFalse
    $tx = $slide.Shapes.AddTextbox($msoTextOrientationHorizontal, 2.0 * 72, 2.35 * 72, 9.2 * 72, 1.4 * 72)
    $tx.TextFrame.TextRange.Text = "Terima Kasih`rAda Pertanyaan?"
    Set-TextStyle -textRange $tx.TextFrame.TextRange -fontName 'Aptos Display' -fontSize 30 -rgb 0xFFFFFF -bold $msoTrue -alignment $ppAlignCenter
    $sm = $slide.Shapes.AddTextbox($msoTextOrientationHorizontal, 2.2 * 72, 4.2 * 72, 8.8 * 72, 0.35 * 72)
    $sm.TextFrame.TextRange.Text = "Candra Wahyu Perdana | D3 Teknologi Informasi | Universitas Brawijaya"
    Set-TextStyle -textRange $sm.TextFrame.TextRange -fontName 'Aptos' -fontSize 14 -rgb 0xE2E8F0 -alignment $ppAlignCenter

    if (Test-Path $outputPath) {
        Remove-Item -LiteralPath $outputPath -Force
    }

    $presentation.SaveAs($outputPath)
    $presentation.Close()
    $ppt.Quit()
    [System.Runtime.InteropServices.Marshal]::ReleaseComObject($presentation) | Out-Null
    [System.Runtime.InteropServices.Marshal]::ReleaseComObject($ppt) | Out-Null
    Write-Output $outputPath
}
catch {
    if ($presentation) {
        try { $presentation.Close() } catch {}
    }
    if ($ppt) {
        try { $ppt.Quit() } catch {}
    }
    throw
}

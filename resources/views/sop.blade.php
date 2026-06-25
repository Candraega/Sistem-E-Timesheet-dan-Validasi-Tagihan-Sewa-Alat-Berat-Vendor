@extends('layouts.app')

@section('title', 'SOP Penggunaan Aplikasi')
@section('header_title', 'Standard Operating Procedure')

@section('content')
<div class="max-w-6xl mx-auto space-y-6" x-data="{ open: 'foreman' }">
    <div class="relative overflow-hidden rounded-3xl border border-slate-200 bg-gradient-to-br from-white via-slate-50 to-blue-50 shadow-sm">
        <div class="absolute inset-y-0 right-0 hidden w-1/3 bg-[radial-gradient(circle_at_top_right,_rgba(37,99,235,0.16),_transparent_55%)] lg:block"></div>
        <div class="relative px-6 py-8 md:px-8">
            <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
                <div class="max-w-3xl">
                    <div class="mb-3 inline-flex items-center gap-2 rounded-full border border-blue-200 bg-blue-100 px-3 py-1 text-xs font-bold uppercase tracking-[0.2em] text-blue-700">
                        <i class="fa-solid fa-book-open-reader"></i>
                        Panduan Operasional
                    </div>
                    <h1 class="text-3xl font-black tracking-tight text-slate-800 md:text-4xl">
                        SOP Penggunaan Aplikasi Timesheet Alat Berat
                    </h1>
                    <p class="mt-3 max-w-2xl text-sm leading-7 text-slate-600 md:text-base">
                        Halaman ini merangkum aturan operasional aplikasi berdasarkan alur kode yang aktif, khususnya proses input lapangan oleh Foreman,
                        verifikasi oleh Supervisor, dan final approval oleh Manager.
                    </p>
                </div>

                <div class="grid gap-3 sm:grid-cols-3 lg:w-[420px]">
                    <div class="rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3">
                        <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-amber-700">Tahap 1</p>
                        <p class="mt-1 text-sm font-bold text-slate-800">Foreman Input</p>
                        <p class="mt-1 text-xs text-slate-600">Status awal: <span class="font-bold text-amber-700">pending_spv</span></p>
                    </div>
                    <div class="rounded-2xl border border-orange-200 bg-orange-50 px-4 py-3">
                        <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-orange-700">Tahap 2</p>
                        <p class="mt-1 text-sm font-bold text-slate-800">SPV Verifikasi</p>
                        <p class="mt-1 text-xs text-slate-600">Lanjut ke: <span class="font-bold text-orange-700">pending_manager</span></p>
                    </div>
                    <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3">
                        <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-emerald-700">Tahap 3</p>
                        <p class="mt-1 text-sm font-bold text-slate-800">Manager Approval</p>
                        <p class="mt-1 text-xs text-slate-600">Status akhir: <span class="font-bold text-emerald-700">approved</span></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="grid gap-4 md:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-blue-100 text-blue-700">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <div>
                    <h2 class="text-sm font-black uppercase tracking-[0.16em] text-slate-700">Aturan Utama</h2>
                    <p class="text-sm text-slate-500">Satu formulir, satu vendor</p>
                </div>
            </div>
            <p class="mt-4 text-sm leading-7 text-slate-600">
                Sistem menolak penyimpanan apabila dalam satu formulir terdapat alat dari lebih dari satu vendor eksternal.
            </p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-rose-100 text-rose-700">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </div>
                <div>
                    <h2 class="text-sm font-black uppercase tracking-[0.16em] text-slate-700">Validasi Waktu</h2>
                    <p class="text-sm text-slate-500">Anti bentrok jam kerja</p>
                </div>
            </div>
            <p class="mt-4 text-sm leading-7 text-slate-600">
                Unit dan operator tidak boleh dipakai pada jam yang saling bertabrakan, baik pada form yang sama maupun pada laporan lain.
            </p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-700">
                    <i class="fa-solid fa-file-invoice"></i>
                </div>
                <div>
                    <h2 class="text-sm font-black uppercase tracking-[0.16em] text-slate-700">Kontrol PO</h2>
                    <p class="text-sm text-slate-500">Wajib sebelum final approve</p>
                </div>
            </div>
            <p class="mt-4 text-sm leading-7 text-slate-600">
                Manager wajib mengisi nomor PO sebelum approval final. Sistem membersihkan spasi dan memaksa huruf kapital.
            </p>
        </div>
    </div>

    <div class="space-y-4">
        <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
            <button type="button"
                @click="open = open === 'foreman' ? null : 'foreman'"
                class="flex w-full items-center justify-between gap-4 px-6 py-5 text-left md:px-7">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-100 text-blue-700">
                        <i class="fa-solid fa-helmet-safety text-lg"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-black text-slate-800">Foreman (Input Lapangan)</h3>
                        <p class="text-sm text-slate-500">Aturan pengisian form, vendor lock, reset form, dan pemilihan alat/operator.</p>
                    </div>
                </div>
                <i class="fa-solid fa-chevron-down text-slate-400 transition-transform duration-300" :class="{ 'rotate-180': open === 'foreman' }"></i>
            </button>

            <div x-show="open === 'foreman'" x-transition class="border-t border-slate-100 px-6 py-6 md:px-7" style="display: none;">
                <div class="grid gap-4 lg:grid-cols-2">
                    <div class="rounded-2xl border border-blue-100 bg-blue-50 p-5">
                        <h4 class="flex items-center gap-2 text-sm font-black uppercase tracking-[0.16em] text-blue-800">
                            <i class="fa-solid fa-lock"></i>
                            Vendor Lock
                        </h4>
                        <ol class="mt-4 space-y-3 text-sm leading-7 text-slate-700">
                            <li>1. Vendor akan terkunci mengikuti alat pertama yang dipilih pada formulir.</li>
                            <li>2. Setelah vendor terkunci, alat dari vendor eksternal lain tidak dapat dipilih dalam formulir yang sama.</li>
                            <li>3. Bila tetap dipilih, sistem menampilkan peringatan dan mengosongkan pilihan tersebut.</li>
                            <li>4. Saat penyimpanan, backend memvalidasi ulang agar seluruh alat benar-benar berasal dari satu vendor yang sama.</li>
                            <li>5. Jika ditemukan lebih dari satu vendor, laporan wajib dipisah per vendor.</li>
                        </ol>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                        <h4 class="flex items-center gap-2 text-sm font-black uppercase tracking-[0.16em] text-slate-800">
                            <i class="fa-solid fa-rotate-left"></i>
                            Reset Form
                        </h4>
                        <ol class="mt-4 space-y-3 text-sm leading-7 text-slate-700">
                            <li>1. Reset vendor lock dilakukan dengan menghapus seluruh baris alat sampai form benar-benar kosong.</li>
                            <li>2. Bila seluruh baris sudah habis, banner vendor lock akan hilang dan form kembali ke kondisi awal.</li>
                            <li>3. Menghapus satu baris saja tidak selalu membuka lock apabila masih ada baris alat lain tersisa.</li>
                            <li>4. Untuk membatalkan satu grup kategori, gunakan tombol hapus grup agar seluruh unit pada grup tersebut ikut dibersihkan.</li>
                        </ol>
                    </div>

                    <div class="rounded-2xl border border-emerald-100 bg-emerald-50 p-5 lg:col-span-2">
                        <h4 class="flex items-center gap-2 text-sm font-black uppercase tracking-[0.16em] text-emerald-800">
                            <i class="fa-solid fa-users-gear"></i>
                            Aturan Pemilihan Alat dan Operator
                        </h4>
                        <div class="mt-4 grid gap-4 md:grid-cols-2">
                            <div class="rounded-2xl border border-emerald-200 bg-white p-4">
                                <p class="text-sm font-bold text-slate-800">Alat Eksternal / Vendor Luar</p>
                                <ul class="mt-3 space-y-2 text-sm leading-7 text-slate-700">
                                    <li>- Sistem memanggil daftar operator aktif yang vendor-nya sama dengan alat yang dipilih.</li>
                                    <li>- Riwayat operator terakhir untuk unit tersebut dapat muncul sebagai bantuan pilihan.</li>
                                    <li>- Bila diperlukan, operator tetap dapat diketik manual melalui mode input darurat.</li>
                                </ul>
                            </div>
                            <div class="rounded-2xl border border-emerald-200 bg-white p-4">
                                <p class="text-sm font-bold text-slate-800">Alat Internal / Milik Perusahaan</p>
                                <ul class="mt-3 space-y-2 text-sm leading-7 text-slate-700">
                                    <li>- Unit internal dikenali dari alat tanpa vendor eksternal.</li>
                                    <li>- Form tidak terkunci ke vendor luar ketika seluruh unit yang dipilih adalah unit internal.</li>
                                    <li>- Daftar operator vendor eksternal tidak dimuat otomatis untuk unit internal, sehingga pengisian operator mengikuti referensi internal atau input manual sesuai kebutuhan.</li>
                                </ul>
                            </div>
                        </div>
                        <div class="mt-4 rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm leading-7 text-slate-700">
                            <p class="font-bold text-amber-800">Catatan validasi tambahan</p>
                            <p class="mt-2">
                                Foreman wajib memastikan jam mulai, jam selesai, jam istirahat, dan storing/breakdown sudah benar.
                                Sistem menolak benturan penggunaan unit maupun operator pada waktu yang sama. Input juga hanya dapat disimpan
                                bila posisi GPS berada dalam radius area proyek yang diizinkan.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
            <button type="button"
                @click="open = open === 'spv' ? null : 'spv'"
                class="flex w-full items-center justify-between gap-4 px-6 py-5 text-left md:px-7">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-orange-100 text-orange-700">
                        <i class="fa-solid fa-user-check text-lg"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-black text-slate-800">Supervisor (Verifikasi)</h3>
                        <p class="text-sm text-slate-500">Pemeriksaan jam kerja dan pengelolaan master data operator internal.</p>
                    </div>
                </div>
                <i class="fa-solid fa-chevron-down text-slate-400 transition-transform duration-300" :class="{ 'rotate-180': open === 'spv' }"></i>
            </button>

            <div x-show="open === 'spv'" x-transition class="border-t border-slate-100 px-6 py-6 md:px-7" style="display: none;">
                <div class="grid gap-4 md:grid-cols-2">
                    <div class="rounded-2xl border border-orange-100 bg-orange-50 p-5">
                        <h4 class="flex items-center gap-2 text-sm font-black uppercase tracking-[0.16em] text-orange-800">
                            <i class="fa-solid fa-magnifying-glass-chart"></i>
                            Tugas Verifikasi SPV
                        </h4>
                        <ol class="mt-4 space-y-3 text-sm leading-7 text-slate-700">
                            <li>1. Memeriksa rincian unit, operator, lokasi, shift, dan total jam kerja pada dokumen yang berstatus <span class="font-bold text-orange-700">pending_spv</span>.</li>
                            <li>2. Memastikan jam kerja yang diajukan Foreman wajar, tidak bentrok, dan sesuai realisasi lapangan.</li>
                            <li>3. Bila sesuai, SPV menyetujui dokumen agar status berubah menjadi <span class="font-bold text-orange-700">pending_manager</span>.</li>
                            <li>4. Bila tidak sesuai, SPV wajib menolak dokumen disertai alasan penolakan agar Foreman dapat melakukan revisi.</li>
                        </ol>
                    </div>

                    <div class="rounded-2xl border border-blue-100 bg-blue-50 p-5">
                        <h4 class="flex items-center gap-2 text-sm font-black uppercase tracking-[0.16em] text-blue-800">
                            <i class="fa-solid fa-id-card-clip"></i>
                            Hak Akses Master Operator
                        </h4>
                        <ol class="mt-4 space-y-3 text-sm leading-7 text-slate-700">
                            <li>1. SPV dapat membuka halaman master operator untuk melihat operator seluruh vendor.</li>
                            <li>2. Operator eksternal hanya bersifat baca-saja bagi SPV.</li>
                            <li>3. SPV hanya memiliki hak tambah, ubah, dan hapus untuk operator internal perusahaan.</li>
                            <li>4. Saat SPV menyimpan data operator, vendor operator otomatis diarahkan ke <span class="font-bold">PT KPI (INTERNAL)</span>.</li>
                            <li>5. Dokumen SIO dan SIM operator internal disimpan secara aman dan diberi watermark.</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
            <button type="button"
                @click="open = open === 'manager' ? null : 'manager'"
                class="flex w-full items-center justify-between gap-4 px-6 py-5 text-left md:px-7">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-700">
                        <i class="fa-solid fa-user-tie text-lg"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-black text-slate-800">Manager (Approval)</h3>
                        <p class="text-sm text-slate-500">Aturan nomor PO, format input otomatis, dan final approval dokumen.</p>
                    </div>
                </div>
                <i class="fa-solid fa-chevron-down text-slate-400 transition-transform duration-300" :class="{ 'rotate-180': open === 'manager' }"></i>
            </button>

            <div x-show="open === 'manager'" x-transition class="border-t border-slate-100 px-6 py-6 md:px-7" style="display: none;">
                <div class="grid gap-4 lg:grid-cols-3">
                    <div class="rounded-2xl border border-emerald-100 bg-emerald-50 p-5">
                        <h4 class="flex items-center gap-2 text-sm font-black uppercase tracking-[0.16em] text-emerald-800">
                            <i class="fa-solid fa-circle-check"></i>
                            Kewajiban Final Approval
                        </h4>
                        <ol class="mt-4 space-y-3 text-sm leading-7 text-slate-700">
                            <li>1. Manager hanya memproses dokumen yang sudah diverifikasi SPV dan berstatus <span class="font-bold text-emerald-700">pending_manager</span>.</li>
                            <li>2. Sebelum final approve, nomor Purchase Order wajib diisi.</li>
                            <li>3. Bila nomor PO kosong, sistem menolak approval final.</li>
                            <li>4. Setelah final approve, status dokumen berubah menjadi <span class="font-bold text-emerald-700">approved</span>.</li>
                        </ol>
                    </div>

                    <div class="rounded-2xl border border-blue-100 bg-blue-50 p-5">
                        <h4 class="flex items-center gap-2 text-sm font-black uppercase tracking-[0.16em] text-blue-800">
                            <i class="fa-solid fa-wand-magic-sparkles"></i>
                            Format Otomatis Nomor PO
                        </h4>
                        <ol class="mt-4 space-y-3 text-sm leading-7 text-slate-700">
                            <li>1. Setiap karakter huruf otomatis diubah menjadi huruf besar (uppercase).</li>
                            <li>2. Seluruh spasi dihapus, baik di awal, tengah, maupun akhir input.</li>
                            <li>3. Pembersihan dilakukan dua lapis: di frontend saat mengetik dan di backend saat menyimpan.</li>
                            <li>4. Sistem dapat memakai PO vendor yang sudah pernah digunakan atau membuat data PO baru secara otomatis bila belum ada.</li>
                        </ol>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                        <h4 class="flex items-center gap-2 text-sm font-black uppercase tracking-[0.16em] text-slate-800">
                            <i class="fa-solid fa-building-circle-check"></i>
                            Aturan Unit Internal
                        </h4>
                        <div class="mt-4 space-y-3 text-sm leading-7 text-slate-700">
                            <p>
                                Alat milik perusahaan dikenali sebagai unit internal, yaitu alat yang tidak terhubung ke vendor eksternal.
                            </p>
                            <p>
                                Pada kode yang tersedia, kolom PO tetap divalidasi wajib pada saat final approval. Oleh karena itu,
                                standar administrasi yang aman untuk dokumen unit internal adalah menggunakan penanda
                                <span class="rounded-md bg-slate-800 px-2 py-1 font-mono text-xs font-bold text-white">INTERNAL</span>
                                agar dapat dibedakan dari PO vendor luar.
                            </p>
                            <p>
                                Dengan demikian, vendor luar wajib memakai nomor PO riil vendor, sedangkan dokumen internal memakai penanda administratif INTERNAL.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
            <div>
                <h3 class="text-lg font-black text-slate-800">Ringkasan Alur Kerja Dokumen</h3>
                <p class="text-sm text-slate-500">Urutan proses yang perlu dipahami seluruh pengguna.</p>
            </div>
            <div class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-xs font-bold uppercase tracking-[0.16em] text-slate-600">
                <i class="fa-solid fa-diagram-project"></i>
                Workflow
            </div>
        </div>

        <div class="mt-6 grid gap-4 lg:grid-cols-4">
            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                <p class="text-[11px] font-black uppercase tracking-[0.18em] text-slate-500">01</p>
                <p class="mt-2 text-sm font-bold text-slate-800">Input Foreman</p>
                <p class="mt-2 text-sm leading-7 text-slate-600">Foreman mengisi header, memilih unit, operator, waktu kerja, dan kendala lapangan.</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                <p class="text-[11px] font-black uppercase tracking-[0.18em] text-slate-500">02</p>
                <p class="mt-2 text-sm font-bold text-slate-800">Verifikasi SPV</p>
                <p class="mt-2 text-sm leading-7 text-slate-600">SPV mengecek konsistensi jam kerja dan memutuskan setuju atau tolak.</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                <p class="text-[11px] font-black uppercase tracking-[0.18em] text-slate-500">03</p>
                <p class="mt-2 text-sm font-bold text-slate-800">Input PO Manager</p>
                <p class="mt-2 text-sm leading-7 text-slate-600">Manager mengisi nomor PO yang sudah diformat bersih dan sesuai jenis kepemilikan unit.</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                <p class="text-[11px] font-black uppercase tracking-[0.18em] text-slate-500">04</p>
                <p class="mt-2 text-sm font-bold text-slate-800">Approval Final</p>
                <p class="mt-2 text-sm leading-7 text-slate-600">Dokumen final disahkan, terekam di log aktivitas, dan siap ditindaklanjuti.</p>
            </div>
        </div>
    </div>
</div>
@endsection

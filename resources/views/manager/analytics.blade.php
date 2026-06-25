@extends('layouts.app')

@section('header_title', 'Executive Analytics')

@section('content')
<style>
    ::-webkit-scrollbar { width: 8px; height: 8px; }
    ::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 4px; }
    ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
    ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
</style>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    
    <!-- Header & Filter Global -->
    <div class="flex flex-col xl:flex-row xl:items-end justify-between mb-8 gap-6 bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Executive Analytics</h1>
            <p class="text-slate-500 mt-1">Pantau utilisasi, anggaran operasional, dan performa alat berat.</p>
        </div>
        
        <div class="flex flex-col sm:flex-row items-end gap-3 w-full xl:w-auto">
            <div class="flex-1 sm:flex-none w-full sm:w-40">
                <label class="text-xs font-semibold text-slate-400 mb-1 uppercase tracking-wider block">Bulan</label>
                <select id="filterBulan" class="bg-slate-50 border border-slate-200 text-slate-700 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 outline-none transition-all cursor-pointer">
                    @for ($i = 1; $i <= 12; $i++)
                        <option value="{{ sprintf('%02d', $i) }}" {{ date('m') == $i ? 'selected' : '' }}>
                            {{ date('F Y', mktime(0, 0, 0, $i, 10, date('Y'))) }}
                        </option>
                    @endfor
                </select>
            </div>
            <div class="flex-1 sm:flex-none w-full sm:w-48">
                <label class="text-xs font-semibold text-slate-400 mb-1 uppercase tracking-wider block">Mitra Vendor</label>
                <select id="filterVendor" class="bg-slate-50 border border-slate-200 text-slate-700 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 outline-none transition-all cursor-pointer">
                    <option value="semua">Semua Vendor</option>
                    @foreach($vendors as $v)
                        <option value="{{ $v->id }}">{{ $v->name ?? $v->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex-1 sm:flex-none w-full sm:w-48">
                <label class="text-xs font-semibold text-slate-400 mb-1 uppercase tracking-wider block">Kategori Alat</label>
                <select id="filterKategori" class="bg-slate-50 border border-slate-200 text-slate-700 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 outline-none transition-all cursor-pointer">
                    <option value="semua">Semua Alat</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}">{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex w-full sm:w-auto gap-2">
                <button type="button" onclick="exportAnalytics('pdf')" class="flex-1 sm:flex-none px-4 py-2.5 bg-rose-600 hover:bg-rose-700 text-white text-sm font-semibold rounded-lg shadow-md transition-colors flex items-center justify-center gap-2">
                    <i class="fa-solid fa-file-pdf"></i> PDF
                </button>
                <button type="button" onclick="exportAnalytics('excel')" class="flex-1 sm:flex-none px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-lg shadow-md transition-colors flex items-center justify-center gap-2">
                    <i class="fa-solid fa-file-excel"></i> Excel
                </button>
            </div>
        </div>
    </div>

    <div class="bg-gradient-to-br from-indigo-900 via-blue-900 to-slate-900 text-white p-6 sm:p-8 rounded-3xl shadow-xl mb-8 relative overflow-hidden transition-all duration-500 ease-in-out border border-indigo-500/30">
        <div class="relative z-10 flex flex-col md:flex-row gap-6 items-start md:items-center">
            <div class="p-4 bg-white/10 backdrop-blur-md rounded-2xl border border-white/20 shrink-0">
                <i class="fa-solid fa-robot text-4xl text-blue-300"></i>
            </div>
            <div>
                <h3 class="font-bold text-xl tracking-wide text-blue-50 mb-2 flex items-center gap-2">
                    Analisis Otomatis
                    <span class="px-2 py-0.5 text-[10px] uppercase tracking-wider bg-blue-500/50 text-white rounded-full">Live</span>
                </h3>
                <p id="summaryText" class="text-blue-100/90 leading-relaxed font-medium">
                    Memuat analisis mendalam berdasarkan data yang dipilih...
                </p>
            </div>
        </div>
        <div class="absolute right-0 top-0 opacity-10 transform translate-x-1/4 -translate-y-1/4 pointer-events-none">
            <svg width="400" height="400" viewBox="0 0 200 200"><path fill="#FFFFFF" d="M42.7,-73.4C55.9,-65.8,67.6,-54.6,76.5,-41.5C85.4,-28.4,91.5,-14.2,90.4,-0.6C89.3,13,81,26.1,72.2,38.1C63.4,50.1,54.1,61.1,41.9,69.5C29.7,77.9,14.8,83.7,0.3,83.2C-14.2,82.6,-28.5,75.7,-41.4,67.7C-54.3,59.7,-65.9,50.6,-73.7,39C-81.5,27.4,-85.5,13.7,-85.1,0.2C-84.7,-13.3,-79.9,-26.6,-72,-37.9C-64.1,-49.2,-53.1,-58.5,-40.5,-66.6C-27.9,-74.7,-13.9,-81.6,1.2,-83.7C16.4,-85.8,32.8,-83.1,42.7,-73.4Z" transform="translate(100 100)" /></svg>
        </div>
    </div>

    <!-- Empat Kartu Angka Cepat (Quick Stats) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex flex-col justify-center relative overflow-hidden group">
            <div class="absolute right-[-10px] top-[-10px] opacity-5 group-hover:opacity-10 transition-opacity"><i class="fa-solid fa-rupiah-sign text-8xl"></i></div>
            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Total Serapan Dana</span>
            <span id="statBiaya" class="text-2xl xl:text-3xl font-extrabold text-slate-800 transition-all">Rp 0</span>
            <span class="text-xs text-emerald-500 font-medium mt-2 flex items-center gap-1"><i class="fa-solid fa-arrow-trend-down"></i> <span id="trendBiayaText">Aman</span></span>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex flex-col justify-center relative overflow-hidden group">
            <div class="absolute right-[-10px] top-[-10px] opacity-5 group-hover:opacity-10 transition-opacity"><i class="fa-solid fa-clock text-8xl"></i></div>
            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Total Jam Kerja</span>
            <span id="statJam" class="text-2xl xl:text-3xl font-extrabold text-blue-600 transition-all">0 Jam</span>
            <span class="text-xs text-slate-500 font-medium mt-2">Divalidasi SPV</span>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex flex-col justify-center relative overflow-hidden group">
            <div class="absolute right-[-10px] top-[-10px] opacity-5 group-hover:opacity-10 transition-opacity"><i class="fa-solid fa-truck-monster text-8xl"></i></div>
            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Unit Aktif (Bulan Ini)</span>
            <span id="statAktif" class="text-2xl xl:text-3xl font-extrabold text-indigo-600 transition-all">0 Unit</span>
            <span class="text-xs text-slate-500 font-medium mt-2">Beroperasi Normal</span>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex flex-col justify-center relative overflow-hidden group">
            <div class="absolute right-[-10px] top-[-10px] opacity-5 group-hover:opacity-10 transition-opacity"><i class="fa-solid fa-triangle-exclamation text-8xl"></i></div>
            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Insiden Storing</span>
            <span id="statBreakdown" class="text-2xl xl:text-3xl font-extrabold text-rose-500 transition-all">0 Kasus</span>
            <span class="text-xs text-rose-500 font-medium mt-2 flex items-center gap-1"><i class="fa-solid fa-circle-exclamation"></i> Kendala Lapangan</span>
        </div>
    </div>

    <!-- Row Utama: Hero Chart -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 mb-8">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
            <div>
                <h4 class="font-bold text-lg text-slate-800">Tren Operasional: Biaya vs Jam Kerja</h4>
                <p class="text-sm text-slate-500">Menganalisis korelasi antara produktivitas lapangan dan pengeluaran harian.</p>
            </div>
            <div class="flex items-center gap-3 bg-slate-50 p-1.5 rounded-lg border border-slate-200">
                <span class="flex items-center gap-2 text-xs font-semibold text-slate-600 px-2"><span class="w-3 h-3 rounded-full bg-slate-800"></span> Biaya</span>
                <span class="flex items-center gap-2 text-xs font-semibold text-slate-600 px-2"><span class="w-3 h-3 rounded-full bg-blue-500"></span> Jam Kerja</span>
            </div>
        </div>
        <div id="mainTrendChart" class="w-full" style="min-height: 350px;"></div>
    </div>

    <!-- Row Tengah: Breakdown Charts & Storing Panel -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
        <!-- Donut Chart -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex flex-col">
            <h4 class="font-bold text-lg text-slate-800 mb-2">Distribusi Anggaran</h4>
            <p class="text-sm text-slate-500 mb-6">Porsi pengeluaran berdasarkan mitra vendor.</p>
            <div id="donutChart" class="w-full flex justify-center flex-1 items-center" style="min-height: 280px;"></div>
        </div>
        
        <!-- Bar Chart -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex flex-col">
            <h4 class="font-bold text-lg text-slate-800 mb-2">Top 5 Unit Terproduktif</h4>
            <p class="text-sm text-slate-500 mb-6">Peringkat berdasarkan akumulasi jam kerja bulanan.</p>
            <div id="barChart" class="flex-1"></div>
        </div>

        <!-- Panel Rawan Storing -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 flex flex-col">
            <div class="flex justify-between items-start mb-2">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-full bg-rose-100 flex items-center justify-center">
                        <i class="fa-solid fa-wrench text-rose-600 text-sm"></i>
                    </div>
                    <h4 class="font-bold text-lg text-slate-800">Rawan Storing</h4>
                </div>
                <span class="px-2 py-1 bg-slate-100 text-slate-500 text-[10px] font-bold rounded uppercase">Bulan Ini</span>
            </div>
            <p class="text-sm text-slate-500 mb-5">Daftar unit dengan frekuensi perbaikan sementara (breakdown) tertinggi.</p>
            
            <div id="storingListContainer" class="flex flex-col gap-3 overflow-y-auto pr-1 flex-1" style="max-height: 280px;">
                <!-- Diinjeksi oleh JavaScript -->
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden flex flex-col">
    <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row justify-between items-center gap-4">
        <div>
            <h4 class="font-bold text-lg text-slate-800">Log Timesheet Terakhir</h4>
            <p class="text-sm text-slate-500">Menampilkan data berdasarkan filter yang dipilih.</p>
        </div>
        <div class="relative w-full sm:w-64">
            <i class="fa-solid fa-search absolute left-3 top-3 text-slate-400"></i>
            <input type="text" id="searchNopol" placeholder="Cari Nopol..." class="w-full bg-slate-50 border border-slate-200 rounded-lg pl-10 pr-4 py-2 text-sm focus:ring-blue-500 focus:border-blue-500 outline-none">
        </div>
    </div>

    <div class="overflow-x-auto w-full">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                    <th class="px-6 py-4 font-semibold">Tanggal</th>
                    <th class="px-6 py-4 font-semibold">Unit & Vendor</th>
                    <th class="px-6 py-4 font-semibold text-right">Durasi</th>
                    <th class="px-6 py-4 font-semibold text-right">Total Biaya</th>
                    <th class="px-6 py-4 font-semibold text-center">Status</th>
                </tr>
            </thead>
            <tbody id="tableBody" class="text-sm text-slate-700 divide-y divide-slate-100">
                </tbody>
        </table>
    </div>

    <div id="paginationNav" class="px-6 py-4 border-t border-slate-100 bg-slate-50 flex justify-between items-center">
        </div>
</div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    const formatRupiah = (angka) => {
        return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(angka);
    }

    const trendOptions = {
        series: [
            { name: 'Biaya (Juta Rp)', data: [] },
            { name: 'Jam Kerja (Jam)', data: [] }
        ],
        chart: { 
            type: 'area', height: 350, fontFamily: 'inherit',
            zoom: { enabled: true, type: 'x', autoScaleYaxis: true },
            toolbar: { show: true, autoSelected: 'pan' },
        },
        colors: ['#0f172a', '#3b82f6'],
        fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.4, opacityTo: 0.05, stops: [0, 90, 100] } },
        dataLabels: { enabled: false },
        stroke: { curve: 'smooth', width: [3, 3] },
        markers: { size: 4 },
        xaxis: { categories: [], labels: { style: { colors: '#94a3b8' } }, axisBorder: { show: false }, axisTicks: { show: false } },
        yaxis: [
            { title: { text: 'Biaya (Juta Rp)', style: { color: '#0f172a', fontWeight: 600 } }, labels: { style: { colors: '#0f172a' } } },
            { opposite: true, title: { text: 'Total Jam', style: { color: '#3b82f6', fontWeight: 600 } }, labels: { style: { colors: '#3b82f6' } } }
        ],
        grid: { borderColor: '#f1f5f9', strokeDashArray: 4 },
        legend: { show: false },
        tooltip: { shared: true, intersect: false, followCursor: true, theme: 'light' }
    };
    const mainChart = new ApexCharts(document.querySelector("#mainTrendChart"), trendOptions);

    const donutOptions = {
        series: [],
        chart: { type: 'donut', height: 280, width: '100%', fontFamily: 'inherit' },
        labels: [],
        noData: {
            text: 'Belum ada data anggaran',
            align: 'center',
            verticalAlign: 'middle',
            style: { color: '#94a3b8', fontSize: '13px', fontFamily: 'inherit' }
        },
        plotOptions: {
            pie: { donut: { size: '65%', labels: { show: true, name: { show: true }, value: { formatter: (val) => val + "%" }, total: { show: true, showAlways: true, label: 'Total', formatter: () => "100%" } } } }
        },
        dataLabels: { enabled: false },
        legend: { position: 'bottom', markers: { radius: 12 } },
        stroke: { show: true, colors: '#fff', width: 2 },
        tooltip: { y: { formatter: function (val) { return val + "%"; } } }
    };
    const donutChart = new ApexCharts(document.querySelector("#donutChart"), donutOptions);

    const barOptions = {
        series: [{ name: 'Jam Operasional', data: [] }], 
        chart: { type: 'bar', height: 280, fontFamily: 'inherit', toolbar: { show: false } },
        colors: ['#0ea5e9'], 
        plotOptions: { bar: { borderRadius: 4, horizontal: true, distributed: true, barHeight: '60%', dataLabels: { position: 'bottom' } } },
        dataLabels: { enabled: true, textAnchor: 'start', style: { colors: ['#fff'] }, formatter: function (val, opt) { return opt.w.globals.labels[opt.dataPointIndex] + " (" + val + " Jam)" }, offsetX: 10, dropShadow: { enabled: false } },
        xaxis: { categories: [], labels: { show: false }, axisBorder: {show:false}, axisTicks: {show:false} },
        yaxis: { labels: { show: false } }, grid: { show: false }, legend: { show: false }
    };
    const barChart = new ApexCharts(document.querySelector("#barChart"), barOptions);

    let searchTimeout;
    const analyticsExportBaseUrl = "{{ url('/analytics/export') }}";

    function exportAnalytics(type) {
        const params = new URLSearchParams({
            bulan: document.getElementById('filterBulan').value,
            year: "{{ date('Y') }}",
            vendor: document.getElementById('filterVendor').value,
            kategori: document.getElementById('filterKategori').value,
            search: document.getElementById('searchNopol').value || ''
        });

        window.open(`${analyticsExportBaseUrl}/${type}?${params.toString()}`, '_blank');
    }

    function updateDashboard(page = 1) {
        const bulan = document.getElementById('filterBulan').value;
        const vendor = document.getElementById('filterVendor').value;
        const kategori = document.getElementById('filterKategori').value;
        const search = document.getElementById('searchNopol').value;

        // Visual Loading State
        const aiTextElement = document.getElementById('summaryText');
        aiTextElement.style.opacity = 0.5;
        aiTextElement.innerText = "Mengambil data aktual dari database PT KPI...";

        // TEMBAK KE CONTROLLER LARAVEL
        fetch(`/manager/api/analytics-stats?bulan=${bulan}&vendor=${vendor}&kategori=${kategori}&page=${page}&search=${search}`)
            .then(response => response.json())
            .then(dataAktif => {
                
                // --- A. Update Teks Summary & Angka Kartu ---
                aiTextElement.innerHTML = dataAktif.aiText;
                aiTextElement.style.opacity = 1; 

                document.getElementById('statBiaya').innerText = formatRupiah(dataAktif.totalBiaya);
                document.getElementById('statJam').innerText = new Intl.NumberFormat('id-ID').format(dataAktif.totalJam) + " Jam";
                document.getElementById('statAktif').innerText = dataAktif.unitAktif + " Unit";
                document.getElementById('statBreakdown').innerText = (dataAktif.unitRusak || 0) + " Kasus";

                // --- B. Update Trend Chart ---
                mainChart.updateOptions({ xaxis: { categories: dataAktif.dates } });
                mainChart.updateSeries([
                    { name: 'Biaya (Juta Rp)', data: dataAktif.trendCost },
                    { name: 'Jam Kerja (Jam)', data: dataAktif.trendHours }
                ]);

                // --- C. Update Donut Chart (dengan delay agar bersih) ---
                if (dataAktif.donut && dataAktif.donutLabels) {
                    const donutPairs = dataAktif.donut
                        .map((value, index) => ({
                            value: Number(value),
                            label: dataAktif.donutLabels[index] || 'Tanpa Vendor'
                        }))
                        .filter(item => item.value > 0);

                    if (donutPairs.length > 0) {
                        donutChart.updateOptions({
                            labels: donutPairs.map(item => item.label),
                            series: donutPairs.map(item => item.value)
                        }, false, true);
                    } else {
                        donutChart.updateOptions({ labels: [], series: [] }, false, true);
                    }
                }

                // --- D. Update Bar Chart ---
                if (dataAktif.barSeries && dataAktif.barCategories) {
                    barChart.updateOptions({ xaxis: { categories: dataAktif.barCategories } });
                    barChart.updateSeries([{ name: 'Jam Operasional', data: dataAktif.barSeries }]);
                }

                // --- E. Update Panel Rawan Storing ---
                let listStoringHTML = '';
                if (dataAktif.storingUnits && dataAktif.storingUnits.length > 0) {
                    dataAktif.storingUnits.forEach(unit => {
                        listStoringHTML += `
                            <div class="flex items-center justify-between p-3.5 bg-rose-50/50 hover:bg-rose-50 transition-colors rounded-xl border border-rose-100 mb-2">
                                <div>
                                    <div class="font-bold text-sm text-slate-800">${unit.id}</div>
                                    <div class="text-xs text-slate-500 font-medium">${unit.vendorName}</div>
                                </div>
                                <div class="text-right">
                                    <div class="text-sm font-bold text-rose-600 flex items-center justify-end gap-1">
                                        <i class="fa-solid fa-clock-rotate-left text-xs"></i> ${unit.count}x Ngadat
                                    </div>
                                    <div class="text-xs text-slate-400 mt-0.5">${unit.hours} Jam Downtime</div>
                                </div>
                            </div>
                        `;
                    });
                } else {
                    listStoringHTML = `
                        <div class="flex flex-col items-center justify-center py-10 text-slate-400">
                            <div class="w-12 h-12 bg-emerald-100 text-emerald-500 rounded-full flex items-center justify-center mb-3">
                                <i class="fa-solid fa-check text-xl"></i>
                            </div>
                            <p class="text-sm font-medium">Mantap! Tidak ada unit yang rewel.</p>
                        </div>
                    `;
                }
                document.getElementById('storingListContainer').innerHTML = listStoringHTML;

                // --- F. RENDER TABEL & PAGINATION ---
                renderTable(dataAktif.tableData.data);
                renderPagination(dataAktif.tableData);
            })
            .catch(error => {
                console.error("Gagal menarik data API:", error);
                aiTextElement.innerText = "Koneksi ke database gagal. Periksa Route & Controller.";
            });
    }

    function renderTable(logs) {
        const tbody = document.getElementById('tableBody');
        tbody.innerHTML = '';

        if (logs.length === 0) {
            tbody.innerHTML = `<tr><td colspan="5" class="px-6 py-10 text-center text-slate-400">Data tidak ditemukan.</td></tr>`;
            return;
        }

        logs.forEach(log => {
            let unitHtml = '';
            let vendorName = '';
            
            // Handle struktur data lama atau transformasi baru
            let iterasi = log.units ? log.units : log.details; 

            iterasi.forEach(d => {
                let unitCode = log.units ? d.code : (d.heavy_equipment?.unit_code || 'N/A');
                vendorName = vendorName || (log.units ? d.vendor : (d.heavy_equipment?.vendor?.name || 'Internal KPI'));
                
                unitHtml += `<div class="font-bold text-blue-600 leading-relaxed">${unitCode}</div>`;
            });

            const detailsHtml = `
                <div>
                    ${unitHtml || '<div class="font-bold text-blue-600">N/A</div>'}
                    <div class="text-[10px] text-slate-400 mt-1">${vendorName || 'Internal KPI'}</div>
                </div>`;

            // Handle data durasi & harga dari JSON baru vs struktur lama
            let totalJamTampil = log.total_hours !== undefined ? log.total_hours : log.total_hours_sum;
            let totalHargaTampil = log.total_harga !== undefined ? log.total_harga : log.total_harga_sum;
            
            // Format Tanggal
            let dateStr = log.doc_date;
            if(!isNaN(Date.parse(dateStr))) {
               dateStr = new Date(dateStr).toLocaleDateString('id-ID', {day:'2-digit', month:'short', year:'numeric'});
            }

            const row = `
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-6 py-4 whitespace-nowrap text-slate-500">${dateStr}</td>
                    <td class="px-6 py-4">${detailsHtml}</td>
                    <td class="px-6 py-4 text-right font-medium">${totalJamTampil} Jam</td>
                    <td class="px-6 py-4 text-right font-medium text-emerald-600">Rp ${new Intl.NumberFormat('id-ID').format(totalHargaTampil)}</td>
                    <td class="px-6 py-4 text-center">
                        <span class="px-3 py-1 bg-emerald-100 text-emerald-700 text-[10px] font-bold rounded-full uppercase">${log.status.replace('_', ' ')}</span>
                    </td>
                </tr>`;
            tbody.insertAdjacentHTML('beforeend', row);
        });
    }

    function renderPagination(meta) {
        const nav = document.getElementById('paginationNav');
        nav.innerHTML = `
            <span class="text-xs text-slate-500">Showing ${meta.from || 0} to ${meta.to || 0} of ${meta.total} entries</span>
            <div class="flex gap-2">
                <button onclick="updateDashboard(${meta.current_page - 1})" ${meta.current_page === 1 ? 'disabled' : ''} class="px-3 py-1 bg-white border border-slate-200 rounded text-xs hover:bg-slate-50 disabled:opacity-50">Prev</button>
                <button onclick="updateDashboard(${meta.current_page + 1})" ${meta.current_page === meta.last_page ? 'disabled' : ''} class="px-3 py-1 bg-white border border-slate-200 rounded text-xs hover:bg-slate-50 disabled:opacity-50">Next</button>
            </div>
        `;
    }

    // Search Debounce
    document.getElementById('searchNopol').addEventListener('input', () => {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => updateDashboard(1), 500);
    });

    // Dropdown Filters
    document.querySelectorAll('select').forEach(element => {
        element.addEventListener('change', () => updateDashboard(1));
    });

    // Initial Render
    Promise.all([
        mainChart.render(),
        donutChart.render(),
        barChart.render()
    ]).then(() => {
        setTimeout(() => {
            updateDashboard(1);
        }, 200);
    });

    // Fix Resize Issue di Dashboard
    window.addEventListener('load', function () {
        setTimeout(() => {
            window.dispatchEvent(new Event('resize'));
        }, 500);
    });
</script>
@endpush

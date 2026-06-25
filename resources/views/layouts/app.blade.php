<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem KPI') - PT Krakatau Pipe Industries</title>
    <link rel="icon" type="image/png" href="{{ asset('image/logo-kpi.png') }}">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.tailwindcss.min.css">
    
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        kpi: {
                            dark: '#004085', 
                            light: '#0056b3',
                            yellow: '#ffc107',
                        }
                    }
                }
            }
        }
    </script>

    <style>
.dataTables_wrapper .dataTables_paginate {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 6px;
    margin-top: 16px;
}

.dataTables_wrapper .dataTables_paginate .paginate_button {
    padding: 6px 12px;
    border-radius: 8px;
    border: 1px solid #e5e7eb;
    background: white;
    color: #374151 !important;
    font-size: 13px;
    cursor: pointer;
    transition: all 0.2s ease;
}

.dataTables_wrapper .dataTables_paginate .paginate_button:hover {
    background: #eff6ff !important;
    color: #1d4ed8 !important;
    border-color: #bfdbfe;
}

.dataTables_wrapper .dataTables_paginate .paginate_button.current {
    background: #2563eb !important;
    color: white !important;
    border: 1px solid #2563eb !important;
    font-weight: bold;
}

.dataTables_wrapper .dataTables_paginate .paginate_button.disabled {
    opacity: 0.4;
    cursor: not-allowed;
}

.dataTables_wrapper .dataTables_paginate .paginate_button.previous,
.dataTables_wrapper .dataTables_paginate .paginate_button.next {
    font-weight: 500;
}

        .swal2-container {
            z-index: 99999 !important;
        }
        #sidebar { white-space: nowrap; }
        #sidebar nav::-webkit-scrollbar { width: 4px; }
        #sidebar nav::-webkit-scrollbar-thumb { background-color: rgba(255,255,255,0.2); border-radius: 4px; }
    </style>
</head>
<body class="bg-gray-100 font-sans">

    <div class="flex h-screen overflow-hidden">
        
        {{-- SIDEBAR UTAMA --}}
        <aside id="sidebar" class="w-64 bg-kpi-dark text-white flex flex-col shadow-xl transition-all duration-300 ease-in-out overflow-hidden relative">
            
            {{-- BRANDING --}}
            <div class="h-16 flex items-center justify-center border-b border-blue-800 flex-shrink-0">
                <h1 class="text-xl font-bold tracking-wider truncate px-4">
                    <i class="fa fa-industry mr-2"></i>E-Timesheet
                </h1>
            </div>

            {{-- USER PROFILE MINI (BISA DIKLIK) --}}
            <a href="{{ route('profile.index') }}" class="block p-4 border-b border-blue-800 bg-blue-900/50 hover:bg-blue-800/80 transition-colors flex-shrink-0 group cursor-pointer" title="Pengaturan Akun">
                <div class="flex items-center gap-3 overflow-hidden">
                    <div class="w-10 h-10 rounded-full bg-white/20 group-hover:bg-blue-500 flex-shrink-0 flex items-center justify-center transition-colors">
                        <i class="fa fa-user text-lg group-hover:text-white"></i>
                    </div>
                    <div class="truncate flex-1">
                        <p class="text-sm font-semibold truncate group-hover:text-blue-100">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-blue-300 uppercase truncate">{{ Auth::user()->role }}</p>
                    </div>
                    {{-- Ikon panah kecil biar user tau ini bisa diklik --}}
                    <div class="text-blue-500 group-hover:text-white transition-colors">
                        <i class="fa fa-chevron-right text-xs"></i>
                    </div>
                </div>
            </a>

            {{-- NAVIGASI MENU --}}
            <nav class="flex-1 overflow-y-auto py-4 overflow-x-hidden">
                <ul class="space-y-1 px-2">
                    
                    {{-- ========================================= --}}
                    {{-- 1. MENU MANAGER --}}
                    {{-- ========================================= --}}
                    @if(Auth::user()->role == 'manager')
                        <li>
                            <a href="/dashboard/manager" class="flex items-center px-4 py-3 hover:bg-kpi-light rounded-lg transition {{ request()->is('dashboard/manager') ? 'bg-kpi-light' : '' }}">
                                <i class="fa fa-home w-6 text-center flex-shrink-0"></i> <span class="ml-2 truncate">Dashboard Utama</span>
                            </a>
                        </li>
                        
                        <li class="px-4 pt-4 pb-2 text-[10px] font-bold text-blue-300 uppercase tracking-widest opacity-70">Master Data</li>
                        <li>
                            <a href="{{ route('units.index') }}" class="flex items-center px-4 py-3 hover:bg-kpi-light rounded-lg transition {{ request()->routeIs('units.*') ? 'bg-kpi-light' : '' }}">
                                <i class="fa fa-truck w-6 text-center flex-shrink-0"></i> <span class="ml-2 truncate">Data Kendaraan</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('manager.team') }}" class="flex items-center px-4 py-3 hover:bg-kpi-light rounded-lg transition {{ request()->routeIs('manager.team') ? 'bg-kpi-light' : '' }}">
                                <i class="fa fa-users w-6 text-center flex-shrink-0"></i> <span class="ml-2 truncate">Struktur Tim</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('sop.index') }}" class="flex items-center px-4 py-3 hover:bg-kpi-light rounded-lg transition {{ request()->routeIs('sop.index') ? 'bg-kpi-light' : '' }}">
                                <i class="fa fa-book-open w-6 text-center flex-shrink-0"></i> <span class="ml-2 truncate">SOP Aplikasi</span>
                            </a>
                        </li>

                        {{-- TAMBAHAN DI SINI: Menu Analitik yang baru kita buat --}}
                        <li class="px-4 pt-4 pb-2 text-[10px] font-bold text-blue-300 uppercase tracking-widest opacity-70">Laporan & Analitik</li>
                        <li>
                            <a href="{{ route('manager.analytics') }}" class="flex items-center px-4 py-3 hover:bg-kpi-light rounded-lg transition {{ request()->routeIs('manager.analytics') ? 'bg-kpi-light' : '' }}">
                                <i class="fa fa-chart-pie w-6 text-center flex-shrink-0"></i> <span class="ml-2 truncate">Executive Analytics</span>
                            </a>
                        </li>
                    @endif

                    {{-- ========================================= --}}
                    {{-- 2. MENU SUPERVISOR (SPV) --}}
                    {{-- ========================================= --}}
                    @if(Auth::user()->role == 'spv')
                        <li>
                            <a href="/dashboard/spv" class="flex items-center px-4 py-3 hover:bg-kpi-light rounded-lg transition {{ request()->is('dashboard/spv') ? 'bg-kpi-light' : '' }}">
                                <i class="fa fa-chart-pie w-6 text-center flex-shrink-0"></i> <span class="ml-2 truncate">Dashboard Ops</span>
                            </a>
                        </li>
                        
                        <li class="px-4 pt-4 pb-2 text-[10px] font-bold text-blue-300 uppercase tracking-widest opacity-70">Master Data</li>
                        <li>
                            <a href="{{ route('units.index') }}" class="flex items-center px-4 py-3 hover:bg-kpi-light rounded-lg transition {{ request()->routeIs('units.*') ? 'bg-kpi-light' : '' }}">
                                <i class="fa fa-truck w-6 text-center flex-shrink-0"></i> <span class="ml-2 truncate">Data Kendaraan</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('spv.operators.index') }}" class="flex items-center px-4 py-3 hover:bg-kpi-light rounded-lg transition {{ request()->routeIs('spv.operators.*') ? 'bg-kpi-light' : '' }}">
                                <i class="fa fa-users w-6 text-center flex-shrink-0"></i> <span class="ml-2 truncate">Data Operator</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('spv.team') }}" class="flex items-center px-4 py-3 hover:bg-kpi-light rounded-lg transition {{ request()->routeIs('spv.team') ? 'bg-kpi-light' : '' }}">
                                <i class="fa fa-users w-6 text-center flex-shrink-0"></i> <span class="ml-2 truncate">Struktur Tim</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('sop.index') }}" class="flex items-center px-4 py-3 hover:bg-kpi-light rounded-lg transition {{ request()->routeIs('sop.index') ? 'bg-kpi-light' : '' }}">
                                <i class="fa fa-book-open w-6 text-center flex-shrink-0"></i> <span class="ml-2 truncate">SOP Aplikasi</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('spv.foreman_activity') }}" class="flex items-center px-4 py-3 hover:bg-kpi-light rounded-lg transition {{ request()->routeIs('spv.foreman_activity') ? 'bg-kpi-light' : '' }}">
                                <i class="fa fa-calendar w-6 text-center flex-shrink-0"></i> <span class="ml-2 truncate">Monitor Foreman</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('developer.vendors.index') }}" class="flex items-center px-4 py-3 hover:bg-kpi-light rounded-lg transition {{ request()->routeIs('developer.vendors.*') ? 'bg-kpi-light' : '' }}">
                                <i class="fa fa-building w-6 text-center flex-shrink-0"></i> <span class="ml-2 truncate">Kelola Vendor</span>
                            </a>
                        </li>

                        
                    @endif

                    {{-- ========================================= --}}
                    {{-- 3. MENU FOREMAN --}}
                    {{-- ========================================= --}}
                    @if(Auth::user()->role == 'foreman')
                        <li>
                            <a href="/dashboard/general" class="flex items-center px-4 py-3 hover:bg-kpi-light rounded-lg transition {{ request()->is('dashboard/general') ? 'bg-kpi-light' : '' }}">
                                <i class="fa fa-home w-6 text-center flex-shrink-0"></i> <span class="ml-2 truncate">Beranda</span>
                            </a>
                        </li>

                        <li class="px-4 pt-4 pb-2 text-[10px] font-bold text-blue-300 uppercase tracking-widest opacity-70">Timesheet</li>
                        <li>
                            <a href="{{ route('timesheet.create') }}" class="flex items-center px-4 py-3 hover:bg-kpi-light rounded-lg transition {{ request()->routeIs('timesheet.create') ? 'bg-kpi-light' : '' }}">
                                <i class="fa fa-plus-circle w-6 text-center flex-shrink-0"></i> <span class="ml-2 truncate">Input Timesheet</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('foreman.rekan') }}" class="flex items-center px-4 py-3 hover:bg-kpi-light rounded-lg transition {{ request()->routeIs('foreman.rekan') ? 'bg-kpi-light' : '' }}">
                                <i class="fa fa-users w-6 text-center flex-shrink-0"></i> <span class="ml-2 truncate">Rekan Foreman</span>
                            </a>
                        </li>
                        
                        <li class="px-4 pt-4 pb-2 text-[10px] font-bold text-blue-300 uppercase tracking-widest opacity-70">Referensi</li>
                        <li>
                            <a href="{{ route('units.index') }}" class="flex items-center px-4 py-3 hover:bg-kpi-light rounded-lg transition {{ request()->routeIs('units.*') ? 'bg-kpi-light' : '' }}">
                                <i class="fa fa-truck w-6 text-center flex-shrink-0"></i> <span class="ml-2 truncate">Data Kendaraan</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('spv.operators.index') }}" class="flex items-center px-4 py-3 hover:bg-kpi-light rounded-lg transition {{ request()->routeIs('spv.operators.*') ? 'bg-kpi-light' : '' }}">
                                <i class="fa fa-users w-6 text-center flex-shrink-0"></i> <span class="ml-2 truncate">Data Operator</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('sop.index') }}" class="flex items-center px-4 py-3 hover:bg-kpi-light rounded-lg transition {{ request()->routeIs('sop.index') ? 'bg-kpi-light' : '' }}">
                                <i class="fa fa-book-open w-6 text-center flex-shrink-0"></i> <span class="ml-2 truncate">SOP Aplikasi</span>
                            </a>
                        </li>

                        
                    @endif

                    {{-- ========================================= --}}
                    {{-- 4. MENU VENDOR --}}
                    {{-- ========================================= --}}
                    @if(Auth::user()->role == 'vendor')
                        <li>
                            <a href="/dashboard/vendor" class="flex items-center px-4 py-3 hover:bg-kpi-light rounded-lg transition {{ request()->is('dashboard/vendor') ? 'bg-kpi-light' : '' }}">
                                <i class="fa fa-building w-6 text-center flex-shrink-0"></i> <span class="ml-2 truncate">Dashboard Vendor</span>
                            </a>
                        </li>
                        
                        <li class="px-4 pt-4 pb-2 text-[10px] font-bold text-blue-300 uppercase tracking-widest opacity-70">Aset & Personil</li>
                        <li>
                            <a href="{{ route('vendor.my_equipments.index') }}" class="flex items-center px-4 py-3 hover:bg-kpi-light rounded-lg transition {{ request()->routeIs('vendor.my_equipments.*') ? 'bg-kpi-light' : '' }}">
                                <i class="fa fa-truck-moving w-6 text-center flex-shrink-0"></i> <span class="ml-2 truncate">Unit Saya</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('operators.index') }}" class="flex items-center px-4 py-3 hover:bg-kpi-light rounded-lg transition {{ request()->routeIs('operators.*') ? 'bg-kpi-light' : '' }}">
                                <i class="fa fa-id-card w-6 text-center flex-shrink-0"></i> <span class="ml-2 truncate">Data Operator</span>
                            </a>
                        </li>

                        <li class="px-4 pt-4 pb-2 text-[10px] font-bold text-blue-300 uppercase tracking-widest opacity-70">Monitor & Laporan</li>
                        <li>
                            <a href="{{ route('vendor.storing.index') }}" class="flex items-center px-4 py-3 hover:bg-kpi-light rounded-lg transition {{ request()->routeIs('vendor.storing.*') ? 'bg-kpi-light' : '' }}">
                                <i class="fa fa-tools w-6 text-center flex-shrink-0"></i> <span class="ml-2 truncate">Laporan Storing</span>
                            </a>
                        </li>
                    @endif

                    {{-- ========================================== --}}
                    {{-- MENU KHUSUS DEVELOPER (SUPER ADMIN) --}}
                    {{-- ========================================== --}}
                    @if(auth()->check() && auth()->user()->role === 'developer')
                        <li class="mt-4 pt-4 border-t border-blue-800/50">
                            <div class="px-4 py-2 text-[10px] font-bold text-blue-300 uppercase tracking-widest opacity-50 truncate">Developer Panel</div>
                        </li>
                        
                        {{-- Menu 1: Kelola Akun (User Management) --}}
                        <li>
                            <a href="{{ route('developer.users.index') }}" 
                               class="flex items-center px-4 py-3 rounded-lg transition-all duration-200 {{ request()->routeIs('developer.users.*') ? 'bg-blue-600 text-white shadow-md' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
                                <i class="fa fa-users-cog w-6 text-center text-lg flex-shrink-0"></i> 
                                <span class="ml-2 font-bold text-sm truncate">Kelola Akun (User)</span>
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('developer.vendors.index') }}"
                               class="flex items-center px-4 py-3 mt-1 rounded-lg transition-all duration-200 {{ request()->routeIs('developer.vendors.*') ? 'bg-blue-600 text-white shadow-md' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
                                <i class="fa fa-building w-6 text-center text-lg flex-shrink-0"></i>
                                <span class="ml-2 font-bold text-sm truncate">Kelola Vendor</span>
                            </a>
                        </li>

                        {{-- Menu 2: Switch Account (God Mode) --}}
                        <li>
                            <a href="#" onclick="document.getElementById('dev_god_mode').style.display='flex'" 
                               class="flex items-center px-4 py-3 mt-1 text-yellow-300 hover:bg-white/10 rounded-lg text-xs font-bold uppercase tracking-widest transition-all duration-200">
                                <i class="fa fa-terminal w-6 text-center text-lg flex-shrink-0"></i> 
                                <span class="ml-2 truncate">Switch Account</span>
                            </a>
                        </li>
                    @endif
                    
                </ul>
            </nav>

            {{-- FOOTER SIDEBAR --}}
            <div class="p-4 border-t border-blue-800 bg-blue-900/30 flex-shrink-0">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center justify-center px-4 py-2 bg-red-800/80 hover:bg-red-700 text-white rounded-lg transition shadow-md group">
                        <i class="fa fa-sign-out-alt mr-2 group-hover:-translate-x-1 transition-transform"></i> 
                        <span class="font-bold text-sm truncate">KELUAR</span>
                    </button>
                </form>
                <div class="text-center mt-3 text-[10px] text-blue-300 opacity-60 truncate">
                    &copy; {{ date('Y') }} KPI E-Timesheet v1.2
                </div>
            </div>

        </aside>

        {{-- MAIN CONTENT WRAPPER --}}
        <main class="flex-1 flex flex-col overflow-hidden w-full transition-all duration-300">
            <header class="bg-white shadow-sm h-16 flex items-center justify-between px-6 relative z-40">                
                <div class="flex items-center gap-4">
                    <button id="sidebarToggle" class="text-gray-500 hover:text-blue-600 focus:outline-none transition transform active:scale-95">
                        <i class="fa fa-bars text-xl"></i>
                    </button>
                    <h2 class="text-xl font-bold text-gray-800 truncate">@yield('header_title', 'Dashboard')</h2>
                </div>

                {{-- KOTAK KANAN: TANGGAL + JAM + LONCENG NOTIF --}}
                <div class="flex items-center gap-6">
                    <div class="text-sm text-gray-500 font-medium hidden md:flex items-center gap-3">
                        <span><i class="far fa-calendar-alt mr-1.5"></i>{{ date('l, d F Y') }}</span>
                        <span class="text-gray-300">|</span>
                        <span class="font-mono font-semibold text-gray-700 tracking-wide" id="liveClock"></span>
                    </div>

                    <div class="relative group" x-data="{ open: false }">
                        <button @click="open = !open" class="relative p-2 text-gray-500 hover:text-blue-600 transition focus:outline-none">
                            <i class="fa fa-bell text-xl"></i>
                            
                            @if(auth()->check() && auth()->user()->unreadNotifications->count() > 0)
                                <span class="absolute top-0 right-0 inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold leading-none text-white transform translate-x-1/4 -translate-y-1/4 bg-red-600 rounded-full">
                                    {{ auth()->user()->unreadNotifications->count() }}
                                </span>
                            @endif
                        </button>

                        <div x-show="open" @click.away="open = false" x-transition.opacity.duration.200ms class="absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-xl border border-gray-100 overflow-hidden z-50" style="display: none;">
                            
                            <div class="bg-gray-50 px-4 py-3 border-b border-gray-100 flex justify-between items-center">
                                <h3 class="text-sm font-bold text-gray-700">Notifikasi</h3>
                                @if(auth()->check() && auth()->user()->unreadNotifications->count() > 0)
                                    <form action="{{ route('notifications.readAll') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="text-[10px] uppercase tracking-wide text-blue-600 hover:text-blue-800 font-bold transition">Tandai Dibaca</button>
                                    </form>
                                @endif
                            </div>
                            
                            <div class="max-h-80 overflow-y-auto">
                                @if(auth()->check() && auth()->user()->notifications)
                                    @forelse(auth()->user()->notifications->take(5) as $notification)
                                        <a href="{{ $notification->data['url'] }}" class="notif-link block px-4 py-3 border-b border-gray-50 hover:bg-blue-50 transition {{ $notification->read_at === null ? 'bg-white' : 'bg-gray-50 opacity-70' }}">
                                            <p class="text-xs text-gray-800 {{ $notification->read_at === null ? 'font-bold' : '' }}">
                                                {{ $notification->data['message'] }}
                                            </p>
                                            <p class="text-[10px] text-gray-500 mt-1">
                                                <i class="fa fa-file-alt mr-1"></i> {{ $notification->data['timesheet_no'] }} &bull; {{ $notification->created_at->diffForHumans() }}
                                            </p>
                                        </a>
                                    @empty
                                        <div class="px-4 py-8 text-center text-sm text-gray-500">
                                            <div class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-2 text-gray-400">
                                                <i class="fa fa-bell-slash text-xl"></i>
                                            </div>
                                            Belum ada notifikasi baru.
                                        </div>
                                    @endforelse
                                @endif
                            </div>
                            
                            <div class="bg-gray-50 px-4 py-2 border-t border-gray-100 text-center">
                                <button onclick="openAllNotificationsModal()" class="text-xs text-gray-500 hover:text-blue-600 font-medium cursor-pointer">Lihat Semua Notifikasi</button>
                            </div>
                        </div>
                    </div>
                </div>

            </header>

            <div class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 p-6">
                <div id="auto-refresh-zone">
                    @yield('content')
                </div>
            </div>
        </main>

    </div>

    {{-- MODAL SEMUA NOTIFIKASI --}}
    <div id="allNotificationsModal" class="fixed inset-0 z-[95] hidden bg-black bg-opacity-50 flex items-center justify-center transition-opacity">
        <div class="bg-white rounded-xl shadow-2xl w-11/12 md:w-3/4 lg:w-2/3 max-h-[90vh] flex flex-col transform transition-all">
            <div class="p-4 border-b border-gray-100 flex justify-between items-center bg-gradient-to-r from-blue-50 to-indigo-50 rounded-t-xl">
                <h3 class="text-lg font-bold text-gray-800"><i class="fa fa-bell text-blue-600 mr-2"></i>Semua Notifikasi</h3>
                <button type="button" onclick="closeAllNotificationsModal()" class="text-gray-400 hover:text-red-600 text-2xl font-bold transition">&times;</button>
            </div>
            
            <div class="p-4 overflow-y-auto custom-scrollbar" id="allNotificationsContent" style="max-height: calc(90vh - 200px);">
                <div class="text-center py-10">
                    <i class="fa fa-spinner fa-spin text-4xl text-blue-500"></i>
                    <p class="mt-3 text-gray-500 font-semibold">Mengambil notifikasi...</p>
                </div>
            </div>

            <div class="border-t border-gray-100 p-4 bg-gray-50 flex justify-between items-center rounded-b-xl">
                <button id="markAllAsReadBtn" onclick="markAllNotificationsAsRead()" class="text-sm text-blue-600 hover:text-blue-800 font-semibold transition" style="display:none;">
                    <i class="fa fa-check-double mr-1"></i> Tandai Semua Dibaca
                </button>
                <button onclick="closeAllNotificationsModal()" class="px-4 py-2 bg-gray-300 text-gray-800 rounded-lg hover:bg-gray-400 font-medium transition">Tutup</button>
            </div>
        </div>
    </div>

    <div id="globalNotifModal" class="fixed inset-0 z-[90] hidden bg-black bg-opacity-50 flex items-center justify-center transition-opacity">
        <div class="bg-white rounded-xl shadow-2xl w-11/12 md:w-4/5 lg:w-3/4 max-h-[95vh] flex flex-col transform transition-all">
            <div class="p-4 border-b border-gray-100 flex justify-between items-center bg-gray-50 rounded-t-xl">
                <h3 class="text-lg font-bold text-gray-800"><i class="fa fa-file-alt text-blue-600 mr-2"></i>Detail Timesheet</h3>
                <button type="button" onclick="closeGlobalNotifModal()" class="text-gray-400 hover:text-red-600 text-2xl font-bold">&times;</button>
            </div>
            
            {{-- Tempat Kodingan _modal_detail.blade.php akan disuntik --}}
            <div class="p-5 overflow-y-auto custom-scrollbar bg-gray-50" id="globalNotifModalContent">
            </div>
        </div>
    </div>

    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.tailwindcss.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        function closeGlobalNotifModal() {
            $('#globalNotifModal').addClass('hidden');
            setTimeout(() => { $('#globalNotifModalContent').empty(); }, 300); 
        }

        // LIVE CLOCK
        function updateClock() {
            const now = new Date();
            const h = String(now.getHours()).padStart(2, '0');
            const m = String(now.getMinutes()).padStart(2, '0');
            const s = String(now.getSeconds()).padStart(2, '0');
            const el = document.getElementById('liveClock');
            if (el) el.textContent = h + ':' + m + ':' + s;
        }
        updateClock();
        setInterval(updateClock, 1000);

        // LOGIC SLIDE SIDEBAR
        $(document).ready(function() {
            if ($(window).width() < 768) {
                $('#sidebar').removeClass('w-64').addClass('w-0');
            }

            $('#sidebarToggle').click(function() {
                const sidebar = $('#sidebar');
                if (sidebar.hasClass('w-64')) {
                    sidebar.removeClass('w-64').addClass('w-0');
                } else {
                    sidebar.removeClass('w-0').addClass('w-64');
                }
                setTimeout(function() { $(window).trigger('resize'); }, 300);
            });
        });

        // FUNGSI INIT DATATABLE
        function initKPITable(selector) {
            if ($(selector).length === 0) return;
            if ($.fn.DataTable.isDataTable(selector)) $(selector).DataTable().destroy();

            $(selector).DataTable({
                responsive: true,
                order: [],
                language: {
                    search: "",
                    searchPlaceholder: "Cari data...",
                    lengthMenu: "Show _MENU_",
                    info: "Hal _PAGE_ dari _PAGES_",
                    paginate: { first: "«", last: "»", next: "›", previous: "‹" },
                    emptyTable: "Tidak ada data tersedia"
                },
                dom: '<"flex flex-col md:flex-row justify-between items-center mb-6 gap-4"lf>rt<"flex flex-col md:flex-row justify-between items-center mt-6 gap-4"ip>',
                initComplete: function() {
                    $('.dataTables_filter input').addClass('focus:ring-2 focus:ring-blue-500 shadow-sm text-sm w-full md:w-64 border-gray-300 rounded-lg p-2 transition');
                    $('.dataTables_length select').addClass('focus:ring-2 focus:ring-blue-500 shadow-sm text-sm border-gray-300 rounded-lg p-2 cursor-pointer transition');
                }
            });
        }

        // FUNGSI HANDLE ACTION (Approve/Reject)
        function handleDocAction(id, action, urlBase, csrfToken) {
            let isApprove = (action === 'approve');
            let swalConfig = {
                title: isApprove ? 'Setujui Dokumen?' : 'Tolak Dokumen?',
                icon: isApprove ? 'question' : 'warning',
                showCancelButton: true,
                confirmButtonColor: isApprove ? '#10B981' : '#EF4444',
                confirmButtonText: isApprove ? 'Ya, Lanjutkan' : 'Tolak',
                cancelButtonText: 'Batal'
            };

            if (!isApprove) {
                swalConfig.input = 'textarea';
                swalConfig.inputPlaceholder = 'Masukkan alasan penolakan...';
                swalConfig.inputValidator = (value) => { if (!value) return 'Alasan wajib diisi!'; };
            } else {
                swalConfig.text = "Status dokumen akan diperbarui permanen.";
            }

            Swal.fire(swalConfig).then((result) => {
                if (result.isConfirmed) {
                    let reason = (!isApprove) ? result.value : '';
                    Swal.fire({ title: 'Memproses...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });

                    $.ajax({
                        url: urlBase + '/' + id,
                        type: 'POST',
                        data: { _token: csrfToken, action: action, reason: reason },
                        success: function(response) {
                            Swal.fire({
                                title: 'Berhasil!', text: 'Data diperbarui.', icon: 'success', timer: 1500, showConfirmButton: false
                            }).then(() => { location.reload(); });
                        },
                        error: function() {
                            Swal.fire('Gagal!', 'Terjadi kesalahan sistem.', 'error');
                        }
                    });
                }
            });
        }

        $(document).ready(function() {
            // EVENT DELEGATION UNTUK TOMBOL DELETE
            $(document).on('click', '.btn-delete', function(e) {
                e.preventDefault(); 
                
                let id = $(this).data('id');
                let url = "{{ route('timesheet.destroy', ':id') }}".replace(':id', id);

                Swal.fire({
                    title: 'Yakin mau dihapus?',
                    text: "Laporan ini akan dibatalkan secara permanen!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#9ca3af',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: url,
                            type: 'DELETE',
                            data: {
                                _token: '{{ csrf_token() }}'
                            },
                            success: function(response) {
                                if(response.status === 'success') {
                                    Swal.fire('Terhapus!', response.message, 'success').then(() => {
                                        location.reload(); 
                                    });
                                } else {
                                    Swal.fire('Gagal!', response.message, 'error');
                                }
                            },
                            error: function(xhr) {
                                let msg = xhr.responseJSON ? xhr.responseJSON.message : 'Terjadi kesalahan sistem.';
                                Swal.fire('Gagal!', msg, 'error');
                            }
                        });
                    }
                });
            });

            // EVENT DELEGATION UNTUK LINK NOTIFIKASI
            $(document).on('click', '.notif-link', function(e) {
                e.preventDefault(); 
                
                let fullUrl = $(this).attr('href');
                
                // JURUS ANTI CRASH: Cek apakah URL-nya butuh dipotong atau nggak
                let url = fullUrl;
                try {
                    // Kalau full http://... potong ambil path-nya aja
                    url = new URL(fullUrl).pathname; 
                } catch(err) {
                    // Kalau udah /timesheet/25, biarin aja nggak usah dipotong
                }

                // Tampilkan Modal Loading
                $('#globalNotifModalContent').html('<div class="text-center py-10"><i class="fa fa-spinner fa-spin text-4xl text-blue-500"></i><p class="mt-3 text-gray-500 font-bold">Mengambil data dokumen...</p></div>');
                $('#globalNotifModal').removeClass('hidden');

                // Tembak Data
                $.ajax({
                    url: url,
                    type: 'GET',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest' // Paksa kasih tau Laravel ini adalah AJAX!
                    },
                    success: function(response) {
                        $('#globalNotifModalContent').html(response); 
                    },
                    error: function() {
                        $('#globalNotifModalContent').html('<div class="text-center py-10 text-red-500"><i class="fa fa-exclamation-triangle text-4xl mb-3"></i><p class="font-bold">Gagal memuat dokumen. Silakan coba lagi.</p></div>');
                    }
                });
            });
        });

      $(document).ready(function() {
            const urlParams = new URLSearchParams(window.location.search);
            const timesheetIdToOpen = urlParams.get('show_timesheet');

            if (timesheetIdToOpen) {
                window.history.replaceState(null, null, window.location.pathname);
                
                $('#globalNotifModalContent').html('<div class="text-center py-10"><i class="fa fa-spinner fa-spin text-4xl text-blue-500"></i><p class="mt-3 text-gray-500 font-bold">Mengambil data dokumen dari email...</p></div>');
                $('#globalNotifModal').removeClass('hidden');

                // Tembak Data via AJAX
                $.ajax({
                    url: '/timesheet/' + timesheetIdToOpen, 
                    type: 'GET',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest' // Satpam Anti Error
                    },
                    success: function(response) {
                        $('#globalNotifModalContent').html(response); 
                    },
                    error: function() {
                        $('#globalNotifModalContent').html('<div class="text-center py-10 text-red-500"><i class="fa fa-exclamation-triangle text-4xl mb-3"></i><p class="font-bold">Gagal memuat dokumen. Dokumen mungkin sudah dihapus.</p></div>');
                    }
                });
            }

            // 1. Ambil jumlah notif saat ini pas halaman dibuka
            let currentNotifCount = {{ auth()->check() ? auth()->user()->unreadNotifications->count() : 0 }};
            
            // 2. Load file suara 
            let notifSound = new Audio('/audio/notif.wav');
            
            // FLAG ALARM UNTUK AUTO REFRESH
            window.needRefresh = false;

            // 3. RADAR NOTIFIKASI (Mengecek tiap 10 detik)
            setInterval(function() {
                $.ajax({
                    url: '/api/check-notif',
                    type: 'GET',
                    success: function(response) {
                        if(response.count > currentNotifCount) {
                            // MUTERIN SUARA TING!
                            notifSound.play().catch(function(error) {
                                console.log("Browser memblokir suara autoplay.");
                            });

                            // Bikin Alert Pop-up
                            const Toast = Swal.mixin({
                                toast: true,
                                position: "top-end",
                                showConfirmButton: false,
                                timer: 4000,
                                timerProgressBar: true,
                            });
                            Toast.fire({
                                icon: "info",
                                title: "Ada Dokumen Baru Masuk!"
                            });

                            window.needRefresh = true; 
                        }
                        currentNotifCount = response.count;
                    }
                });
            }, 10000); 

            // 4. SATPAM PENGECEK LAYAR (Mengecek tiap 1 detik)
            setInterval(function() {
                if (window.needRefresh) {
                    if (window.disableAutoRefreshZone) {
                        return;
                    }

                    let isGlobalModalOpen = !$('#globalNotifModal').hasClass('hidden');
                    let isDetailModalOpen = !$('#modalDetailTimesheet').hasClass('hidden');
                    let isSweetAlertOpen = Swal.isVisible(); 

                    if (!isGlobalModalOpen && !isDetailModalOpen && !isSweetAlertOpen) {
                        $('#auto-refresh-zone').load(location.href + ' #auto-refresh-zone > *', function() {
                            if (typeof initKPITable === 'function') {
                                if ($('#tblManager').length) initKPITable('#tblManager');
                                if ($('#tblSpv').length) initKPITable('#tblSpv');
                            }
                            console.log("Tabel & Angka Dashboard diupdate!");
                        });
                        window.needRefresh = false; 
                    }
                }
            }, 1000);
        });
    </script>
    
    <script>
        // ==========================================
        // FUNGSI MODAL SEMUA NOTIFIKASI
        // ==========================================
        function openAllNotificationsModal() {
            $('#allNotificationsModal').removeClass('hidden');
            loadAllNotifications();
        }

        function closeAllNotificationsModal() {
            $('#allNotificationsModal').addClass('hidden');
            setTimeout(() => { $('#allNotificationsContent').empty(); }, 300);
        }

        function loadAllNotifications() {
            $.ajax({
                url: '{{ route("notifications.all") }}',
                type: 'GET',
                success: function(response) {
                    let html = '';
                    
                    if (response.notifications && response.notifications.length > 0) {
                        response.notifications.forEach(function(notif) {
                            const bgClass = notif.read_at === null ? 'bg-blue-50 border-l-4 border-blue-500' : 'bg-gray-50';
                            const fontClass = notif.read_at === null ? 'font-semibold' : 'font-normal opacity-70';
                            const timestamp = new Date(notif.created_at).toLocaleDateString('id-ID', {
                                year: 'numeric',
                                month: 'short',
                                day: 'numeric',
                                hour: '2-digit',
                                minute: '2-digit'
                            });

                            html += `
                                <a href="${notif.data.url}" class="notif-link-modal block p-4 mb-2 rounded-lg border border-gray-200 ${bgClass} hover:shadow-md transition cursor-pointer">
                                    <div class="flex justify-between items-start">
                                        <div class="flex-1">
                                            <p class="text-sm ${fontClass} text-gray-800">
                                                ${notif.data.message}
                                            </p>
                                            <p class="text-xs text-gray-500 mt-2">
                                                <i class="fa fa-file-alt mr-1"></i> ${notif.data.timesheet_no}
                                            </p>
                                        </div>
                                        ${notif.read_at === null ? '<span class="ml-2 inline-flex items-center justify-center w-2 h-2 bg-blue-600 rounded-full"></span>' : ''}
                                    </div>
                                    <p class="text-[10px] text-gray-400 mt-2">
                                        <i class="fa fa-clock mr-1"></i> ${timestamp}
                                    </p>
                                </a>
                            `;
                        });

                        $('#markAllAsReadBtn').show();
                    } else {
                        html = `
                            <div class="px-4 py-12 text-center text-sm text-gray-500">
                                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3 text-gray-400">
                                    <i class="fa fa-bell-slash text-2xl"></i>
                                </div>
                                <p class="font-semibold">Belum ada notifikasi.</p>
                                <p class="text-xs mt-1">Anda akan menerima notifikasi saat ada pembaruan baru.</p>
                            </div>
                        `;
                        $('#markAllAsReadBtn').hide();
                    }

                    $('#allNotificationsContent').html(html);
                    
                    // Add event listeners untuk klik notifikasi
                    $('.notif-link-modal').on('click', function(e) {
                        e.preventDefault();
                        let url = $(this).attr('href');
                        closeAllNotificationsModal();
                        window.location.href = url;
                    });
                },
                error: function() {
                    $('#allNotificationsContent').html(`
                        <div class="text-center py-10 text-red-500">
                            <i class="fa fa-exclamation-triangle text-3xl mb-3"></i>
                            <p class="font-semibold">Gagal memuat notifikasi</p>
                            <p class="text-xs mt-1">Silakan coba lagi atau refresh halaman</p>
                        </div>
                    `);
                }
            });
        }

        function markAllNotificationsAsRead() {
            $.ajax({
                url: '{{ route("notifications.readAll") }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function() {
                    Swal.fire({
                        title: 'Berhasil!',
                        text: 'Semua notifikasi telah ditandai dibaca.',
                        icon: 'success',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(function() {
                        loadAllNotifications();
                    });
                },
                error: function() {
                    Swal.fire('Gagal!', 'Terjadi kesalahan saat menandai notifikasi.', 'error');
                }
            });
        }
    </script>

    {{-- Ini sepertinya view partial lu, gue biarin tetep ada --}}
    @include('partials.admin-switcher')  
    
    @stack('scripts')
</body>
</html>

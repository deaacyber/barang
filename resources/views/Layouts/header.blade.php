<header class="fixed top-0 left-0 right-0 bg-white/80 backdrop-blur-md z-40 border-b border-gray-100/50">
    <div class="px-4 md:px-8 h-16 flex items-center justify-between">
        <div class="flex items-center gap-4">
            {{-- TOMBOL MENU MOBILE --}}
            <button id="menu-toggle" class="w-10 h-10 flex items-center justify-center bg-pro_navy text-white rounded-xl hover:bg-pro_blue hover:shadow-lg hover:shadow-pro_navy/20 transition-all duration-300 active:scale-95">
                <i class="fas fa-bars"></i>
            </button>
            
            {{-- LOGO --}}
            <div class="flex items-center gap-3 group cursor-pointer">
                <div>
                    <h1 class="text-lg font-black text-pro_navy leading-none tracking-tight">Manajemen Barang</h1>
                    <p class="text-[10px] uppercase tracking-widest font-bold text-gray-400 mt-1">Pro.com</p>
                </div>
            </div>
        </div>
        
        <div class="flex items-center gap-5">
            {{-- NOTIFIKASI SYSTEM (UPDATED) --}}
            <div class="relative hidden md:block" id="notif-container">
                {{-- Kalkulasi Data --}}
                @php
                    $stokMenipis = \App\Models\Produk::where('stok', '>', 0)
                        ->where('stok', '<=', DB::raw('stok_minimum'))
                        ->count();
                    $stokHabis = \App\Models\Produk::where('stok', 0)->count();
                    $totalNotif = $stokMenipis + $stokHabis;
                @endphp

                {{-- Tombol Trigger --}}
                <button onclick="toggleNotif()" 
                        class="w-10 h-10 flex items-center justify-center bg-gray-50 text-gray-500 rounded-xl hover:bg-white hover:text-pro_blue hover:shadow-sm border border-transparent hover:border-gray-100 transition-all duration-300 relative">
                    <i class="fas fa-bell"></i>
                    @if($totalNotif > 0)
                    <span class="absolute top-2 right-2.5 w-2 h-2 bg-red-500 rounded-full border-2 border-white animate-pulse"></span>
                    @endif
                </button>
                
                {{-- Badge Angka --}}
                @if($totalNotif > 0)
                <span onclick="toggleNotif()" class="cursor-pointer absolute -top-1 -right-1 bg-red-500 text-white text-[10px] w-5 h-5 rounded-full flex items-center justify-center font-black shadow-sm ring-2 ring-white hover:scale-110 transition-transform">
                    {{ $totalNotif }}
                </span>
                @endif

                {{-- DROPDOWN MENU NOTIFIKASI --}}
                <div id="notif-dropdown" 
                     class="hidden absolute right-0 top-14 w-80 bg-white rounded-2xl shadow-xl ring-1 ring-black ring-opacity-5 z-50 transform origin-top-right transition-all duration-200">
                    
                    {{-- Header Dropdown --}}
                    <div class="px-4 py-3 border-b border-gray-100 bg-gray-50/50 rounded-t-2xl flex justify-between items-center">
                        <h3 class="text-sm font-bold text-gray-700">Notifikasi Sistem</h3>
                        <span class="bg-blue-100 text-blue-600 text-[10px] font-bold px-2 py-0.5 rounded-full">{{ $totalNotif }} Baru</span>
                    </div>

                    {{-- Isi Dropdown --}}
                    <div class="max-h-64 overflow-y-auto custom-scrollbar">
                        @if($totalNotif == 0)
                            {{-- State Kosong --}}
                            <div class="px-4 py-6 text-center">
                                <div class="w-12 h-12 bg-green-50 rounded-full flex items-center justify-center mx-auto mb-2">
                                    <i class="fas fa-check-circle text-green-500 text-xl"></i>
                                </div>
                                <p class="text-gray-500 text-xs font-medium">Stok aman terkendali!</p>
                            </div>
                        @else
                            {{-- List Stok Habis --}}
                            @if($stokHabis > 0)
                            <a href="{{ route('barang.index', ['status' => 'habis']) }}" class="block px-4 py-3 hover:bg-red-50/50 transition-colors group border-l-4 border-transparent hover:border-red-500 border-b border-gray-50">
                                <div class="flex items-start gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-red-100 text-red-500 flex items-center justify-center flex-shrink-0">
                                        <i class="fas fa-exclamation-triangle text-xs"></i>
                                    </div>
                                    <div>
                                        <p class="text-xs font-bold text-gray-700 group-hover:text-red-600 transition-colors">Stok Habis</p>
                                        <p class="text-[10px] text-gray-500 mt-0.5">Terdapat <span class="font-bold text-red-500">{{ $stokHabis }} barang</span> stok 0.</p>
                                    </div>
                                </div>
                            </a>
                            @endif

                            {{-- List Stok Menipis --}}
                            @if($stokMenipis > 0)
                            <a href="{{ route('barang.index', ['status' => 'menipis']) }}" class="block px-4 py-3 hover:bg-yellow-50/50 transition-colors group border-l-4 border-transparent hover:border-yellow-500 border-b border-gray-50">
                                <div class="flex items-start gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-yellow-100 text-yellow-600 flex items-center justify-center flex-shrink-0">
                                        <i class="fas fa-boxes text-xs"></i>
                                    </div>
                                    <div>
                                        <p class="text-xs font-bold text-gray-700 group-hover:text-yellow-600 transition-colors">Stok Menipis</p>
                                        <p class="text-[10px] text-gray-500 mt-0.5">Terdapat <span class="font-bold text-yellow-600">{{ $stokMenipis }} barang</span> hampir habis.</p>
                                    </div>
                                </div>
                            </a>
                            @endif
                        @endif
                    </div>

                    {{-- Footer Dropdown --}}
                    <div class="px-4 py-2.5 bg-gray-50 rounded-b-2xl border-t border-gray-100 text-center">
                        <a href="{{ route('laporan.index') }}" class="text-[10px] font-bold text-pro_blue hover:text-blue-700 transition-colors flex items-center justify-center gap-1">
                            Lihat Laporan Lengkap <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="h-8 w-[1px] bg-gray-200 hidden md:block"></div>
            
            {{-- PROFIL USER --}}
            <div class="flex items-center gap-4">
            @auth
                {{-- Teks Nama (Hidden di Mobile) --}}
                <div class="text-right hidden md:block">
                    <p class="text-sm font-bold text-gray-700 leading-none tracking-tight">{{ Auth::user()->nama_lengkap ?? Auth::user()->name }}</p>
                    <div class="flex items-center justify-end gap-1 mt-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse"></span>
                        <p class="text-[10px] font-medium text-pro_blue bg-blue-50 px-2 py-0.5 rounded-full">
                            {{ Auth::user()->username }}
                        </p>
                    </div>
                </div>
                
                {{-- Avatar Modern (Lingkaran) --}}
                <div class="relative group cursor-pointer" onclick="toggleUserMenu()">
                    {{-- Efek Glow di belakang --}}
                    <div class="absolute inset-0 bg-pro_blue blur-md opacity-20 group-hover:opacity-40 transition-opacity duration-300 rounded-full"></div>
                    
                    {{-- Container Gradient Ring --}}
                    <div class="relative p-[3px] rounded-full bg-gradient-to-tr from-pro_blue via-purple-500 to-pink-500 hover:scale-105 transition-transform duration-300 shadow-lg shadow-blue-500/20">
                        <div class="bg-white rounded-full p-[2px]">
                            @if(Auth::user()->foto)
                            <img src="{{ asset('assets/profil/' . Auth::user()->foto) }}" 
                                alt="{{ Auth::user()->nama_lengkap }}"
                                class="w-9 h-9 rounded-full object-cover"
                                >
                            @else
                            <div class="w-9 h-9 bg-gray-50 rounded-full flex items-center justify-center text-pro_navy font-black text-sm">
                                {{ substr(Auth::user()->nama_lengkap ?? 'U', 0, 1) }}
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endauth
            </div>
        </div>
    </div>

    {{-- STATS BAR (Desktop Only) --}}
    <div class="bg-white border-t border-gray-100 hidden md:block">
        <div class="px-8 py-2.5">
            <div class="flex items-center justify-between text-sm">
                @php
                    $totalBarang = \App\Models\Produk::count();
                    $totalStok = \App\Models\Produk::sum('stok');
                    $totalNilai = \App\Models\Produk::sum(DB::raw('stok * harga_beli'));
                @endphp
                <div class="flex items-center gap-8">
                    <div class="flex items-center gap-2.5 group">
                        <div class="w-8 h-8 rounded-lg bg-blue-50 flex items-center justify-center group-hover:bg-blue-500 transition-colors duration-300">
                            <i class="fas fa-box text-blue-500 group-hover:text-white text-xs"></i>
                        </div>
                        <div>
                            <span class="block text-[10px] text-gray-400 font-bold uppercase leading-none">Produk</span>
                            <span class="font-black text-pro_navy">{{ $totalBarang }}</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-2.5 group">
                        <div class="w-8 h-8 rounded-lg bg-green-50 flex items-center justify-center group-hover:bg-green-500 transition-colors duration-300">
                            <i class="fas fa-layer-group text-green-500 group-hover:text-white text-xs"></i>
                        </div>
                        <div>
                            <span class="block text-[10px] text-gray-400 font-bold uppercase leading-none">Unit</span>
                            <span class="font-black text-pro_navy">{{ $totalStok }}</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-2.5 group">
                        <div class="w-8 h-8 rounded-lg bg-purple-50 flex items-center justify-center group-hover:bg-purple-500 transition-colors duration-300">
                            <i class="fas fa-money-bill-wave text-purple-500 group-hover:text-white text-xs"></i>
                        </div>
                        <div>
                            <span class="block text-[10px] text-gray-400 font-bold uppercase leading-none">Valuasi</span>
                            <span class="font-black text-pro_navy">{{ \App\Models\Produk::formatRupiah($totalNilai) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

<div id="menu-overlay" class="fixed inset-0 bg-black/50 z-50 hidden transition-opacity duration-300"></div>

<div id="sidebar-menu" class="fixed top-0 left-0 h-full w-72 bg-[#1a1f37] text-white z-50 transform -translate-x-full transition-transform duration-300 shadow-2xl flex flex-col">
    
    {{-- 1. Sidebar Header --}}
    <div class="p-6 flex items-center justify-between border-b border-white/5 bg-[#1e2342]">
        <div class="flex items-center gap-3">
            {{-- Logo Icon --}}
            <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-lg shadow-blue-500/20">
                <i class="fas fa-boxes text-white"></i>
            </div>
            {{-- Text Logo --}}
            <div>
                <h2 class="text-xl font-black tracking-tight leading-none uppercase">BAR <span class="text-blue-500">PRO.COM</span></h2>
                <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mt-1">Inventory System</p>
            </div>
        </div>
        
        {{-- Close Button --}}
        <button id="close-menu" class="text-gray-400 hover:text-white transition-colors p-1">
            <i class="fas fa-times text-lg"></i>
        </button>
    </div>

    {{-- 2. Navigation Menu --}}
    <div class="flex-1 overflow-y-auto px-4 py-6 space-y-1">
        
        {{-- Group Label: UTAMA --}}
        <p class="px-4 text-[10px] font-black text-gray-500 uppercase tracking-[0.2em] mb-3">Utama</p>

        {{-- Menu Item: Stok Barang --}}
        <a href="{{ route('barang.index') }}" 
           class="flex items-center gap-4 px-4 py-3.5 rounded-2xl transition-all group {{ request()->routeIs('barang.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/30' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
            <i class="fas fa-box text-lg {{ request()->routeIs('barang.*') ? 'text-white' : 'group-hover:text-blue-400' }}"></i>
            <span class="font-bold text-sm tracking-wide">Stok Barang</span>
        </a>

        {{-- Menu Item: Kategori --}}
        <a href="{{ route('kategori.index') }}" 
           class="flex items-center gap-4 px-4 py-3.5 rounded-2xl transition-all group {{ request()->routeIs('kategori.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/30' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
            <i class="fas fa-tags text-lg {{ request()->routeIs('kategori.*') ? 'text-white' : 'group-hover:text-blue-400' }}"></i>
            <span class="font-bold text-sm tracking-wide">Kategori</span>
        </a>

        {{-- Group Label: ANALISIS --}}
        <div class="pt-6 pb-2">
            <p class="px-4 text-[10px] font-black text-gray-500 uppercase tracking-[0.2em]">Analisis & Profil</p>
        </div>

        {{-- Menu Item: Laporan Stok --}}
        <a href="{{ route('laporan.index') }}" 
           class="flex items-center gap-4 px-4 py-3.5 rounded-2xl transition-all group {{ request()->routeIs('laporan.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/30' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
            <i class="fas fa-chart-pie text-lg {{ request()->routeIs('laporan.*') ? 'text-white' : 'group-hover:text-blue-400' }}"></i>
            <span class="font-bold text-sm tracking-wide">Laporan Stok</span>
        </a>

        {{-- Menu Item: Profil Akun --}}
        <a href="{{ route('pengaturan.index') }}" 
           class="flex items-center gap-4 px-4 py-3.5 rounded-2xl transition-all group {{ request()->routeIs('pengaturan.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/30' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
            <i class="fas fa-user-circle text-lg {{ request()->routeIs('pengaturan.*') ? 'text-white' : 'group-hover:text-blue-400' }}"></i>
            <span class="font-bold text-sm tracking-wide">Profil Akun</span>
        </a>
    </div>

    {{-- 3. Sidebar Footer (Logout Button) --}}
    <div class="p-6 border-t border-white/5 bg-[#15192b]">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full flex items-center justify-center gap-3 px-4 py-3.5 rounded-xl bg-red-500/10 text-red-500 border border-red-500/20 font-black text-xs uppercase tracking-widest hover:bg-red-600 hover:text-white hover:border-red-600 transition-all shadow-lg hover:shadow-red-900/20 group">
                <i class="fas fa-sign-out-alt group-hover:-translate-x-1 transition-transform"></i>
                LOGOUT SISTEM
            </button>
        </form>
    </div>
</div>

<script>
    // --- SIDEBAR MENU LOGIC ---
    const menuToggle = document.getElementById('menu-toggle');
    const closeMenu = document.getElementById('close-menu');
    const sidebarMenu = document.getElementById('sidebar-menu');
    const menuOverlay = document.getElementById('menu-overlay');
    
    function openMenu() {
        sidebarMenu.classList.remove('-translate-x-full');
        menuOverlay.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }
    
    function closeMenuFunc() {
        sidebarMenu.classList.add('-translate-x-full');
        menuOverlay.classList.add('hidden');
        document.body.style.overflow = 'auto';
    }
    
    if(menuToggle) menuToggle.addEventListener('click', openMenu);
    if(closeMenu) closeMenu.addEventListener('click', closeMenuFunc);
    if(menuOverlay) menuOverlay.addEventListener('click', closeMenuFunc);
    
    // Close on escape key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeMenuFunc();
            // Juga tutup notifikasi jika terbuka
            const notifDropdown = document.getElementById('notif-dropdown');
            if(notifDropdown) notifDropdown.classList.add('hidden');
        }
    });
    
    // --- NOTIFICATION DROPDOWN LOGIC ---
    function toggleNotif() {
        const dropdown = document.getElementById('notif-dropdown');
        if (dropdown) {
            dropdown.classList.toggle('hidden');
        }
    }

    function toggleUserMenu() {
        // Placeholder untuk User Menu jika nanti diperlukan
        // Saat ini hanya console log agar tidak error
        console.log('User menu toggled');
    }

    // CLICK OUTSIDE HANDLER (Menutup Sidebar & Dropdown)
    window.addEventListener('click', function(e) {
        // Cek Notifikasi
        const notifContainer = document.getElementById('notif-container');
        const notifDropdown = document.getElementById('notif-dropdown');
        
        // Jika klik di luar notifikasi container, tutup dropdown
        if (notifContainer && !notifContainer.contains(e.target)) {
            if (notifDropdown && !notifDropdown.classList.contains('hidden')) {
                notifDropdown.classList.add('hidden');
            }
        }
    });
</script>

<style>
    /* Styling Tambahan untuk Scrollbar Dropdown */
    .custom-scrollbar::-webkit-scrollbar {
        width: 4px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
        background: #f1f1f1;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #d1d5db;
        border-radius: 4px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: #9ca3af;
    }
    
    #sidebar-menu {
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
    }
    
    #menu-overlay {
        backdrop-filter: blur(2px);
    }
</style>
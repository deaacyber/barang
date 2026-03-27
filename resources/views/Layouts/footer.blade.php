<footer class="fixed bottom-0 left-0 right-0 bg-white/80 backdrop-blur-md border-t border-gray-100 z-30 shadow-[0_-10px_25px_-5px_rgba(0,0,0,0.05)]">
    <div class="px-4 md:px-8 h-16 flex items-center justify-between">
        
        <div class="hidden md:flex items-center gap-4">
            <div class="text-gray-400 text-sm">
                <p>&copy; {{ date('Y') }} <span class="font-bold text-pro_navy">Manajemen Barang Pro.com</span></p>
            </div>
        </div>
        
        <div class="md:hidden fixed bottom-0 left-0 w-full z-50 bg-white border-t border-gray-100 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)]">
    <div class="grid grid-cols-4 h-16">
        
        {{-- MENU BARANG --}}
        <a href="{{ route('barang.index') }}" 
           class="flex flex-col items-center justify-center w-full h-full transition-colors duration-300 {{ Request::routeIs('barang*') ? 'text-blue-600 bg-blue-50/50' : 'text-gray-400 hover:text-gray-600' }}">
            <i class="fas fa-box text-lg mb-1 {{ Request::routeIs('barang*') ? 'animate-bounce-short' : '' }}"></i>
            <span class="text-[10px] font-semibold uppercase tracking-wide">Barang</span>
        </a>

        {{-- MENU KATEGORI --}}
        <a href="{{ route('kategori.index') }}" 
           class="flex flex-col items-center justify-center w-full h-full transition-colors duration-300 {{ Request::routeIs('kategori*') ? 'text-blue-600 bg-blue-50/50' : 'text-gray-400 hover:text-gray-600' }}">
            {{-- Ubah icon agar beda --}}
            <i class="fas fa-tags text-lg mb-1"></i>
            <span class="text-[10px] font-semibold uppercase tracking-wide">Kategori</span>
        </a>

        {{-- MENU LAPORAN --}}
        <a href="{{ route('laporan.index') }}" 
           class="flex flex-col items-center justify-center w-full h-full transition-colors duration-300 {{ Request::routeIs('laporan*') ? 'text-blue-600 bg-blue-50/50' : 'text-gray-400 hover:text-gray-600' }}">
            {{-- Ubah icon agar beda --}}
            <i class="fas fa-chart-pie text-lg mb-1"></i>
            {{-- Typo fixed: Laporam -> Laporan --}}
            <span class="text-[10px] font-semibold uppercase tracking-wide">Laporan</span>
        </a>

        {{-- MENU PROFIL --}}
        <a href="{{ route('pengaturan') }}" 
           class="flex flex-col items-center justify-center w-full h-full transition-colors duration-300 {{ Request::routeIs('pengaturan*') ? 'text-blue-600 bg-blue-50/50' : 'text-gray-400 hover:text-gray-600' }}">
            <i class="fas fa-user-circle text-lg mb-1"></i>
            <span class="text-[10px] font-semibold uppercase tracking-wide">Profil</span>
        </a>

    </div>
</div>
        
        <div class="hidden md:flex items-center gap-2">
            <a href="{{ route('barang.index') }}" class="px-4 py-2 rounded-xl text-xs font-bold transition-all {{ strpos(request()->route()->getName(), 'barang') === 0 ? 'bg-pro_blue text-white shadow-md shadow-blue-200' : 'text-gray-500 hover:bg-gray-50' }}">
                <i class="fas fa-box-open mr-1.5"></i> Barang
            </a>
            <a href="{{ route('kategori.index') }}" class="px-4 py-2 rounded-xl text-xs font-bold transition-all {{ strpos(request()->route()->getName(), 'kategori') === 0 ? 'bg-pro_blue text-white shadow-md shadow-blue-200' : 'text-gray-500 hover:bg-gray-50' }}">
                <i class="fas fa-tags mr-1.5"></i> Kategori
            </a>
            <a href="{{ route('laporan.index') }}" class="px-4 py-2 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('laporan.index') ? 'bg-pro_blue text-white shadow-md shadow-blue-200' : 'text-gray-500 hover:bg-gray-50' }}">
                <i class="fas fa-chart-pie mr-1.5"></i> Laporan
            </a>
        </div>
    </div>
    
    <div class="hidden md:block border-t border-gray-100 bg-gray-50/50 backdrop-blur-sm">
        <div class="px-8 py-2 flex items-center justify-between text-[10px]">
            <div class="flex items-center gap-6">
                <div class="flex items-center gap-2">
                    <div class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
                    </div>
                    <span class="text-gray-500 font-bold uppercase tracking-wider">Server Operational</span>
                </div>
                
                <div class="text-gray-400 font-medium">
                    <i class="fas fa-database mr-1 text-pro_blue"></i>
                    <span class="font-bold text-gray-600">{{ \App\Models\Produk::count() }}</span> Produk Terdaftar
                </div>
            </div>
            
            <div class="flex items-center gap-4 text-gray-500 font-bold uppercase tracking-wider">
                <div>
                    <i class="fas fa-calendar-alt mr-1 text-pro_blue"></i>
                    {{ now()->format('d M Y') }}
                </div>
                <div class="bg-gray-200 w-px h-3"></div>
                <div class="current-time">
                    <i class="fas fa-clock mr-1 text-pro_blue"></i>
                    00:00:00
                </div>
            </div>
        </div>
    </div>
</footer>

<script>
    const backToTop = document.getElementById('backToTop');
    
    window.addEventListener('scroll', function() {
        if (window.pageYOffset > 300) {
            backToTop.classList.remove('translate-y-20', 'opacity-0');
            backToTop.classList.add('translate-y-0', 'opacity-100');
        } else {
            backToTop.classList.add('translate-y-20', 'opacity-0');
            backToTop.classList.remove('translate-y-0', 'opacity-100');
        }
    });
    
    function scrollToTop() {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
    
    function updateTime() {
        const now = new Date();
        const timeElements = document.querySelectorAll('.current-time');
        timeElements.forEach(el => {
            // Menggunakan format 24 jam dengan icon jam tetap ada
            el.innerHTML = `<i class="fas fa-clock mr-1 text-pro_blue"></i> ${now.toLocaleTimeString('id-ID', { hour12: false })}`;
        });
    }
    
    setInterval(updateTime, 1000);
    updateTime(); // Jalankan langsung saat load
</script>


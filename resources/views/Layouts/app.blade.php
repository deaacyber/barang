<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Manajemen Barang Pro.com</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- Tailwind CSS -->
    @vite('resources/css/app.css')
    
    <!-- Custom Styles -->
    <style>
        :root {
            --pro-blue: #3B82F6;
            --pro-navy: #1E293B;
            --pro-green: #10B981;
            --pro-gradient: linear-gradient(135deg, #1E293B 0%, #3B82F6 100%);
        }
        
        .bg-pro-gradient {
            background: linear-gradient(135deg, #1E293B 0%, #3B82F6 100%);
        }
        
        .text-pro_blue {
            color: #3B82F6;
        }
        
        .bg-pro_blue {
            background-color: #3B82F6;
        }
        
        .text-pro_navy {
            color: #1E293B;
        }
        
        .bg-pro_navy {
            background-color: #1E293B;
        }
        
        .text-pro_green {
            color: #10B981;
        }
        
        .bg-pro_green {
            background-color: #10B981;
        }
        
        /* Scrollbar Styling */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: #F1F5F9;
            border-radius: 4px;
        }
        
        ::-webkit-scrollbar-thumb {
            background: #CBD5E1;
            border-radius: 4px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: #94A3B8;
        }
        
        /* Glass Effect */
        .glass-card {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        /* Animation */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .animate-fade-in {
            animation: fadeIn 0.5s ease-out;
        }
        
        /* Loading Animation */
        .loading-state::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            animation: loading 1.5s infinite;
        }
        
        @keyframes loading {
            0% { left: -100%; }
            100% { left: 100%; }
        }
    </style>
    
    @stack('styles')
</head>
<body class="min-h-screen bg-gray-50">
    <!-- Header -->
    @include('layouts.header')
    
    <!-- Main Content -->
    <main class="min-h-screen pt-28 md:pt-44 pb-24 md:pb-36 px-4 md:px-8 animate-fade-in">
        @yield('content')
    </main>
    
    <!-- Footer -->
    @include('layouts.footer')
    
    <!-- JavaScript -->
    <script>
        // Toggle Sidebar
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            sidebar.classList.toggle('translate-x-full');
            overlay.classList.toggle('hidden');
        }
        
        // Close sidebar when clicking outside on mobile
        document.addEventListener('DOMContentLoaded', function() {
            const overlay = document.getElementById('sidebar-overlay');
            if (overlay) {
                overlay.addEventListener('click', toggleSidebar);
            }
            
            // Auto-close sidebar on mobile after clicking a link
            const sidebarLinks = document.querySelectorAll('#sidebar a');
            sidebarLinks.forEach(link => {
                link.addEventListener('click', function() {
                    if (window.innerWidth < 768) {
                        toggleSidebar();
                    }
                });
            });
        });
        
        // Show loading state on form submit
        document.addEventListener('submit', function(e) {
            const form = e.target;
            const submitBtn = form.querySelector('button[type="submit"]');
            
            if (submitBtn && !form.classList.contains('no-loading')) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Memproses...';
            }
        });
        
        // Initialize tooltips
        document.addEventListener('DOMContentLoaded', function() {
            const tooltips = document.querySelectorAll('[title]');
            tooltips.forEach(el => {
                el.addEventListener('mouseenter', function(e) {
                    const title = this.getAttribute('title');
                    // Jika tidak ada title, stop
                    if (!title) return;

                    // Simpan title asli ke atribut sementara agar bisa dikembalikan nanti
                    this.setAttribute('data-original-title', title);
                    this.removeAttribute('title'); // Hapus title agar tooltip bawaan browser tidak muncul

                    // Buat ID unik untuk tooltip ini
                    const tooltipId = 'tooltip-' + Math.random().toString(36).substr(2, 9);
                    this.setAttribute('data-tooltip-id', tooltipId);

                    // Buat elemen Tooltip
                    const tooltip = document.createElement('div');
                    tooltip.id = tooltipId; // Set ID
                    tooltip.className = 'fixed z-[9999] px-3 py-2 text-xs font-medium text-white bg-gray-900 rounded-lg shadow-sm pointer-events-none transition-opacity duration-200 opacity-0'; 
                    tooltip.textContent = title;
                    document.body.appendChild(tooltip);
                    
                    // Posisi Tooltip
                    const rect = this.getBoundingClientRect();
                    // Tampilkan sedikit di atas elemen
                    tooltip.style.top = (rect.top - tooltip.offsetHeight - 8) + 'px';
                    // Tengahkan secara horizontal
                    tooltip.style.left = (rect.left + (rect.width - tooltip.offsetWidth) / 2) + 'px';

                    // Trigger animasi fade in (setelah render sebentar)
                    requestAnimationFrame(() => {
                        tooltip.classList.remove('opacity-0');
                    });
                });
                
                el.addEventListener('mouseleave', function() {
                    const tooltipId = this.getAttribute('data-tooltip-id');
                    const originalTitle = this.getAttribute('data-original-title');

                    // 1. Cari dan Hapus Tooltip berdasarkan ID unik
                    if (tooltipId) {
                        const tooltipEl = document.getElementById(tooltipId);
                        if (tooltipEl) {
                            tooltipEl.remove();
                        }
                        this.removeAttribute('data-tooltip-id');
                    }

                    // 2. Kembalikan title asli ke elemen tombol
                    if (originalTitle) {
                        this.setAttribute('title', originalTitle);
                        this.removeAttribute('data-original-title');
                    }
                });
            });
        });
        
        // Format Rupiah
        function formatRupiah(angka) {
            return 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }
    </script>
    
    @stack('scripts')
</body>
</html>
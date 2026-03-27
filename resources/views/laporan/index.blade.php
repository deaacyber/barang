@extends('layouts.app')

@section('title', 'Laporan Stok Barang')

@section('content')
{{-- Header Section --}}
<div class="relative overflow-hidden bg-pro-gradient rounded-3xl p-8 text-white shadow-2xl mb-10 ring-1 ring-white/10 print:shadow-none print:rounded-none print:bg-white print:text-black print:mb-4">
    <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
            <div class="flex items-center gap-3 mb-2">
                <span class="bg-white/20 p-2 rounded-lg backdrop-blur-sm print:hidden">
                    <i class="fas fa-chart-pie text-xl"></i>
                </span>
                <h1 class="text-3xl font-black tracking-tight uppercase">Laporan <span class="text-blue-200 print:text-black">Stok</span></h1>
            </div>
            <p class="text-blue-50/80 text-sm font-medium ml-1 print:text-gray-600">Ringkasan aset dan peringatan stok barang per {{ date('d M Y') }}.</p>
        </div>
        
        <div class="flex flex-wrap gap-3 print:hidden">
            <a href="{{ route('barang.index') }}" class="group bg-white/10 hover:bg-white/20 backdrop-blur-md text-white border border-white/10 px-5 py-3 rounded-xl flex items-center gap-2 transition-all text-xs font-bold">
                <i class="fas fa-arrow-left text-blue-200 group-hover:text-white transition-colors"></i> Kembali
            </a>
            <button onclick="window.print()" class="bg-white text-pro_navy hover:bg-blue-50 px-6 py-3 rounded-xl flex items-center gap-2 shadow-lg hover:shadow-xl hover:-translate-y-1 transition-all text-xs font-black">
                <i class="fas fa-print text-pro_blue"></i> CETAK LAPORAN
            </button>
        </div>
    </div>
    {{-- Dekorasi Background --}}
    <div class="absolute -right-10 -bottom-10 opacity-10 rotate-12 pointer-events-none print:hidden">
        <i class="fas fa-file-invoice text-9xl"></i>
    </div>
    <div class="absolute top-0 right-0 w-64 h-64 bg-white opacity-5 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2 pointer-events-none"></div>
</div>

{{-- Statistik Cards --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10 print:mb-6">
    {{-- Total Aset --}}
    <div class="bg-white rounded-3xl p-6 shadow-xl shadow-gray-200/50 border border-gray-100 flex items-center justify-between group hover:-translate-y-1 transition-all duration-300 print:shadow-none print:border-gray-300">
        <div>
            <p class="text-gray-400 text-xs font-extrabold uppercase tracking-wider mb-2 group-hover:text-pro_blue transition-colors">Total Nilai Aset</p>
            <h3 class="text-2xl font-black text-pro_navy">{{ \App\Models\Produk::formatRupiah($totalNilaiStok) }}</h3>
        </div>
        <div class="w-14 h-14 bg-blue-50 rounded-2xl flex items-center justify-center text-pro_blue shadow-sm group-hover:bg-pro_blue group-hover:text-white transition-all duration-300 print:hidden">
            <i class="fas fa-wallet text-2xl"></i>
        </div>
    </div>

    {{-- Barang Habis --}}
    <div class="bg-white rounded-3xl p-6 shadow-xl shadow-gray-200/50 border border-gray-100 flex items-center justify-between group hover:-translate-y-1 transition-all duration-300 print:shadow-none print:border-gray-300">
        <div>
            <p class="text-gray-400 text-xs font-extrabold uppercase tracking-wider mb-2 group-hover:text-red-500 transition-colors">Stok Habis (0)</p>
            <h3 class="text-2xl font-black text-red-500">{{ $stokHabis->count() }} <span class="text-sm text-gray-400 font-bold">Item</span></h3>
        </div>
        <div class="w-14 h-14 bg-red-50 rounded-2xl flex items-center justify-center text-red-500 shadow-sm group-hover:bg-red-500 group-hover:text-white transition-all duration-300 print:hidden">
            <i class="fas fa-times-circle text-2xl"></i>
        </div>
    </div>

    {{-- Barang Menipis --}}
    <div class="bg-white rounded-3xl p-6 shadow-xl shadow-gray-200/50 border border-gray-100 flex items-center justify-between group hover:-translate-y-1 transition-all duration-300 print:shadow-none print:border-gray-300">
        <div>
            <p class="text-gray-400 text-xs font-extrabold uppercase tracking-wider mb-2 group-hover:text-yellow-500 transition-colors">Stok Menipis</p>
            <h3 class="text-2xl font-black text-yellow-500">{{ $stokMenipis->count() }} <span class="text-sm text-gray-400 font-bold">Item</span></h3>
        </div>
        <div class="w-14 h-14 bg-yellow-50 rounded-2xl flex items-center justify-center text-yellow-500 shadow-sm group-hover:bg-yellow-500 group-hover:text-white transition-all duration-300 print:hidden">
            <i class="fas fa-exclamation-triangle text-2xl"></i>
        </div>
    </div>
</div>

{{-- Section: Barang Habis (Prioritas Tinggi) --}}
@if($stokHabis->count() > 0)
<div class="bg-white rounded-3xl shadow-xl shadow-red-100/50 border border-red-100 overflow-hidden mb-10 print:shadow-none print:border-gray-300 print:mb-6">
    <div class="p-6 border-b border-red-100 bg-red-50/50 flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-red-100 flex items-center justify-center text-red-600 shadow-sm animate-pulse print:hidden">
            <i class="fas fa-siren-on text-lg"></i>
        </div>
        <div>
            <h2 class="text-lg font-black text-red-800 uppercase tracking-tight">Perlu Restock Segera</h2>
            <p class="text-xs text-red-600 font-medium">Daftar barang dengan stok 0 (Habis).</p>
        </div>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-red-50/20 border-b border-red-100">
                <tr>
                    <th class="px-8 py-4 text-left text-xs font-extrabold text-red-400 uppercase tracking-wider">Kode</th>
                    <th class="px-8 py-4 text-left text-xs font-extrabold text-red-400 uppercase tracking-wider">Produk</th>
                    <th class="px-8 py-4 text-left text-xs font-extrabold text-red-400 uppercase tracking-wider">Kategori</th>
                    <th class="px-8 py-4 text-right text-xs font-extrabold text-red-400 uppercase tracking-wider">Harga Beli</th>
                    <th class="px-8 py-4 text-center text-xs font-extrabold text-red-400 uppercase tracking-wider print:hidden">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-red-50">
                @foreach($stokHabis as $item)
                <tr class="group hover:bg-red-50/30 transition-all">
                    <td class="px-8 py-4 align-middle">
                        <span class="font-mono text-xs font-bold text-red-600 bg-red-50 px-2 py-1 rounded border border-red-100">
                            {{ $item->kode_barang }}
                        </span>
                    </td>
                    <td class="px-8 py-4 align-middle">
                        <div class="flex items-center">
                            @if($item->gambar)
                            <img src="{{ asset('assets/produk/' . $item->gambar) }}" 
                                 class="w-10 h-10 rounded-lg object-cover mr-4 border border-red-100 grayscale opacity-70 group-hover:grayscale-0 group-hover:opacity-100 transition-all print:hidden"
                                 alt="{{ $item->nama_barang }}">
                            @endif
                            <span class="font-bold text-gray-700 group-hover:text-red-700 transition-colors">{{ $item->nama_barang }}</span>
                        </div>
                    </td>
                    <td class="px-8 py-4 align-middle">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-white text-gray-500 border border-gray-200 shadow-sm">
                            {{ $item->kategori ? $item->kategori->nama_kategori : '-' }}
                        </span>
                    </td>
                    <td class="px-8 py-4 align-middle text-right font-bold text-gray-600">
                        {{ \App\Models\Produk::formatRupiah($item->harga_beli) }}
                    </td>
                    <td class="px-8 py-4 align-middle text-center print:hidden">
                        <a href="{{ route('barang.restock', $item->id) }}" 
                           class="inline-flex items-center px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-all text-xs font-bold shadow-md shadow-red-200 transform hover:-translate-y-0.5">
                            <i class="fas fa-plus-circle mr-2"></i> Restock
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

{{-- Section: Barang Menipis --}}
<div class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-gray-100 overflow-hidden print:shadow-none print:border-gray-300">
    <div class="p-6 border-b border-gray-100 bg-yellow-50/30 flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-yellow-100 flex items-center justify-center text-yellow-600 shadow-sm print:hidden">
            <i class="fas fa-exclamation text-lg"></i>
        </div>
        <div>
            <h2 class="text-lg font-black text-gray-800 uppercase tracking-tight">Peringatan Stok Menipis</h2>
            <p class="text-xs text-gray-500 font-medium">Stok barang di bawah batas minimum.</p>
        </div>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="px-8 py-4 text-left text-xs font-extrabold text-gray-400 uppercase tracking-wider">Kode</th>
                    <th class="px-8 py-4 text-left text-xs font-extrabold text-gray-400 uppercase tracking-wider">Barang</th>
                    <th class="px-8 py-4 text-center text-xs font-extrabold text-gray-400 uppercase tracking-wider">Sisa Stok</th>
                    <th class="px-8 py-4 text-center text-xs font-extrabold text-gray-400 uppercase tracking-wider">Status Stok</th>
                    <th class="px-8 py-4 text-center text-xs font-extrabold text-gray-400 uppercase tracking-wider print:hidden">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($stokMenipis as $item)
                <tr class="group hover:bg-yellow-50/10 transition-all">
                    <td class="px-8 py-4 align-middle">
                        <span class="font-mono text-xs font-bold text-gray-500 bg-gray-100 px-2 py-1 rounded border border-gray-200">
                            {{ $item->kode_barang }}
                        </span>
                    </td>
                    <td class="px-8 py-4 align-middle font-bold text-pro_navy">{{ $item->nama_barang }}</td>
                    
                    {{-- Visualisasi Stok --}}
                    <td class="px-8 py-4 align-middle text-center">
                        <div class="flex flex-col items-center">
                            <span class="text-xl font-black text-yellow-500">{{ $item->stok }}</span>
                            <span class="text-[10px] text-gray-400 font-medium">Min: {{ $item->stok_minimum }}</span>
                        </div>
                    </td>
                    
                    {{-- Progress Bar --}}
                    <td class="px-8 py-4 align-middle">
                        @php
                            $persen = ($item->stok / $item->stok_minimum) * 100;
                            $color = $persen <= 50 ? 'bg-red-500' : 'bg-yellow-500';
                        @endphp
                        <div class="flex items-center gap-3 justify-center">
                            <div class="w-24 bg-gray-100 rounded-full h-2 shadow-inner overflow-hidden">
                                <div class="{{ $color }} h-2 rounded-full transition-all duration-500" style="width: {{ $persen > 100 ? 100 : $persen }}%"></div>
                            </div>
                            <span class="text-xs font-bold text-gray-500">{{ round($persen) }}%</span>
                        </div>
                    </td>

                    <td class="px-8 py-4 align-middle text-center print:hidden">
                        <a href="{{ route('barang.restock', $item->id) }}" 
                           class="inline-flex items-center px-4 py-2 bg-white text-yellow-600 border border-yellow-200 rounded-lg hover:bg-yellow-500 hover:text-white hover:border-yellow-500 transition-all text-xs font-bold shadow-sm">
                            <i class="fas fa-plus mr-1"></i> Tambah
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-8 py-16 text-center">
                        <div class="flex flex-col items-center justify-center">
                            <div class="w-16 h-16 bg-green-50 rounded-full flex items-center justify-center mb-3 text-green-500">
                                <i class="fas fa-check text-2xl"></i>
                            </div>
                            <h3 class="text-gray-900 font-bold text-lg">Stok Aman</h3>
                            <p class="text-gray-500 text-sm mt-1">Tidak ada barang yang stoknya di bawah batas minimum.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Print-only Header (hidden on screen, shown on print) --}}
<div id="print-header" class="hidden">
    <div style="text-align: center; margin-bottom: 24px; padding-bottom: 16px; border-bottom: 3px solid #1E293B;">
        <h1 style="font-size: 22px; font-weight: 900; color: #1E293B; margin-bottom: 4px; text-transform: uppercase; letter-spacing: 1px;">Manajemen Barang Pro.com</h1>
        <h2 style="font-size: 16px; font-weight: 700; color: #3B82F6; margin-bottom: 8px;">Laporan Stok Barang</h2>
        <p style="font-size: 12px; color: #666;">Dicetak pada: {{ date('d F Y, H:i') }} WIB</p>
    </div>
</div>

{{-- Print Styles --}}
<style>
    @media print {
        /* Show print header */
        #print-header {
            display: block !important;
        }

        /* Page setup */
        @page {
            size: A4 portrait;
            margin: 15mm 12mm;
        }

        /* Base resets */
        body {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
            font-size: 11px !important;
            color: #000 !important;
            background: white !important;
        }

        /* Hide decorative/interactive elements */
        .print\:hidden,
        .bg-pro-gradient .backdrop-blur-sm,
        .animate-pulse,
        .pointer-events-none {
            display: none !important;
        }

        /* Header gradient section — clean print look */
        .bg-pro-gradient {
            background: none !important;
            color: black !important;
            padding: 0 !important;
            margin-bottom: 16px !important;
            box-shadow: none !important;
            border-radius: 0 !important;
            border: none !important;
            ring: none !important;
        }

        .bg-pro-gradient h1,
        .bg-pro-gradient span,
        .bg-pro-gradient p {
            color: #000 !important;
        }

        .bg-pro-gradient .relative.z-10 {
            display: none !important;
        }

        /* Statistik Cards */
        .grid {
            display: grid !important;
            grid-template-columns: repeat(3, 1fr) !important;
            gap: 12px !important;
            margin-bottom: 20px !important;
        }

        .grid > div {
            box-shadow: none !important;
            border: 1px solid #ccc !important;
            border-radius: 8px !important;
            padding: 12px !important;
        }

        /* Tables */
        .rounded-3xl {
            border-radius: 0 !important;
        }

        .shadow-xl,
        .shadow-red-100\/50,
        .shadow-gray-200\/50 {
            box-shadow: none !important;
        }

        table {
            width: 100% !important;
            border-collapse: collapse !important;
            page-break-inside: auto !important;
        }

        thead {
            display: table-header-group !important;
        }

        tr {
            page-break-inside: avoid !important;
            page-break-after: auto !important;
        }

        th {
            border: 1px solid #aaa !important;
            padding: 8px 12px !important;
            background-color: #f3f4f6 !important;
            font-size: 10px !important;
            font-weight: 800 !important;
            text-transform: uppercase !important;
            color: #374151 !important;
        }

        td {
            border: 1px solid #ccc !important;
            padding: 8px 12px !important;
            font-size: 11px !important;
        }

        /* Section headers */
        .border-b.border-red-100,
        .border-b.border-gray-100 {
            border-bottom: 2px solid #333 !important;
            background: #f9fafb !important;
        }

        /* Color coding for print */
        .text-red-500, .text-red-600, .text-red-800 {
            color: #000 !important;
            font-weight: 900 !important;
        }

        .text-yellow-500, .text-yellow-600 {
            color: #333 !important;
            font-weight: 800 !important;
        }

        /* Progress bar visible in print */
        .bg-gray-100.rounded-full {
            border: 1px solid #ccc !important;
        }

        /* Fix overflow for print */
        .overflow-hidden,
        .overflow-x-auto {
            overflow: visible !important;
        }

        /* Sections - avoid page breaks between header & table */
        .bg-white.rounded-3xl {
            break-inside: avoid !important;
            margin-bottom: 16px !important;
            border: 1px solid #ccc !important;
        }

        /* Hide icon containers in print */
        .w-14.h-14,
        .w-10.h-10.rounded-xl {
            display: none !important;
        }

        /* Badge styling */
        .font-mono {
            font-family: 'Courier New', monospace !important;
            background: #f3f4f6 !important;
            border: 1px solid #ccc !important;
            padding: 2px 6px !important;
        }
    }
</style>
@endsection
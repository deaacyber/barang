@extends('layouts.app')

@section('title', 'Restock Barang')

@section('content')
{{-- Header Section --}}
<div class="relative overflow-hidden bg-gradient-to-br from-[#1a2a40] to-[#00a3e0] rounded-3xl p-8 text-white shadow-2xl mb-8 ring-1 ring-white/10">
    <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
            <div class="flex items-center gap-3 mb-2">
                <span class="bg-white/20 p-2.5 rounded-xl backdrop-blur-sm shadow-inner">
                    <i class="fas fa-truck-loading text-xl"></i>
                </span>
                <h1 class="text-3xl font-black tracking-tight uppercase">Restock <span class="text-blue-200">Barang</span></h1>
            </div>
            <p class="text-blue-50/80 text-sm font-medium ml-1">Form penerimaan stok barang masuk ke inventaris.</p>
        </div>
        
        <div>
            <a href="{{ route('barang.index') }}" class="group bg-white/10 hover:bg-white/20 backdrop-blur-md text-white border border-white/10 px-6 py-3 rounded-xl flex items-center gap-3 transition-all text-xs font-bold shadow-lg hover:shadow-xl">
                <i class="fas fa-arrow-left text-blue-200 group-hover:text-white transition-colors"></i> 
                <span>KEMBALI KE DAFTAR</span>
            </a>
        </div>
    </div>
    
    {{-- Dekorasi Background --}}
    <div class="absolute -right-6 -bottom-12 opacity-10 rotate-12 pointer-events-none">
        <i class="fas fa-boxes text-9xl"></i>
    </div>
    <div class="absolute top-0 right-0 w-64 h-64 bg-white opacity-5 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2 pointer-events-none"></div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
    
    {{-- KOLOM KIRI: KARTU PRODUK (4 Kolom) --}}
    <div class="lg:col-span-4 space-y-6">
        <div class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-gray-100 overflow-hidden relative group">
            <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-[#1a2a40] to-[#00a3e0]"></div>
            
            <div class="p-6 relative z-10">
                <div class="flex flex-col items-center">
                    {{-- Image Container --}}
                    <div class="relative w-40 h-40 mb-6 group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute inset-0 bg-blue-500 rounded-2xl blur-xl opacity-20"></div>
                        <img src="{{ $barang->gambar ? asset('assets/produk/' . $barang->gambar) : asset('assets/img/default-product.jpg') }}" 
                             alt="{{ $barang->nama_barang }}" 
                             class="relative w-full h-full object-cover rounded-2xl shadow-lg border-4 border-white">
                        
                        @if($barang->stok <= $barang->stok_minimum)
                            <div class="absolute -top-2 -right-2 bg-red-500 text-white w-10 h-10 rounded-full flex items-center justify-center border-4 border-white shadow-md animate-pulse" title="Stok Kritis">
                                <i class="fas fa-exclamation text-sm"></i>
                            </div>
                        @endif
                    </div>

                    {{-- Product Details --}}
                    <h2 class="text-xl font-black text-gray-800 text-center leading-tight mb-2">{{ $barang->nama_barang }}</h2>
                    <span class="px-3 py-1 bg-gray-100 text-gray-500 rounded-lg text-xs font-mono font-bold border border-gray-200">
                        {{ $barang->kode_barang }}
                    </span>
                </div>

                {{-- Stats Grid --}}
                <div class="grid grid-cols-2 gap-3 mt-8">
                    <div class="bg-blue-50/50 p-4 rounded-2xl border border-blue-100 text-center hover:bg-blue-50 transition-colors">
                        <p class="text-[10px] uppercase font-bold text-blue-400 mb-1 tracking-wider">Stok Saat Ini</p>
                        <p class="text-2xl font-black text-[#1a2a40]">{{ $barang->stok }}</p>
                    </div>
                    <div class="bg-red-50/50 p-4 rounded-2xl border border-red-100 text-center hover:bg-red-50 transition-colors">
                        <p class="text-[10px] uppercase font-bold text-red-400 mb-1 tracking-wider">Batas Min.</p>
                        <p class="text-2xl font-black text-red-600">{{ $barang->stok_minimum }}</p>
                    </div>
                </div>

                {{-- Alert Box --}}
                @if($barang->stok <= $barang->stok_minimum)
                <div class="mt-4 bg-orange-50 border-l-4 border-orange-400 p-4 rounded-r-xl">
                    <div class="flex gap-3">
                        <i class="fas fa-exclamation-triangle text-orange-500 mt-0.5"></i>
                        <div>
                            <p class="text-xs font-bold text-orange-700">Perhatian!</p>
                            <p class="text-[10px] text-orange-600 leading-relaxed mt-0.5">
                                Stok barang ini sudah berada di bawah batas minimum. Restock segera disarankan.
                            </p>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- KOLOM KANAN: FORM RESTOCK (8 Kolom) --}}
    <div class="lg:col-span-8">
        <form action="{{ route('barang.prosesRestock', $barang->id) }}" method="POST" 
              class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-gray-100 overflow-hidden flex flex-col h-full">
            @csrf
            
            <div class="p-6 md:p-8 border-b border-gray-100 bg-gray-50/30 flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center shadow-sm">
                    <i class="fas fa-clipboard-check"></i>
                </div>
                <div>
                    <h2 class="font-bold text-lg text-gray-800">Form Penerimaan Barang</h2>
                    <p class="text-xs text-gray-400 font-medium">Isi detail barang masuk di bawah ini.</p>
                </div>
            </div>
            
            <div class="p-6 md:p-8 space-y-8 flex-1">
                {{-- SECTION 1: Detail Transaksi --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Input Tanggal --}}
                    <div class="group">
                        <label for="tanggal" class="block text-xs font-extrabold text-gray-400 uppercase tracking-wider mb-2 group-focus-within:text-blue-500 transition-colors">
                            Tanggal Masuk <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fas fa-calendar-alt text-gray-400 group-focus-within:text-blue-500 transition-colors"></i>
                            </div>
                            <input type="date" name="tanggal" id="tanggal" 
                                   value="{{ old('tanggal', date('Y-m-d')) }}" required
                                   class="block w-full pl-11 pr-4 py-3.5 bg-gray-50 border-gray-200 rounded-xl text-gray-700 font-bold focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all shadow-sm cursor-pointer">
                        </div>
                    </div>

                    {{-- Input Jumlah --}}
                    <div class="group">
                        <label for="jumlah" class="block text-xs font-extrabold text-gray-400 uppercase tracking-wider mb-2 group-focus-within:text-blue-500 transition-colors">
                            Jumlah Barang (Pcs) <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fas fa-cubes text-gray-400 group-focus-within:text-blue-500 transition-colors"></i>
                            </div>
                            <input type="number" name="jumlah" id="jumlah" 
                                   value="{{ old('jumlah') }}" required min="1"
                                   class="block w-full pl-11 pr-12 py-3.5 bg-gray-50 border-gray-200 rounded-xl text-gray-700 font-bold text-lg focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all shadow-sm placeholder-gray-300"
                                   placeholder="0">
                            <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                                <span class="text-xs font-bold text-gray-400 bg-gray-200 px-2 py-1 rounded">UNIT</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="h-px bg-gray-100"></div>

                {{-- SECTION 2: Harga & Catatan --}}
                <div class="space-y-6">
                    {{-- Input Harga --}}
                    <div class="group">
                        <label for="harga_beli" class="block text-xs font-extrabold text-gray-400 uppercase tracking-wider mb-2 group-focus-within:text-blue-500 transition-colors">
                            Harga Beli Satuan (Terbaru)
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <span class="font-bold text-gray-400 group-focus-within:text-blue-500 transition-colors">Rp</span>
                            </div>
                            <input type="number" name="harga_beli" id="harga_beli" 
                                   value="{{ old('harga_beli', $barang->harga_beli) }}" min="0"
                                   class="block w-full pl-11 pr-4 py-3.5 bg-gray-50 border-gray-200 rounded-xl text-gray-700 font-bold focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all shadow-sm">
                        </div>
                        <p class="text-[10px] text-gray-400 mt-2 flex items-center gap-1">
                            <i class="fas fa-info-circle"></i> 
                            Biarkan jika harga beli tidak berubah dari stok sebelumnya.
                        </p>
                    </div>

                    {{-- Input Catatan --}}
                    <div class="group">
                        <label for="catatan" class="block text-xs font-extrabold text-gray-400 uppercase tracking-wider mb-2 group-focus-within:text-blue-500 transition-colors">
                            Catatan / Keterangan Supplier
                        </label>
                        <div class="relative">
                            <div class="absolute top-3.5 left-4 flex items-start pointer-events-none">
                                <i class="fas fa-sticky-note text-gray-400 group-focus-within:text-blue-500 transition-colors"></i>
                            </div>
                            <textarea name="catatan" id="catatan" rows="3" 
                                      class="block w-full pl-11 pr-4 py-3.5 bg-gray-50 border-gray-200 rounded-xl text-gray-700 font-medium focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all shadow-sm resize-none placeholder-gray-400"
                                      placeholder="Contoh: Stok masuk dari Supplier A (Faktur #123)...">{{ old('catatan') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Footer Aksi --}}
            <div class="p-6 md:p-8 bg-gray-50 border-t border-gray-100 flex items-center justify-end gap-4">
                <a href="{{ route('barang.index') }}" 
                   class="px-6 py-3 rounded-xl text-gray-500 font-bold hover:text-red-500 hover:bg-red-50 transition-all text-sm flex items-center gap-2">
                    <i class="fas fa-times"></i> Batal
                </a>
                <button type="submit" 
                        class="bg-[#1a2a40] hover:bg-blue-600 text-white px-8 py-3 rounded-xl font-bold shadow-lg shadow-blue-900/20 hover:shadow-blue-600/30 hover:-translate-y-1 transition-all duration-300 flex items-center gap-2 text-sm">
                    <i class="fas fa-save"></i> SIMPAN STOK
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
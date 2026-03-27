@extends('layouts.app')

@section('title', 'Tambah Barang')

@section('content')
{{-- Header Section --}}
<div class="relative overflow-hidden bg-pro-gradient rounded-3xl p-8 text-white shadow-2xl mb-8 ring-1 ring-white/10">
    <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
            <div class="flex items-center gap-3 mb-2">
                <span class="bg-white/20 p-2 rounded-lg backdrop-blur-sm">
                    <i class="fas fa-box-open text-xl"></i>
                </span>
                <h1 class="text-3xl font-black tracking-tight uppercase">
                    {{ isset($barang) ? 'Edit' : 'Tambah' }} <span class="text-blue-200">Barang</span>
                </h1>
            </div>
            <p class="text-blue-50/80 text-sm font-medium ml-1">
                {{ isset($barang) ? 'Perbarui informasi produk yang sudah ada.' : 'Masukkan data produk baru ke dalam inventaris.' }}
            </p>
        </div>
        
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('barang.index') }}" class="group bg-white/10 hover:bg-white/20 backdrop-blur-md text-white border border-white/10 px-5 py-3 rounded-xl flex items-center gap-2 transition-all text-xs font-bold">
                <i class="fas fa-arrow-left text-blue-200 group-hover:text-white transition-colors"></i> Kembali
            </a>
        </div>
    </div>
    {{-- Dekorasi Background --}}
    <div class="absolute -right-10 -bottom-10 opacity-10 rotate-12 pointer-events-none">
        <i class="fas fa-boxes text-9xl"></i>
    </div>
    <div class="absolute top-0 right-0 w-64 h-64 bg-white opacity-5 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2 pointer-events-none"></div>
</div>

{{-- Form Section --}}
<div class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-gray-100 overflow-hidden relative">
    {{-- Decorative Blob --}}
    <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-pro_navy to-pro_blue"></div>

    <div class="p-8 md:p-10">
        <form action="{{ isset($barang) ? route('barang.update', $barang->id) : route('barang.store') }}" 
              method="POST" 
              enctype="multipart/form-data">
            @csrf
            @if(isset($barang))
                @method('PUT')
            @endif
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
                
                {{-- KOLOM KIRI: Informasi Dasar --}}
                <div class="space-y-6">
                    <h3 class="text-lg font-black text-pro_navy border-b border-gray-100 pb-2 mb-6 flex items-center gap-2">
                        <i class="fas fa-info-circle text-pro_blue"></i> Informasi Produk
                    </h3>

                    {{-- Nama Barang --}}
                    <div class="group">
                        <label class="block text-xs font-extrabold text-gray-400 uppercase tracking-wider mb-2 group-focus-within:text-pro_blue transition-colors">Nama Barang <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fas fa-box text-gray-400 group-focus-within:text-pro_blue transition-colors"></i>
                            </div>
                            <input type="text" name="nama_barang" value="{{ old('nama_barang', $barang->nama_barang ?? '') }}" 
                                   class="block w-full pl-11 pr-4 py-3 bg-gray-50 border-gray-200 rounded-xl text-gray-700 focus:bg-white focus:border-pro_blue focus:ring-4 focus:ring-pro_blue/10 transition-all font-bold placeholder-gray-400"
                                   placeholder="Contoh: Asus" required>
                        </div>
                        @error('nama_barang') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                    </div>

                    {{-- Kategori --}}
                    <div class="group">
                        <label class="block text-xs font-extrabold text-gray-400 uppercase tracking-wider mb-2 group-focus-within:text-pro_blue transition-colors">Kategori</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fas fa-tag text-gray-400 group-focus-within:text-pro_blue transition-colors"></i>
                            </div>
                            <select name="kategori_id" class="block w-full pl-11 pr-10 py-3 bg-gray-50 border-gray-200 rounded-xl text-gray-700 focus:bg-white focus:border-pro_blue focus:ring-4 focus:ring-pro_blue/10 transition-all font-medium appearance-none cursor-pointer">
                                <option value="">Pilih Kategori</option>
                                @foreach($kategoriList as $kategori)
                                    <option value="{{ $kategori->id }}" {{ old('kategori_id', $barang->kategori_id ?? '') == $kategori->id ? 'selected' : '' }}>
                                        {{ $kategori->nama_kategori }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                                <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
                            </div>
                        </div>
                    </div>

                    {{-- Deskripsi --}}
                    <div class="group">
                        <label class="block text-xs font-extrabold text-gray-400 uppercase tracking-wider mb-2 group-focus-within:text-pro_blue transition-colors">Deskripsi</label>
                        <div class="relative">
                            <div class="absolute top-4 left-4 flex items-start pointer-events-none">
                                <i class="fas fa-align-left text-gray-400 group-focus-within:text-pro_blue transition-colors"></i>
                            </div>
                            <textarea name="deskripsi" rows="3" 
                                      class="block w-full pl-11 pr-4 py-3 bg-gray-50 border-gray-200 rounded-xl text-gray-700 focus:bg-white focus:border-pro_blue focus:ring-4 focus:ring-pro_blue/10 transition-all font-medium resize-none placeholder-gray-400"
                                      placeholder="Deskripsi singkat produk...">{{ old('deskripsi', $barang->deskripsi ?? '') }}</textarea>
                        </div>
                    </div>

                    {{-- Gambar --}}
                    <div class="group">
                        <label class="block text-xs font-extrabold text-gray-400 uppercase tracking-wider mb-2">Gambar Produk</label>
                        <div class="flex items-start gap-4 p-4 bg-gray-50 border border-dashed border-gray-300 rounded-xl hover:bg-blue-50/50 transition-colors">
                            
                            {{-- Container Preview --}}
                            <div class="relative w-16 h-16 rounded-lg overflow-hidden border border-gray-200 shadow-sm flex-shrink-0 bg-gray-200">
                                {{-- Image Tag (Ditampilkan jika ada gambar lama atau saat preview) --}}
                                <img id="img-preview" 
                                    src="{{ isset($barang) && $barang->gambar ? asset('assets/produk/' . $barang->gambar) : '#' }}" 
                                    class="{{ isset($barang) && $barang->gambar ? '' : 'hidden' }} w-full h-full object-cover">
                                
                                {{-- Placeholder Icon (Ditampilkan jika belum ada gambar) --}}
                                <div id="img-placeholder" 
                                    class="{{ isset($barang) && $barang->gambar ? 'hidden' : 'flex' }} w-full h-full items-center justify-center text-gray-400">
                                    <i class="fas fa-image text-xl"></i>
                                </div>
                            </div>

                            <div class="flex-1">
                                <input type="file" 
                                    name="gambar" 
                                    id="gambar"
                                    accept="image/*"
                                    onchange="previewImage(this)"
                                    class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-pro_blue/10 file:text-pro_blue hover:file:bg-pro_blue/20 transition-all cursor-pointer">
                                <p class="text-[10px] text-gray-400 mt-2 italic">Format: JPG, PNG, maks 2MB.</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                {{-- KOLOM KANAN: Harga & Stok --}}
                <div class="space-y-8">
                    
                    {{-- Section Harga --}}
                    <div>
                        <h3 class="text-lg font-black text-pro_navy border-b border-gray-100 pb-2 mb-6 flex items-center gap-2">
                            <i class="fas fa-coins text-yellow-500"></i> Harga
                        </h3>
                        <div class="grid grid-cols-2 gap-4">
                            <div class="group">
                                <label class="block text-xs font-extrabold text-gray-400 uppercase tracking-wider mb-2">Harga Beli <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500 font-bold text-sm">Rp</span>
                                    <input type="number" name="harga_beli" value="{{ old('harga_beli', $barang->harga_beli ?? '') }}" 
                                           class="block w-full pl-10 pr-4 py-3 bg-gray-50 border-gray-200 rounded-xl text-gray-700 focus:bg-white focus:border-pro_blue focus:ring-4 focus:ring-pro_blue/10 transition-all font-bold"
                                           required min="0">
                                </div>
                            </div>
                            <div class="group">
                                <label class="block text-xs font-extrabold text-gray-400 uppercase tracking-wider mb-2">Harga Jual <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500 font-bold text-sm">Rp</span>
                                    <input type="number" name="harga_jual" value="{{ old('harga_jual', $barang->harga_jual ?? '') }}" 
                                           class="block w-full pl-10 pr-4 py-3 bg-gray-50 border-gray-200 rounded-xl text-gray-700 focus:bg-white focus:border-pro_blue focus:ring-4 focus:ring-pro_blue/10 transition-all font-bold"
                                           required min="0">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Section Stok --}}
                    <div>
                        <h3 class="text-lg font-black text-pro_navy border-b border-gray-100 pb-2 mb-6 flex items-center gap-2">
                            <i class="fas fa-cubes text-pro_blue"></i> Inventaris
                        </h3>
                        <div class="space-y-5">
                            @if(!isset($barang))
                            <div class="group">
                                <label class="block text-xs font-extrabold text-gray-400 uppercase tracking-wider mb-2">Stok Awal <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <i class="fas fa-cube text-gray-400 group-focus-within:text-pro_blue transition-colors"></i>
                                    </div>
                                    <input type="number" name="stok" value="{{ old('stok', $barang->stok ?? '0') }}" 
                                           class="block w-full pl-11 pr-4 py-3 bg-gray-50 border-gray-200 rounded-xl text-gray-700 focus:bg-white focus:border-pro_blue focus:ring-4 focus:ring-pro_blue/10 transition-all font-bold"
                                           required min="0">
                                </div>
                            </div>
                            @endif
                            
                            <div class="group p-4 bg-yellow-50/50 rounded-xl border border-yellow-100">
                                <label class="block text-xs font-extrabold text-yellow-600 uppercase tracking-wider mb-2">Stok Minimum Alert <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <i class="fas fa-exclamation-triangle text-yellow-400"></i>
                                    </div>
                                    <input type="number" name="stok_minimum" value="{{ old('stok_minimum', $barang->stok_minimum ?? '5') }}" 
                                           class="block w-full pl-11 pr-4 py-3 bg-white border-yellow-200 rounded-xl text-gray-700 focus:border-yellow-400 focus:ring-4 focus:ring-yellow-400/10 transition-all font-bold"
                                           required min="1">
                                </div>
                                <p class="text-[10px] text-yellow-600 mt-2 font-medium">
                                    <i class="fas fa-info-circle mr-1"></i> Sistem akan memberi peringatan jika stok mencapai batas ini.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            {{-- Footer Actions --}}
            <div class="flex items-center justify-end gap-4 pt-8 border-t border-gray-50 mt-8">
                <a href="{{ route('barang.index') }}" 
                   class="px-6 py-3 rounded-xl text-gray-400 hover:text-red-500 hover:bg-red-50 font-bold text-sm transition-all duration-200">
                    <i class="fas fa-times mr-1 text-xs"></i> Batal
                </a>
                <button type="submit" 
                        class="bg-pro_navy hover:bg-pro_blue text-white px-8 py-3 rounded-xl shadow-lg shadow-blue-900/20 hover:shadow-blue-600/30 hover:-translate-y-1 transition-all duration-300 font-bold text-sm flex items-center gap-2">
                    <i class="fas fa-save"></i> {{ isset($barang) ? 'Simpan Perubahan' : 'Simpan Barang Baru' }}
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function previewImage(input) {
        const preview = document.getElementById('img-preview');
        const placeholder = document.getElementById('img-placeholder');
        
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                // Update source gambar dengan file yang baru dipilih
                preview.src = e.target.result;
                // Tampilkan elemen gambar
                preview.classList.remove('hidden');
                // Sembunyikan placeholder ikon
                if (placeholder) placeholder.classList.add('hidden');
            }
            
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection
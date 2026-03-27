@extends('layouts.app')

@section('title', 'Edit Barang')

@section('content')
{{-- Header Section --}}
<div class="relative overflow-hidden bg-pro-gradient rounded-3xl p-8 text-white shadow-2xl mb-8 ring-1 ring-white/10">
    <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
            <div class="flex items-center gap-3 mb-2">
                <span class="bg-white/20 p-2 rounded-lg backdrop-blur-sm">
                    <i class="fas fa-edit text-xl"></i>
                </span>
                <h1 class="text-3xl font-black tracking-tight uppercase">Edit <span class="text-blue-200">Barang</span></h1>
            </div>
            <p class="text-blue-50/80 text-sm font-medium ml-1">Perbarui informasi produk dan penyesuaian harga.</p>
        </div>
        
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('barang.index') }}" class="group bg-white/10 hover:bg-white/20 backdrop-blur-md text-white border border-white/10 px-5 py-3 rounded-xl flex items-center gap-2 transition-all text-xs font-bold">
                <i class="fas fa-arrow-left text-blue-200 group-hover:text-white transition-colors"></i> Kembali
            </a>
        </div>
    </div>
    {{-- Dekorasi Background --}}
    <div class="absolute -right-10 -bottom-10 opacity-10 rotate-12 pointer-events-none">
        <i class="fas fa-box-open text-9xl"></i>
    </div>
    <div class="absolute top-0 right-0 w-64 h-64 bg-white opacity-5 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2 pointer-events-none"></div>
</div>

<form action="{{ route('barang.update', $barang->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        {{-- KOLOM KIRI: Gambar & Info Read-only --}}
        <div class="lg:col-span-1 space-y-6">
            
            {{-- Kartu Gambar --}}
            <div class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-gray-100 overflow-hidden relative">
                <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-pro_navy to-pro_blue"></div>
                <div class="p-6">
                    <h3 class="text-xs font-extrabold text-gray-400 uppercase tracking-wider mb-4 flex items-center gap-2">
                        <i class="fas fa-image text-pro_blue"></i> Gambar Produk
                    </h3>
                    
                    <div class="relative group">
                        <div class="aspect-square w-full rounded-2xl overflow-hidden bg-gray-50 border-2 border-dashed border-gray-300 group-hover:border-pro_blue transition-colors flex items-center justify-center relative shadow-inner">
                            <img id="preview-image" 
                                 src="{{ $barang->gambar ? asset('assets/produk/' . $barang->gambar) : asset('assets/img/default-product.jpg') }}" 
                                 alt="Preview" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            
                            {{-- Overlay Upload --}}
                            <div class="absolute inset-0 bg-pro_navy/60 opacity-0 group-hover:opacity-100 transition-all flex flex-col items-center justify-center text-white backdrop-blur-sm">
                                <i class="fas fa-cloud-upload-alt text-3xl mb-2"></i>
                                <span class="text-xs font-bold uppercase tracking-wider">Ganti Foto</span>
                            </div>
                        </div>
                        
                        <input type="file" name="gambar" id="gambar" 
                               class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                               onchange="previewImage(this)">
                    </div>
                    <p class="text-[10px] text-gray-400 text-center mt-3 italic">Klik gambar di atas untuk mengganti.<br>Format: JPG, PNG (Max 2MB)</p>
                </div>
            </div>

            {{-- Kartu Info Sistem --}}
            <div class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-gray-100 overflow-hidden relative">
                <div class="p-6 space-y-5">
                    {{-- Kode Barang --}}
                    <div>
                        <label class="text-xs font-extrabold text-gray-400 uppercase tracking-wider block mb-2">Kode Barang</label>
                        <div class="relative">
                            <input type="text" value="{{ $barang->kode_barang }}" readonly 
                                   class="w-full rounded-xl border-gray-200 bg-gray-100 p-3 pl-10 text-gray-600 font-mono font-bold text-sm cursor-not-allowed select-all">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-barcode text-gray-400"></i>
                            </div>
                        </div>
                    </div>

                    {{-- Stok Saat Ini --}}
                    <div>
                        <label class="text-xs font-extrabold text-gray-400 uppercase tracking-wider block mb-2">Stok Saat Ini</label>
                        <div class="bg-blue-50/50 rounded-2xl p-4 border border-blue-100 flex items-center justify-between">
                            <div class="flex flex-col">
                                <span class="text-2xl font-black text-pro_navy leading-none">{{ $barang->stok }}</span>
                                <span class="text-[10px] text-blue-400 font-bold mt-1">Unit Tersedia</span>
                            </div>
                            <a href="{{ route('barang.restock', $barang->id) }}" class="w-10 h-10 rounded-xl bg-white text-pro_blue shadow-sm flex items-center justify-center hover:bg-pro_blue hover:text-white transition-all" title="Restock Barang">
                                <i class="fas fa-plus"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- KOLOM KANAN: Form Input --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-gray-100 overflow-hidden relative">
                {{-- Decorative Blob --}}
                <div class="absolute top-0 right-0 w-full h-1 bg-gradient-to-l from-pro_navy to-pro_blue"></div>

                <div class="p-8">
                    <h3 class="text-lg font-black text-pro_navy border-b border-gray-100 pb-2 mb-8 flex items-center gap-2">
                        <i class="fas fa-pen text-pro_blue"></i> Detail Informasi
                    </h3>
                    
                    <div class="space-y-6">
                        {{-- Nama Barang --}}
                        <div class="group">
                            <label class="block text-xs font-extrabold text-gray-400 uppercase tracking-wider mb-2 group-focus-within:text-pro_blue transition-colors">Nama Barang <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <i class="fas fa-box text-gray-400 group-focus-within:text-pro_blue transition-colors"></i>
                                </div>
                                <input type="text" name="nama_barang" value="{{ old('nama_barang', $barang->nama_barang) }}" required
                                       class="block w-full pl-11 pr-4 py-3 bg-gray-50 border-gray-200 rounded-xl text-gray-700 focus:bg-white focus:border-pro_blue focus:ring-4 focus:ring-pro_blue/10 transition-all font-bold placeholder-gray-400">
                            </div>
                            @error('nama_barang') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            {{-- Kategori --}}
                            <div class="group">
                                <label class="block text-xs font-extrabold text-gray-400 uppercase tracking-wider mb-2 group-focus-within:text-pro_blue transition-colors">Kategori</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <i class="fas fa-tag text-gray-400 group-focus-within:text-pro_blue transition-colors"></i>
                                    </div>
                                    <select name="kategori_id" class="block w-full pl-11 pr-10 py-3 bg-gray-50 border-gray-200 rounded-xl text-gray-700 focus:bg-white focus:border-pro_blue focus:ring-4 focus:ring-pro_blue/10 transition-all font-medium appearance-none cursor-pointer">
                                        <option value="">-- Pilih Kategori --</option>
                                        @foreach($kategoriList as $kat)
                                            <option value="{{ $kat->id }}" {{ old('kategori_id', $barang->kategori_id) == $kat->id ? 'selected' : '' }}>
                                                {{ $kat->nama_kategori }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                                        <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
                                    </div>
                                </div>
                            </div>

                            {{-- Stok Minimum --}}
                            <div class="group">
                                <label class="block text-xs font-extrabold text-gray-400 uppercase tracking-wider mb-2 group-focus-within:text-pro_blue transition-colors">Stok Min. (Alert) <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <i class="fas fa-exclamation-triangle text-gray-400 group-focus-within:text-yellow-500 transition-colors"></i>
                                    </div>
                                    <input type="number" name="stok_minimum" value="{{ old('stok_minimum', $barang->stok_minimum) }}" required min="1"
                                           class="block w-full pl-11 pr-4 py-3 bg-gray-50 border-gray-200 rounded-xl text-gray-700 focus:bg-white focus:border-pro_blue focus:ring-4 focus:ring-pro_blue/10 transition-all font-bold">
                                </div>
                            </div>
                        </div>

                        {{-- Section Harga --}}
                        <div class="bg-gray-50/50 rounded-2xl p-5 border border-gray-100">
                            <h4 class="text-xs font-extrabold text-gray-400 uppercase tracking-wider mb-4">Pengaturan Harga</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                {{-- Harga Beli --}}
                                <div class="group">
                                    <label class="block text-xs font-bold text-gray-500 mb-2">Harga Beli</label>
                                    <div class="relative">
                                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400 font-bold text-sm">Rp</span>
                                        <input type="number" name="harga_beli" value="{{ old('harga_beli', $barang->harga_beli) }}" required min="0"
                                               class="block w-full pl-10 pr-4 py-3 bg-white border-gray-200 rounded-xl text-gray-700 focus:border-pro_blue focus:ring-4 focus:ring-pro_blue/10 transition-all font-bold">
                                    </div>
                                </div>
                                {{-- Harga Jual --}}
                                <div class="group">
                                    <label class="block text-xs font-bold text-pro_navy mb-2">Harga Jual</label>
                                    <div class="relative">
                                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-pro_blue font-bold text-sm">Rp</span>
                                        <input type="number" name="harga_jual" value="{{ old('harga_jual', $barang->harga_jual) }}" required min="0"
                                               class="block w-full pl-10 pr-4 py-3 bg-white border-pro_blue/30 rounded-xl text-pro_navy focus:border-pro_blue focus:ring-4 focus:ring-pro_blue/10 transition-all font-bold shadow-sm">
                                    </div>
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
                                <textarea name="deskripsi" rows="4" 
                                          class="block w-full pl-11 pr-4 py-3 bg-gray-50 border-gray-200 rounded-xl text-gray-700 focus:bg-white focus:border-pro_blue focus:ring-4 focus:ring-pro_blue/10 transition-all font-medium resize-none placeholder-gray-400"
                                          placeholder="Tambahkan catatan...">{{ old('deskripsi', $barang->deskripsi) }}</textarea>
                            </div>
                        </div>

                        {{-- Tombol Aksi --}}
                        <div class="flex items-center justify-end gap-4 pt-6 border-t border-gray-50 mt-8">
                            <a href="{{ route('barang.index') }}" 
                               class="px-6 py-3 rounded-xl text-gray-400 hover:text-red-500 hover:bg-red-50 font-bold text-sm transition-all duration-200">
                                <i class="fas fa-times mr-1 text-xs"></i> Batal
                            </a>
                            <button type="submit" 
                                    class="bg-pro_navy hover:bg-pro_blue text-white px-8 py-3 rounded-xl shadow-lg shadow-blue-900/20 hover:shadow-blue-600/30 hover:-translate-y-1 transition-all duration-300 font-bold text-sm flex items-center gap-2">
                                <i class="fas fa-save"></i> Simpan Perubahan
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('preview-image').src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection
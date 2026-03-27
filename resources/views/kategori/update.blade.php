@extends('layouts.app')

@section('title', 'Edit Kategori')

@section('content')
<div class="relative overflow-hidden bg-pro-gradient rounded-3xl p-8 text-white shadow-2xl mb-8 ring-1 ring-white/10">
    <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
            <div class="flex items-center gap-3 mb-2">
                <span class="bg-white/20 p-2 rounded-lg backdrop-blur-sm">
                    <i class="fas fa-edit text-xl"></i>
                </span>
                <h1 class="text-3xl font-black tracking-tight uppercase">Edit <span class="text-blue-200">Kategori</span></h1>
            </div>
            <p class="text-blue-50/80 text-sm font-medium ml-1">Perbarui informasi kategori produk yang sudah ada.</p>
        </div>
        
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('kategori.index') }}" class="group bg-white/10 hover:bg-white/20 backdrop-blur-md text-white border border-white/10 px-5 py-3 rounded-xl flex items-center gap-2 transition-all text-xs font-bold">
                <i class="fas fa-arrow-left text-blue-200 group-hover:text-white transition-colors"></i> Kembali
            </a>
        </div>
    </div>
    {{-- Dekorasi Background --}}
    <div class="absolute -right-10 -bottom-10 opacity-10 rotate-12 pointer-events-none">
        <i class="fas fa-pen-nib text-9xl"></i>
    </div>
    <div class="absolute top-0 right-0 w-64 h-64 bg-white opacity-5 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2 pointer-events-none"></div>
</div>

<div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden relative">
    <div class="p-8 md:p-10">
        <form action="{{ route('kategori.update', $kategori->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 gap-8 mb-8">
                <div class="group">
                    <label for="nama_kategori" class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-3 group-focus-within:text-pro_blue transition-colors">
                        Nama Kategori <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fas fa-tag text-gray-400 group-focus-within:text-pro_blue transition-colors"></i>
                        </div>
                        <input type="text" 
                               name="nama_kategori" 
                               id="nama_kategori" 
                               class="block w-full pl-11 pr-4 py-4 bg-gray-50 border-gray-200 rounded-2xl text-gray-700 focus:bg-white focus:border-pro_blue focus:ring-4 focus:ring-pro_blue/10 transition-all font-medium @error('nama_kategori') border-red-500 bg-red-50 text-red-900 @enderror"
                               placeholder="Contoh: Elektronik, Makanan Ringan"
                               value="{{ old('nama_kategori', $kategori->nama_kategori) }}"
                               required>
                    </div>
                    @error('nama_kategori')
                        <p class="mt-2 text-xs text-red-500 font-bold flex items-center gap-1">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="group">
                    <label for="deskripsi" class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-3 group-focus-within:text-pro_blue transition-colors">
                        Deskripsi <span class="text-gray-400 font-normal lowercase italic">(opsional)</span>
                    </label>
                    <div class="relative">
                        <div class="absolute top-4 left-4 flex items-start pointer-events-none">
                            <i class="fas fa-align-left text-gray-400 group-focus-within:text-pro_blue transition-colors"></i>
                        </div>
                        <textarea name="deskripsi" 
                                  id="deskripsi" 
                                  rows="4" 
                                  class="block w-full pl-11 pr-4 py-4 bg-gray-50 border-gray-200 rounded-2xl text-gray-700 focus:bg-white focus:border-pro_blue focus:ring-4 focus:ring-pro_blue/10 transition-all font-medium resize-none @error('deskripsi') border-red-500 bg-red-50 @enderror"
                                  placeholder="Tuliskan deskripsi singkat mengenai kategori ini...">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
                    </div>
                    @error('deskripsi')
                        <p class="mt-2 text-xs text-red-500 font-bold flex items-center gap-1">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </p>
                    @enderror
                </div>
            </div>

            <div class="flex items-center justify-end gap-4 pt-6 border-t border-gray-50">
                <button type="button" onclick="window.location.reload()" class="px-6 py-3 rounded-2xl text-gray-500 hover:bg-gray-100 hover:text-gray-700 font-bold text-sm transition-all">
                    Reset Perubahan
                </button>
                <button type="submit" class="bg-pro_blue hover:bg-blue-600 text-white px-8 py-3 rounded-2xl shadow-lg shadow-blue-500/30 hover:shadow-blue-600/40 transition-all transform hover:-translate-y-1 font-bold text-sm flex items-center gap-2">
                    <i class="fas fa-save"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
@extends('layouts.app')

@section('title', 'Manajemen Barang')

@section('content')
{{-- Header Section dengan Aksen Modern --}}
<div class="relative overflow-hidden bg-pro-gradient rounded-3xl p-8 text-white shadow-2xl mb-8 ring-1 ring-white/10">
    <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
            <div class="flex items-center gap-3 mb-2">
                <span class="bg-white/20 p-2 rounded-lg backdrop-blur-sm">
                    <i class="fas fa-box-open text-xl"></i>
                </span>
                <h1 class="text-3xl font-black tracking-tight uppercase">Manajemen <span class="text-blue-200">Barang</span></h1>
            </div>
            <p class="text-blue-50/80 text-sm font-medium ml-1">Kelola data produk, stok, dan kategori dalam satu tampilan.</p>
        </div>
        
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('laporan.index') }}" class="group bg-white/10 hover:bg-white/20 backdrop-blur-md text-white border border-white/10 px-5 py-3 rounded-xl flex items-center gap-2 transition-all text-xs font-bold">
                <i class="fas fa-chart-pie text-purple-300 group-hover:text-purple-200"></i> Laporan
            </a>
            <a href="{{ route('kategori.index') }}" class="group bg-white/10 hover:bg-white/20 backdrop-blur-md text-white border border-white/10 px-5 py-3 rounded-xl flex items-center gap-2 transition-all text-xs font-bold">
                <i class="fas fa-tags text-yellow-300 group-hover:text-yellow-200"></i> Kategori
            </a>
            <a href="{{ route('barang.create') }}" class="bg-white text-pro_navy hover:bg-blue-50 px-6 py-3 rounded-xl flex items-center gap-2 shadow-lg hover:shadow-xl hover:-translate-y-1 transition-all text-xs font-black">
                <i class="fas fa-plus text-pro_blue"></i> TAMBAH BARANG
            </a>
        </div>
    </div>
    {{-- Dekorasi Background --}}
    <div class="absolute -right-10 -bottom-10 opacity-10 rotate-12 pointer-events-none">
        <i class="fas fa-boxes text-9xl"></i>
    </div>
    <div class="absolute top-0 right-0 w-64 h-64 bg-white opacity-5 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2 pointer-events-none"></div>
</div>

{{-- Main Content Card --}}
<div class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-gray-100 overflow-hidden mb-10">
    
    {{-- Filter Bar --}}
    <div class="p-6 border-b border-gray-100 bg-gray-50/50">
        <form method="GET" action="{{ route('barang.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-4">
            {{-- Search Input --}}
            <div class="md:col-span-4 relative group">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <i class="fas fa-search text-gray-400 group-focus-within:text-pro_blue transition-colors"></i>
                </div>
                <input type="text" name="search" value="{{ $search }}" 
                       placeholder="Cari kode atau nama barang..."
                       class="w-full pl-11 pr-4 py-3 rounded-xl border-gray-200 bg-white focus:ring-2 focus:ring-pro_blue/20 focus:border-pro_blue transition-all shadow-sm text-sm font-medium placeholder-gray-400">
            </div>

            {{-- Kategori Filter --}}
            <div class="md:col-span-3 relative group">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <i class="fas fa-filter text-gray-400 group-focus-within:text-pro_blue transition-colors"></i>
                </div>
                <select name="kategori" class="w-full pl-11 pr-10 py-3 rounded-xl border-gray-200 bg-white focus:ring-2 focus:ring-pro_blue/20 focus:border-pro_blue transition-all shadow-sm text-sm font-medium text-gray-600 appearance-none cursor-pointer">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoriList as $kat)
                        <option value="{{ $kat->id }}" {{ $kategori == $kat->id ? 'selected' : '' }}>{{ $kat->nama_kategori }}</option>
                    @endforeach
                </select>
                <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                    <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
                </div>
            </div>

            {{-- Status Filter --}}
            <div class="md:col-span-3 relative group">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <i class="fas fa-heart-pulse text-gray-400 group-focus-within:text-pro_blue transition-colors"></i>
                </div>
                <select name="status" class="w-full pl-11 pr-10 py-3 rounded-xl border-gray-200 bg-white focus:ring-2 focus:ring-pro_blue/20 focus:border-pro_blue transition-all shadow-sm text-sm font-medium text-gray-600 appearance-none cursor-pointer">
                    <option value="">Semua Status Stok</option>
                    <option value="aman" {{ $status == 'aman' ? 'selected' : '' }}>✅ Stok Aman</option>
                    <option value="menipis" {{ $status == 'menipis' ? 'selected' : '' }}>⚠️ Stok Menipis</option>
                    <option value="habis" {{ $status == 'habis' ? 'selected' : '' }}>❌ Stok Habis</option>
                </select>
                <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                    <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
                </div>
            </div>

            {{-- Filter Button --}}
            <div class="md:col-span-2">
                <button type="submit" class="w-full h-full bg-pro_navy text-white px-6 py-3 rounded-xl font-bold hover:bg-pro_blue hover:shadow-lg transition-all text-sm flex items-center justify-center gap-2">
                    <i class="fas fa-sliders-h"></i> Terapkan
                </button>
            </div>
        </form>
    </div>
    
    {{-- Table Section --}}
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="px-8 py-5 text-left text-xs font-extrabold text-gray-400 uppercase tracking-wider">Kode</th>
                    <th class="px-8 py-5 text-left text-xs font-extrabold text-gray-400 uppercase tracking-wider">Produk</th>
                    <th class="px-8 py-5 text-left text-xs font-extrabold text-gray-400 uppercase tracking-wider">Kategori</th>
                    <th class="px-8 py-5 text-right text-xs font-extrabold text-gray-400 uppercase tracking-wider">Beli</th>
                    <th class="px-8 py-5 text-right text-xs font-extrabold text-gray-400 uppercase tracking-wider">Jual</th>
                    <th class="px-8 py-5 text-center text-xs font-extrabold text-gray-400 uppercase tracking-wider">Stok</th>
                    <th class="px-8 py-5 text-center text-xs font-extrabold text-gray-400 uppercase tracking-wider">Status</th>
                    <th class="px-8 py-5 text-right text-xs font-extrabold text-gray-400 uppercase tracking-wider">Opsi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($barang as $item)
                <tr class="group hover:bg-blue-50/30 transition-all duration-200">
                    {{-- Kode --}}
                    <td class="px-8 py-5 align-middle">
                        <span class="font-mono text-xs font-bold text-gray-500 bg-gray-100 px-2 py-1 rounded border border-gray-200 group-hover:border-blue-200 group-hover:text-pro_blue transition-colors">
                            {{ $item->kode_barang }}
                        </span>
                    </td>

                    {{-- Produk Info --}}
                    <td class="px-8 py-5 align-middle">
                        <div class="flex items-center">
                            <div class="relative flex-shrink-0">
                                @if($item->gambar)
                                    <img src="{{ asset('assets/produk/' . $item->gambar) }}" 
                                         class="w-12 h-12 rounded-xl object-cover border border-gray-100 shadow-sm group-hover:scale-105 transition-transform duration-300"
                                         alt="{{ $item->nama_barang }}"
                                         onerror="this.src='{{ asset('assets/img/default-product.jpg') }}'">
                                @else
                                    <div class="w-12 h-12 rounded-xl bg-gray-100 flex items-center justify-center text-gray-300 border border-gray-100">
                                        <i class="fas fa-image"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="ml-4">
                                <p class="font-bold text-pro_navy text-sm group-hover:text-pro_blue transition-colors">{{ $item->nama_barang }}</p>
                                @if($item->deskripsi)
                                    <p class="text-[10px] text-gray-400 truncate max-w-[150px] mt-0.5">{{ $item->deskripsi }}</p>
                                @endif
                            </div>
                        </div>
                    </td>

                    {{-- Kategori --}}
                    <td class="px-8 py-5 align-middle">
                        @if($item->kategori)
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-50 text-blue-700 border border-blue-100">
                            {{ $item->kategori->nama_kategori }}
                        </span>
                        @else
                        <span class="text-gray-300 text-xs">-</span>
                        @endif
                    </td>

                    {{-- Harga --}}
                    <td class="px-8 py-5 text-right align-middle">
                        <span class="text-xs text-gray-500 font-medium block">Beli</span>
                        <span class="text-sm text-gray-600">{{ \App\Models\Produk::formatRupiah($item->harga_beli) }}</span>
                    </td>
                    <td class="px-8 py-5 text-right align-middle">
                        <span class="text-xs text-gray-500 font-medium block">Jual</span>
                        <span class="text-sm font-bold text-pro_navy">{{ \App\Models\Produk::formatRupiah($item->harga_jual) }}</span>
                    </td>

                    {{-- Stok --}}
                    <td class="px-8 py-5 text-center align-middle">
                        <div class="flex flex-col items-center">
                            <span class="text-lg font-black {{ $item->stok == 0 ? 'text-red-500' : ($item->isStokMenipis() ? 'text-yellow-500' : 'text-green-500') }}">
                                {{ $item->stok }}
                            </span>
                            <span class="text-[10px] text-gray-400 bg-gray-50 px-2 py-0.5 rounded-full mt-1">
                                Min: {{ $item->stok_minimum }}
                            </span>
                        </div>
                    </td>

                    {{-- Status Badge --}}
                    <td class="px-8 py-5 text-center align-middle">
                        @if($item->stok == 0)
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold bg-red-50 text-red-600 border border-red-100">
                                <span class="w-1.5 h-1.5 rounded-full bg-red-500 animate-pulse"></span> Habis
                            </span>
                        @elseif($item->isStokMenipis())
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold bg-yellow-50 text-yellow-600 border border-yellow-100">
                                <span class="w-1.5 h-1.5 rounded-full bg-yellow-500"></span> Menipis
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold bg-green-50 text-green-600 border border-green-100">
                                <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span> Aman
                            </span>
                        @endif
                    </td>

                    {{-- Aksi --}}
                    <td class="px-8 py-5 text-right align-middle">
                        {{-- Class opacity dihapus agar tombol selalu solid --}}
                        <div class="flex justify-end gap-2"> 
                            
                            {{-- Restock --}}
                            <a href="{{ route('barang.restock', $item->id) }}" 
                            class="w-9 h-9 flex items-center justify-center bg-green-50 text-green-600 rounded-lg border border-green-100 hover:bg-green-600 hover:text-white hover:border-green-600 transition-all shadow-sm hover:shadow-md group/btn"
                            title="Tambah Stok">
                                <i class="fas fa-cart-plus text-xs group-hover/btn:text-white"></i>
                            </a>

                            {{-- Edit --}}
                            <a href="{{ route('barang.edit', $item->id) }}" 
                            class="w-9 h-9 flex items-center justify-center bg-blue-50 text-blue-600 rounded-lg border border-blue-100 hover:bg-blue-600 hover:text-white hover:border-blue-600 transition-all shadow-sm hover:shadow-md group/btn"
                            title="Edit">
                                <i class="fas fa-edit text-xs group-hover/btn:text-white"></i>
                            </a>

                            {{-- Hapus --}}
                            <form action="{{ route('barang.destroy', $item->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        onclick="return confirm('Hapus barang ini?')"
                                        class="w-9 h-9 flex items-center justify-center bg-red-50 text-red-600 rounded-lg border border-red-100 hover:bg-red-600 hover:text-white hover:border-red-600 transition-all shadow-sm hover:shadow-md group/btn"
                                        title="Hapus">
                                    <i class="fas fa-trash text-xs group-hover/btn:text-white"></i>
                                </button>
                            </form>
                        </div>
                    </td>                       
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-8 py-16 text-center">
                        <div class="flex flex-col items-center justify-center">
                            <div class="bg-gray-50 p-4 rounded-full mb-3">
                                <i class="fas fa-search text-3xl text-gray-300"></i>
                            </div>
                            <h3 class="text-gray-900 font-bold text-lg">Tidak ada data ditemukan</h3>
                            <p class="text-gray-500 text-sm mt-1 max-w-xs mx-auto">Coba ubah filter pencarian Anda atau tambahkan barang baru.</p>
                            <a href="{{ route('barang.create') }}" class="mt-4 text-pro_blue font-bold text-sm hover:underline">
                                <i class="fas fa-plus mr-1"></i> Tambah Barang Baru
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    {{-- Pagination --}}
    @if($barang->hasPages())
    <div class="p-6 border-t border-gray-100 bg-gray-50">
        {{ $barang->links() }}
    </div>
    @endif
</div>

{{-- Scripts tetap sama --}}
@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil',
        text: '{{ session('success') }}',
        timer: 3000,
        showConfirmButton: false,
        background: '#fff',
        iconColor: '#10B981',
        confirmButtonColor: '#1E3A8A'
    });
</script>
@endif

@if($errors->any())
<script>
    Swal.fire({
        icon: 'error',
        title: 'Oops...',
        text: '{{ $errors->first() }}',
        confirmButtonColor: '#EF4444'
    });
</script>
@endif
@endsection
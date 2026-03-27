@extends('layouts.app')

@section('title', 'Manajemen Kategori')

@section('content')
{{-- Header Section --}}
<div class="relative overflow-hidden bg-pro-gradient rounded-3xl p-8 text-white shadow-2xl mb-8 ring-1 ring-white/10">
    <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
            <div class="flex items-center gap-3 mb-2">
                <span class="bg-white/20 p-2 rounded-lg backdrop-blur-sm">
                    <i class="fas fa-tags text-xl"></i>
                </span>
                <h1 class="text-3xl font-black tracking-tight uppercase">Manajemen <span class="text-blue-200">Kategori</span></h1>
            </div>
            <p class="text-blue-50/80 text-sm font-medium ml-1">Atur pengelompokan produk agar lebih terorganisir.</p>
        </div>
        
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('barang.index') }}" class="group bg-white/10 hover:bg-white/20 backdrop-blur-md text-white border border-white/10 px-5 py-3 rounded-xl flex items-center gap-2 transition-all text-xs font-bold">
                <i class="fas fa-arrow-left text-blue-200 group-hover:text-white transition-colors"></i> Kembali
            </a>
            <a href="{{ route('kategori.create') }}" class="bg-white text-pro_navy hover:bg-blue-50 px-6 py-3 rounded-xl flex items-center gap-2 shadow-lg hover:shadow-xl hover:-translate-y-1 transition-all text-xs font-black">
                <i class="fas fa-plus text-pro_blue"></i> TAMBAH KATEGORI
            </a>
        </div>
    </div>
    
    {{-- Dekorasi Background --}}
    <div class="absolute -right-10 -bottom-10 opacity-10 rotate-12 pointer-events-none">
        <i class="fas fa-layer-group text-9xl"></i>
    </div>
    <div class="absolute top-0 right-0 w-64 h-64 bg-white opacity-5 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2 pointer-events-none"></div>
</div>

{{-- Content Section --}}
<div class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="px-8 py-5 text-left text-xs font-extrabold text-gray-400 uppercase tracking-wider">Nama Kategori</th>
                    <th class="px-8 py-5 text-left text-xs font-extrabold text-gray-400 uppercase tracking-wider">Deskripsi</th>
                    <th class="px-8 py-5 text-center text-xs font-extrabold text-gray-400 uppercase tracking-wider">Jumlah Produk</th>
                    <th class="px-8 py-5 text-right text-xs font-extrabold text-gray-400 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($kategori as $item)
                <tr class="group hover:bg-blue-50/30 transition-all duration-200">
                    {{-- Nama Kategori --}}
                    <td class="px-8 py-5 align-middle">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-blue-50 flex items-center justify-center text-pro_blue group-hover:bg-blue-100 transition-colors">
                                <i class="fas fa-hashtag text-sm"></i>
                            </div>
                            <span class="font-bold text-pro_navy text-sm group-hover:text-pro_blue transition-colors">
                                {{ $item->nama_kategori }}
                            </span>
                        </div>
                    </td>

                    {{-- Deskripsi --}}
                    <td class="px-8 py-5 align-middle">
                        <p class="text-sm text-gray-500 max-w-xs truncate">
                            {{ $item->deskripsi ?? '-' }}
                        </p>
                    </td>

                    {{-- Jumlah Produk --}}
                    <td class="px-8 py-5 align-middle text-center">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-indigo-50 text-indigo-600 border border-indigo-100">
                            <i class="fas fa-box text-[10px]"></i>
                            {{ $item->produk->count() }} Produk
                        </span>
                    </td>

                    {{-- Aksi --}}
                    <td class="px-8 py-5 align-middle text-right">
                        <div class="flex justify-end gap-2 opacity-80 group-hover:opacity-100 transition-opacity">
                            {{-- Tombol Edit --}}
                            <a href="{{ route('kategori.edit', $item->id) }}" 
                               class="w-9 h-9 flex items-center justify-center bg-blue-50 text-blue-600 rounded-lg border border-blue-100 hover:bg-blue-600 hover:text-white hover:border-blue-600 transition-all shadow-sm hover:shadow-md group/btn"
                               title="Edit">
                                <i class="fas fa-edit text-xs group-hover/btn:text-white"></i>
                            </a>

                            {{-- Tombol Hapus --}}
                            <form action="{{ route('kategori.destroy', $item->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        onclick="return confirm('Hapus kategori ini?')"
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
                    <td colspan="4" class="px-8 py-16 text-center">
                        <div class="flex flex-col items-center justify-center">
                            <div class="bg-gray-50 p-4 rounded-full mb-3">
                                <i class="fas fa-folder-open text-3xl text-gray-300"></i>
                            </div>
                            <h3 class="text-gray-900 font-bold text-lg">Belum ada kategori</h3>
                            <p class="text-gray-500 text-sm mt-1">Silakan tambahkan kategori baru untuk mulai mengelompokkan produk.</p>
                            <a href="{{ route('kategori.create') }}" class="mt-4 text-pro_blue font-bold text-sm hover:underline">
                                <i class="fas fa-plus mr-1"></i> Tambah Kategori Baru
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    {{-- Pagination --}}
    @if($kategori->hasPages())
    <div class="p-6 border-t border-gray-100 bg-gray-50">
        {{ $kategori->links() }}
    </div>
    @endif
</div>

{{-- Flash Message Script --}}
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
@endsection
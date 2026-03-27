@extends('layouts.app')

@section('title', 'Pengaturan Profil')

@section('content')
{{-- Header Section --}}
<div class="relative overflow-hidden bg-pro-gradient rounded-3xl p-8 text-white shadow-2xl mb-8 ring-1 ring-white/10">
    <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
            <div class="flex items-center gap-3 mb-2">
                <span class="bg-white/20 p-2 rounded-lg backdrop-blur-sm">
                    <i class="fas fa-user-cog text-xl"></i>
                </span>
                <h1 class="text-3xl font-black tracking-tight uppercase">Pengaturan <span class="text-blue-200">Profil</span></h1>
            </div>
            <p class="text-blue-50/80 text-sm font-medium ml-1">Kelola informasi pribadi dan keamanan akun Anda.</p>
        </div>
    </div>
    {{-- Dekorasi Background --}}
    <div class="absolute -right-10 -bottom-10 opacity-10 rotate-12 pointer-events-none">
        <i class="fas fa-user-shield text-9xl"></i>
    </div>
    <div class="absolute top-0 right-0 w-64 h-64 bg-white opacity-5 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2 pointer-events-none"></div>
</div>

{{-- Alert Section --}}
@if(session('success'))
<div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-6 py-4 rounded-2xl flex items-center gap-3 shadow-sm animate-fade-in-down">
    <div class="bg-green-100 p-2 rounded-full">
        <i class="fas fa-check text-green-600"></i>
    </div>
    <div>
        <p class="font-bold">Berhasil!</p>
        <p class="text-sm">{{ session('success') }}</p>
    </div>
</div>
@endif

@if($errors->any())
<div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-6 py-4 rounded-2xl flex items-start gap-3 shadow-sm animate-fade-in-down">
    <div class="bg-red-100 p-2 rounded-full mt-1">
        <i class="fas fa-exclamation-triangle text-red-600"></i>
    </div>
    <div>
        <p class="font-bold">Terjadi Kesalahan</p>
        <ul class="list-disc list-inside text-sm mt-1">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
</div>
@endif

<form action="{{ route('pengaturan.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        {{-- KOLOM KIRI: Foto Profil --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-gray-100 overflow-hidden relative group">
                <div class="absolute top-0 left-0 w-full h-24 bg-gradient-to-br from-pro_navy to-pro_blue"></div>
                
                <div class="pt-12 pb-8 px-8 text-center relative z-10">
                    {{-- Avatar Wrapper --}}
                    <div class="relative inline-block mb-6">
                        <div class="w-40 h-40 rounded-full p-1 bg-white shadow-lg mx-auto">
                            <img id="preview-foto" 
                                 src="{{ auth()->user()->foto ? asset('assets/profil/'.auth()->user()->foto) : asset('assets/img/default-avatar.png') }}" 
                                 class="w-full h-full rounded-full object-cover border-4 border-gray-50" 
                                 alt="Foto Profil">
                        </div>
                        
                        {{-- Tombol Ganti Foto --}}
                        <label for="foto" class="absolute bottom-2 right-2 bg-pro_blue hover:bg-blue-600 text-white p-3 rounded-full cursor-pointer shadow-lg transition-transform hover:scale-110 border-4 border-white">
                            <i class="fas fa-camera text-sm"></i>
                            <input type="file" id="foto" name="foto" class="hidden" accept="image/*" onchange="previewImage(this)">
                        </label>
                    </div>

                    <h3 class="font-black text-pro_navy text-xl mb-1">{{ auth()->user()->nama_lengkap }}</h3>
                    <div class="inline-block px-3 py-1 rounded-full bg-blue-50 text-pro_blue text-xs font-bold uppercase tracking-widest border border-blue-100">
                        {{ auth()->user()->role ?? 'User' }}
                    </div>
                    
                    <p class="text-xs text-gray-400 mt-6 px-4 leading-relaxed">
                        Klik ikon kamera untuk mengubah foto profil Anda. Format: JPG, PNG (Max 2MB).
                    </p>
                </div>
            </div>
        </div>

        {{-- KOLOM KANAN: Form Input --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-gray-100 overflow-hidden relative">
                {{-- Decorative Line --}}
                <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-pro_navy to-pro_blue"></div>

                <div class="p-8">
                    <h3 class="text-lg font-black text-pro_navy border-b border-gray-100 pb-2 mb-8 flex items-center gap-2">
                        <i class="fas fa-id-card text-pro_blue"></i> Informasi Pribadi
                    </h3>

                    <div class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            {{-- Nama Lengkap --}}
                            <div class="md:col-span-2 group">
                                <label class="block text-xs font-extrabold text-gray-400 uppercase tracking-wider mb-2 group-focus-within:text-pro_blue transition-colors">Nama Lengkap</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <i class="fas fa-user text-gray-400 group-focus-within:text-pro_blue transition-colors"></i>
                                    </div>
                                    <input type="text" name="nama_lengkap" value="{{ auth()->user()->nama_lengkap }}" 
                                           class="block w-full pl-11 pr-4 py-3 bg-gray-50 border-gray-200 rounded-xl text-gray-700 focus:bg-white focus:border-pro_blue focus:ring-4 focus:ring-pro_blue/10 transition-all font-bold placeholder-gray-400">
                                </div>
                            </div>

                            {{-- Username --}}
                            <div class="group">
                                <label class="block text-xs font-extrabold text-gray-400 uppercase tracking-wider mb-2 group-focus-within:text-pro_blue transition-colors">Username</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <i class="fas fa-at text-gray-400 group-focus-within:text-pro_blue transition-colors"></i>
                                    </div>
                                    <input type="text" name="username" value="{{ auth()->user()->username }}" 
                                           class="block w-full pl-11 pr-4 py-3 bg-gray-50 border-gray-200 rounded-xl text-gray-700 focus:bg-white focus:border-pro_blue focus:ring-4 focus:ring-pro_blue/10 transition-all font-bold placeholder-gray-400">
                                </div>
                            </div>

                            {{-- Telepon --}}
                            <div class="group">
                                <label class="block text-xs font-extrabold text-gray-400 uppercase tracking-wider mb-2 group-focus-within:text-pro_blue transition-colors">Telepon</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <i class="fas fa-phone-alt text-gray-400 group-focus-within:text-pro_blue transition-colors"></i>
                                    </div>
                                    <input type="text" name="telepon" value="{{ auth()->user()->telepon }}" 
                                           class="block w-full pl-11 pr-4 py-3 bg-gray-50 border-gray-200 rounded-xl text-gray-700 focus:bg-white focus:border-pro_blue focus:ring-4 focus:ring-pro_blue/10 transition-all font-bold placeholder-gray-400">
                                </div>
                            </div>

                            {{-- Email --}}
                            <div class="md:col-span-2 group">
                                <label class="block text-xs font-extrabold text-gray-400 uppercase tracking-wider mb-2 group-focus-within:text-pro_blue transition-colors">Alamat Email</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <i class="fas fa-envelope text-gray-400 group-focus-within:text-pro_blue transition-colors"></i>
                                    </div>
                                    <input type="email" name="email" value="{{ auth()->user()->email }}" 
                                           class="block w-full pl-11 pr-4 py-3 bg-gray-50 border-gray-200 rounded-xl text-gray-700 focus:bg-white focus:border-pro_blue focus:ring-4 focus:ring-pro_blue/10 transition-all font-bold placeholder-gray-400">
                                </div>
                            </div>
                        </div>

                        <div class="border-t border-gray-100 my-6"></div>

                        <h3 class="text-lg font-black text-pro_navy mb-6 flex items-center gap-2">
                            <i class="fas fa-shield-alt text-pro_blue"></i> Keamanan
                        </h3>

                        {{-- Password --}}
                        <div class="group p-5 bg-blue-50/50 rounded-2xl border border-blue-100">
                            <label class="block text-xs font-extrabold text-blue-800 uppercase tracking-wider mb-2">Password Baru <span class="text-blue-400 normal-case font-normal italic ml-1">(Opsional)</span></label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <i class="fas fa-lock text-blue-300 group-focus-within:text-pro_blue transition-colors"></i>
                                </div>
                                <input type="password" name="password" placeholder="Kosongkan jika tidak ingin mengubah password" 
                                       class="block w-full pl-11 pr-4 py-3 bg-white border-blue-200 rounded-xl text-gray-700 focus:border-pro_blue focus:ring-4 focus:ring-pro_blue/10 transition-all font-medium placeholder-gray-400">
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 flex justify-end gap-3">
                        <button type="reset" class="px-6 py-3 rounded-xl text-gray-400 hover:text-red-500 hover:bg-red-50 font-bold text-sm transition-all">
                            <i class="fas fa-undo mr-1 text-xs"></i> Reset
                        </button>
                        <button type="submit" class="bg-pro_navy hover:bg-pro_blue text-white px-8 py-3 rounded-xl shadow-lg shadow-blue-900/20 hover:shadow-blue-600/30 hover:-translate-y-1 transition-all duration-300 font-bold text-sm flex items-center gap-2">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>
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
                document.getElementById('preview-foto').src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection
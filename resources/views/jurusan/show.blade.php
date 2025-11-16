@extends('layouts.app')

@section('content')
<section class="pt-28 pb-20 bg-white"> <!-- Tambahkan padding atas -->
    <div class="max-w-6xl mx-auto px-6 grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
        
        <!-- Logo / Gambar Jurusan -->
        <div class="flex justify-center">
            <img src="{{ asset($department['logo']) }}" 
                 alt="{{ $department['nama'] }}" 
                 class="w-72 h-auto object-contain drop-shadow-md rounded-lg">
        </div>

        <!-- Deskripsi Jurusan -->
        <div>
            <h2 class="text-4xl font-extrabold text-blue-900 mb-8 border-b-4 border-blue-900 inline-block pb-1">
                {{ $department['nama'] }}
            </h2>

            <div class="space-y-8 text-left leading-relaxed">
                <div>
                    <h3 class="text-xl font-semibold text-blue-900">Deskripsi Singkat</h3>
                    <p class="text-gray-700 mt-2">{{ $department['deskripsi_singkat'] }}</p>
                </div>

                <div>
                    <h3 class="text-xl font-semibold text-blue-900">Deskripsi Lengkap</h3>
                    <p class="text-gray-700 mt-2">{{ $department['deskripsi_lengkap'] }}</p>
                </div>

                <div>
                    <h3 class="text-xl font-semibold text-blue-900">Keunggulan</h3>
                    <p class="text-gray-700 mt-2">{{ $department['keunggulan'] }}</p>
                </div>
            </div>

            <div class="mt-10">
                <a href="{{ url('/#jurusan') }}" 
                   class="inline-block bg-blue-900 text-white px-6 py-3 rounded-full font-medium shadow-md hover:bg-blue-800 hover:shadow-lg transition">
                   ← Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
</section>
@endsection

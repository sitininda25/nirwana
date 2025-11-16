@extends('layouts.app')

@section('content')
<section class="py-16 bg-gradient-to-b from-white to-blue-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-6 text-center">
        <h2 class="text-3xl font-bold text-blue-800 mb-10">Galeri Ekstrakurikuler</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8">
            @for ($i = 1; $i <= 9; $i++)
                <div class="bg-white shadow-md rounded-2xl overflow-hidden border border-blue-100 hover:shadow-lg transition">
                    <div class="w-full h-56 bg-gray-100 flex items-center justify-center">
                        <span class="text-gray-400 text-sm">Foto {{ $i }}</span>
                    </div>
                    <div class="p-4">
                        <h3 class="text-lg font-semibold text-blue-800 mb-2">Ekstrakurikuler {{ $i }}</h3>
                        <p class="text-gray-600 text-sm">Deskripsi singkat kegiatan ekstrakurikuler {{ $i }}.</p>
                    </div>
                </div>
            @endfor
        </div>
    </div>
</section>
@endsection

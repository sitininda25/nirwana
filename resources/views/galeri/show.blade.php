@extends('layouts.simple')

@section('title', $category->name)

@section('content')
<div class="py-16 bg-gradient-to-b from-white to-blue-50"
     x-data="{ open:false, src:'', title:'' }"
     x-on:keydown.escape.window="open = false">

    <div class="max-w-7xl mx-auto px-6">

        @if ($photos->count() > 0)

            <div class="mb-8 text-center">
                <h2 class="text-3xl font-extrabold uppercase text-blue-900 tracking-wide">
                    {{ strtoupper($category->name) }}
                </h2>
                <div class="mt-2 w-20 mx-auto border-b-4 border-blue-800"></div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">

                @foreach ($photos as $photo)
                    @php
                        $photoUrl = $photo->image_path ?? $photo->image;
                    @endphp

                    <div class="bg-white rounded-2xl shadow-md overflow-hidden border border-blue-100 hover:shadow-xl transition">
                        
                        {{-- Buka modal --}}
                        <button class="w-full"
                                @click="src='{{ $photoUrl }}'; title='{{ addslashes($photo->title) }}'; open = true">
                            
                            {{-- Gambar dari Cloudinary --}}
                            <img src="{{ $photoUrl }}"
                                 alt="{{ $photo->title }}"
                                 loading="lazy"
                                 decoding="async"
                                 class="w-full h-48 object-cover rounded-t-2xl"
                                 onerror="this.onerror=null;this.src='https://via.placeholder.com/400x400?text=No+Image';">
                        </button>

                        <div class="p-4 text-center">
                            <h3 class="text-base font-semibold text-blue-900 break-words">
                                {{ $photo->title }}
                            </h3>
                        </div>
                    </div>

                @endforeach

            </div>

            <div class="mt-10 text-center">
                <a href="{{ url('/#galeri') }}"
                   class="inline-block bg-blue-900 text-white px-6 py-2 rounded-full hover:bg-blue-800 transition">
                    Kembali ke Beranda
                </a>
            </div>

            {{-- Modal viewer --}}
            <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center">
                <div class="absolute inset-0 bg-black/70" x-on:click="open = false"></div>

                <div class="relative max-w-5xl max-h-[90vh] mx-4">
                    <button class="absolute top-2 right-2 z-10 bg-white rounded-full p-2 shadow hover:bg-gray-100"
                            x-on:click="open = false">✕</button>

                    <img :src="src"
                         :alt="title"
                         class="w-full max-h-[85vh] object-contain rounded-lg shadow-lg">

                    <div class="mt-2 text-center text-white text-sm font-medium">
                        <span x-text="title"></span>
                    </div>
                </div>
            </div>

        @else

            <div class="text-center text-gray-600">
                Belum ada foto untuk album ini.
            </div>

        @endif

    </div>
</div>
@endsection

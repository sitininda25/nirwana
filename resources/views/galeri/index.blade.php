@extends('layouts.app')

@section('content')
<section class="py-16 bg-gradient-to-b from-white to-blue-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-3xl font-bold text-blue-800">Galeri Sekolah</h2>
            <a href="{{ route('photos.create') }}" 
               class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow">
               Tambah Foto
            </a>
        </div>

        {{-- Galeri Semua Foto --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
            
            @forelse ($photos as $photo)
                @php
                    $img = $photo->image_path ?? $photo->image;
                @endphp

                <div class="bg-white shadow-md rounded-2xl border border-blue-100 hover:shadow-lg transition overflow-hidden">
                    
                    {{-- Thumbnail Cloudinary --}}
                    @if ($img)
                        <img src="{{ $img }}" 
                             alt="{{ $photo->title }}" 
                             class="w-full h-56 object-cover">
                    @endif

                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-blue-800 mb-1">{{ $photo->title }}</h3>

                        <p class="text-sm text-gray-600 mb-3">
                            {{ $photo->category->name ?? 'Tanpa Kategori' }}
                        </p>

                        <div class="flex justify-between items-center mt-4">
                            <a href="{{ route('photos.edit', $photo->id) }}" 
                               class="text-blue-600 hover:text-blue-800 font-semibold">Edit</a>
                            
                            <form action="{{ route('photos.destroy', $photo->id) }}" method="POST" 
                                  onsubmit="return confirm('Hapus foto ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-600 hover:text-red-800 font-semibold">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

            @empty
                <p class="text-gray-600 text-center col-span-full">
                    Belum ada foto di galeri.
                </p>
            @endforelse

        </div>
    </div>
</section>
@endsection

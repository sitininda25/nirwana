@extends('layouts.app')

@section('content')
<section class="py-16 bg-gradient-to-b from-white to-blue-50 min-h-screen">
    <div class="max-w-3xl mx-auto bg-white shadow-lg rounded-2xl p-8">
        <h2 class="text-2xl font-bold text-blue-800 mb-6 text-center">Edit Foto Galeri</h2>

        <form action="{{ route('photos.update', $photo->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="mb-4">
                <label class="block text-left text-gray-700 font-semibold mb-2">Judul Foto</label>
                <input type="text" name="title" class="w-full border border-blue-200 rounded-lg p-3" 
                       value="{{ $photo->title }}" required>
            </div>

            <div class="mb-4">
                <label class="block text-left text-gray-700 font-semibold mb-2">Deskripsi</label>
                <textarea name="description" class="w-full border border-blue-200 rounded-lg p-3" rows="4">
                    {{ $photo->description }}
                </textarea>
            </div>

            <div class="mb-4">
                <label class="block text-left text-gray-700 font-semibold mb-2">Foto Saat Ini</label>

                @php
                    $currentImage = $photo->image_path ?? $photo->image; 
                @endphp

                @if($currentImage)
                    {{-- Karena Cloudinary menghasilkan URL langsung --}}
                    <img src="{{ $currentImage }}" 
                         class="w-48 h-48 object-cover rounded-lg mb-4" 
                         alt="Preview">
                @endif

                <input type="file" name="image" class="w-full border border-blue-200 rounded-lg p-3">
                <p class="text-sm text-gray-500 mt-2">Biarkan kosong jika tidak ingin mengganti foto.</p>
            </div>

            <div class="text-center">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg">
                    Update
                </button>
            </div>
        </form>
    </div>
</section>
@endsection

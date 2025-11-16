@extends('layouts.admin')

@section('title', 'Edit Galeri')

@section('admin_content')
<div class="flex justify-center items-center px-10 py-6">
    <div class="w-full max-w-3xl bg-white rounded-xl shadow-lg border border-gray-200 p-8">

        <!-- Judul Halaman -->
        <h1 class="text-3xl font-bold text-blue-900 text-center mb-8 border-b-2 border-blue-900 pb-3">
            Edit Galeri
        </h1>

        {{-- Validasi Error --}}
        @if($errors->any())
            <div class="mb-4 p-4 bg-red-50 text-red-700 border border-red-200 rounded-md shadow-sm">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Form Edit Galeri --}}
        <form action="{{ route('photos.update', $photo) }}" 
              method="POST" 
              enctype="multipart/form-data" 
              class="space-y-6">
            @csrf
            @method('PUT')

            {{-- Judul --}}
            <div>
                <label class="block text-gray-700 font-semibold mb-2">Judul</label>
                <input type="text" 
                       name="title" 
                       value="{{ old('title', $photo->title) }}" 
                       class="w-full border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-900 focus:border-blue-900 px-3 py-2" 
                       placeholder="Masukkan judul foto" 
                       required>
            </div>

            {{-- Kategori --}}
            <div>
                <label class="block text-gray-700 font-semibold mb-2">Kategori Album</label>
                <select name="category_id" 
                        class="w-full border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-900 focus:border-blue-900 px-3 py-2">
                    <option value="">-- Pilih kategori --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" 
                                {{ (old('category_id', $photo->category_id) == $cat->id) ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Gambar --}}
            <div>
                <label class="block text-gray-700 font-semibold mb-2">Gambar (opsional untuk mengganti)</label>
                <input type="file" 
                       name="image" 
                       accept="image/*" 
                       class="w-full border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-900 focus:border-blue-900 px-3 py-2">
                
                {{-- Preview Gambar Saat Ini --}}
                @if($photo->image_path || $photo->image)
                    <div class="mt-4">
                        <img src="{{ asset('storage/' . ($photo->image_path ?? $photo->image)) }}" 
                             alt="Foto saat ini" 
                             class="w-48 h-auto max-h-40 object-contain rounded-lg shadow border border-gray-200 bg-white" 
                             loading="lazy" decoding="async">
                    </div>
                @endif
            </div>

            {{-- Tombol Aksi --}}
            <div class="flex justify-end gap-3 pt-4">
                <a href="{{ route('photos.index') }}" 
                   class="px-6 py-2.5 bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold rounded-md shadow-sm transition">
                    Batal
                </a>

                <button type="submit" 
                        class="px-6 py-2.5 bg-blue-900 hover:bg-blue-800 text-white font-semibold rounded-md shadow-md transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@extends('layouts.admin')

@section('title', 'Tambah Galeri')

@section('admin_content')
<div class="flex justify-center items-center px-10 py-6">
    <div class="w-full max-w-3xl bg-white rounded-xl shadow-lg border border-gray-200 p-8">
        
        <!-- Judul Halaman -->
        <h1 class="text-3xl font-bold text-blue-900 text-center mb-8 border-b-2 border-blue-900 pb-3">
            Tambah Galeri
        </h1>

        {{-- Notifikasi Sukses --}}
        @if(session('success'))
            <div class="mb-4 p-4 bg-green-50 text-green-700 border border-green-200 rounded-md shadow-sm">
                {{ session('success') }}
            </div>
        @endif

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

        {{-- Form Tambah Galeri --}}
        <form id="photo-upload-form" 
              action="{{ route('photos.store') }}" 
              method="POST" 
              enctype="multipart/form-data" 
              class="space-y-6">
            @csrf

            {{-- Judul --}}
            <div>
                <label class="block text-gray-700 font-semibold mb-2">Judul</label>
                <input type="text" 
                       name="title" 
                       value="{{ old('title') }}" 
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
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Gambar --}}
            <div>
                <label class="block text-gray-700 font-semibold mb-2">Gambar (jpg, jpeg, png)</label>
                <input id="image-input" 
                       type="file" 
                       name="image" 
                       accept="image/*" 
                       class="w-full border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-900 focus:border-blue-900 px-3 py-2" 
                       required>

                {{-- Preview Gambar --}}
                <div id="preview" class="mt-4">
                    <img id="preview-img" src="#" alt="Preview" class="max-h-64 rounded-lg shadow hidden border border-gray-200">
                </div>
            </div>

            {{-- Tombol Aksi --}}
            <div class="flex justify-end gap-3 pt-4">
                <a href="{{ route('photos.index') }}" 
                   class="px-6 py-2.5 bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold rounded-md shadow-sm transition">
                    Batal
                </a>

                <button id="upload-btn" 
                        type="submit" 
                        class="px-6 py-2.5 bg-blue-900 hover:bg-blue-800 text-white font-semibold rounded-md shadow-md transition">
                    Upload
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    (function(){
        const input = document.getElementById('image-input');
        const img = document.getElementById('preview-img');
        const uploadBtn = document.getElementById('upload-btn');
        const form = document.getElementById('photo-upload-form');

        input?.addEventListener('change', function(){
            const file = this.files?.[0];
            if (!file) {
                img.classList.add('hidden');
                return;
            }
            const url = URL.createObjectURL(file);
            img.src = url;
            img.classList.remove('hidden');
        });

        form?.addEventListener('submit', function(){
            if (uploadBtn) {
                uploadBtn.disabled = true;
                uploadBtn.textContent = 'Mengunggah...';
            }
        });
    })();
</script>
@endpush
@endsection

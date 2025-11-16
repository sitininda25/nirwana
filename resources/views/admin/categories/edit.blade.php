@extends('layouts.admin')

@section('title', 'Edit Kategori')

@section('admin_content')
<div class="px-10 py-6 mt-4">
    <div class="max-w-3xl mx-auto bg-white rounded-xl shadow-md border border-gray-100 p-8">
        <h1 class="text-3xl font-extrabold text-blue-900 mb-8 text-center">
            Edit Kategori
        </h1>

        <form action="{{ route('categories.update', $category) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Nama Kategori -->
            <div>
                <label class="block text-gray-700 font-medium mb-2">Nama Kategori</label>
                <input 
                    type="text" 
                    name="name" 
                    value="{{ old('name', $category->name) }}" 
                    class="w-full border border-gray-300 focus:border-blue-900 focus:ring focus:ring-blue-100 rounded-md shadow-sm p-3" 
                    placeholder="Masukkan nama kategori..." 
                    required>
            </div>

            <!-- Deskripsi -->
            <div>
                <label class="block text-gray-700 font-medium mb-2">Deskripsi</label>
                <textarea 
                    name="description" 
                    rows="4"
                    class="w-full border border-gray-300 focus:border-blue-900 focus:ring focus:ring-blue-100 rounded-md shadow-sm p-3" 
                    placeholder="Tulis deskripsi kategori (opsional)...">{{ old('description', $category->description) }}</textarea>
            </div>

            <!-- Tombol Simpan & Batal -->
            <div class="flex justify-end gap-3 pt-4">
                <!-- Tombol Batal -->
                <a href="{{ route('categories.index') }}" 
                   class="inline-flex items-center px-6 py-3 bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold rounded-md shadow-sm transition">
                    Batal
                </a>

                <!-- Tombol Simpan -->
                <button 
                    type="submit" 
                    class="inline-flex items-center px-6 py-3 bg-blue-900 hover:bg-blue-800 text-white font-semibold rounded-md shadow-md transition">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

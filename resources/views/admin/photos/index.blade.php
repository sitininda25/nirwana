@extends('layouts.admin')

@section('title', 'Kelola Galeri')

@section('admin_content')
<div class="px-10 pt-4 pb-8">
    <!-- Tombol Tambah Galeri -->
    <div class="flex justify-end mb-6 mt-2">
        <a href="{{ route('photos.create') }}" 
           class="inline-flex items-center px-6 py-3 bg-blue-900 hover:bg-blue-800 text-white font-semibold rounded-md shadow-md transition">
            Tambah Galeri
        </a>
    </div>

    <!-- Notifikasi -->
    @if(session('success'))
        <div class="mb-4 p-4 bg-green-50 text-green-700 border border-green-200 rounded-md shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    <!-- Tabel Data -->
    <div class="bg-white shadow-lg rounded-xl overflow-hidden border border-gray-100">
        <table class="min-w-full text-base">
            <thead>
                <tr class="bg-blue-900 text-white">
                    <th class="px-8 py-4 text-left font-semibold">ID</th>
                    <th class="px-8 py-4 text-left font-semibold">Gambar</th>
                    <th class="px-8 py-4 text-left font-semibold">Judul</th>
                    <th class="px-8 py-4 text-left font-semibold">Kategori</th>
                    <th class="px-8 py-4 text-center font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($photos as $photo)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-8 py-5 text-gray-700">{{ $loop->iteration }}</td>
                        <td class="px-8 py-5">
                            @php
                                $imgPath = $photo->image_path ?? $photo->image;
                                $imgUrl = null;
                                if ($imgPath) {
                                    if (preg_match('/^(https?:)?\/\//', $imgPath)) {
                                        $imgUrl = $imgPath;
                                    } elseif (str_starts_with($imgPath, '/')) {
                                        $imgUrl = $imgPath;
                                    } elseif (\File::exists(public_path($imgPath))) {
                                        $imgUrl = asset($imgPath);
                                    } elseif (\Illuminate\Support\Facades\Storage::disk('public')->exists($imgPath)) {
                                        $imgUrl = asset('storage/' . ltrim($imgPath, '/'));
                                    }
                                }
                            @endphp
                            @if($imgUrl)
                                <img src="{{ $imgUrl }}" alt="{{ $photo->title }}" 
                                     class="w-16 h-16 object-cover rounded-lg border border-gray-200 shadow-sm bg-white"
                                     loading="lazy" decoding="async" 
                                     onerror="this.onerror=null;this.src='https://via.placeholder.com/150?text=No+Image';">
                            @else
                                <div class="w-20 h-16 bg-blue-50 rounded flex items-center justify-center text-sm text-blue-700 font-medium">
                                    No Image
                                </div>
                            @endif
                        </td>
                        <td class="px-8 py-5 text-gray-900 font-medium">{{ $photo->title }}</td>
                        <td class="px-8 py-5 text-gray-700">{{ $photo->category ? $photo->category->name : '-' }}</td>
                        <td class="px-8 py-5 flex items-center justify-center gap-3">
                            <!-- Tombol Edit -->
                            <a href="{{ route('photos.edit', $photo) }}" 
                               class="inline-flex items-center px-4 py-2 bg-blue-900 hover:bg-blue-800 text-white font-medium rounded-md shadow-sm transition">
                                Edit
                            </a>

                            <!-- Tombol Hapus (warna merah) -->
                            <button type="button" 
                                    x-data 
                                    x-on:click.prevent="$dispatch('open-modal', 'confirm-delete-{{ $photo->id }}')" 
                                    class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-500 text-white font-medium rounded-md shadow-sm transition">
                                Hapus
                            </button>

                            <!-- Modal Konfirmasi Hapus -->
                            <x-modal name="confirm-delete-{{ $photo->id }}">
                                <form action="{{ route('photos.destroy', $photo) }}" method="POST" class="p-6">
                                    @csrf
                                    @method('DELETE')

                                    <h3 class="text-lg font-semibold text-gray-900">Yakin ingin menghapus foto ini?</h3>
                                    <p class="mt-2 text-sm text-gray-600">Tindakan ini tidak dapat dibatalkan.</p>

                                    <div class="mt-6 flex justify-end gap-3">
                                        <button type="button" 
                                                x-on:click="$dispatch('close')" 
                                                class="px-5 py-2.5 bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium rounded-md transition">
                                            Batal
                                        </button>
                                        <button type="submit" 
                                                class="px-5 py-2.5 bg-red-600 hover:bg-red-500 text-white font-medium rounded-md shadow-md transition">
                                            Hapus
                                        </button>
                                    </div>
                                </form>
                            </x-modal>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-8 py-8 text-center text-gray-500">
                            Belum ada foto yang ditambahkan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

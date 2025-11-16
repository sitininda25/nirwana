@extends('layouts.admin')

@section('title', 'Kategori Foto')

@section('admin_content')
<div class="px-10 py-4 mt-2"> 
    <!-- Tombol Tambah Kategori -->
    <div class="mb-6 flex justify-end">
        <a href="{{ route('categories.create') }}" 
           class="inline-flex items-center px-6 py-3 bg-blue-900 hover:bg-blue-800 text-white font-semibold rounded-md shadow-md transition">
            Tambah Kategori
        </a>
    </div>

    <!-- Notifikasi -->
    @if(session('success'))
        <div class="mb-4 p-4 bg-green-50 text-green-700 border border-green-200 rounded-md shadow-sm">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="mb-4 p-4 bg-red-50 text-red-700 border border-red-200 rounded-md shadow-sm">
            {{ session('error') }}
        </div>
    @endif

    <!-- Tabel Data -->
    <div class="bg-white shadow-lg rounded-xl overflow-hidden border border-gray-100">
        <table class="min-w-full text-base">
            <thead>
                <tr class="bg-blue-900 text-white text-left">
                    <th class="px-8 py-4 font-semibold">ID</th>
                    <th class="px-8 py-4 font-semibold">Nama Kategori</th>
                    <th class="px-8 py-4 font-semibold text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($categories as $category)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-8 py-5 text-gray-700">{{ $loop->iteration }}</td>
                        <td class="px-8 py-5 text-gray-900 font-medium">{{ $category->name }}</td>
                        <td class="px-8 py-5 flex items-center justify-center gap-3">
                            <!-- Tombol Edit -->
                            <a href="{{ route('categories.edit', $category->id) }}" 
                               class="inline-flex items-center px-5 py-2 bg-blue-900 hover:bg-blue-800 text-white font-medium rounded-md shadow-sm transition">
                                Edit
                            </a>

                            <!-- Tombol Hapus -->
                            <button type="button" 
                                    x-data 
                                    x-on:click.prevent="$dispatch('open-modal', 'confirm-delete-{{ $category->id }}')" 
                                    class="inline-flex items-center px-5 py-2 bg-red-600 hover:bg-red-700 text-white font-medium rounded-md shadow-sm transition">
                                Hapus
                            </button>

                            <!-- Modal Konfirmasi -->
                            <x-modal name="confirm-delete-{{ $category->id }}">
                                <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="p-6">
                                    @csrf
                                    @method('DELETE')

                                    <h3 class="text-lg font-semibold text-gray-900">Yakin ingin menghapus kategori ini?</h3>
                                    <p class="mt-2 text-sm text-gray-600">Tindakan ini tidak dapat dibatalkan.</p>

                                    <div class="mt-6 flex justify-end gap-3">
                                        <button type="button" 
                                                x-on:click="$dispatch('close')" 
                                                class="px-5 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium rounded-md transition">
                                            Batal
                                        </button>
                                        <button type="submit" 
                                                class="px-5 py-2 bg-red-600 hover:bg-red-700 text-white font-medium rounded-md shadow-md transition">
                                            Hapus
                                        </button>
                                    </div>
                                </form>
                            </x-modal>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-8 py-8 text-center text-gray-500">
                            Belum ada kategori yang ditambahkan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

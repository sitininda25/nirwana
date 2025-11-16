@extends('layouts.admin')

@section('title', 'Manajemen Admin')

@section('admin_content')
<div class="px-10 py-6">
    <!-- Tombol Tambah Admin -->
    <div class="flex justify-end mb-6">
        <a href="{{ route('admin.users.create') }}" 
           class="inline-flex items-center px-6 py-2.5 bg-blue-900 hover:bg-blue-800 text-white font-semibold rounded-md shadow-md transition">
            Tambah Admin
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
    <div class="bg-white shadow-lg rounded-xl overflow-hidden border border-gray-200">
        <table class="min-w-full border-collapse text-sm">
            <thead>
                <tr class="bg-blue-900 text-white text-center">
                    <th class="px-6 py-4 font-semibold w-16">ID</th>
                    <th class="px-6 py-4 font-semibold w-64">Nama</th>
                    <th class="px-6 py-4 font-semibold w-72">Email</th>
                    <th class="px-6 py-4 font-semibold w-48">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200 text-center">
                @forelse($users as $user)
                    <tr class="hover:bg-blue-50 transition">
                        <td class="px-6 py-4 text-gray-700 font-medium">{{ $user->id }}</td>
                        <td class="px-6 py-4 text-gray-900 font-semibold">{{ $user->name }}</td>
                        <td class="px-6 py-4 text-gray-700">{{ $user->email }}</td>
                        <td class="px-6 py-4 flex items-center justify-center gap-3">
                            <!-- Tombol Edit -->
                            <a href="{{ route('admin.users.edit', $user->id) }}" 
                               class="inline-flex items-center px-4 py-2 bg-blue-800 hover:bg-blue-700 text-white font-medium rounded-md shadow-sm transition">
                                Edit
                            </a>

                            <!-- Tombol Hapus -->
                            <button type="button" 
                                    x-data 
                                    x-on:click.prevent="$dispatch('open-modal', 'confirm-delete-{{ $user->id }}')" 
                                    class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-500 text-white font-medium rounded-md shadow-sm transition">
                                Hapus
                            </button>

                            <!-- Modal Konfirmasi -->
                            <x-modal name="confirm-delete-{{ $user->id }}">
                                <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}" class="p-6">
                                    @csrf
                                    @method('DELETE')

                                    <h3 class="text-lg font-semibold text-gray-900">Yakin ingin menghapus admin ini?</h3>
                                    <p class="mt-2 text-sm text-gray-600">Tindakan ini tidak dapat dibatalkan.</p>

                                    <div class="mt-6 flex justify-end gap-2">
                                        <button type="button" 
                                                x-on:click="$dispatch('close')" 
                                                class="px-4 py-2 bg-gray-200 text-gray-800 rounded hover:bg-gray-300 transition">
                                            Batal
                                        </button>
                                        <button type="submit" 
                                                class="px-4 py-2 bg-red-600 hover:bg-red-500 text-white rounded transition">
                                            Hapus
                                        </button>
                                    </div>
                                </form>
                            </x-modal>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-8 py-8 text-center text-gray-500">
                            Belum ada admin yang ditambahkan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

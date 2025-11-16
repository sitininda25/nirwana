@extends('layouts.admin')

@section('content')
<div class="max-w-5xl mx-auto py-10">
    <h1 class="text-3xl font-bold mb-6 text-gray-800">Daftar Alamat</h1>

    <a href="{{ route('addresses.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg">+ Tambah Alamat</a>

    <table class="min-w-full mt-6 bg-white shadow-lg rounded-lg overflow-hidden">
        <thead class="bg-gray-200">
            <tr>
                <th class="py-3 px-4 text-left">Judul</th>
                <th class="py-3 px-4 text-left">Alamat</th>
                <th class="py-3 px-4 text-left">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($addresses as $address)
                <tr class="border-b">
                    <td class="py-3 px-4">{{ $address->title ?? '-' }}</td>
                    <td class="py-3 px-4">{{ Str::limit($address->address, 100) }}</td>
                    <td class="py-3 px-4 flex gap-2">
                        <a href="{{ route('addresses.edit', $address) }}" class="text-blue-600">Edit</a>
                        <form action="{{ route('addresses.destroy', $address) }}" method="POST" onsubmit="return confirm('Yakin hapus alamat ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="3" class="py-3 px-4 text-center text-gray-500">Belum ada alamat.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

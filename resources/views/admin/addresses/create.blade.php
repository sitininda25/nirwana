@extends('layouts.admin')

@section('content')
<div class="max-w-4xl mx-auto py-10">
    <h1 class="text-3xl font-bold mb-6 text-gray-800">Tambah Alamat</h1>

    <form action="{{ route('addresses.store') }}" method="POST" class="space-y-6">
        @csrf
        <div>
            <label class="block text-gray-700 mb-2">Judul (opsional)</label>
            <input type="text" name="title" class="w-full border-gray-300 rounded-lg shadow-sm">
        </div>

        <div>
            <label class="block text-gray-700 mb-2">Alamat</label>
            <textarea name="address" class="w-full border-gray-300 rounded-lg shadow-sm" required></textarea>
        </div>

        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg">Simpan</button>
    </form>
</div>
@endsection

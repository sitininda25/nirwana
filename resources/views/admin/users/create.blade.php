@extends('layouts.admin')

@section('title', 'Tambah Admin')

@section('admin_content')
<div class="max-w-3xl mx-auto px-8 py-10">
    <div class="bg-white p-8 rounded-xl shadow-md border border-gray-100">
        {{-- Judul di dalam box --}}
        <h2 class="text-2xl font-bold text-blue-900 mb-6 text-center">Tambah Admin</h2>

        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-50 text-red-700 border border-red-200 rounded-md shadow-sm">
                <ul class="list-disc pl-6 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label class="block text-gray-700 font-medium mb-2">Nama</label>
                <input type="text" name="name" value="{{ old('name') }}"
                       class="w-full border-gray-300 focus:border-blue-900 focus:ring-blue-900 rounded-lg shadow-sm px-4 py-2"
                       required>
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-2">Email</label>
                <input type="email" name="email" value="{{ old('email') }}"
                       class="w-full border-gray-300 focus:border-blue-900 focus:ring-blue-900 rounded-lg shadow-sm px-4 py-2"
                       required>
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-2">Password</label>
                <input type="password" name="password"
                       class="w-full border-gray-300 focus:border-blue-900 focus:ring-blue-900 rounded-lg shadow-sm px-4 py-2"
                       required>
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-2">Konfirmasi Password</label>
                <input type="password" name="password_confirmation"
                       class="w-full border-gray-300 focus:border-blue-900 focus:ring-blue-900 rounded-lg shadow-sm px-4 py-2"
                       required>
            </div>

            <input type="hidden" name="is_admin" value="1">

            <div class="flex justify-end gap-3 pt-4">
                <a href="{{ route('admin.users.index') }}" 
                   class="inline-flex items-center px-5 py-2.5 bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium rounded-md shadow-sm transition">
                    Batal
                </a>

                <button type="submit" 
                        class="inline-flex items-center px-5 py-2.5 bg-blue-900 hover:bg-blue-800 text-white font-medium rounded-md shadow-sm transition">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

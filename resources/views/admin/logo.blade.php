@extends('layouts.admin')

@section('content')
<div class="max-w-4xl mx-auto py-12">
    <div class="bg-white shadow rounded-lg p-6">
        <h2 class="text-2xl font-semibold mb-4">Ganti Logo Sekolah</h2>

        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="bg-red-50 text-red-800 p-3 rounded mb-4">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.logo.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Preview saat ini</label>
                <div class="mt-2 flex items-center">
                    @if(file_exists(public_path('images/logo.jpeg')))
                        <img src="{{ asset('images/logo.jpeg') }}" alt="Logo" class="h-20 w-20 object-contain border rounded" />
                    @elseif(file_exists(public_path('images/logo.jpg')))
                        <img src="{{ asset('images/logo.jpg') }}" alt="Logo" class="h-20 w-20 object-contain border rounded" />
                    @else
                        <div class="h-20 w-20 bg-gray-100 flex items-center justify-center rounded border">No logo</div>
                    @endif
                    <div class="ml-4 text-sm text-gray-600">File aktif: <span class="font-medium">public/images/logo.jpeg</span></div>
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Pilih file logo (jpeg, png, jpg, svg)</label>
                <input type="file" name="logo" accept="image/*" class="mt-2" />
            </div>

            <div>
                <button type="submit" class="px-4 py-2 bg-blue-700 text-white rounded">Upload & Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection

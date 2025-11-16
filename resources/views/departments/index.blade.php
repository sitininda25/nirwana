@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-900 via-gray-800 to-black text-white py-16 px-6">
    <div class="max-w-6xl mx-auto">
        <h1 class="text-4xl font-bold text-center mb-12 tracking-wide text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-purple-500">
            Jurusan Sekolah
        </h1>

        @if($departments->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach ($departments as $department)
                    <div class="bg-gray-800 rounded-2xl shadow-lg overflow-hidden hover:scale-105 hover:shadow-cyan-500/30 transition-transform duration-300">
                        @if($department->image)
                            <img src="{{ asset('storage/' . $department->image) }}" alt="{{ $department->name }}" class="w-full h-48 object-cover">
                        @else
                            <div class="w-full h-48 bg-gray-700 flex items-center justify-center text-gray-400">
                                Tidak ada gambar
                            </div>
                        @endif
                        <div class="p-6">
                            <h2 class="text-2xl font-semibold mb-2 text-cyan-400">{{ $department->name }}</h2>
                            <p class="text-gray-300 text-sm leading-relaxed">{{ Str::limit($department->description, 100) }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-center text-gray-400 mt-10">Belum ada data jurusan yang ditambahkan.</p>
        @endif
    </div>
</div>
@endsection

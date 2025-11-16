@extends('layouts.app')

@section('hide_navbar')
@endsection

@section('content')
    @include('admin._sidebar')

    @php
        $name = Auth::user()->name ?? '';
        $parts = preg_split('/\s+/', trim($name));
        $initials = strtoupper(substr($parts[0] ?? '', 0, 1) . (isset($parts[1]) ? substr($parts[1], 0, 1) : ''));
    @endphp

    <div class="pl-64">
        <!-- Header -->
        <header class="fixed left-64 right-0 top-0 h-16 bg-blue-900 border-b z-30 shadow-sm">
            <div class="h-full flex items-center justify-between px-12">
                <div class="text-3xl font-extrabold text-white">
                    {{ $pageTitle ?? 'Dashboard' }}
                </div>
                <div class="flex items-center gap-4">
                    <div class="text-lg text-white font-bold hidden sm:block">Halo, {{ Auth::user()->name }}</div>
                    <div class="w-10 h-10 rounded-full bg-white text-blue-900 flex items-center justify-center uppercase font-bold">
                        {{ $initials }}
                    </div>
                </div>
            </div>
        </header>

        <!-- Konten -->
        <div class="pt-24 pb-10 px-12">
            <main class="max-w-[90rem] mx-auto space-y-8">
                <!-- Kartu sambutan -->
                <div class="bg-blue-900 text-white p-8 rounded-2xl shadow-lg">
                    <h1 class="text-3xl font-extrabold mb-2">Selamat Datang, {{ Auth::user()->name }} 👋</h1>
                    <p class="text-base opacity-90">Gunakan panel ini untuk mengelola kategori foto, galeri, berita, dan admin.</p>
                </div>

                <!-- Statistik -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <!-- Total Admin -->
                    <div class="bg-white rounded-xl shadow-md p-8 text-center border border-gray-100 hover:shadow-lg transition">
                        <p class="text-blue-900 font-bold text-xl tracking-wide">Total Admin</p>
                        <p class="text-5xl font-extrabold text-blue-900 mt-3">{{ $totalAdmins }}</p>
                    </div>

                    <!-- Total Kategori Foto -->
                    <div class="bg-white rounded-xl shadow-md p-8 text-center border border-gray-100 hover:shadow-lg transition">
                        <p class="text-blue-900 font-bold text-xl tracking-wide">Total Kategori Foto</p>
                        <p class="text-5xl font-extrabold text-blue-900 mt-3">{{ $totalCategories }}</p>
                    </div>

                    <!-- Total Galeri -->
                    <div class="bg-white rounded-xl shadow-md p-8 text-center border border-gray-100 hover:shadow-lg transition">
                        <p class="text-blue-900 font-bold text-xl tracking-wide">Total Galeri</p>
                        <p class="text-5xl font-extrabold text-blue-900 mt-3">{{ $totalPhotos }}</p>
                    </div>
                </div>
            </main>
        </div>
    </div>
@endsection

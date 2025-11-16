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
        <!-- Header Admin -->
        <header class="fixed left-64 right-0 top-0 h-16 bg-blue-900 border-b z-30 shadow-md">
            <div class="h-full flex items-center justify-between px-6">
                
                <!-- Judul halaman -->
                <div>
                    <div class="text-3xl font-extrabold text-white tracking-wide drop-shadow-md">
                        @if(isset($pageTitle) && $pageTitle)
                            {{ $pageTitle }}
                        @else
                            @yield('title', 'Dashboard')
                        @endif
                    </div>
                </div>

                <!-- Bagian kanan: hanya tampilkan di Dashboard -->
                @if (Request::is('admin/dashboard'))
                    <div class="flex items-center gap-4">
                        <div class="text-base text-white hidden sm:block">
                            Halo, {{ Auth::user()->name }}
                        </div>
                        <div class="w-10 h-10 rounded-full bg-white text-blue-900 flex items-center justify-center uppercase font-semibold shadow">
                            {{ $initials }}
                        </div>
                    </div>
                @endif
            </div>
        </header>

        <!-- Konten utama -->
        <div class="pt-20 px-8">
            <main class="max-w-6xl mx-auto bg-gray-50 rounded-lg shadow-sm p-6" id="content-area">
                @yield('admin_content')
            </main>
            @stack('scripts')
        </div>
    </div>
@endsection

@auth
<div class="bg-blue-900 shadow mb-6">
    <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between text-white">
        <!-- Logo dan Judul -->
        <div class="flex items-center gap-4">
            <img src="{{ asset('images/logo.jpeg') }}" 
                 alt="Logo" 
                 class="w-12 h-12 object-cover rounded-full shadow-sm bg-white" 
                 onerror="this.style.display='none'">
            <div>
                <div class="text-lg font-bold">Admin Panel</div>
                <div class="text-sm text-blue-200">Kelola konten situs</div>
            </div>
        </div>

        <!-- Navigasi Kecil -->
        <nav class="space-x-6 hidden sm:flex">
            <a href="{{ route('categories.index') }}" 
               class="text-sm text-white hover:text-blue-200 transition">Kategori</a>
            <a href="{{ route('photos.index') }}" 
               class="text-sm text-white hover:text-blue-200 transition">Foto</a>
        </nav>
    </div>
</div>
@endauth

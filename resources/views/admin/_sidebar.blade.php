<aside class="w-64 min-h-screen bg-blue-900 text-white fixed left-0 top-0 pb-8 z-40">
    <!-- Bagian Logo dan Judul -->
    <div class="px-6 py-6">
        <div class="flex items-center gap-3">
            <img src="{{ asset('images/nirwana.png') }}" 
                 alt="Logo" 
                 class="w-10 h-10 object-cover rounded-full shadow-sm" 
                 onerror="this.style.display='none'">
            <div>
                <div class="font-extrabold text-xl text-white tracking-wide">
                    NirwanaEdu
                </div>
            </div>
        </div>
    </div>

    <!-- Menu Navigasi -->
    <nav class="mt-6 px-2 space-y-1">
        @php
            $catActive = request()->routeIs('categories.*') ? 'bg-blue-700' : '';
            $userActive = request()->is('admin/users*') || request()->routeIs('admin.users.*') ? 'bg-blue-700' : '';
        @endphp

        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded hover:bg-blue-800 transition font-bold text-white {{ request()->routeIs('admin.dashboard') ? 'bg-blue-700' : '' }}">
            <svg class="w-5 h-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l9-8 9 8v7a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1v-7z" />
            </svg>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('categories.index') }}" class="flex items-center gap-3 px-4 py-3 rounded hover:bg-blue-800 transition font-bold text-white {{ $catActive }}">
            <svg class="w-5 h-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7a3 3 0 110 6 3 3 0 010-6z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7l7-7 11 11-7 7L3 7z" />
            </svg>
            <span>Kategori Foto</span>
        </a>

        <a href="{{ route('photos.index') }}" class="flex items-center gap-3 px-4 py-3 rounded hover:bg-blue-800 transition font-bold text-white {{ request()->routeIs('photos.*') ? 'bg-blue-700' : '' }}">
            <svg class="w-5 h-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <rect x="3" y="5" width="18" height="14" rx="2" ry="2" stroke-width="2" />
                <circle cx="8.5" cy="9.5" r="1.5" stroke-width="2" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 15l-5-5L5 21" />
            </svg>
            <span>Kelola Galeri</span>
        </a>

        <a href="{{ url('/admin/users') }}" class="flex items-center gap-3 px-4 py-3 rounded hover:bg-blue-800 transition font-bold text-white {{ $userActive }}">
            <svg class="w-5 h-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11c1.657 0 3-1.567 3-3.5S17.657 4 16 4s-3 1.567-3 3.5S14.343 11 16 11zM6 11c1.657 0 3-1.567 3-3.5S7.657 4 6 4 3 5.567 3 7.5 4.343 11 6 11zM6 13c-2.33 0-4 1.567-4 3.5V20h14v-3.5c0-1.933-1.67-3.5-4-3.5H6zM16 13c-.29 0-.57.02-.85.06C15.73 13.35 16 14.14 16 15v3h4v-3.5c0-1.933-1.67-3.5-4-3.5z"/>
            </svg>
            <span>Management Admin</span>
        </a>
    </nav>

    <!-- Tombol Logout -->
    <div class="fixed bottom-6 left-0 w-64 px-4 z-50">
        <form id="logout-form" method="POST" action="{{ route('logout') }}">
            @csrf
            <button id="logout-btn" type="button" class="w-full flex items-center gap-3 px-4 py-3 rounded bg-blue-700 hover:bg-blue-600 font-bold text-white">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7"/>
                </svg>
                <span>Logout</span>
            </button>
        </form>
    </div>

    <!-- Modal Konfirmasi Logout -->
    <div id="logout-modal" class="fixed inset-0 z-50 hidden items-center justify-center">
        <div class="absolute inset-0 bg-black/40"></div>
        <div class="relative bg-white rounded-lg shadow-lg max-w-md w-full mx-4">
            <div class="p-6">
                <h3 class="text-lg font-semibold text-gray-900">Konfirmasi Logout</h3>
                <p class="mt-1 text-sm text-gray-600">Apakah Anda yakin ingin logout dan kembali ke homepage?</p>
                <div class="mt-6 flex justify-end gap-3">
                    <button id="cancel-logout" class="px-5 py-2 rounded bg-gray-100 text-gray-800 hover:bg-gray-200 transition">Batal</button>
                    <button id="confirm-logout" class="px-5 py-2 rounded bg-blue-900 text-white hover:bg-blue-800 transition">Logout</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const logoutBtn = document.getElementById("logout-btn");
            const modal = document.getElementById("logout-modal");
            const cancelBtn = document.getElementById("cancel-logout");
            const confirmBtn = document.getElementById("confirm-logout");
            const form = document.getElementById("logout-form");

            logoutBtn.addEventListener("click", function (e) {
                e.preventDefault();
                modal.classList.remove("hidden");
                modal.classList.add("flex");
            });

            cancelBtn.addEventListener("click", function (e) {
                e.preventDefault();
                modal.classList.add("hidden");
                modal.classList.remove("flex");
            });

            confirmBtn.addEventListener("click", function (e) {
                e.preventDefault();
                form.submit();
            });
        });
    </script>
</aside>

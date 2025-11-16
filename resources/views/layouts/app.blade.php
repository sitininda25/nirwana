<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sekolah Galeri | @yield('title', 'Beranda')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // LIKE
    document.querySelectorAll('.like-button').forEach(button => {
        button.addEventListener('click', async function() {
            const photoId = this.dataset.photoId;
            const res = await fetch(`/photos/${photoId}/like`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            });
            const data = await res.json();
            this.querySelector('.like-count').textContent = data.like_count;
        });
    });

    // TOGGLE KOMENTAR
    document.querySelectorAll('.comment-toggle').forEach(button => {
        button.addEventListener('click', function() {
            const photoId = this.dataset.photoId;
            document.querySelector(`#comments-${photoId}`).classList.toggle('hidden');
        });
    });

    // SUBMIT KOMENTAR
    document.querySelectorAll('.comment-form').forEach(form => {
        form.addEventListener('submit', async function(e) {
            e.preventDefault();
            const photoId = this.dataset.photoId;
            const formData = new FormData(this);
            const res = await fetch(`/photos/${photoId}/comment`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: formData
            });
            const data = await res.json();

            // update tampilan
            const list = this.parentElement.querySelector('.comment-list');
            list.innerHTML = data.comments.map(c => `<li><b>${c.user.name}</b>: ${c.comment}</li>`).join('');
            this.querySelector('input[name="comment"]').value = '';
            document.querySelector(`.comment-toggle[data-photo-id="${photoId}"] .comment-count`).textContent = data.total_comments;
        });
    });
});
</script>

<body class="font-sans antialiased bg-gray-50 text-gray-900">

    <!-- Navigation -->
    @unless(View::hasSection('hide_navbar') 
        || request()->segment(1) === 'admin' 
        || request()->segment(1) === 'dashboard' 
        || request()->routeIs('admin.*') 
        || request()->routeIs('dashboard') 
        || request()->routeIs('school-profiles.*'))

    <nav class="fixed w-full bg-blue-900/95 backdrop-blur-md shadow-lg z-50">
        <div class="max-w-7xl mx-auto px-6 flex justify-between items-center h-20">
            <!-- Logo -->
            <a href="/" class="flex items-center gap-3" title="SMKN 4 BOGOR">
                <img src="{{ asset('images/nirwana.png') }}" 
                     alt="Logo" 
                     class="w-12 h-12 object-cover rounded-full shadow-sm" 
                     onerror="this.style.display='none'">
                <span class="text-white text-xl font-semibold leading-tight">NirwanaEdu</span>
            </a>

            <!-- Menu Navigasi -->
            <div class="space-x-4 hidden md:flex items-center">
                <a href="/" class="text-white hover:text-blue-200 px-3 py-2 rounded-md text-sm font-medium transition">Beranda</a>

                <details class="relative" id="profile-menu">
                    <summary class="list-none cursor-pointer text-white hover:text-blue-200 px-3 py-2 rounded-md text-sm font-medium inline-flex items-center gap-2">
                        Profile
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.584l3.71-4.352a.75.75 0 111.14.976l-4.25 5a.75.75 0 01-1.14 0l-4.25-5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/>
                        </svg>
                    </summary>

                    <div class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg ring-1 ring-black ring-opacity-5 z-50">
                        <div class="py-1">
                            <a href="/#tentang" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Tentang Kami</a>
                            <a href="/#kepala" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Kepala Sekolah</a>
                            <a href="/#visi-misi" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Visi &amp; Misi</a>
                        </div>
                    </div>
                </details>

                <a href="#jurusan" class="text-white hover:text-blue-200 px-3 py-2 rounded-md text-sm font-medium transition">Jurusan</a>
                <a href="#galeri" class="text-white hover:text-blue-200 px-3 py-2 rounded-md text-sm font-medium transition">Galeri</a>

                <!-- Login dihapus karena tidak diperlukan -->
            </div>
        </div>
    </nav>

    <div class="fixed top-16 left-0 right-0 h-3 bg-gradient-to-r from-sky-800 to-blue-900 z-40"></div>
    @endunless

    <!-- Konten Utama -->
    <main class="pt-0">
        @yield('content')
    </main>

</body>
</html>

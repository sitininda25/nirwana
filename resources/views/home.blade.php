@extends('layouts.app')

@section('content')
@php
    $profile = \App\Models\Profile::first();
@endphp
<!-- Hero Section sejajar dan sama lebar dengan card -->
<section class="relative flex justify-center items-center bg-gray-100 pt-24 pb-12">
    <div class="relative w-full max-w-7xl mx-auto px-6 rounded-2xl overflow-hidden shadow-lg">
        <!-- Background Image -->
        <div 
            class="absolute inset-0 bg-cover bg-center" 
            style="background-image: url('{{ asset('images/lapangan.jpeg') }}');">
        </div>

        <!-- Overlay -->
        <div class="absolute inset-0 bg-black/40"></div>

        <!-- Konten Hero -->
        <div class="relative z-10 text-center text-white py-24 md:py-32">
            <h1 class="font-extrabold tracking-tight leading-tight">
                <span class="block text-4xl sm:text-5xl md:text-6xl lg:text-7xl">Selamat Datang di</span>
                <span class="block text-3xl sm:text-4xl md:text-6xl lg:text-7xl mt-2">SMKN 4 Bogor</span>
            </h1>
            <p class="mt-4 text-gray-200 text-base md:text-lg lg:text-xl max-w-2xl mx-auto leading-relaxed">
                "Membangun Generasi Emas Menuju Masa Depan Gemilang"
            </p>
        </div>
    </div>
</section>

<!-- 🌟 Tentang Kami -->
<section id="tentang" class="py-12 bg-gradient-to-b from-white to-blue-50">
    <div class="max-w-6xl mx-auto px-6">
        <div class="bg-white rounded-3xl shadow-lg p-10 flex flex-col md:flex-row items-center gap-10 border border-blue-100">

            <div class="flex-shrink-0 flex justify-center md:justify-start w-full md:w-auto">
                <div class="w-48 h-48 bg-blue-50 rounded-2xl flex items-center justify-center border-2 border-blue-200">

                    @php
                        $logo = $profile->logo ?? null;
                    @endphp

                    @if($logo)
                        <img src="{{ $logo }}"
                             alt="{{ $profile->school_name ?? 'Logo Sekolah' }}"
                             class="w-36 h-36 object-contain drop-shadow-md"
                             loading="lazy"
                             onerror="this.onerror=null;this.src='https://via.placeholder.com/300x300?text=No+Logo';">
                    @else
                        <img src="{{ asset('images/smk4.jpeg') }}"
                             alt="Logo SMKN 4 Bogor"
                             class="w-36 h-36 object-contain drop-shadow-md">
                    @endif

                </div>
            </div>

            <div class="flex-1 text-center md:text-left">
                <h2 class="text-3xl font-extrabold text-blue-800 mb-6">Tentang Kami</h2>

                @if($profile && $profile->description)
                    <p class="text-gray-700 leading-relaxed text-justify">
                        {!! nl2br(e($profile->description)) !!}
                    </p>
                @else
                    <p class="text-gray-700 leading-relaxed text-justify">
                        SMKN 4 Bogor merupakan sekolah kejuruan berbasis Teknologi Informasi dan Komunikasi.
                        Sekolah ini didirikan pada tahun 2008 dan resmi dibuka pada tahun 2009. Berlokasi di Jalan Raya Tajur Kp. Buntar,
                        Muarasari, Bogor, sekolah ini berdiri di atas lahan seluas 12.724 m² dengan berbagai fasilitas pendukung di dalamnya.
                        Saat ini memiliki 54 staff pengajar dan 22 staf tata usaha, di kepalai oleh
                        <span class="font-semibold text-blue-700">Drs. Mulya Mulprihartono, M.Si</span>.
                    </p>
                @endif
            </div>

        </div>
    </div>
</section>

<!-- 👨‍🏫 Kepala Sekolah -->
<section id="kepala" class="py-12 bg-gradient-to-b from-blue-50 to-white">
    <div class="max-w-6xl mx-auto px-6">
        <div class="bg-white rounded-3xl shadow-lg p-10 flex flex-col md:flex-row items-center gap-10 border border-blue-100">

            <div class="flex-shrink-0 flex justify-center md:justify-start w-full md:w-auto">
                <div class="w-48 h-48 bg-blue-50 rounded-2xl overflow-hidden border-2 border-blue-200">

                    @php
                        $principalPhoto = $profile->principal_photo ?? null;
                    @endphp

                    @if($principalPhoto)
                        <img src="{{ $principalPhoto }}"
                             alt="Kepala Sekolah"
                             class="w-full h-full object-cover"
                             loading="lazy"
                             onerror="this.onerror=null;this.src='https://via.placeholder.com/400x400?text=No+Image';">
                    @else
                        <img src="{{ asset('images/kepala sekolah.jpg') }}"
                             alt="Kepala Sekolah"
                             class="w-full h-full object-cover">
                    @endif

                </div>
            </div>

            <div class="flex-1 text-center md:text-left">
                <h3 class="text-3xl font-extrabold text-blue-800 mb-6">Kepala Sekolah</h3>

                @if($profile && $profile->principal_name)
                    <p class="text-gray-700 leading-relaxed text-justify">
                        Sebagai kepala sekolah, saya,
                        <span class="font-semibold text-blue-700">{{ $profile->principal_name }}</span>,
                        mengucapkan terima kasih atas dukungan seluruh pihak dalam mewujudkan sekolah unggulan berbasis teknologi.
                        Kami terus berinovasi untuk mencetak generasi muda yang berkarakter, berkompeten, dan berdaya saing di era global.
                    </p>
                @else
                    <p class="text-gray-700 leading-relaxed text-justify">
                        Sebagai kepala sekolah, saya menyampaikan apresiasi atas partisipasi semua pihak dalam mewujudkan SMKN 4 Bogor sebagai sekolah unggulan berbasis teknologi.
                        Kami terus berinovasi, meskipun dalam masa sulit pandemi untuk mencetak generasi muda yang berkualitas dan memiliki keunggulan kompetitif di era globalisasi.
                    </p>
                @endif
            </div>

        </div>
    </div>
</section>


<!-- 🎯 Visi & Misi -->
<section id="visi-misi" class="py-12 bg-gradient-to-b from-white to-blue-50">
    <div class="max-w-6xl mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            
            <!-- Visi -->
            <div class="bg-white rounded-3xl shadow-md border border-blue-100 p-8 hover:shadow-lg hover:border-blue-300 transition">
                <h3 class="text-3xl font-extrabold text-blue-800 mb-6">Visi</h3>
                @if($profile && $profile->vision)
                    <p class="text-gray-700 leading-relaxed">{!! nl2br(e($profile->vision)) !!}</p>
                @else
                    <p class="text-gray-700 leading-relaxed">
                        Terwujudnya SMK Pusat Keunggulan melalui terciptanya pelajar Pancasila 
                        yang berbasis teknologi, berwawasan lingkungan, dan berwirausahaan.
                    </p>
                @endif
            </div>

          <!-- Misi -->
            <div class="bg-white rounded-3xl shadow-md border border-blue-100 p-8 hover:shadow-lg hover:border-blue-300 transition">
    <h3 class="text-3xl font-extrabold text-blue-800 mb-6">Misi</h3>
    @php
        $missions = [];
        if($profile && $profile->mission) {
            $missions = preg_split('/\r\n|\r|\n/', $profile->mission);
        }
    @endphp
    @if(count($missions) > 0)
        <ul class="list-none pl-0 text-gray-700 leading-relaxed space-y-2">
            @foreach($missions as $m)
                @if(trim($m) !== '')
                    <li class="flex items-start">
                        <span class="mr-2 text-blue-600 font-bold">•</span>
                        <span>{{ trim($m) }}</span>
                    </li>
                @endif
            @endforeach
        </ul>
    @else
        <ul class="list-none pl-0 text-gray-700 leading-relaxed space-y-2">
            <li class="flex items-start">
                <span class="mr-2 text-blue-600 font-bold">•</span>
                <span>Mewujudkan karakter pelajar Pancasila yang beriman dan bertaqwa kepada Tuhan Yang Maha Esa.</span>
            </li>
            <li class="flex items-start">
                <span class="mr-2 text-blue-600 font-bold">•</span>
                <span>Mengembangkan pembelajaran berbasis Teknologi Informasi.</span>
            </li>
            <li class="flex items-start">
                <span class="mr-2 text-blue-600 font-bold">•</span>
                <span>Mengembangkan sekolah yang berwawasan Adiwiyata Mandiri.</span>
            </li>
            <li class="flex items-start">
                <span class="mr-2 text-blue-600 font-bold">•</span>
                <span>Mengembangkan usaha dalam berbagai bidang secara optimal.</span>
            </li>
        </ul>
    @endif
</div>
</section>

<!-- 💻 Kompetensi Keahlian -->
<section id="jurusan" class="py-16 bg-white">
    <div class="max-w-6xl mx-auto px-6 text-center">
        <h2 class="text-3xl font-extrabold text-blue-800 mb-6">Kompetensi Keahlian</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-8">
            @foreach ([
                ['slug' => 'pplg', 'nama' => 'PPLG', 'deskripsi' => 'Pengembangan Perangkat Lunak dan Gim', 'gambar' => 'pplg.jpeg'],
                ['slug' => 'tjkt', 'nama' => 'TJKT', 'deskripsi' => 'Teknik Jaringan Komputer dan Telekomunikasi', 'gambar' => 'tjkt.jpeg'],
                ['slug' => 'to',   'nama' => 'TO',   'deskripsi' => 'Teknik Otomotif', 'gambar' => 'to.png'],
                ['slug' => 'tpfl', 'nama' => 'TPFL', 'deskripsi' => 'Teknik Pengelasan dan Fabrikasi Logam', 'gambar' => 'tpfl.jpeg']
            ] as $jurusan)
                <div class="bg-blue-50 rounded-2xl shadow-md hover:shadow-xl transition p-6 border border-blue-100 flex flex-col justify-between">
                    <div>
                        <img src="{{ asset('images/' . $jurusan['gambar']) }}"
                             alt="{{ $jurusan['nama'] }}"
                             class="w-32 h-32 object-contain mx-auto mb-4">
                        <h3 class="text-xl font-semibold text-blue-800 mb-2">{{ $jurusan['nama'] }}</h3>
                        <p class="text-gray-700 text-sm mb-5">{{ $jurusan['deskripsi'] }}</p>
                    </div>
                    <a href="{{ route('jurusan.show', $jurusan['slug']) }}"
                       class="inline-block bg-blue-900 text-white px-4 py-2 rounded-full hover:bg-blue-800 transition self-center mt-auto">
                        Lihat Selengkapnya
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- 🖼️ Galeri -->
<section id="galeri" class="py-16 bg-gradient-to-b from-white to-blue-50">
    <div class="max-w-7xl mx-auto px-6 text-center">
        <h2 class="text-3xl font-extrabold text-blue-800 mb-10">Galeri Foto Sekolah</h2>

        @php
            // Ambil kategori beserta satu foto sampul dan jumlah foto
            $categories = \App\Models\Category::with(['photos' => function($q){ 
                $q->latest()->limit(1); 
            }])->withCount('photos')->orderBy('name')->get();
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @forelse($categories as $category)
                <div class="bg-white rounded-2xl shadow-lg border border-blue-100 hover:shadow-2xl transition flex flex-col justify-between p-8">
                    <div>
                        <h3 class="text-xl font-extrabold text-blue-800 mb-3">{{ $category->name }}</h3>
                        <p class="text-sm text-gray-600 leading-relaxed text-justify">
                            {{ $category->description ?? 'Tidak ada deskripsi' }}
                        </p>
                    </div>
                    <div class="mt-8">
                        <a href="{{ route('galeri.show', $category->slug) }}" 
                           class="inline-block bg-blue-900 text-white px-6 py-2 rounded-full hover:bg-blue-800 transition">
                           Lihat Album
                        </a>
                    </div>
                </div>
            @empty
                <p class="text-gray-500 col-span-full">Belum ada album kategori.</p>
            @endforelse
        </div>
    </div>
</section>

<!-- Lokasi & Kontak (two-column responsive) -->
<section id="lokasi-kontak" class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

            <!-- Lokasi (warna disesuaikan ke palet biru situs) -->
            <div class="bg-white rounded-3xl border border-blue-100 shadow p-6">
                <h3 class="text-3xl font-extrabold text-blue-800 mb-6">Lokasi Kami</h3>
                <p class="text-gray-700 mb-4">Berikut adalah lokasi SMKN 4 Bogor di peta:</p>
                <div class="relative overflow-hidden rounded-xl" style="padding-top:56.25%;"> <!-- 16:9 ratio -->
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3963.04983961244!2d106.82211897499403!3d-6.640733393353795!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69c8b16ee07ef5%3A0x14ab253dd267de49!2sSMK%20Negeri%204%20Bogor%20(Nebrazka)!5e0!3m2!1sid!2sid!4v1732065100435!5m2!1sid!2sid"
                            class="absolute inset-0 w-full h-full" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>

            <!-- Kontak (warna disamakan dengan navbar/header) -->
<div class="rounded-3xl border border-blue-100 shadow bg-blue-50 overflow-hidden">
    <div class="bg-blue-900 text-white text-center py-4">
        <h3 class="text-3xl font-extrabold text-white mb-0">Kontak Kami</h3>
    </div>
    <div class="p-6 text-blue-800">
        <p class="mb-4">Jika Anda memiliki pertanyaan, silakan hubungi kami melalui informasi di bawah ini:</p>
        <ul class="space-y-4 text-sm">
            <li>
                <strong>Alamat:</strong>
                <div class="text-gray-700">Jl. Raya Tajur, Kp. Buntar RT.02/RW.08, Kel. Muara Sari, Kec. Bogor Selatan, Kota Bogor, Jawa Barat 16137</div>
            </li>
            <li>
                <strong>Telepon:</strong>
                <div class="text-gray-700">0251 7547381</div>
            </li>
            <li>
                <strong>Email:</strong>
                <div class="text-gray-700">smkn4@smkn4bogor.sch.id</div>
            </li>
        </ul>
    </div>
                    </div>

        </div>
    </div>
</section>

<!-- �🔗 Footer -->
<footer class="bg-blue-900 text-white py-6">
    <div class="max-w-7xl mx-auto px-6 flex items-center justify-between">
        <div>
            <p class="text-sm">&copy; {{ date('Y') }} SMKN 4 Bogor. All rights reserved.</p>
        </div>

        <div class="text-sm">
    <a href="#" class="mr-4 hover:underline">Kebijakan Privasi</a>
    <a href="#" class="mr-4 hover:underline">Syarat &amp; Ketentuan</a>
</div>
</footer>

@endsection
@section('scrips')
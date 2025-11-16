<x-app-layout>
    <div class="bg-gradient-to-b from-slate-900 to-slate-800 text-white min-h-screen">
        <div class="container mx-auto px-6 py-12">

            <h1 class="text-4xl font-bold text-center mb-10">
                Selamat Datang di {{ $profile->school_name ?? 'Sekolah Kami' }}
            </h1>

            <section class="mb-16 text-center">
                <h2 class="text-2xl font-semibold mb-6">Galeri Foto</h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">

                    @forelse($photos as $photo)
                        @php
                            $img = $photo->image_path ?? $photo->image;
                        @endphp

                        <div class="rounded-2xl overflow-hidden shadow-lg bg-slate-700">
                            <img src="{{ $img }}"
                                 alt="{{ $photo->title }}"
                                 class="w-full h-48 object-cover"
                                 loading="lazy"
                                 onerror="this.onerror=null;this.src='https://via.placeholder.com/400x300?text=No+Image';">
                            
                            <div class="p-4">
                                <h3 class="font-semibold text-lg">{{ $photo->title }}</h3>
                            </div>
                        </div>

                    @empty
                        <p class="text-gray-400 text-center w-full">
                            Belum ada foto di galeri.
                        </p>
                    @endforelse

                </div>
            </section>

        </div>
    </div>
</x-app-layout>

<div>
    <h2 class="text-2xl font-bold mb-4 text-[#1e40af]">Manajemen Kategori</h2>

    <form wire:submit.prevent="store" class="space-y-4 mb-6">
        <input type="text" wire:model="name" placeholder="Nama Kategori"
               class="border border-blue-200 rounded-lg p-3 w-full focus:ring-2 focus:ring-blue-400 focus:outline-none">
        <textarea wire:model="description" placeholder="Deskripsi Kategori"
               class="border border-blue-200 rounded-lg p-3 w-full focus:ring-2 focus:ring-blue-400 focus:outline-none"></textarea>
        <button class="bg-[#3b82f6] text-white px-5 py-2 rounded-lg hover:bg-[#2563eb] transition">
            Tambah
        </button>
    </form>

    @if (session()->has('success'))
        <p class="text-green-600 font-medium">{{ session('success') }}</p>
    @endif

    <div class="overflow-hidden rounded-lg shadow border border-blue-100">
        <table class="min-w-full bg-white">
            <thead class="bg-[#1e40af] text-white uppercase text-sm">
                <tr>
                    <th class="py-3 px-4 text-left">Nama</th>
                    <th class="py-3 px-4 text-left">Deskripsi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $cat)
                    <tr class="border-b hover:bg-blue-50 transition">
                        <td class="py-2 px-4 text-[#1e293b]">{{ $cat->name }}</td>
                        <td class="py-2 px-4 text-[#475569]">{{ $cat->description }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" class="text-center py-4 text-gray-500">Belum ada kategori.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

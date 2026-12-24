<x-app-layout>
    <div class="max-w-6xl mx-auto py-10 px-4 sm:px-6 space-y-8">
        <!-- Header -->
        <div class="flex flex-wrap justify-between items-end gap-4 border-b border-zinc-200 pb-6">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight text-zinc-900">Kelola Fasilitas</h1>
                <p class="text-sm text-zinc-500 mt-1">Tambah dan kelola daftar fasilitas wisata Arpica Ramen.</p>
            </div>
            <a href="{{ route('dashboard') }}" class="px-4 py-2 bg-white border border-zinc-300 text-zinc-700 rounded-md text-sm font-medium hover:bg-zinc-50 transition">
                &larr; Kembali ke Dashboard
            </a>
        </div>

        @if(session('success'))
            <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm rounded-md">
                {{ session('success') }}
            </div>
        @endif

        <!-- Form Tambah Fasilitas -->
        <div class="bg-white border border-zinc-200 rounded-md p-6">
            <h2 class="text-sm font-semibold text-zinc-900 mb-4">Tambah Fasilitas Baru</h2>
            <form action="{{ route('facilities.store') }}" method="POST" class="grid md:grid-cols-2 gap-4 text-sm">
                @csrf
                <div>
                    <label class="block text-xs font-medium uppercase tracking-wider text-zinc-500 mb-1">Nama Fasilitas</label>
                    <input type="text" name="name" required placeholder="Contoh: Waterboom"
                        class="w-full rounded-md border-zinc-300 text-sm focus:border-zinc-900 focus:ring-zinc-900">
                </div>
                <div>
                    <label class="block text-xs font-medium uppercase tracking-wider text-zinc-500 mb-1">Kategori</label>
                    <input type="text" name="category" required placeholder="Contoh: Wahana Air / Kuliner"
                        class="w-full rounded-md border-zinc-300 text-sm focus:border-zinc-900 focus:ring-zinc-900">
                </div>
                <div>
                    <label class="block text-xs font-medium uppercase tracking-wider text-zinc-500 mb-1">Jam Operasional</label>
                    <input type="text" name="operational_hours" required placeholder="Contoh: 08:00 - 17:00"
                        class="w-full rounded-md border-zinc-300 text-sm focus:border-zinc-900 focus:ring-zinc-900">
                </div>
                <div>
                    <label class="block text-xs font-medium uppercase tracking-wider text-zinc-500 mb-1">Badge (Opsional)</label>
                    <input type="text" name="badge_text" placeholder="Contoh: Populer"
                        class="w-full rounded-md border-zinc-300 text-sm focus:border-zinc-900 focus:ring-zinc-900">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-xs font-medium uppercase tracking-wider text-zinc-500 mb-1">Deskripsi</label>
                    <textarea name="description" rows="2" required placeholder="Jelaskan fasilitas secara singkat..."
                        class="w-full rounded-md border-zinc-300 text-sm focus:border-zinc-900 focus:ring-zinc-900"></textarea>
                </div>
                <div class="md:col-span-2 flex justify-end">
                    <button type="submit" class="px-5 py-2 bg-zinc-900 text-white font-medium rounded-md hover:bg-zinc-800 transition">
                        Simpan Fasilitas
                    </button>
                </div>
            </form>
        </div>

        <!-- Tabel Daftar Fasilitas -->
        <div class="bg-white border border-zinc-200 rounded-md overflow-hidden">
            <div class="px-6 py-4 border-b border-zinc-200">
                <h2 class="text-sm font-semibold text-zinc-900">Daftar Fasilitas ({{ $facilities->count() }})</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-zinc-50 border-b border-zinc-200 text-xs uppercase tracking-wider text-zinc-500">
                            <th class="px-6 py-3 font-medium">Nama & Kategori</th>
                            <th class="px-6 py-3 font-medium">Deskripsi</th>
                            <th class="px-6 py-3 font-medium">Jam Operasional</th>
                            <th class="px-6 py-3 font-medium text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200">
                        @forelse($facilities as $f)
                        <tr class="hover:bg-zinc-50/70">
                            <td class="px-6 py-4">
                                <div class="font-medium text-zinc-900">{{ $f->name }}</div>
                                <div class="text-xs text-zinc-500 mt-0.5">
                                    {{ $f->category }}
                                    @if($f->badge_text)
                                        <span class="ms-1 px-1.5 py-0.5 bg-zinc-100 text-zinc-600 rounded text-[10px]">{{ $f->badge_text }}</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 text-zinc-600 max-w-xs">{{ $f->description }}</td>
                            <td class="px-6 py-4 text-zinc-700 whitespace-nowrap">{{ $f->operational_hours }}</td>
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <form action="{{ route('facilities.destroy', $f) }}" method="POST" onsubmit="return confirm('Hapus fasilitas ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-medium text-red-600 hover:text-red-800">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-sm text-zinc-500">Belum ada data fasilitas.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>

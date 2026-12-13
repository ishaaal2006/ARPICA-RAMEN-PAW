<x-app-layout>
    <div class="max-w-6xl mx-auto py-8 px-4 space-y-6">
        <h1 class="text-2xl font-bold text-gray-800">Kelola Master Fasilitas Arpica Ramen</h1>

        <form action="{{ route('facilities.store') }}" method="POST" class="bg-white p-6 rounded-xl shadow space-y-4">
            @csrf
            <div class="grid md:grid-cols-3 gap-4">
                <input type="text" name="name" placeholder="Nama Fasilitas (misal: Waterboom)" required class="rounded-lg border-gray-300">
                <input type="text" name="category" placeholder="Kategori (misal: Wahana Air)" required class="rounded-lg border-gray-300">
                <input type="text" name="operational_hours" value="08:00 - 21:00 WIB" required class="rounded-lg border-gray-300">
            </div>
            <div class="grid md:grid-cols-2 gap-4">
                <input type="text" name="badge_text" placeholder="Label Badge (misal: Populer)" class="rounded-lg border-gray-300">
                <input type="text" name="description" placeholder="Deskripsi singkat fasilitas" required class="rounded-lg border-gray-300">
            </div>
            <button type="submit" class="px-5 py-2 bg-amber-500 text-black font-semibold rounded-lg">+ Tambah Fasilitas</button>
        </form>

        <div class="bg-white rounded-xl shadow overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-100 text-sm">
                    <tr>
                        <th class="p-4">Fasilitas</th>
                        <th class="p-4">Kategori</th>
                        <th class="p-4">Jam Operasional</th>
                        <th class="p-4">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y text-sm">
                    @foreach($facilities as $f)
                    <tr>
                        <td class="p-4 font-semibold">{{ $f->name }}</td>
                        <td class="p-4">{{ $f->category }}</td>
                        <td class="p-4">{{ $f->operational_hours }}</td>
                        <td class="p-4">
                            <form action="{{ route('facilities.destroy', $f) }}" method="POST" onsubmit="return confirm('Hapus fasilitas ini?')">
                                @csrf @method('DELETE')
                                <button class="text-red-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
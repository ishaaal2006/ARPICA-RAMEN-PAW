<x-app-layout>
    <div class="max-w-5xl mx-auto py-8 px-4 space-y-6">
        <h1 class="text-2xl font-bold text-gray-800">Pengaturan Tarif & Kuota Tiket Masuk</h1>

        @if(session('success'))
            <div class="p-4 bg-green-100 border border-green-300 text-green-800 rounded-lg text-sm">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid md:grid-cols-2 gap-6">
            @foreach($tickets as $ticket)
            <form action="{{ route('ticket-types.update', $ticket) }}" method="POST" class="bg-white p-6 rounded-xl shadow space-y-4">
                @csrf
                @method('PUT')
                <div class="flex justify-between items-center">
                    <span class="px-3 py-1 rounded-full text-xs font-bold uppercase {{ $ticket->day_category == 'weekend' ? 'bg-zinc-900 text-white text-black' : 'bg-gray-200 text-gray-800' }}">
                        {{ $ticket->day_category }}
                    </span>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Nama Tiket</label>
                    <input type="text" name="name" value="{{ $ticket->name }}" required class="w-full rounded-lg border-gray-300 text-sm">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Harga (Rp)</label>
                        <input type="number" name="price" value="{{ $ticket->price }}" min="1000" required class="w-full rounded-lg border-gray-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Kuota Harian</label>
                        <input type="number" name="daily_quota" value="{{ $ticket->daily_quota }}" min="1" required class="w-full rounded-lg border-gray-300 text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Deskripsi</label>
                    <textarea name="description" rows="2" class="w-full rounded-lg border-gray-300 text-sm">{{ $ticket->description }}</textarea>
                </div>

                <button type="submit" class="w-full py-2 bg-zinc-900 text-white text-black font-semibold rounded-lg text-sm hover:bg-amber-400">
                    Simpan Perubahan
                </button>
            </form>
            @endforeach
        </div>
    </div>
</x-app-layout>
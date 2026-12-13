<x-app-layout>
    <div class="max-w-6xl mx-auto py-8 px-4 space-y-6">
        <h1 class="text-2xl font-bold text-gray-800">Kelola Pengguna & Akun Staf</h1>

        @if(session('success'))
            <div class="p-4 bg-green-100 border border-green-300 text-green-800 rounded-lg text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="p-4 bg-red-100 border border-red-300 text-red-800 rounded-lg text-sm">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Form Tambah Akun Baru -->
        <form action="{{ route('users.store') }}" method="POST" class="bg-white p-6 rounded-xl shadow space-y-4">
            @csrf
            <h2 class="font-semibold text-gray-700">Tambah Akun Baru (Owner / Staf / Pelanggan)</h2>
            <div class="grid md:grid-cols-3 gap-4">
                <input type="text" name="name" placeholder="Nama Lengkap" required class="rounded-lg border-gray-300 text-sm">
                <input type="email" name="email" placeholder="Email" required class="rounded-lg border-gray-300 text-sm">
                <input type="password" name="password" placeholder="Password (min. 6 karakter)" required class="rounded-lg border-gray-300 text-sm">
            </div>
            <div class="grid md:grid-cols-2 gap-4">
                <select name="role" required class="rounded-lg border-gray-300 text-sm">
                    <option value="staff">Staf Loket (staff)</option>
                    <option value="owner">Pemilik (owner)</option>
                    <option value="customer">Pelanggan (customer)</option>
                </select>
                <input type="text" name="phone" placeholder="Nomor WhatsApp / HP (Opsional)" class="rounded-lg border-gray-300 text-sm">
            </div>
            <button type="submit" class="px-5 py-2 bg-amber-500 text-black font-semibold rounded-lg text-sm hover:bg-amber-400">
                + Simpan Pengguna
            </button>
        </form>

        <!-- Tabel Daftar Pengguna -->
        <div class="bg-white rounded-xl shadow overflow-hidden">
            <table class="w-full text-left border-collapse text-sm">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-4">Nama</th>
                        <th class="p-4">Email</th>
                        <th class="p-4">Role</th>
                        <th class="p-4">No. HP</th>
                        <th class="p-4">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach($users as $u)
                    <tr>
                        <td class="p-4 font-semibold">{{ $u->name }}</td>
                        <td class="p-4">{{ $u->email }}</td>
                        <td class="p-4">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold uppercase
                                {{ $u->role == 'owner' ? 'bg-purple-100 text-purple-700' : ($u->role == 'staff' ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-700') }}">
                                {{ $u->role }}
                            </span>
                        </td>
                        <td class="p-4">{{ $u->phone ?? '-' }}</td>
                        <td class="p-4">
                            @if($u->id !== auth()->id())
                                <form action="{{ route('users.destroy', $u) }}" method="POST" onsubmit="return confirm('Hapus pengguna ini?')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-600 hover:underline">Hapus</button>
                                </form>
                            @else
                                <span class="text-xs text-gray-400">Akun Aktif</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $users->links() }}
    </div>
</x-app-layout>
<x-app-layout>
    <div class="max-w-6xl mx-auto py-10 px-4 sm:px-6 space-y-8">
        <!-- Header -->
        <div class="flex flex-wrap justify-between items-end gap-4 border-b border-zinc-200 pb-6">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight text-zinc-900">Kelola Pengguna</h1>
                <p class="text-sm text-zinc-500 mt-1">Tambah dan kelola akun Owner, Staff, serta Pelanggan Arpica Ramen.</p>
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

        @if($errors->any())
            <div class="p-4 bg-red-50 border border-red-200 text-red-700 text-sm rounded-md">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Form Tambah Pengguna -->
        <div class="bg-white border border-zinc-200 rounded-md p-6">
            <h2 class="text-sm font-semibold text-zinc-900 mb-4">Tambah Pengguna Baru</h2>
            <form action="{{ route('users.store') }}" method="POST" class="grid md:grid-cols-2 lg:grid-cols-4 gap-4 text-sm items-end">
                @csrf
                <div>
                    <label class="block text-xs font-medium uppercase tracking-wider text-zinc-500 mb-1">Nama Lengkap</label>
                    <input type="text" name="name" required placeholder="Nama pengguna"
                        class="w-full rounded-md border-zinc-300 text-sm focus:border-zinc-900 focus:ring-zinc-900">
                </div>
                <div>
                    <label class="block text-xs font-medium uppercase tracking-wider text-zinc-500 mb-1">Email</label>
                    <input type="email" name="email" required placeholder="email@contoh.com"
                        class="w-full rounded-md border-zinc-300 text-sm focus:border-zinc-900 focus:ring-zinc-900">
                </div>
                <div>
                    <label class="block text-xs font-medium uppercase tracking-wider text-zinc-500 mb-1">Password</label>
                    <input type="password" name="password" required placeholder="Minimal 6 karakter"
                        class="w-full rounded-md border-zinc-300 text-sm focus:border-zinc-900 focus:ring-zinc-900">
                </div>
                <div>
                    <label class="block text-xs font-medium uppercase tracking-wider text-zinc-500 mb-1">Role</label>
                    <select name="role" required
                        class="w-full rounded-md border-zinc-300 text-sm focus:border-zinc-900 focus:ring-zinc-900">
                        <option value="staff">Staff</option>
                        <option value="owner">Owner</option>
                        <option value="customer">Customer</option>
                    </select>
                </div>
                <div class="md:col-span-2 lg:col-span-4 flex justify-end">
                    <button type="submit" class="px-5 py-2 bg-zinc-900 text-white font-medium rounded-md hover:bg-zinc-800 transition">
                        Tambah Pengguna
                    </button>
                </div>
            </form>
        </div>

        <!-- Tabel Daftar Pengguna -->
        <div class="bg-white border border-zinc-200 rounded-md overflow-hidden">
            <div class="px-6 py-4 border-b border-zinc-200">
                <h2 class="text-sm font-semibold text-zinc-900">Daftar Pengguna ({{ $users->total() }})</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-zinc-50 border-b border-zinc-200 text-xs uppercase tracking-wider text-zinc-500">
                            <th class="px-6 py-3 font-medium">Nama</th>
                            <th class="px-6 py-3 font-medium">Email</th>
                            <th class="px-6 py-3 font-medium">Role</th>
                            <th class="px-6 py-3 font-medium text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200">
                        @forelse($users as $user)
                        <tr class="hover:bg-zinc-50/70">
                            <td class="px-6 py-4 font-medium text-zinc-900">{{ $user->name }}</td>
                            <td class="px-6 py-4 text-zinc-600">{{ $user->email }}</td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-0.5 text-[11px] font-medium uppercase tracking-wide rounded border bg-zinc-100 text-zinc-700 border-zinc-200">
                                    {{ $user->role }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                @if($user->id !== auth()->id())
                                <form action="{{ route('users.destroy', $user) }}" method="POST" onsubmit="return confirm('Hapus pengguna ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-medium text-red-600 hover:text-red-800">
                                        Hapus
                                    </button>
                                </form>
                                @else
                                    <span class="text-xs text-zinc-400">Akun aktif</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-sm text-zinc-500">Belum ada data pengguna.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($users->hasPages())
                <div class="px-6 py-4 border-t border-zinc-200">
                    {{ $users->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>

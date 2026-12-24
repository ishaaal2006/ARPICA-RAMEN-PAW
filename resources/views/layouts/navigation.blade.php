<nav x-data="{ open: false }" class="bg-white border-b border-zinc-200">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Brand Wordmark -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="text-sm font-bold tracking-widest uppercase text-zinc-900">
                        Arpica Ramen
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-6 sm:-my-px sm:ms-10 sm:flex text-sm">
                    @if(in_array(auth()->user()->role, ['owner', 'staff']))
                        <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-zinc-600 hover:text-zinc-900">
                            Dashboard
                        </x-nav-link>
                    @endif

                    <x-nav-link :href="route('bookings.index')" :active="request()->routeIs('bookings.*')" class="text-zinc-600 hover:text-zinc-900">
                        Pemesanan Tiket
                    </x-nav-link>

                    @if(auth()->user()->role === 'owner')
                        <x-nav-link :href="route('facilities.index')" :active="request()->routeIs('facilities.*')" class="text-zinc-600 hover:text-zinc-900">
                            Fasilitas
                        </x-nav-link>
                        <x-nav-link :href="route('ticket-types.index')" :active="request()->routeIs('ticket-types.*')" class="text-zinc-600 hover:text-zinc-900">
                            Tarif Tiket
                        </x-nav-link>
                        <x-nav-link :href="route('users.index')" :active="request()->routeIs('users.*')" class="text-zinc-600 hover:text-zinc-900">
                            Pengguna
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 text-sm font-medium text-zinc-700 hover:text-zinc-900 focus:outline-none transition">
                            <span>{{ Auth::user()->name }}</span>
                            <span class="ms-2 text-[11px] uppercase tracking-wider px-1.5 py-0.5 bg-zinc-100 text-zinc-600 rounded">
                                {{ Auth::user()->role }}
                            </span>
                            <svg class="ms-1.5 h-4 w-4 text-zinc-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">Profil</x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                Keluar
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>
        </div>
    </div>
</nav>

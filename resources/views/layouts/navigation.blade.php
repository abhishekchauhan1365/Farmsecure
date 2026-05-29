<nav x-data="{ open: false }" class="bg-white border-b border-slate-100 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center gap-10">

                {{-- Logo --}}
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 group">
                        <div class="w-8 h-8 bg-[#9a3845] rounded-lg flex items-center justify-center shadow-md group-hover:shadow-[#9a3845]/40 transition-all duration-200">
                            <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        </div>
                        <span class="text-base font-extrabold text-slate-800 tracking-tight leading-none">Agri<span class="text-[#9a3845]">Shield</span></span>
                    </a>
                </div>

                {{-- Desktop Navigation Links --}}
                <div class="hidden sm:flex items-center gap-1">
                    <a href="{{ route('dashboard') }}"
                       class="px-4 py-2 rounded-lg text-sm font-semibold transition-all duration-150 {{ request()->routeIs('dashboard') ? 'bg-[#9a3845]/10 text-[#9a3845]' : 'text-slate-500 hover:text-slate-800 hover:bg-slate-100' }}">
                        Dashboard
                    </a>

                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('admin.users') }}"
                           class="px-4 py-2 rounded-lg text-sm font-semibold transition-all duration-150 {{ request()->routeIs('admin.users') ? 'bg-[#9a3845]/10 text-[#9a3845]' : 'text-slate-500 hover:text-slate-800 hover:bg-slate-100' }}">
                            Manage Users
                        </a>
                    @endif

                    @if(Auth::user()->role === 'proposer')
                        <a href="{{ route('proposer.plans.index') }}"
                           class="px-4 py-2 rounded-lg text-sm font-semibold transition-all duration-150 {{ request()->routeIs('proposer.plans.*') ? 'bg-[#9a3845]/10 text-[#9a3845]' : 'text-slate-500 hover:text-slate-800 hover:bg-slate-100' }}">
                            My Plans
                        </a>
                        <a href="{{ route('proposer.policies.index') }}"
                           class="px-4 py-2 rounded-lg text-sm font-semibold transition-all duration-150 {{ request()->routeIs('proposer.policies.*') ? 'bg-[#9a3845]/10 text-[#9a3845]' : 'text-slate-500 hover:text-slate-800 hover:bg-slate-100' }}">
                            Policy Applications
                        </a>
                        <a href="{{ route('proposer.claims.index') }}"
                           class="px-4 py-2 rounded-lg text-sm font-semibold transition-all duration-150 {{ request()->routeIs('proposer.claims.*') ? 'bg-[#9a3845]/10 text-[#9a3845]' : 'text-slate-500 hover:text-slate-800 hover:bg-slate-100' }}">
                            Claims
                        </a>
                    @endif

                    @if(Auth::user()->role === 'farmer')
                        <a href="{{ route('farmer.profile') }}"
                           class="px-4 py-2 rounded-lg text-sm font-semibold transition-all duration-150 {{ request()->routeIs('farmer.profile') ? 'bg-[#9a3845]/10 text-[#9a3845]' : 'text-slate-500 hover:text-slate-800 hover:bg-slate-100' }}">
                            My Profile
                        </a>
                        <a href="{{ route('farmer.plans') }}"
                           class="px-4 py-2 rounded-lg text-sm font-semibold transition-all duration-150 {{ request()->routeIs('farmer.plans') ? 'bg-[#9a3845]/10 text-[#9a3845]' : 'text-slate-500 hover:text-slate-800 hover:bg-slate-100' }}">
                            Browse Plans
                        </a>
                        <a href="{{ route('farmer.policies') }}"
                           class="px-4 py-2 rounded-lg text-sm font-semibold transition-all duration-150 {{ request()->routeIs('farmer.policies') ? 'bg-[#9a3845]/10 text-[#9a3845]' : 'text-slate-500 hover:text-slate-800 hover:bg-slate-100' }}">
                            My Policies
                        </a>
                        <a href="{{ route('farmer.claims.index') }}"
                           class="px-4 py-2 rounded-lg text-sm font-semibold transition-all duration-150 {{ request()->routeIs('farmer.claims.*') ? 'bg-[#9a3845]/10 text-[#9a3845]' : 'text-slate-500 hover:text-slate-800 hover:bg-slate-100' }}">
                            My Claims
                        </a>
                    @endif
                </div>
            </div>

            {{-- Right: User Dropdown --}}
            <div class="hidden sm:flex sm:items-center gap-3">

                {{-- Role Badge --}}
                <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-widest
                    {{ Auth::user()->role === 'farmer' ? 'bg-emerald-50 text-emerald-700' : (Auth::user()->role === 'proposer' ? 'bg-[#9a3845]/10 text-[#9a3845]' : 'bg-slate-100 text-slate-500') }}">
                    {{ ucfirst(Auth::user()->role) }}
                </span>

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-semibold text-slate-700 bg-white hover:bg-slate-50 border border-slate-200 hover:border-slate-300 focus:outline-none transition duration-150">
                            <div class="w-7 h-7 rounded-full bg-[#9a3845]/10 text-[#9a3845] flex items-center justify-center text-xs font-extrabold">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                            <span>{{ Auth::user()->name }}</span>
                            <svg class="fill-current h-3.5 w-3.5 text-slate-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>
                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile & Settings') }}
                        </x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            {{-- Hamburger --}}
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-slate-400 hover:text-slate-500 hover:bg-slate-100 focus:outline-none transition duration-150">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Responsive Navigation Menu --}}
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden border-t border-slate-100">
        <div class="pt-2 pb-3 space-y-1 px-3">
            <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('dashboard') ? 'bg-[#9a3845]/10 text-[#9a3845]' : 'text-slate-600 hover:bg-slate-50' }}">Dashboard</a>

            @if(Auth::user()->role === 'proposer')
                <a href="{{ route('proposer.plans.index') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('proposer.plans.*') ? 'bg-[#9a3845]/10 text-[#9a3845]' : 'text-slate-600 hover:bg-slate-50' }}">My Plans</a>
                <a href="{{ route('proposer.policies.index') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('proposer.policies.*') ? 'bg-[#9a3845]/10 text-[#9a3845]' : 'text-slate-600 hover:bg-slate-50' }}">Policy Applications</a>
                <a href="{{ route('proposer.claims.index') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('proposer.claims.*') ? 'bg-[#9a3845]/10 text-[#9a3845]' : 'text-slate-600 hover:bg-slate-50' }}">Claims</a>
            @endif

            @if(Auth::user()->role === 'farmer')
                <a href="{{ route('farmer.profile') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('farmer.profile') ? 'bg-[#9a3845]/10 text-[#9a3845]' : 'text-slate-600 hover:bg-slate-50' }}">My Profile</a>
                <a href="{{ route('farmer.plans') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('farmer.plans') ? 'bg-[#9a3845]/10 text-[#9a3845]' : 'text-slate-600 hover:bg-slate-50' }}">Browse Plans</a>
                <a href="{{ route('farmer.policies') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('farmer.policies') ? 'bg-[#9a3845]/10 text-[#9a3845]' : 'text-slate-600 hover:bg-slate-50' }}">My Policies</a>
                <a href="{{ route('farmer.claims.index') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('farmer.claims.*') ? 'bg-[#9a3845]/10 text-[#9a3845]' : 'text-slate-600 hover:bg-slate-50' }}">My Claims</a>
            @endif

            @if(Auth::user()->role === 'admin')
                <a href="{{ route('admin.users') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('admin.users') ? 'bg-[#9a3845]/10 text-[#9a3845]' : 'text-slate-600 hover:bg-slate-50' }}">Manage Users</a>
            @endif
        </div>

        <div class="pt-3 pb-3 border-t border-slate-100 px-3">
            <div class="px-3 mb-2">
                <div class="font-semibold text-sm text-slate-800">{{ Auth::user()->name }}</div>
                <div class="text-xs text-slate-500">{{ Auth::user()->email }}</div>
            </div>
            <a href="{{ route('profile.edit') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-slate-600 hover:bg-slate-50">Profile & Settings</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" onclick="event.preventDefault(); this.closest('form').submit();" class="w-full text-left px-3 py-2 rounded-lg text-sm font-semibold text-slate-600 hover:bg-slate-50">
                    Log Out
                </button>
            </form>
        </div>
    </div>
</nav>

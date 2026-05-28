<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Scripts & Styling -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif; 
        }
    </style>
</head>
<body class="font-sans antialiased text-slate-800 bg-[#f8fafc] bg-mesh-warm min-h-screen selection:bg-[#9a3845] selection:text-white overflow-x-hidden">
    <!-- Floating background details -->
    <div class="fixed top-10 left-10 w-80 h-80 bg-[#9a3845]/5 rounded-full blur-3xl pointer-events-none animate-pulse-slow"></div>
    <div class="fixed bottom-10 right-10 w-80 h-80 bg-slate-500/5 rounded-full blur-3xl pointer-events-none animate-pulse-slow" style="animation-delay: 3s;"></div>

    <div class="flex h-screen overflow-hidden relative z-10">
        <!-- Sidebar -->
        <aside class="w-72 glass-sidebar text-white flex-shrink-0 hidden md:flex flex-col shadow-2xl relative overflow-hidden">
            <!-- Glowing corner detail in sidebar -->
            <div class="absolute -top-12 -left-12 w-32 h-32 bg-[#9a3845]/10 rounded-full blur-2xl"></div>
            
            <div class="h-16 flex items-center px-8 bg-slate-950/40 border-b border-white/5 relative z-10 gap-2">
                <div class="h-8 w-8 rounded bg-[#9a3845] flex items-center justify-center shadow-md shadow-[#9a3845]/20">
                    <svg class="h-4.5 w-4.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                </div>
                <span class="font-extrabold text-lg tracking-tight text-white">Agri<span class="text-[#9a3845] font-black">Shield</span></span>
            </div>
            
            <div class="flex-1 overflow-y-auto py-6 px-4 relative z-10">
                <!-- User Mini Card -->
                <div class="mb-8 px-4 py-3 rounded-2xl bg-white/5 border border-white/5 backdrop-blur-sm">
                    <p class="text-xs text-[#9a3845] font-bold tracking-widest uppercase mb-0.5">Logged in as</p>
                    <p class="text-sm font-semibold text-white truncate">{{ Auth::user()->name }}</p>
                    <span class="inline-block px-2 py-0.5 mt-1 rounded bg-white/10 text-[10px] font-bold text-slate-300 capitalize tracking-wider">{{ Auth::user()->role }}</span>
                </div>

                <nav class="space-y-2">
                    <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 rounded-xl {{ request()->routeIs('dashboard') ? 'bg-gradient-to-r from-[#9a3845] to-[#7f2c37] text-white font-bold shadow-lg shadow-[#9a3845]/20 border-t border-white/10' : 'hover:bg-white/5 text-slate-300 hover:text-white' }} transition duration-300">
                        <svg class="mr-3.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        {{ __('Dashboard') }}
                    </a>

                    @if (Auth::user()->role === 'admin')
                        <a href="{{ route('admin.users') }}" class="flex items-center px-4 py-3 rounded-xl {{ request()->routeIs('admin.users') ? 'bg-gradient-to-r from-[#9a3845] to-[#7f2c37] text-white font-bold shadow-lg shadow-[#9a3845]/20 border-t border-white/10' : 'hover:bg-white/5 text-slate-300 hover:text-white' }} transition duration-300">
                            <svg class="mr-3.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                            {{ __('Manage Users') }}
                        </a>
                    @endif

                    @if (Auth::user()->role === 'proposer')
                        <a href="{{ route('proposer.plans.index') }}" class="flex items-center px-4 py-3 rounded-xl {{ request()->routeIs('proposer.plans.*') ? 'bg-gradient-to-r from-[#9a3845] to-[#7f2c37] text-white font-bold shadow-lg shadow-[#9a3845]/20 border-t border-white/10' : 'hover:bg-white/5 text-slate-300 hover:text-white' }} transition duration-300">
                            <svg class="mr-3.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                            {{ __('My Plans') }}
                        </a>
                        <a href="{{ route('proposer.policies.index') }}" class="flex items-center px-4 py-3 rounded-xl {{ request()->routeIs('proposer.policies.*') ? 'bg-gradient-to-r from-[#9a3845] to-[#7f2c37] text-white font-bold shadow-lg shadow-[#9a3845]/20 border-t border-white/10' : 'hover:bg-white/5 text-slate-300 hover:text-white' }} transition duration-300">
                            <svg class="mr-3.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                            {{ __('Review Policies') }}
                        </a>
                        <a href="{{ route('proposer.claims.index') }}" class="flex items-center px-4 py-3 rounded-xl {{ request()->routeIs('proposer.claims.*') ? 'bg-gradient-to-r from-[#9a3845] to-[#7f2c37] text-white font-bold shadow-lg shadow-[#9a3845]/20 border-t border-white/10' : 'hover:bg-white/5 text-slate-300 hover:text-white' }} transition duration-300">
                            <svg class="mr-3.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" /></svg>
                            {{ __('Manage Claims') }}
                        </a>
                    @endif

                    @if (Auth::user()->role === 'farmer')
                        <a href="{{ route('farmer.plans') }}" class="flex items-center px-4 py-3 rounded-xl {{ request()->routeIs('farmer.plans') ? 'bg-gradient-to-r from-[#9a3845] to-[#7f2c37] text-white font-bold shadow-lg shadow-[#9a3845]/20 border-t border-white/10' : 'hover:bg-white/5 text-slate-300 hover:text-white' }} transition duration-300">
                            <svg class="mr-3.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                            {{ __('Browse Plans') }}
                        </a>
                        <a href="{{ route('farmer.policies') }}" class="flex items-center px-4 py-3 rounded-xl {{ request()->routeIs('farmer.policies') ? 'bg-gradient-to-r from-[#9a3845] to-[#7f2c37] text-white font-bold shadow-lg shadow-[#9a3845]/20 border-t border-white/10' : 'hover:bg-white/5 text-slate-300 hover:text-white' }} transition duration-300">
                            <svg class="mr-3.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                            {{ __('My Policies') }}
                        </a>
                        <a href="{{ route('farmer.claims.index') }}" class="flex items-center px-4 py-3 rounded-xl {{ request()->routeIs('farmer.claims.*') ? 'bg-gradient-to-r from-[#9a3845] to-[#7f2c37] text-white font-bold shadow-lg shadow-[#9a3845]/20 border-t border-white/10' : 'hover:bg-white/5 text-slate-300 hover:text-white' }} transition duration-300">
                            <svg class="mr-3.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" /></svg>
                            {{ __('My Claims') }}
                        </a>
                    @endif
                </nav>
            </div>
            
            <!-- Bottom Profile log out area -->
            <div class="p-6 bg-slate-950/20 border-t border-white/5 relative z-10 flex flex-col gap-2">
                <a href="{{ route('profile.edit') }}" class="flex items-center px-3 py-2 rounded-lg text-slate-300 hover:bg-white/5 hover:text-white transition text-sm font-medium">
                    <svg class="w-4 h-4 mr-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                    {{ __('Account Settings') }}
                </a>
                <form method="POST" action="{{ route('logout') }}" class="w-full">
                    @csrf
                    <button type="submit" class="flex items-center w-full px-3 py-2 rounded-lg text-rose-400 hover:bg-rose-500/10 transition text-sm font-semibold text-left">
                        <svg class="w-4 h-4 mr-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                        {{ __('Logout') }}
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col h-screen overflow-hidden relative">
            <!-- Top Header (Sleek h-16) -->
            <header class="h-16 flex-shrink-0 glass-nav flex items-center justify-between px-8 shadow-sm z-10">
                <div class="flex items-center">
                    <!-- Mobile Sidebar Toggle -->
                    <button class="md:hidden text-slate-600 hover:text-slate-900 bg-transparent mr-4 focus:outline-none">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    @isset($header)
                        <div class="text-lg font-bold text-slate-800 tracking-tight">
                            {{ $header }}
                        </div>
                    @endisset
                </div>
                
                <div class="flex items-center gap-6">
                    @php
                        $notifications = \App\Models\Notification::where('user_id', Auth::id())->latest()->take(10)->get();
                        $unreadCount = $notifications->where('is_read', false)->count();
                    @endphp
                    
                    <!-- Notification Dropdown -->
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" class="focus:outline-none relative p-2 rounded-xl hover:bg-slate-100 transition duration-300">
                            <svg class="w-6 h-6 text-slate-500 hover:text-[#9a3845] transition duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                            @if($unreadCount > 0)
                                <span class="absolute top-1.5 right-1.5 inline-flex items-center justify-center h-4 min-w-4 px-1 text-[10px] font-black leading-none text-white bg-rose-600 rounded-full shadow-sm">{{ $unreadCount }}</span>
                            @endif
                        </button>

                        <!-- Dropdown Panel -->
                        <div x-show="open" @click.away="open = false" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" class="absolute right-0 mt-3 w-80 bg-white/95 rounded-2xl shadow-2xl backdrop-blur-md overflow-hidden z-20 border border-slate-100" style="display: none;">
                            <div class="bg-slate-50/50 px-5 py-3 border-b border-slate-100 flex justify-between items-center text-xs font-bold text-slate-700 uppercase tracking-widest">
                                <span>Notifications</span>
                            </div>
                            <div class="max-h-[360px] overflow-y-auto">
                                @forelse($notifications as $notification)
                                    <div class="px-5 py-4 border-b border-slate-100 hover:bg-slate-50 transition duration-300 {{ !$notification->is_read ? 'bg-[#9a3845]/5 border-l-4 border-[#9a3845]' : '' }}">
                                        <p class="text-sm text-slate-700 leading-normal">{{ $notification->message }}</p>
                                        <div class="flex justify-between items-center mt-3">
                                            <span class="text-[10px] font-semibold text-slate-400">{{ $notification->created_at->diffForHumans() }}</span>
                                            @if(!$notification->is_read)
                                                <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                                                    @csrf
                                                    <button type="submit" class="text-xs text-[#9a3845] hover:text-[#7f2c37] font-bold tracking-tight">Mark as Read</button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                @empty
                                    <div class="px-5 py-8 text-center text-slate-400 text-sm">
                                        No new notifications
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <!-- User Profile Info -->
                    <div class="flex items-center gap-3">
                        <div class="h-9 w-9 rounded bg-slate-200 border border-slate-350 flex items-center justify-center font-extrabold text-slate-700 shadow-inner">
                            {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                        </div>
                        <div class="hidden lg:flex flex-col text-left">
                            <span class="text-xs font-bold text-slate-800 leading-tight">{{ Auth::user()->name }}</span>
                            <span class="text-[10px] text-slate-400 font-medium capitalize">{{ Auth::user()->role }}</span>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 overflow-y-auto bg-transparent relative z-10 p-8">
                {{ $slot }}
            </main>
        </div>
    </div>

    @stack('scripts')
    
    <!-- Toast Notification Container -->
    <div id="toast-container" class="fixed bottom-6 right-6 z-50 flex flex-col gap-2"></div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            function showToast(message) {
                const container = document.getElementById('toast-container');
                const toast = document.createElement('div');
                toast.className = 'glass-card border border-[#9a3845]/30 bg-white/95 text-slate-800 px-6 py-4.5 rounded-2xl shadow-2xl flex items-center justify-between transform transition-all duration-500 translate-y-10 opacity-0 max-w-sm';
                toast.innerHTML = `
                    <div class="flex items-start gap-3">
                        <div class="p-2 rounded-xl bg-[#9a3845]/5 text-[#9a3845] flex-shrink-0">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" /></svg>
                        </div>
                        <div>
                            <h4 class="font-extrabold text-sm text-slate-900 leading-tight">Live Platform Update</h4>
                            <p class="text-xs text-slate-500 leading-normal mt-0.5">${message}</p>
                        </div>
                    </div>
                    <button onclick="this.parentElement.remove()" class="ml-4 text-slate-400 hover:text-slate-600 focus:outline-none flex-shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                `;
                container.appendChild(toast);
                
                // Animate in
                setTimeout(() => {
                    toast.classList.remove('translate-y-10', 'opacity-0');
                }, 50);

                // Auto remove after 6 seconds
                setTimeout(() => {
                    toast.classList.add('opacity-0', 'translate-y-2');
                    setTimeout(() => toast.remove(), 500);
                }, 6000);
            }

            @auth
                @if(auth()->user()->role === 'farmer')
                    if (window.Echo) {
                        window.Echo.private('farmer.{{ auth()->id() }}')
                            .listen('.claim.status.updated', (e) => {
                                showToast(e.message);
                            });
                    }
                @endif
            @endauth
        });
    </script>
</body>
</html>

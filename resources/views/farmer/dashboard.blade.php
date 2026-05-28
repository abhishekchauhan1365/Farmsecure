<x-app-layout>
    <x-slot name="header">
        <h2 class="font-extrabold text-2xl text-slate-800 leading-tight tracking-tight">
            {{ __('Farmer Dashboard') }}
        </h2>
    </x-slot>

    <div class="space-y-8 animate-fade-in">
        <x-alert />

        {{-- Incomplete Profile Warning --}}
        @if(!auth()->user()->farmerProfile)
            <div class="glass-card border-amber-200/60 bg-amber-50/40 p-5 rounded-2xl shadow-xl flex gap-4 items-start relative overflow-hidden">
                <div class="absolute top-0 left-0 w-2.5 h-full bg-gradient-to-b from-amber-400 to-amber-500"></div>
                <div class="p-2.5 rounded-xl bg-amber-100 text-amber-600 flex-shrink-0 shadow-inner">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <div class="space-y-1">
                    <h4 class="font-bold text-base text-slate-900">Your Agricultural Profile is Incomplete</h4>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        To match policies and purchase crop insurance plans, you must configure your farm details (land size, crop type, regional parameters, and coordinates).
                    </p>
                    <a href="{{ route('farmer.profile') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-amber-700 hover:text-amber-800 hover:underline mt-2 cursor-pointer">
                        Complete Profile Details Now
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </div>
        @endif

        {{-- Welcome Banner --}}
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-emerald-600 via-emerald-600 to-teal-500 p-8 text-white shadow-xl shadow-emerald-600/10">
            <!-- Graphical abstract pattern in banner -->
            <div class="absolute right-0 bottom-0 top-0 w-1/3 opacity-15 pointer-events-none">
                <svg class="w-full h-full text-white" viewBox="0 0 100 100" preserveAspectRatio="none" fill="currentColor">
                    <path d="M0,100 C30,40 70,70 100,0 L100,100 Z" />
                </svg>
            </div>
            
            <div class="relative z-10 space-y-2 max-w-2xl">
                <span class="inline-block px-3 py-1 text-[10px] font-black uppercase tracking-widest bg-white/20 rounded-full backdrop-blur-sm border border-white/10">Active Protection</span>
                <h3 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Hello, {{ auth()->user()->name }}!</h3>
                <p class="text-emerald-100 text-sm sm:text-base leading-relaxed">
                    @if($activePoliciesCount > 0)
                        Your crops are actively secured by **{{ $activePoliciesCount }} active {{ Str::plural('policy', $activePoliciesCount) }}**. Rest easy knowing your farming assets are protected against environmental hazards.
                    @else
                        You currently have **no active crop insurance coverage**. Secure your investments today by exploring active policies matching your crop type.
                    @endif
                </p>
            </div>
        </div>

        {{-- Stat Cards Grid --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            {{-- Total Policies --}}
            <div class="glass-card rounded-2xl p-6 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group">
                <div class="flex items-center gap-4.5">
                    <div class="bg-indigo-50 text-indigo-600 rounded-xl p-3.5 group-hover:bg-indigo-600 group-hover:text-white transition-all duration-500 shadow-inner">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-400 tracking-wider uppercase">Total Policies</p>
                        <p class="text-3xl font-extrabold text-slate-800 mt-1 leading-none">{{ $policiesCount }}</p>
                    </div>
                </div>
            </div>
            
            {{-- Active Policies --}}
            <div class="glass-card rounded-2xl p-6 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group">
                <div class="flex items-center gap-4.5">
                    <div class="bg-emerald-50 text-emerald-600 rounded-xl p-3.5 group-hover:bg-emerald-600 group-hover:text-white transition-all duration-500 shadow-inner">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-400 tracking-wider uppercase">Active Coverage</p>
                        <p class="text-3xl font-extrabold text-slate-800 mt-1 leading-none">{{ $activePoliciesCount }}</p>
                    </div>
                </div>
            </div>
            
            {{-- Total Claims --}}
            <div class="glass-card rounded-2xl p-6 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group">
                <div class="flex items-center gap-4.5">
                    <div class="bg-orange-50 text-orange-600 rounded-xl p-3.5 group-hover:bg-orange-600 group-hover:text-white transition-all duration-500 shadow-inner">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-400 tracking-wider uppercase">Claims Filed</p>
                        <p class="text-3xl font-extrabold text-slate-800 mt-1 leading-none">{{ $claimsCount ?? 0 }}</p>
                    </div>
                </div>
            </div>
            
            {{-- Approved Claims --}}
            <div class="glass-card rounded-2xl p-6 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group">
                <div class="flex items-center gap-4.5">
                    <div class="bg-teal-50 text-teal-600 rounded-xl p-3.5 group-hover:bg-teal-600 group-hover:text-white transition-all duration-500 shadow-inner">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-400 tracking-wider uppercase">Claims Approved</p>
                        <p class="text-3xl font-extrabold text-slate-800 mt-1 leading-none">{{ $approvedClaimsCount ?? 0 }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Quick Actions & Marketplace Link --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <a href="{{ route('farmer.plans') }}"
               class="glass-card rounded-2xl p-6 shadow-sm border border-slate-100 hover:shadow-2xl hover:border-emerald-200 hover:bg-emerald-50/10 transition duration-300 flex items-center justify-between group cursor-pointer">
                <div class="flex items-center gap-5">
                    <div class="h-12 w-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shadow-inner group-hover:scale-110 transition duration-300">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </div>
                    <div class="text-left">
                        <p class="font-extrabold text-slate-850 group-hover:text-emerald-700 transition">Browse Crop Insurance Plans</p>
                        <p class="text-xs text-slate-400 mt-0.5">Explore coverage matrices matching your parameters</p>
                    </div>
                </div>
                <div class="h-8 w-8 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 group-hover:bg-emerald-600 group-hover:text-white group-hover:translate-x-1.5 transition-all duration-300">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                </div>
            </a>
            
            <a href="{{ route('farmer.claims.index') }}"
               class="glass-card rounded-2xl p-6 shadow-sm border border-slate-100 hover:shadow-2xl hover:border-orange-200 hover:bg-orange-50/10 transition duration-300 flex items-center justify-between group cursor-pointer">
                <div class="flex items-center gap-5">
                    <div class="h-12 w-12 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center shadow-inner group-hover:scale-110 transition duration-300">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                    </div>
                    <div class="text-left">
                        <p class="font-extrabold text-slate-850 group-hover:text-orange-700 transition">My Claims Dashboard</p>
                        <p class="text-xs text-slate-400 mt-0.5">Report new damage and track active payouts timeline</p>
                    </div>
                </div>
                <div class="h-8 w-8 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 group-hover:bg-orange-600 group-hover:text-white group-hover:translate-x-1.5 transition-all duration-300">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                </div>
            </a>
        </div>
    </div>
</x-app-layout>

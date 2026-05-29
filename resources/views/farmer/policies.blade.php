<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('My Policies') }}
        </h2>
    </x-slot>

    <div class="space-y-6">
        <x-alert />

        {{-- Page Header --}}
        <div class="glass-card rounded-2xl p-6 shadow-sm border border-slate-100">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Coverage Portfolio</p>
                    <h1 class="text-2xl font-extrabold text-slate-800">Your Insurance Policies</h1>
                    <p class="text-sm text-slate-500 mt-1">Download your policy document for any active coverage.</p>
                </div>
                <div class="flex items-center gap-3">
                    <span class="inline-flex items-center gap-2 px-4 py-2 bg-[#9a3845]/10 text-[#9a3845] text-sm font-bold rounded-xl border border-[#9a3845]/20">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        {{ $policies->total() }} {{ Str::plural('Policy', $policies->total()) }}
                    </span>
                    <a href="{{ route('farmer.plans') }}" class="bg-[#9a3845] hover:bg-[#7a2535] text-white font-bold rounded-xl px-5 py-2.5 inline-flex items-center gap-2 shadow-md transition-all duration-200 hover:scale-[1.02]">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                        Browse Plans
                    </a>
                </div>
            </div>
        </div>

        @forelse($policies as $policy)
            @php
                $isExpired = $policy->status === 'active' && $policy->end_date && now()->startOfDay()->greaterThan(\Carbon\Carbon::parse($policy->end_date));
                $effectiveStatus = $isExpired ? 'expired' : $policy->status;
            @endphp

            <div class="glass-card rounded-2xl shadow-sm border border-slate-100 overflow-hidden transition-all duration-200 hover:shadow-md hover:-translate-y-0.5">
                {{-- Card accent bar --}}
                @php
                    $accentColor = match($effectiveStatus) {
                        'active'   => 'bg-emerald-500',
                        'pending'  => 'bg-amber-400',
                        'rejected' => 'bg-red-500',
                        'expired'  => 'bg-slate-400',
                        default    => 'bg-slate-300',
                    };
                @endphp
                <div class="h-1 w-full {{ $accentColor }}"></div>

                <div class="p-6">
                    <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4">

                        {{-- Left: Crop & Policy Info --}}
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-xl bg-[#9a3845]/10 flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-[#9a3845]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                </svg>
                            </div>
                            <div>
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="font-mono text-xs text-slate-400 font-semibold">#{{ $policy->id }}</span>
                                </div>
                                <h3 class="text-xl font-extrabold text-slate-800">{{ $policy->plan->crop_type ?? 'Unknown Crop' }}</h3>
                                <div class="flex flex-wrap items-center gap-2 mt-1">
                                    <span class="inline-flex items-center gap-1 text-xs text-slate-500 font-medium">
                                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        {{ $policy->plan->region ?? 'N/A' }}
                                    </span>
                                    <span class="text-slate-300">•</span>
                                    <span class="inline-flex items-center gap-1 text-xs text-slate-500 font-medium">
                                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-2 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                        {{ $policy->plan->proposer->proposerProfile->company_name ?? ($policy->plan->proposer->name ?? 'Unknown Provider') }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        {{-- Right: Actions & Status --}}
                        <div class="flex flex-wrap items-center gap-3 lg:flex-col lg:items-end">
                            {{-- Status Badge --}}
                            @if($isExpired)
                                <span class="px-3 py-1 inline-flex items-center gap-1.5 text-xs font-bold rounded-full bg-slate-100 text-slate-600 border border-slate-300">
                                    <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span> Expired
                                </span>
                            @elseif($policy->status === 'pending')
                                <span class="px-3 py-1 inline-flex items-center gap-1.5 text-xs font-bold rounded-full bg-amber-100 text-amber-700 border border-amber-300">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span> Pending Review
                                </span>
                            @else
                                <x-status-badge :status="$policy->status" />
                            @endif

                            {{-- Download PDF --}}
                            @if($policy->status === 'active' && !$isExpired)
                                <a href="{{ route('farmer.policies.pdf', $policy->id) }}"
                                   target="_blank"
                                   class="bg-[#9a3845] hover:bg-[#7a2535] text-white font-bold rounded-xl px-5 py-2.5 inline-flex items-center gap-2 shadow-md transition-all duration-200 hover:scale-[1.03] text-sm">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                    </svg>
                                    Download PDF
                                </a>
                            @else
                                <span class="text-xs text-slate-400 italic font-medium">No document available</span>
                            @endif
                        </div>
                    </div>

                    {{-- Bottom Stats --}}
                    <div class="mt-5 pt-5 border-t border-slate-100 grid grid-cols-2 sm:grid-cols-3 gap-4">
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Coverage Amount</p>
                            <p class="text-lg font-extrabold text-emerald-600">₹{{ number_format($policy->plan->coverage ?? 0, 2) }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Coverage Period</p>
                            @if($policy->start_date && $policy->end_date)
                                <p class="text-sm font-semibold text-slate-700">{{ \Carbon\Carbon::parse($policy->start_date)->format('M d, Y') }}</p>
                                <p class="text-xs text-slate-400">to {{ \Carbon\Carbon::parse($policy->end_date)->format('M d, Y') }}</p>
                            @else
                                <p class="text-sm text-slate-400 italic">Pending Activation</p>
                            @endif
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Applied</p>
                            <p class="text-sm font-semibold text-slate-700" title="{{ $policy->created_at->format('M d, Y g:i A') }}">
                                {{ $policy->created_at->diffForHumans() }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            {{-- Empty State --}}
            <div class="glass-card rounded-2xl p-16 shadow-sm border border-slate-100 text-center">
                <div class="w-20 h-20 rounded-2xl bg-[#9a3845]/10 flex items-center justify-center mx-auto mb-5">
                    <svg class="w-10 h-10 text-[#9a3845]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-extrabold text-slate-800 mb-2">No Policies Yet</h3>
                <p class="text-slate-500 text-sm max-w-sm mx-auto mb-6">You haven't applied for any policies yet, or your past policies have expired. Browse available plans to get started.</p>
                <a href="{{ route('farmer.plans') }}" class="bg-[#9a3845] hover:bg-[#7a2535] text-white font-bold rounded-xl px-6 py-3 inline-flex items-center gap-2 shadow-md transition-all duration-200 hover:scale-[1.03]">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    Browse Available Plans
                </a>
            </div>
        @endforelse

        {{-- Pagination --}}
        @if($policies->hasPages())
            <div class="glass-card rounded-2xl p-4 shadow-sm border border-slate-100">
                {{ $policies->links() }}
            </div>
        @endif
    </div>
</x-app-layout>

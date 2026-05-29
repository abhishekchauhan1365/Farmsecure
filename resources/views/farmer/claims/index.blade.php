<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('My Claims') }}
        </h2>
    </x-slot>

    <div class="space-y-6">
        <x-alert />

        {{-- Session Success --}}
        @if(session('success'))
            <div class="glass-card rounded-2xl px-5 py-4 shadow-sm border border-emerald-200 bg-emerald-50/60 flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                </div>
                <p class="text-sm font-semibold text-emerald-800">{{ session('success') }}</p>
            </div>
        @endif

        {{-- Page Header --}}
        <div class="glass-card rounded-2xl p-6 shadow-sm border border-slate-100">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Claims Dashboard</p>
                    <h1 class="text-2xl font-extrabold text-slate-800">My Submitted Claims</h1>
                    <p class="text-sm text-slate-500 mt-1">Track the status of all your compensation requests.</p>
                </div>
                <a href="{{ route('farmer.claims.create') }}"
                   class="bg-[#9a3845] hover:bg-[#7a2535] text-white font-bold rounded-xl px-5 py-2.5 inline-flex items-center gap-2 shadow-md transition-all duration-200 hover:scale-[1.02] self-start sm:self-auto">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                    File New Claim
                </a>
            </div>
        </div>

        {{-- Claims Table --}}
        <div class="glass-card rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-left">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50/60">
                            <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Claim ID</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Policy Plan</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Damage Info</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Est. Amount</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Document</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Status</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Submitted</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($claims as $claim)
                            <tr class="hover:bg-slate-50/50 transition-colors duration-150">
                                {{-- Claim ID --}}
                                <td class="px-6 py-4">
                                    <a href="{{ route('farmer.claims.show', $claim->id) }}"
                                       class="font-mono text-sm font-bold text-[#9a3845] hover:text-[#7a2535] bg-[#9a3845]/10 hover:bg-[#9a3845]/20 px-2 py-0.5 rounded-lg transition-colors duration-150">
                                        #{{ $claim->id }}
                                    </a>
                                </td>

                                {{-- Policy Plan --}}
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-slate-800 text-sm">{{ $claim->policy->plan->crop_type ?? 'N/A' }}</div>
                                    <div class="text-xs text-slate-400 mt-0.5 flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        {{ $claim->policy->plan->region ?? 'N/A' }}
                                    </div>
                                </td>

                                {{-- Damage --}}
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-red-50 text-red-600 text-xs font-bold rounded-full border border-red-200 capitalize">
                                        {{ $claim->damage_type ?? 'N/A' }}
                                    </span>
                                    <div class="text-xs text-slate-500 font-semibold mt-1">{{ $claim->damage_percentage ?? 0 }}% damage</div>
                                </td>

                                {{-- Amount --}}
                                <td class="px-6 py-4">
                                    <span class="text-base font-extrabold text-emerald-600">₹{{ number_format($claim->calculated_amount, 2) }}</span>
                                </td>

                                {{-- Document --}}
                                <td class="px-6 py-4">
                                    @if($claim->documents->isNotEmpty())
                                        <a href="{{ asset('storage/' . $claim->documents->first()->file_path) }}"
                                           target="_blank"
                                           class="inline-flex items-center gap-1.5 text-xs font-bold text-[#9a3845] hover:text-[#7a2535] bg-[#9a3845]/10 hover:bg-[#9a3845]/20 px-3 py-1.5 rounded-lg transition-colors duration-150">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                            View Doc
                                        </a>
                                    @else
                                        <span class="text-slate-400 text-xs font-medium italic">No document</span>
                                    @endif
                                </td>

                                {{-- Status --}}
                                <td class="px-6 py-4">
                                    <x-status-badge :status="$claim->status" />
                                    @if($claim->remarks)
                                        <div class="text-xs mt-1.5 text-red-500 italic break-words max-w-[140px] leading-snug">{{ $claim->remarks }}</div>
                                    @endif
                                </td>

                                {{-- Submitted At --}}
                                <td class="px-6 py-4 text-sm text-slate-500 whitespace-nowrap" title="{{ $claim->created_at->format('M d, Y g:i A') }}">
                                    {{ $claim->created_at->diffForHumans() }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-20 text-center">
                                    <div class="w-16 h-16 rounded-2xl bg-[#9a3845]/10 flex items-center justify-center mx-auto mb-4">
                                        <svg class="w-8 h-8 text-[#9a3845]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                    </div>
                                    <p class="text-lg font-bold text-slate-800 mb-1">No Claims Filed Yet</p>
                                    <p class="text-sm text-slate-500 max-w-sm mx-auto mb-5">If your crop has suffered damage, you can file a new claim to request compensation.</p>
                                    <a href="{{ route('farmer.claims.create') }}"
                                       class="bg-[#9a3845] hover:bg-[#7a2535] text-white font-bold rounded-xl px-6 py-3 inline-flex items-center gap-2 shadow-md transition-all duration-200 hover:scale-[1.03]">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                                        File Your First Claim
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>

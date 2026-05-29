<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Policy Applications') }}
        </h2>
    </x-slot>

    <div class="space-y-6">
        <x-alert />

        {{-- Page Header --}}
        <div class="glass-card rounded-2xl p-6 shadow-sm border border-slate-100">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Underwriting Queue</p>
                    <h1 class="text-2xl font-extrabold text-slate-800">Farmer Policy Applications</h1>
                    <p class="text-sm text-slate-500 mt-1">Review and approve or reject pending policy applications.</p>
                </div>
                <span class="inline-flex items-center gap-2 px-4 py-2.5 bg-[#9a3845]/10 text-[#9a3845] text-sm font-bold rounded-xl border border-[#9a3845]/20 self-start sm:self-auto">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    {{ $policies->total() }} {{ Str::plural('Application', $policies->total()) }}
                </span>
            </div>
        </div>

        {{-- Table Card --}}
        <div class="glass-card rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-left">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50/60">
                            <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Policy</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Farmer</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Crop Plan</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Coverage</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Applied</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Status</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($policies as $policy)
                            <tr class="hover:bg-slate-50/50 transition-colors duration-150">
                                <td class="px-6 py-4">
                                    <span class="font-mono text-sm font-bold text-slate-500 bg-slate-100 px-2 py-0.5 rounded-lg">#{{ $policy->id }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-[#9a3845]/10 flex items-center justify-center flex-shrink-0">
                                            <span class="text-[#9a3845] text-xs font-bold">{{ strtoupper(substr($policy->farmer->name ?? 'U', 0, 1)) }}</span>
                                        </div>
                                        <div>
                                            <div class="font-semibold text-slate-800 text-sm">{{ $policy->farmer->name ?? 'Unknown Farmer' }}</div>
                                            <div class="text-xs text-slate-400">{{ $policy->farmer->email ?? '' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-slate-800 text-sm">{{ $policy->plan->crop_type ?? 'Unknown' }}</div>
                                    <div class="text-xs text-slate-400 mt-0.5 flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        {{ $policy->plan->region ?? 'N/A' }}
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-base font-extrabold text-emerald-600">₹{{ number_format($policy->plan->coverage, 2) }}</span>
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-500" title="{{ $policy->created_at->format('M d, Y g:i A') }}">
                                    {{ $policy->created_at->diffForHumans() }}
                                </td>
                                <td class="px-6 py-4">
                                    <x-status-badge :status="$policy->status" />
                                </td>
                                <td class="px-6 py-4">
                                    @if($policy->status === 'pending')
                                        <div class="flex items-center gap-2">
                                            {{-- Approve --}}
                                            <form action="{{ route('proposer.policies.update', $policy->id) }}" method="POST"
                                                  onsubmit="return confirm('Approve this policy for {{ addslashes($policy->farmer->name ?? 'this farmer') }}? This will activate their coverage immediately.')">
                                                @csrf
                                                <input type="hidden" name="status" value="active">
                                                <button type="submit"
                                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-bold rounded-lg shadow-sm transition-all duration-150 hover:scale-105">
                                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                                    Approve
                                                </button>
                                            </form>
                                            {{-- Reject --}}
                                            <form action="{{ route('proposer.policies.update', $policy->id) }}" method="POST"
                                                  onsubmit="return confirm('Reject this policy application? The farmer will be notified.')">
                                                @csrf
                                                <input type="hidden" name="status" value="rejected">
                                                <button type="submit"
                                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white hover:bg-red-50 text-red-600 text-xs font-bold rounded-lg border border-red-300 shadow-sm transition-all duration-150 hover:scale-105">
                                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                                                    Reject
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="text-xs text-slate-400 italic font-medium">Finalized</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-20 text-center">
                                    <div class="w-16 h-16 rounded-2xl bg-slate-100 flex items-center justify-center mx-auto mb-4">
                                        <svg class="w-8 h-8 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                    </div>
                                    <p class="text-lg font-bold text-slate-800 mb-1">No Applications Yet</p>
                                    <p class="text-sm text-slate-500 max-w-sm mx-auto">Farmers who apply for your insurance plans will appear here for review.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($policies->hasPages())
                <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/40">
                    {{ $policies->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>

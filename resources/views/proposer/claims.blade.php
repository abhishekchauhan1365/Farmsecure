<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Claims Management') }}
        </h2>
    </x-slot>

    <div class="space-y-6">
        <x-alert />

        {{-- Page Header --}}
        <div class="glass-card rounded-2xl p-6 shadow-sm border border-slate-100">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Claims Processing</p>
                    <h1 class="text-2xl font-extrabold text-slate-800">Claims on My Plans</h1>
                    <p class="text-sm text-slate-500 mt-1">Review and process farmer claim submissions.</p>
                </div>
                <span class="inline-flex items-center gap-2 px-4 py-2.5 bg-[#9a3845]/10 text-[#9a3845] text-sm font-bold rounded-xl border border-[#9a3845]/20 self-start sm:self-auto">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    {{ $claims->count() }} {{ Str::plural('Claim', $claims->count()) }}
                </span>
            </div>
        </div>

        {{-- Claims Table Card --}}
        <div class="glass-card rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-left">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50/60">
                            <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Claim</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Farmer</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Plan / Damage</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Est. Payout</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Filed</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Status</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($claims as $claim)
                            <tr class="hover:bg-slate-50/50 transition-colors duration-150">
                                {{-- Claim ID --}}
                                <td class="px-6 py-4">
                                    <a href="{{ route('proposer.claims.show', $claim->id) }}"
                                       class="font-mono text-sm font-bold text-[#9a3845] hover:text-[#7a2535] bg-[#9a3845]/10 hover:bg-[#9a3845]/20 px-2 py-0.5 rounded-lg transition-colors duration-150">
                                        #{{ $claim->id }}
                                    </a>
                                </td>

                                {{-- Farmer --}}
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-[#9a3845]/10 flex items-center justify-center flex-shrink-0">
                                            <span class="text-[#9a3845] text-xs font-bold">{{ strtoupper(substr($claim->policy->farmer->name ?? 'U', 0, 1)) }}</span>
                                        </div>
                                        <div>
                                            <div class="font-semibold text-slate-800 text-sm">{{ $claim->policy->farmer->name ?? 'Unknown' }}</div>
                                            <div class="text-xs text-slate-400">{{ $claim->policy->farmer->email ?? '' }}</div>
                                        </div>
                                    </div>
                                </td>

                                {{-- Plan / Damage --}}
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-slate-800 text-sm">{{ $claim->policy->plan->crop_type }} &mdash; {{ $claim->policy->plan->region }}</div>
                                    <div class="flex items-center gap-1.5 mt-1">
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-red-50 text-red-600 text-xs font-bold rounded-full border border-red-200 capitalize">
                                            {{ $claim->damage_type }}
                                        </span>
                                        <span class="text-xs text-slate-500 font-semibold">{{ $claim->damage_percentage }}% damaged</span>
                                    </div>
                                </td>

                                {{-- Payout --}}
                                <td class="px-6 py-4">
                                    <span class="text-base font-extrabold text-slate-800">₹{{ number_format($claim->calculated_amount, 2) }}</span>
                                </td>

                                {{-- Filed --}}
                                <td class="px-6 py-4 text-sm text-slate-500" title="{{ $claim->created_at->format('M d, Y g:i A') }}">
                                    {{ $claim->created_at->diffForHumans() }}
                                </td>

                                {{-- Status --}}
                                <td class="px-6 py-4">
                                    <x-status-badge :status="$claim->status" />
                                    @if($claim->remarks)
                                        <div class="text-xs mt-1.5 text-red-500 italic max-w-[140px] leading-snug">{{ $claim->remarks }}</div>
                                    @endif
                                </td>

                                {{-- Action --}}
                                <td class="px-6 py-4">
                                    @if(!in_array($claim->status, ['Approved', 'Rejected']))
                                        <form action="{{ route('proposer.claims.update', $claim->id) }}" method="POST"
                                              class="flex flex-col gap-2 min-w-[180px]"
                                              onsubmit="return confirmStatusUpdate(this)">
                                            @csrf
                                            <select name="status"
                                                    class="text-sm rounded-lg border-slate-300 bg-white shadow-sm focus:border-[#9a3845] focus:ring focus:ring-[#9a3845]/20 focus:ring-opacity-50 py-1.5 px-2 text-slate-700 font-medium">
                                                @if($claim->status === 'Submitted')
                                                    <option value="Under Review">Move to Under Review</option>
                                                @elseif($claim->status === 'Under Review')
                                                    <option value="field_verification">Send for Field Verification</option>
                                                    <option value="Approved">Approve Claim</option>
                                                    <option value="Rejected">Reject Claim</option>
                                                @elseif($claim->status === 'field_verification')
                                                    <option value="Approved">Approve Claim</option>
                                                    <option value="Rejected">Reject Claim</option>
                                                @endif
                                            </select>
                                            <input type="text" name="remarks" placeholder="Remarks (required if rejecting)..."
                                                   class="text-sm rounded-lg border-slate-300 bg-white shadow-sm focus:border-[#9a3845] focus:ring focus:ring-[#9a3845]/20 w-full py-1.5 px-2 placeholder-slate-400" />
                                            <button type="submit"
                                                    class="inline-flex items-center gap-1.5 bg-[#9a3845] hover:bg-[#7a2535] text-white font-bold py-1.5 px-3 rounded-lg text-xs transition-all duration-150 self-start hover:scale-[1.02] shadow-sm">
                                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                                Update Status
                                            </button>
                                        </form>
                                    @else
                                        <span class="inline-flex items-center gap-1 text-xs text-slate-400 italic font-medium">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            Finalized
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-20 text-center">
                                    <div class="w-16 h-16 rounded-2xl bg-slate-100 flex items-center justify-center mx-auto mb-4">
                                        <svg class="w-8 h-8 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                        </svg>
                                    </div>
                                    <p class="text-lg font-bold text-slate-800 mb-1">No Claims Received Yet</p>
                                    @if(auth()->user()->insurancePlans()->count() === 0)
                                        <p class="text-sm text-slate-500 mt-1 mb-5 max-w-sm mx-auto">You have no insurance plans yet. Claims only arrive when farmers hold active policies on your plans.</p>
                                        <a href="{{ route('proposer.plans.create') }}"
                                           class="bg-[#9a3845] hover:bg-[#7a2535] text-white font-bold rounded-xl px-6 py-3 inline-flex items-center gap-2 shadow-md transition-all duration-200 hover:scale-[1.03]">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                                            Create Your First Plan
                                        </a>
                                    @else
                                        <p class="text-sm text-slate-500 max-w-sm mx-auto">Farmers with active policies on your plans will appear here when they file a claim.</p>
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        function confirmStatusUpdate(form) {
            const select = form.querySelector('select[name="status"]');
            const status = select.options[select.selectedIndex].text;
            const isTerminal = ['Approve Claim', 'Reject Claim'].includes(status);
            if (isTerminal) {
                return confirm(`⚠️ Are you sure you want to "${status}"? This action is final and cannot be undone.`);
            }
            return confirm(`Update this claim to: "${status}"?`);
        }
    </script>
</x-app-layout>

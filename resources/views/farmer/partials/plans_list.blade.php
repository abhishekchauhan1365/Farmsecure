@php $farmerProfile = auth()->user()->farmerProfile; @endphp

<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
    @forelse($plans as $plan)
        @php
            $isEligible = false;
            $noProfile  = !$farmerProfile;
            $regionMismatch = false;
            $cropMismatch   = false;

            if ($farmerProfile) {
                $regionMatch = strtolower(trim($farmerProfile->region))    === strtolower(trim($plan->region));
                $cropMatch   = strtolower(trim($farmerProfile->crop_type)) === strtolower(trim($plan->crop_type));
                $isEligible  = $regionMatch && $cropMatch;
                $regionMismatch = !$regionMatch;
                $cropMismatch   = !$cropMatch;
            }

            // Check if already applied (pending or active)
            $alreadyApplied = \App\Models\Policy::where('farmer_id', auth()->id())
                ->where('plan_id', $plan->id)
                ->whereIn('status', ['pending', 'active'])
                ->exists();
        @endphp

        <div class="bg-white rounded-2xl border {{ $isEligible ? 'border-emerald-200 shadow-md shadow-emerald-50' : 'border-slate-200 shadow-sm' }} overflow-hidden hover:shadow-lg transition-all duration-300 flex flex-col">

            {{-- Card Top Header --}}
            <div class="px-5 py-4 flex items-center justify-between {{ $isEligible ? 'bg-emerald-50/60' : 'bg-slate-50/60' }} border-b {{ $isEligible ? 'border-emerald-100' : 'border-slate-100' }}">
                <div class="flex items-center gap-2.5">
                    <input type="checkbox"
                        form="compare-form"
                        name="plan_ids[]"
                        value="{{ $plan->id }}"
                        class="rounded border-slate-300 text-[#9a3845] focus:ring-[#9a3845] w-4 h-4 cursor-pointer"
                        title="Select to compare">
                    <div>
                        <h4 class="font-extrabold text-slate-800 text-sm leading-tight">{{ $plan->crop_type }}</h4>
                        <p class="text-xs text-slate-500 mt-0.5">{{ $plan->proposer->name ?? 'Unknown Provider' }}</p>
                    </div>
                </div>
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-bold
                    {{ $isEligible ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                    @if($isEligible)
                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                        Eligible
                    @else
                        {{ $plan->region }}
                    @endif
                </span>
            </div>

            {{-- Card Body --}}
            <div class="px-5 py-4 flex-1 space-y-2.5">
                <div class="flex items-center justify-between py-1.5 border-b border-slate-50">
                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Region</span>
                    <span class="text-sm font-bold text-slate-700
                        @if($farmerProfile && $regionMismatch) text-rose-600 @endif">
                        {{ $plan->region }}
                        @if($farmerProfile && $regionMismatch)
                            <span class="text-xs font-normal text-rose-400">(yours: {{ $farmerProfile->region }})</span>
                        @endif
                    </span>
                </div>
                <div class="flex items-center justify-between py-1.5 border-b border-slate-50">
                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Crop</span>
                    <span class="text-sm font-bold text-slate-700
                        @if($farmerProfile && $cropMismatch) text-rose-600 @endif">
                        {{ $plan->crop_type }}
                        @if($farmerProfile && $cropMismatch)
                            <span class="text-xs font-normal text-rose-400">(yours: {{ $farmerProfile->crop_type }})</span>
                        @endif
                    </span>
                </div>
                <div class="flex items-center justify-between py-1.5 border-b border-slate-50">
                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Premium</span>
                    <span class="text-sm font-bold text-slate-800">₹{{ number_format($plan->premium, 2) }}</span>
                </div>
                <div class="flex items-center justify-between py-1.5 border-b border-slate-50">
                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Coverage</span>
                    <span class="text-sm font-bold text-emerald-700">₹{{ number_format($plan->coverage, 2) }}</span>
                </div>
                <div class="flex items-center justify-between py-1.5">
                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Duration</span>
                    <span class="text-sm font-bold text-slate-700">{{ $plan->duration }} Months</span>
                </div>
            </div>

            {{-- Card Footer / Action --}}
            <div class="px-5 py-4 border-t {{ $isEligible ? 'border-emerald-100 bg-emerald-50/40' : 'border-slate-100 bg-slate-50/40' }}">
                @if($noProfile)
                    <a href="{{ route('farmer.profile') }}"
                        class="w-full flex items-center justify-center gap-2 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white text-sm font-bold transition shadow-sm">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        Complete Profile First
                    </a>
                @elseif($alreadyApplied)
                    <div class="w-full flex items-center justify-center gap-2 py-2.5 rounded-xl bg-slate-100 text-slate-500 text-sm font-bold cursor-not-allowed">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Already Applied
                    </div>
                @elseif($isEligible)
                    <form action="{{ route('farmer.plans.apply', $plan->id) }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="w-full flex items-center justify-center gap-2 py-2.5 rounded-xl bg-[#9a3845] hover:bg-[#7a2535] text-white text-sm font-bold transition shadow-md shadow-[#9a3845]/20 active:scale-95">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            Apply for this Plan
                        </button>
                    </form>
                @else
                    {{-- Not eligible — show what doesn't match --}}
                    <div class="space-y-2">
                        <div class="flex items-center gap-2 text-xs text-rose-600 font-medium">
                            <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                            <span>
                                Not eligible —
                                @if($cropMismatch && $regionMismatch) crop type & region don't match
                                @elseif($cropMismatch) crop type doesn't match your profile
                                @elseif($regionMismatch) region doesn't match your profile
                                @endif
                            </span>
                        </div>
                        <a href="{{ route('farmer.profile') }}"
                            class="w-full flex items-center justify-center gap-1.5 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 text-xs font-semibold transition">
                            Update Profile to Match
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                @endif
            </div>

        </div>
    @empty
        <div class="col-span-full py-16 text-center">
            <div class="w-16 h-16 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <p class="text-slate-700 font-bold text-lg">No plans found</p>
            <p class="text-slate-400 text-sm mt-1">Try clearing your filters to see all available plans.</p>
        </div>
    @endforelse
</div>

<div class="mt-6">
    {{ $plans->links() }}
</div>

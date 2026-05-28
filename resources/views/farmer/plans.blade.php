<x-app-layout>
    <x-slot name="header">
        <h2 class="font-extrabold text-2xl text-slate-800 leading-tight tracking-tight">
            Browse Insurance Plans
        </h2>
    </x-slot>

    <div class="space-y-6">
        <x-alert />

        {{-- Profile Incomplete Banner --}}
        @php $farmerProfile = auth()->user()->farmerProfile; @endphp
        @if(!$farmerProfile)
            <div class="rounded-2xl border-2 border-amber-300 bg-amber-50 p-5 flex flex-col sm:flex-row gap-4 items-start sm:items-center justify-between shadow-sm">
                <div class="flex gap-3 items-start">
                    <div class="flex-shrink-0 w-10 h-10 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="font-bold text-amber-900">Complete your farm profile to apply for plans</p>
                        <p class="text-sm text-amber-700 mt-0.5">You need to set your <strong>crop type</strong> and <strong>region</strong> before you can apply for any insurance plan. Plans are matched based on your farm details.</p>
                    </div>
                </div>
                <a href="{{ route('farmer.profile') }}" class="flex-shrink-0 inline-flex items-center gap-1.5 px-5 py-2.5 bg-amber-500 hover:bg-amber-600 text-white font-bold text-sm rounded-xl transition shadow-sm whitespace-nowrap">
                    Complete Profile
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
        @else
            {{-- Profile match info for eligible filtering --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-4 flex flex-col sm:flex-row gap-3 items-start sm:items-center justify-between shadow-sm">
                <div class="flex gap-3 items-center">
                    <div class="w-9 h-9 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center flex-shrink-0">
                        <svg class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div class="text-sm text-slate-600">
                        Your profile: 
                        <span class="font-bold text-slate-800">{{ $farmerProfile->crop_type }}</span> · 
                        <span class="font-bold text-slate-800">{{ $farmerProfile->region }}</span> region.
                        Plans marked <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-emerald-100 text-emerald-700 text-xs font-bold">Eligible</span> match your profile exactly.
                    </div>
                </div>
                <a href="{{ route('farmer.profile') }}" class="text-xs font-semibold text-[#9a3845] hover:underline whitespace-nowrap">Edit Profile →</a>
            </div>
        @endif

        {{-- Filter Bar --}}
        <div class="glass-card rounded-2xl p-5 shadow-sm border border-slate-100">
            <form id="filter-form-bar" class="flex flex-col sm:flex-row gap-3 items-end">
                <div class="flex-1">
                    <label for="crop_type" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Crop Type</label>
                    <input type="text" name="crop_type" id="crop_type"
                        class="block w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-[#9a3845]/30 focus:border-[#9a3845] transition"
                        placeholder="e.g. Wheat, Corn, Rice…">
                </div>
                <div class="flex-1">
                    <label for="region" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Region</label>
                    <input type="text" name="region" id="region"
                        class="block w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-[#9a3845]/30 focus:border-[#9a3845] transition"
                        placeholder="e.g. North, South, East…">
                </div>
                <div class="flex gap-2">
                    <button type="button" onclick="fetchPlans()"
                        class="px-5 py-2.5 bg-[#9a3845] hover:bg-[#7a2535] text-white text-sm font-bold rounded-xl transition shadow-sm">
                        Search
                    </button>
                    <button type="button" onclick="clearFilters()"
                        class="px-4 py-2.5 border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 text-sm font-semibold rounded-xl transition">
                        Clear
                    </button>
                </div>
            </form>
        </div>

        {{-- Plans Grid --}}
        <div class="glass-card rounded-2xl shadow-sm border border-slate-100 overflow-hidden relative">
            {{-- Loading overlay --}}
            <div id="loading" class="hidden absolute inset-0 bg-white/80 z-10 flex items-center justify-center rounded-2xl">
                <div class="flex flex-col items-center gap-3">
                    <div class="w-8 h-8 border-3 border-[#9a3845]/20 border-t-[#9a3845] rounded-full animate-spin"></div>
                    <span class="text-xs font-semibold text-slate-500">Loading plans…</span>
                </div>
            </div>

            <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                <h3 class="text-lg font-extrabold text-slate-800">Available Insurance Plans</h3>
                <form id="compare-form" action="{{ route('farmer.plans.compare') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit"
                        class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white text-xs font-bold rounded-xl transition tracking-wide">
                        Compare Selected
                    </button>
                </form>
            </div>

            <div id="plans-container" class="p-6">
                @include('farmer.partials.plans_list')
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script>
        function fetchPlans() {
            const cropType = document.getElementById('crop_type').value;
            const region   = document.getElementById('region').value;
            const loading  = document.getElementById('loading');
            const container = document.getElementById('plans-container');

            loading.classList.remove('hidden');

            axios.get('{{ route('farmer.plans') }}', {
                params: { crop_type: cropType, region: region },
                headers: { 'Accept': 'application/json' }
            })
            .then(response => { container.innerHTML = response.data.html; })
            .catch(error   => { console.error(error); alert('Something went wrong while filtering.'); })
            .finally(()    => { loading.classList.add('hidden'); });
        }

        function clearFilters() {
            document.getElementById('crop_type').value = '';
            document.getElementById('region').value    = '';
            fetchPlans();
        }

        document.addEventListener('click', function (e) {
            if (e.target.tagName.toLowerCase() === 'a' && e.target.closest('.pagination')) {
                e.preventDefault();
                const url = e.target.getAttribute('href');
                const loading   = document.getElementById('loading');
                const container = document.getElementById('plans-container');
                loading.classList.remove('hidden');
                axios.get(url, { headers: { 'Accept': 'application/json' } })
                    .then(r => { container.innerHTML = r.data.html; window.scrollTo(0, 0); })
                    .catch(err => console.error(err))
                    .finally(() => loading.classList.add('hidden'));
            }
        });
    </script>
    @endpush
</x-app-layout>

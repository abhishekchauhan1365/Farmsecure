<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('farmer.dashboard') }}"
               class="w-8 h-8 rounded-full border border-slate-200 hover:border-slate-400 flex items-center justify-center text-slate-500 hover:text-slate-800 transition">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            <div>
                <h2 class="font-extrabold text-2xl text-slate-800 leading-tight tracking-tight">
                    Farm Profile Setup
                </h2>
                <p class="text-sm text-slate-400 font-medium mt-0.5">Configure your farm details to unlock insurance plan applications</p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-2xl space-y-6">

        {{-- Success Alert --}}
        @if(session('success') || session('status') === 'farmer-profile-updated')
            <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-5 py-4 flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-600 flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                </div>
                <div>
                    <p class="font-bold text-emerald-800 text-sm">Profile saved successfully!</p>
                    <p class="text-emerald-600 text-xs mt-0.5">You can now apply for insurance plans matching your crop type and region.</p>
                </div>
                <a href="{{ route('farmer.plans') }}" class="ml-auto flex-shrink-0 text-xs font-bold text-emerald-700 hover:text-emerald-900 hover:underline">
                    Browse Plans →
                </a>
            </div>
        @endif

        {{-- Step Indicator --}}
        <div class="glass-card rounded-2xl border border-slate-100 p-5 shadow-sm">
            <div class="flex items-center gap-0">
                <div class="flex items-center gap-2 flex-1">
                    <div class="w-8 h-8 rounded-full bg-[#9a3845] text-white flex items-center justify-center text-xs font-extrabold flex-shrink-0">
                        @if($profile) <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                        @else 1 @endif
                    </div>
                    <span class="text-sm font-bold text-slate-700">Farm Details</span>
                </div>
                <div class="flex-1 h-px {{ $profile ? 'bg-[#9a3845]' : 'bg-slate-200' }} mx-2"></div>
                <div class="flex items-center gap-2 flex-1">
                    <div class="w-8 h-8 rounded-full {{ $profile ? 'bg-[#9a3845] text-white' : 'bg-slate-100 text-slate-400' }} flex items-center justify-center text-xs font-extrabold flex-shrink-0">2</div>
                    <span class="text-sm font-bold {{ $profile ? 'text-slate-700' : 'text-slate-400' }}">Browse Plans</span>
                </div>
                <div class="flex-1 h-px bg-slate-200 mx-2"></div>
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center text-xs font-extrabold flex-shrink-0">3</div>
                    <span class="text-sm font-bold text-slate-400">Apply & Track</span>
                </div>
            </div>
        </div>

        {{-- Profile Form --}}
        <div class="glass-card rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-100 bg-slate-50/50">
                <h3 class="font-extrabold text-slate-800 text-base">Your Agricultural Profile</h3>
                <p class="text-sm text-slate-500 mt-0.5">
                    These details are used to match you with eligible insurance plans. Region and crop type must
                    <strong>exactly match</strong> a plan to be eligible.
                </p>
            </div>

            <form method="POST" action="{{ route('farmer.profile.store') }}" class="p-6 space-y-5">
                @csrf

                {{-- Land Size --}}
                <div>
                    <label for="land_size" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">
                        Land Size
                    </label>
                    <input
                        id="land_size"
                        type="text"
                        name="land_size"
                        value="{{ old('land_size', $profile->land_size ?? '') }}"
                        required
                        autofocus
                        placeholder="e.g. 5 Acres, 2 Hectares…"
                        class="block w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#9a3845]/30 focus:border-[#9a3845] transition placeholder:text-slate-300"
                    />
                    @error('land_size')
                        <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Crop Type --}}
                <div>
                    <label for="crop_type" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">
                        Main Crop Type
                        <span class="ml-1 text-[#9a3845] normal-case font-semibold">(must match plan exactly)</span>
                    </label>
                    <input
                        id="crop_type"
                        type="text"
                        name="crop_type"
                        list="crop_options"
                        value="{{ old('crop_type', $profile->crop_type ?? '') }}"
                        required
                        autocomplete="off"
                        placeholder="e.g. Wheat, Corn, Rice, Cotton…"
                        class="block w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#9a3845]/30 focus:border-[#9a3845] transition placeholder:text-slate-300"
                    />
                    <datalist id="crop_options">
                        @foreach(isset($cropOptions) ? $cropOptions : [] as $crop)
                            @if(!empty(trim($crop)))
                                <option value="{{ $crop }}"></option>
                            @endif
                        @endforeach
                    </datalist>
                    @error('crop_type')
                        <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                    <p class="text-xs text-slate-400 mt-1">Available plan crops: <strong>@foreach(isset($cropOptions) ? $cropOptions : [] as $c){{ $loop->first ? '' : ', ' }}{{ $c }}@endforeach</strong></p>
                </div>

                {{-- Region --}}
                <div>
                    <label for="region" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">
                        Farming Region
                        <span class="ml-1 text-[#9a3845] normal-case font-semibold">(must match plan exactly)</span>
                    </label>
                    <input
                        id="region"
                        type="text"
                        name="region"
                        list="region_options"
                        value="{{ old('region', $profile->region ?? '') }}"
                        required
                        autocomplete="off"
                        placeholder="e.g. North, South, East, Midwest…"
                        class="block w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#9a3845]/30 focus:border-[#9a3845] transition placeholder:text-slate-300"
                    />
                    <datalist id="region_options">
                        @foreach(isset($regionOptions) ? $regionOptions : [] as $region)
                            @if(!empty(trim($region)))
                                <option value="{{ $region }}"></option>
                            @endif
                        @endforeach
                    </datalist>
                    @error('region')
                        <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                    <p class="text-xs text-slate-400 mt-1">Available plan regions: <strong>@foreach(isset($regionOptions) ? $regionOptions : [] as $r){{ $loop->first ? '' : ', ' }}{{ $r }}@endforeach</strong></p>
                </div>

                {{-- Map Pin --}}
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">
                        Farm Location <span class="font-normal text-slate-400 normal-case">(optional — click map to pin)</span>
                    </label>
                    <div id="farm-map" style="height: 260px; width: 100%; border-radius: 12px; border: 1.5px solid #e2e8f0; z-index: 10;"></div>
                    <input type="hidden" id="latitude"  name="latitude"  value="{{ old('latitude',  $profile->latitude  ?? '') }}">
                    <input type="hidden" id="longitude" name="longitude" value="{{ old('longitude', $profile->longitude ?? '') }}">
                    <p class="text-xs text-slate-400 mt-1.5">Click anywhere on the map to pin your exact farm location.</p>
                </div>

                {{-- Submit --}}
                <div class="flex items-center gap-3 pt-2">
                    <button type="submit"
                        class="px-6 py-3 bg-[#9a3845] hover:bg-[#7a2535] text-white font-bold text-sm rounded-xl transition shadow-md shadow-[#9a3845]/20 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        Save Profile & Continue
                    </button>
                    @if($profile)
                        <a href="{{ route('farmer.plans') }}"
                            class="px-5 py-3 border border-slate-200 hover:border-slate-400 text-slate-600 hover:text-slate-800 font-semibold text-sm rounded-xl transition flex items-center gap-1.5">
                            Browse Plans
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    @endif
                </div>
            </form>
        </div>

    </div>

    {{-- Leaflet Map --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var latInput = document.getElementById('latitude');
            var lngInput = document.getElementById('longitude');

            var startLat = latInput.value ? parseFloat(latInput.value) : 20.5937;
            var startLng = lngInput.value ? parseFloat(lngInput.value) : 78.9629;
            var zoom     = latInput.value ? 13 : 5;

            var map    = L.map('farm-map').setView([startLat, startLng], zoom);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors'
            }).addTo(map);

            var marker;
            if (latInput.value && lngInput.value) {
                marker = L.marker([startLat, startLng]).addTo(map);
            }

            map.on('click', function(e) {
                var lat = e.latlng.lat, lng = e.latlng.lng;
                latInput.value = lat;
                lngInput.value = lng;
                if (marker) map.removeLayer(marker);
                marker = L.marker([lat, lng]).addTo(map);
            });
        });
    </script>

</x-app-layout>

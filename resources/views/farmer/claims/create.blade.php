<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('File a New Claim') }}
        </h2>
    </x-slot>

    <div class="space-y-6 max-w-3xl">
        <x-alert />

        {{-- Page Header --}}
        <div class="glass-card rounded-2xl p-6 shadow-sm border border-slate-100">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-[#9a3845]/10 flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6 text-[#9a3845]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-0.5">New Submission</p>
                    <h1 class="text-2xl font-extrabold text-slate-800">File a New Claim</h1>
                    <p class="text-sm text-slate-500 mt-0.5">Provide details about your crop damage to request compensation.</p>
                </div>
            </div>
        </div>

        @if($policies->isEmpty())
            {{-- No Active Policy Warning --}}
            <div class="glass-card rounded-2xl p-8 shadow-sm border border-amber-200 bg-amber-50/40 text-center">
                <div class="w-14 h-14 rounded-2xl bg-amber-100 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-7 h-7 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-amber-800 mb-2">No Active Policy Found</h3>
                <p class="text-sm text-amber-700 mb-5 max-w-xs mx-auto">You must have at least one active policy to file a claim. Browse available plans to get coverage first.</p>
                <a href="{{ route('farmer.plans') }}"
                   class="bg-[#9a3845] hover:bg-[#7a2535] text-white font-bold rounded-xl px-6 py-3 inline-flex items-center gap-2 shadow-md transition-all duration-200 hover:scale-[1.03]">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    Browse Insurance Plans
                </a>
            </div>
        @else
            {{-- Claim Form --}}
            <div class="glass-card rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100 bg-slate-50/40">
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Claim Details</p>
                </div>

                <form action="{{ route('farmer.claims.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
                    @csrf

                    {{-- Policy Selection --}}
                    <div class="space-y-1.5">
                        <label for="policy_id" class="block text-sm font-bold text-slate-700">
                            Select Active Policy
                            <span class="text-[#9a3845]">*</span>
                        </label>
                        <select name="policy_id" id="policy_id"
                                class="block w-full rounded-xl border-slate-300 bg-white shadow-sm focus:border-[#9a3845] focus:ring focus:ring-[#9a3845]/20 focus:ring-opacity-50 py-2.5 px-3 text-slate-700 font-medium text-sm transition-colors duration-150"
                                required>
                            <option value="" disabled selected>— Select your active policy —</option>
                            @foreach($policies as $policy)
                                <option value="{{ $policy->id }}" {{ old('policy_id') == $policy->id ? 'selected' : '' }}>
                                    Policy #{{ $policy->id }} · {{ $policy->plan->crop_type }} ({{ $policy->plan->region }}) · Coverage: ₹{{ number_format($policy->plan->coverage, 2) }}
                                </option>
                            @endforeach
                        </select>
                        @error('policy_id')
                            <p class="text-xs text-red-500 font-medium flex items-center gap-1 mt-1">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Damage Type --}}
                    <div class="space-y-1.5">
                        <label for="damage_type" class="block text-sm font-bold text-slate-700">
                            Type of Damage
                            <span class="text-[#9a3845]">*</span>
                        </label>
                        <select name="damage_type" id="damage_type"
                                class="block w-full rounded-xl border-slate-300 bg-white shadow-sm focus:border-[#9a3845] focus:ring focus:ring-[#9a3845]/20 focus:ring-opacity-50 py-2.5 px-3 text-slate-700 font-medium text-sm transition-colors duration-150"
                                required>
                            <option value="" disabled selected>— Select damage type —</option>
                            <option value="flood"    {{ old('damage_type') == 'flood'    ? 'selected' : '' }}>🌊 Flood</option>
                            <option value="drought"  {{ old('damage_type') == 'drought'  ? 'selected' : '' }}>☀️ Drought</option>
                            <option value="pest"     {{ old('damage_type') == 'pest'     ? 'selected' : '' }}>🐛 Pest Infestation</option>
                            <option value="storm"    {{ old('damage_type') == 'storm'    ? 'selected' : '' }}>🌪️ Storm / Hurricane</option>
                        </select>
                        @error('damage_type')
                            <p class="text-xs text-red-500 font-medium flex items-center gap-1 mt-1">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Damage Percentage --}}
                    <div class="space-y-1.5">
                        <label for="damage_percentage" class="block text-sm font-bold text-slate-700">
                            Estimated Damage Percentage
                            <span class="text-[#9a3845]">*</span>
                            <span class="text-slate-400 font-normal ml-1">(1 – 100)</span>
                        </label>
                        <div class="relative">
                            <input type="number" name="damage_percentage" id="damage_percentage"
                                   min="1" max="100"
                                   class="block w-full rounded-xl border-slate-300 bg-white shadow-sm focus:border-[#9a3845] focus:ring focus:ring-[#9a3845]/20 focus:ring-opacity-50 py-2.5 px-3 pr-10 text-slate-700 font-semibold text-sm transition-colors duration-150"
                                   value="{{ old('damage_percentage') }}"
                                   placeholder="e.g. 65"
                                   required>
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm font-bold pointer-events-none">%</span>
                        </div>
                        @error('damage_percentage')
                            <p class="text-xs text-red-500 font-medium flex items-center gap-1 mt-1">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Description --}}
                    <div class="space-y-1.5">
                        <label for="description" class="block text-sm font-bold text-slate-700">
                            Detailed Description
                            <span class="text-[#9a3845]">*</span>
                        </label>
                        <p class="text-xs text-slate-400">Describe the incident and reason for this claim as clearly as possible.</p>
                        <textarea name="description" id="description" rows="5"
                                  class="block w-full rounded-xl border-slate-300 bg-white shadow-sm focus:border-[#9a3845] focus:ring focus:ring-[#9a3845]/20 focus:ring-opacity-50 py-2.5 px-3 text-slate-700 text-sm transition-colors duration-150 resize-none"
                                  placeholder="Describe when and how the damage occurred, the extent of crop loss, and any other relevant information..."
                                  required>{{ old('description') }}</textarea>
                        @error('description')
                            <p class="text-xs text-red-500 font-medium flex items-center gap-1 mt-1">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Proof Document --}}
                    <div class="space-y-1.5">
                        <label for="document" class="block text-sm font-bold text-slate-700">
                            Proof Document / Image
                            <span class="text-[#9a3845]">*</span>
                        </label>
                        <p class="text-xs text-slate-400">Accepted formats: PDF, JPG, PNG. Max file size: 10MB.</p>
                        <div class="relative border-2 border-dashed border-slate-300 rounded-xl p-6 hover:border-[#9a3845]/50 transition-colors duration-200 cursor-pointer group bg-slate-50/40">
                            <input type="file" name="document" id="document"
                                   accept=".jpg,.jpeg,.png,.pdf"
                                   class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                                   required>
                            <div class="text-center pointer-events-none">
                                <svg class="mx-auto w-10 h-10 text-slate-300 group-hover:text-[#9a3845]/50 transition-colors duration-200 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                                </svg>
                                <p class="text-sm font-bold text-slate-500 group-hover:text-[#9a3845] transition-colors duration-200">Click or drag to upload document</p>
                                <p class="text-xs text-slate-400 mt-1">PDF, JPG, PNG supported</p>
                            </div>
                        </div>
                        @error('document')
                            <p class="text-xs text-red-500 font-medium flex items-center gap-1 mt-1">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Form Actions --}}
                    <div class="flex items-center justify-between pt-4 border-t border-slate-100">
                        <a href="{{ route('farmer.claims.index') }}"
                           class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 hover:text-slate-700 transition-colors duration-150">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                            Cancel
                        </a>
                        <button type="submit"
                                class="bg-[#9a3845] hover:bg-[#7a2535] text-white font-bold rounded-xl px-6 py-2.5 inline-flex items-center gap-2 shadow-md transition-all duration-200 hover:scale-[1.03] active:scale-95">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                            Submit Claim
                        </button>
                    </div>
                </form>
            </div>
        @endif
    </div>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-extrabold text-2xl text-slate-800 leading-tight tracking-tight">
            {{ __('Insurer Dashboard') }}
        </h2>
    </x-slot>

    <div class="space-y-8 animate-fade-in">
        <x-alert />

        @php
            $user          = auth()->user();
            $companyName   = $user->proposerProfile->company_name ?? $user->name;
            $isNewAccount  = $plansCount === 0;
        @endphp

        {{-- ═══ NEW ACCOUNT ONBOARDING BANNER ═══ --}}
        @if($isNewAccount)
            <div class="rounded-2xl border-2 border-[#9a3845]/25 bg-gradient-to-r from-[#fdf0f2] to-white p-6 flex flex-col sm:flex-row gap-5 items-start sm:items-center justify-between shadow-sm">
                <div class="flex gap-4 items-start">
                    <div class="w-12 h-12 rounded-xl bg-[#9a3845]/10 text-[#9a3845] flex items-center justify-center flex-shrink-0 text-xl">
                        🏢
                    </div>
                    <div>
                        <h3 class="font-extrabold text-slate-900 text-base">Welcome to AgriShield, {{ $companyName }}!</h3>
                        <p class="text-sm text-slate-600 mt-1 leading-relaxed max-w-lg">
                            Your insurer account is ready. To start receiving <strong>policy applications</strong> and <strong>claims</strong> from farmers, you need to <strong>create at least one insurance plan</strong> first. Farmers browse and apply to your plans.
                        </p>
                        <div class="flex flex-wrap gap-3 mt-3">
                            <a href="{{ route('proposer.plans.create') }}"
                               class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#9a3845] hover:bg-[#7a2535] text-white font-bold text-sm rounded-xl transition shadow-md shadow-[#9a3845]/20">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                                Create Your First Plan
                            </a>
                            <a href="{{ route('profile.edit') }}"
                               class="inline-flex items-center gap-2 px-5 py-2.5 border border-slate-200 hover:border-slate-400 text-slate-600 font-semibold text-sm rounded-xl transition">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                Edit Company Profile
                            </a>
                        </div>
                    </div>
                </div>
                {{-- Step checklist --}}
                <div class="flex-shrink-0 bg-white border border-slate-100 rounded-xl p-4 space-y-2 min-w-[200px] shadow-sm">
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-3">Setup Checklist</p>
                    <div class="flex items-center gap-2 text-sm">
                        <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center flex-shrink-0">
                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                        </span>
                        <span class="text-slate-700 font-medium">Account created</span>
                    </div>
                    <div class="flex items-center gap-2 text-sm">
                        <span class="w-5 h-5 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center flex-shrink-0 font-bold text-xs">2</span>
                        <span class="text-slate-500">Create an insurance plan</span>
                    </div>
                    <div class="flex items-center gap-2 text-sm">
                        <span class="w-5 h-5 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center flex-shrink-0 font-bold text-xs">3</span>
                        <span class="text-slate-500">Approve farmer applications</span>
                    </div>
                    <div class="flex items-center gap-2 text-sm">
                        <span class="w-5 h-5 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center flex-shrink-0 font-bold text-xs">4</span>
                        <span class="text-slate-500">Process claims &amp; payouts</span>
                    </div>
                </div>
            </div>
        @endif

        {{-- Welcome Banner --}}
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-[#9a3845] via-[#9a3845] to-[#7a2535] p-8 text-white shadow-xl shadow-[#9a3845]/20">
            <div class="absolute right-0 bottom-0 top-0 w-1/3 opacity-15 pointer-events-none">
                <svg class="w-full h-full text-white" viewBox="0 0 100 100" preserveAspectRatio="none" fill="currentColor">
                    <path d="M0,100 C30,40 70,70 100,0 L100,100 Z" />
                </svg>
            </div>
            <div class="relative z-10 space-y-2 max-w-2xl">
                <span class="inline-block px-3 py-1 text-[10px] font-black uppercase tracking-widest bg-white/20 rounded-full backdrop-blur-sm border border-white/10">Portfolio Live Statistics</span>
                <h3 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                    Welcome back, {{ $companyName }}!
                </h3>
                <p class="text-red-100 text-sm sm:text-base leading-relaxed">
                    @if($isNewAccount)
                        Get started by creating your first insurance plan. Farmers will be able to discover and apply for your plans immediately.
                    @else
                        Here is a live view of your insurance portfolio — active policies, pending applications, and open claims awaiting your action.
                    @endif
                </p>
            </div>
        </div>

        {{-- Stat Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            {{-- Plans --}}
            <a href="{{ route('proposer.plans.index') }}" class="glass-card rounded-2xl p-6 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group cursor-pointer">
                <div class="flex items-center gap-5">
                    <div class="bg-[#9a3845]/10 text-[#9a3845] rounded-xl p-3.5 group-hover:bg-[#9a3845] group-hover:text-white transition-all duration-500 shadow-inner">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-400 tracking-wider uppercase">My Plans</p>
                        <p class="text-3xl font-extrabold text-slate-800 mt-1 leading-none">{{ $plansCount }}</p>
                        @if($isNewAccount)
                            <p class="text-xs text-[#9a3845] font-semibold mt-1">Create one to get started →</p>
                        @endif
                    </div>
                </div>
            </a>

            {{-- Active Policies --}}
            <a href="{{ route('proposer.policies.index') }}" class="glass-card rounded-2xl p-6 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group cursor-pointer">
                <div class="flex items-start justify-between">
                    <div class="flex items-center gap-5">
                        <div class="bg-emerald-50 text-emerald-600 rounded-xl p-3.5 group-hover:bg-emerald-600 group-hover:text-white transition-all duration-500 shadow-inner">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-400 tracking-wider uppercase">Active Policies</p>
                            <p class="text-3xl font-extrabold text-slate-800 mt-1 leading-none">{{ $policiesCount }}</p>
                        </div>
                    </div>
                    @if($pendingPoliciesCount > 0)
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200/50 uppercase tracking-widest mt-1">
                            {{ $pendingPoliciesCount }} Pending
                        </span>
                    @endif
                </div>
            </a>

            {{-- Claims --}}
            <a href="{{ route('proposer.claims.index') }}" class="glass-card rounded-2xl p-6 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group cursor-pointer">
                <div class="flex items-start justify-between">
                    <div class="flex items-center gap-5">
                        <div class="bg-rose-50 text-rose-600 rounded-xl p-3.5 group-hover:bg-rose-600 group-hover:text-white transition-all duration-500 shadow-inner">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-400 tracking-wider uppercase">Total Claims</p>
                            <p class="text-3xl font-extrabold text-slate-800 mt-1 leading-none">{{ $claimsCount }}</p>
                        </div>
                    </div>
                    @if($pendingClaimsCount > 0)
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200/50 uppercase tracking-widest mt-1">
                            {{ $pendingClaimsCount }} Action Needed
                        </span>
                    @endif
                </div>
            </a>
        </div>

        {{-- Charts (only when there's data) --}}
        @if(!$isNewAccount)
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                {{-- Claim Trends Chart --}}
                <div class="glass-card p-6 rounded-3xl shadow-sm border border-slate-100/50" x-data="{
                    init() {
                        let options = {
                            series: [{ name: 'Claims', data: {{ json_encode($chartData['trend_series']) }} }],
                            chart: { type: 'area', height: 280, toolbar: { show: false }, fontFamily: 'Plus Jakarta Sans, sans-serif' },
                            stroke: { curve: 'smooth', width: 3 },
                            fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.4, opacityTo: 0.05, stops: [0, 90, 100] } },
                            dataLabels: { enabled: false },
                            xaxis: { categories: {!! json_encode($chartData['trend_labels']) !!}, labels: { style: { colors: '#64748b', fontWeight: 600 } } },
                            yaxis: { labels: { style: { colors: '#64748b', fontWeight: 600 } } },
                            colors: ['#9a3845'],
                            tooltip: { theme: 'light' },
                            grid: { borderColor: '#f1f5f9' }
                        };
                        new window.ApexCharts(this.$refs.trendChart, options).render();
                    }
                }">
                    <h4 class="text-slate-400 font-bold mb-6 text-xs uppercase tracking-widest">Claim Trends (Last 6 Months)</h4>
                    <div x-ref="trendChart"></div>
                </div>

                {{-- Portfolio Distribution Chart --}}
                <div class="glass-card p-6 rounded-3xl shadow-sm border border-slate-100/50" x-data="{
                    init() {
                        let labels = {!! json_encode($chartData['portfolio_labels']) !!};
                        if (labels.length === 0) return;
                        let options = {
                            series: {{ json_encode($chartData['portfolio_series']) }},
                            chart: { type: 'donut', height: 280, fontFamily: 'Plus Jakarta Sans, sans-serif' },
                            labels: labels,
                            colors: ['#9a3845', '#b04055', '#c94f65', '#d97788', '#f5c6cc'],
                            plotOptions: { pie: { donut: { size: '72%' } } },
                            dataLabels: { enabled: false },
                            legend: { position: 'bottom', labels: { colors: '#64748b', useSeriesColors: false } }
                        };
                        new window.ApexCharts(this.$refs.portfolioChart, options).render();
                    }
                }">
                    <div class="flex justify-between items-start mb-6">
                        <h4 class="text-slate-400 font-bold text-xs uppercase tracking-widest">Portfolio Distribution</h4>
                        @if($claimsCount > 0)
                            @php $approvalRate = round(($approvedClaimsCount / $claimsCount) * 100); @endphp
                            <div class="text-right">
                                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Approval Rate</span>
                                <p class="text-lg font-black text-[#9a3845]">{{ $approvalRate }}%</p>
                            </div>
                        @endif
                    </div>
                    <div x-ref="portfolioChart" class="flex justify-center mt-2"></div>
                </div>
            </div>
        @endif

        {{-- Quick Links --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <a href="{{ route('proposer.plans.create') }}"
               class="glass-card rounded-2xl p-6 border border-slate-100 hover:shadow-2xl hover:border-[#9a3845]/30 hover:bg-[#9a3845]/5 transition duration-300 flex items-center justify-between group cursor-pointer">
                <div class="flex items-center gap-5">
                    <div class="h-12 w-12 rounded-xl bg-[#9a3845]/10 text-[#9a3845] flex items-center justify-center shadow-inner group-hover:scale-110 transition duration-300">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                    </div>
                    <div class="text-left">
                        <p class="font-extrabold text-slate-800 group-hover:text-[#9a3845] transition">Create New Insurance Plan</p>
                        <p class="text-xs text-slate-400 mt-0.5">Design coverage parameters for specific crops and regions</p>
                    </div>
                </div>
                <div class="h-8 w-8 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 group-hover:bg-[#9a3845] group-hover:text-white group-hover:translate-x-1.5 transition-all duration-300">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                </div>
            </a>

            <a href="{{ route('proposer.policies.index') }}"
               class="glass-card rounded-2xl p-6 border border-slate-100 hover:shadow-2xl hover:border-indigo-200 hover:bg-indigo-50/10 transition duration-300 flex items-center justify-between group cursor-pointer">
                <div class="flex items-center gap-5">
                    <div class="h-12 w-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shadow-inner group-hover:scale-110 transition duration-300">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <div class="text-left">
                        <p class="font-extrabold text-slate-800 group-hover:text-indigo-700 transition">Review Policy Applications</p>
                        <p class="text-xs text-slate-400 mt-0.5">
                            @if($pendingPoliciesCount > 0)
                                <span class="text-amber-600 font-bold">{{ $pendingPoliciesCount }} pending</span> — waiting for your review
                            @else
                                Approve or reject farmer applications
                            @endif
                        </p>
                    </div>
                </div>
                <div class="h-8 w-8 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 group-hover:bg-indigo-600 group-hover:text-white group-hover:translate-x-1.5 transition-all duration-300">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                </div>
            </a>

            <a href="{{ route('proposer.claims.index') }}"
               class="glass-card rounded-2xl p-6 border border-slate-100 hover:shadow-2xl hover:border-orange-200 hover:bg-orange-50/10 transition duration-300 flex items-center justify-between group cursor-pointer sm:col-span-2">
                <div class="flex items-center gap-5">
                    <div class="h-12 w-12 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center shadow-inner group-hover:scale-110 transition duration-300">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                    </div>
                    <div class="text-left">
                        <p class="font-extrabold text-slate-800 group-hover:text-orange-700 transition">Process Claims &amp; Audits</p>
                        <p class="text-xs text-slate-400 mt-0.5">
                            @if($isNewAccount)
                                Claims from active policies will appear here for review and payout decisions
                            @elseif($pendingClaimsCount > 0)
                                <span class="text-rose-600 font-bold">{{ $pendingClaimsCount }}</span> claim{{ $pendingClaimsCount !== 1 ? 's' : '' }} awaiting your review or dispatching
                            @else
                                All claims processed — no pending action required
                            @endif
                        </p>
                    </div>
                </div>
                <div class="h-8 w-8 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 group-hover:bg-orange-600 group-hover:text-white group-hover:translate-x-1.5 transition-all duration-300">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                </div>
            </a>
        </div>

    </div>
</x-app-layout>

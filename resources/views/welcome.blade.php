<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AgriShield | Digital Crop Insurance Platform</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,500;0,600;1,500&display=swap" rel="stylesheet">

    <!-- Scripts & Styling -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: #fafafa;
            letter-spacing: -0.01em;
        }
        .tenity-title {
            font-size: clamp(2.2rem, 5.8vw, 4.8rem);
            line-height: 1.15;
            font-weight: 800;
            letter-spacing: -0.025em;
        }
        .subtitle-tracking {
            letter-spacing: 0.15em;
        }
    </style>
</head>
<body class="antialiased bg-mesh-warm text-slate-900 selection:bg-[#9a3845] selection:text-white min-h-screen overflow-x-hidden">
    
    <!-- Sleek, Thin Awwwards Header -->
    <nav class="sticky top-0 w-full z-50 bg-white/80 backdrop-blur-md border-b border-slate-100/60 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-6 sm:px-12 flex justify-between items-center h-16">
            <!-- Brand logo with stiletto dot -->
            <div class="flex items-center gap-1.5">
                <span class="font-extrabold text-xl tracking-tighter text-slate-900 flex items-center">
                    AgriShield<span class="inline-block w-2 h-2 rounded-full bg-[#9a3845] ml-0.5"></span>
                </span>
            </div>
            
            <div class="flex items-center gap-8 text-xs font-semibold uppercase tracking-wider">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ route('dashboard') }}" class="px-4 py-2 rounded-full border border-slate-900 text-slate-900 hover:bg-slate-900 hover:text-white transition duration-300 cursor-pointer">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-slate-650 hover:text-slate-950 normal-case font-bold tracking-normal text-sm transition cursor-pointer">Log in</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="px-4 py-2 rounded-full bg-[#9a3845] hover:bg-[#852c38] text-white transition duration-300 cursor-pointer shadow-sm">
                                Get Started
                            </a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <!-- Hero Section (Tenity Awwwards Asymmetric Layout - Refined Spacing) -->
    <div class="relative pt-16 pb-12 sm:pt-20 sm:pb-16">
        <div class="max-w-7xl mx-auto px-6 sm:px-12">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-16 items-start">
                
                <!-- Left: Massive Typography (Awwwards Style) -->
                <div class="lg:col-span-8 space-y-6 text-left">
                    <div>
                        <span class="inline-block text-[10px] font-bold uppercase tracking-widest text-[#9a3845] subtitle-tracking bg-[#9a3845]/5 px-3.5 py-1.5 rounded">
                            PARAMETRIC RISK ASSURANCE
                        </span>
                    </div>
                    
                    <h1 class="tenity-title text-slate-950 font-extrabold">
                        Securing <br class="hidden sm:inline">agricultural capital.<br>
                        Protecting the harvest.
                    </h1>
                    
                    <p class="max-w-xl text-lg text-slate-650 leading-relaxed font-light">
                        AgriShield connects modern agricultural ecosystems with certified underwriting partners. Simple configurations, real-time parametric claim tracking, and absolute transaction transparency.
                    </p>

                    <div class="flex gap-4">
                        <a href="#test-center" class="px-6 py-3.5 text-xs font-bold uppercase tracking-widest bg-slate-900 hover:bg-slate-800 text-white rounded-full transition shadow-sm cursor-pointer">
                            Explore Demo Portals
                        </a>
                        <a href="{{ route('register') }}" class="px-6 py-3.5 text-xs font-bold uppercase tracking-widest border border-slate-300 hover:border-slate-800 text-slate-800 rounded-full transition cursor-pointer">
                            Create Account
                        </a>
                    </div>
                </div>

                <!-- Right: Large Minimal Stats Block (Asymmetrical Visual Accent - Refined Spacing) -->
                <div class="lg:col-span-4 lg:pl-8 space-y-8 border-l border-slate-200/80 mt-8 lg:mt-2">
                    <div>
                        <span class="block text-5xl sm:text-6xl font-extrabold text-slate-950 tracking-tighter">5.2K</span>
                        <span class="block text-xs font-bold uppercase tracking-widest text-slate-400 mt-2">Active Farms Secured</span>
                    </div>
                    <div>
                        <span class="block text-5xl sm:text-6xl font-extrabold text-[#9a3845] tracking-tighter">$12.4M</span>
                        <span class="block text-xs font-bold uppercase tracking-widest text-slate-400 mt-2">Total Protected Pool</span>
                    </div>
                    <div>
                        <span class="block text-5xl sm:text-6xl font-extrabold text-slate-950 tracking-tighter">99.8%</span>
                        <span class="block text-xs font-bold uppercase tracking-widest text-slate-400 mt-2">Claim Processing Speed</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Demonstration Portal Center (Clean, High-End Minimalist) -->
    <div id="test-center" class="py-24 bg-slate-50/60 border-t border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-6 sm:px-12">
            <div class="text-left mb-16 max-w-2xl">
                <span class="text-xs font-bold uppercase tracking-widest text-[#9a3845] subtitle-tracking">DEMO PLATFORM</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-950 mt-3 tracking-tight">Access pre-seeded system interfaces.</h2>
                <p class="text-slate-500 mt-3 text-sm leading-relaxed">
                    We have prepared full simulation pipelines inside the SQLite engine. Click any card to log in instantly with test credentials and preview the respective dashboard.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Insurer Portal -->
                <div class="bg-white rounded-2xl border border-slate-100 p-8 flex flex-col justify-between hover:shadow-lg transition-all duration-300">
                    <div class="space-y-6">
                        <span class="text-xs font-bold uppercase tracking-widest text-slate-400 subtitle-tracking">01 / CORPORATE</span>
                        <h4 class="font-extrabold text-xl text-slate-900">Insurance Agency</h4>
                        <p class="text-xs text-slate-500 leading-relaxed font-light">
                            Formulate policies, review subscription requests, evaluate automatic damage percentages, and audit logs.
                        </p>
                        <div class="bg-slate-50 rounded-xl p-4 text-xs space-y-1.5 font-mono text-slate-500 border border-slate-100">
                            <p><strong class="text-slate-700">Email:</strong> proposer@admin.com</p>
                            <p><strong class="text-slate-700">Pass:</strong> password</p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('login') }}" class="mt-8">
                        @csrf
                        <input type="hidden" name="email" value="proposer@admin.com">
                        <input type="hidden" name="password" value="password">
                        <button type="submit" class="w-full py-3 rounded-full bg-[#9a3845] hover:bg-[#852c38] text-white font-bold text-xs uppercase tracking-widest shadow-sm transition flex items-center justify-center gap-1.5 cursor-pointer">
                            Enter Agency Portal
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                        </button>
                    </form>
                </div>

                <!-- Farmer Portal -->
                <div class="bg-white rounded-2xl border border-slate-100 p-8 flex flex-col justify-between hover:shadow-lg transition-all duration-300">
                    <div class="space-y-6">
                        <span class="text-xs font-bold uppercase tracking-widest text-slate-400 subtitle-tracking">02 / BENEFICIARY</span>
                        <h4 class="font-extrabold text-xl text-slate-900">Farmer Portal</h4>
                        <p class="text-xs text-slate-500 leading-relaxed font-light">
                            Configure crop fields, select competitive underwriting policies, request damage audits, and track live payouts.
                        </p>
                        <div class="bg-slate-50 rounded-xl p-4 text-xs space-y-1.5 font-mono text-slate-500 border border-slate-100">
                            <p><strong class="text-slate-700">Email:</strong> farmer@admin.com</p>
                            <p><strong class="text-slate-700">Pass:</strong> password</p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('login') }}" class="mt-8">
                        @csrf
                        <input type="hidden" name="email" value="farmer@admin.com">
                        <input type="hidden" name="password" value="password">
                        <button type="submit" class="w-full py-3 rounded-full bg-[#9a3845] hover:bg-[#852c38] text-white font-bold text-xs uppercase tracking-widest shadow-sm transition flex items-center justify-center gap-1.5 cursor-pointer">
                            Enter Farmer Portal
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                        </button>
                    </form>
                </div>

                <!-- Admin Portal -->
                <div class="bg-white rounded-2xl border border-slate-100 p-8 flex flex-col justify-between hover:shadow-lg transition-all duration-300">
                    <div class="space-y-6">
                        <span class="text-xs font-bold uppercase tracking-widest text-slate-400 subtitle-tracking">03 / CONTROL</span>
                        <h4 class="font-extrabold text-xl text-slate-900">Administrator</h4>
                        <p class="text-xs text-slate-500 leading-relaxed font-light">
                            Oversee ecosystem participants, run central compliance audits, review financial metrics, and manage databases.
                        </p>
                        <div class="bg-slate-50 rounded-xl p-4 text-xs space-y-1.5 font-mono text-slate-500 border border-slate-100">
                            <p><strong class="text-slate-700">Email:</strong> admin@admin.com</p>
                            <p><strong class="text-slate-700">Pass:</strong> password</p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('login') }}" class="mt-8">
                        @csrf
                        <input type="hidden" name="email" value="admin@admin.com">
                        <input type="hidden" name="password" value="password">
                        <button type="submit" class="w-full py-3 rounded-full bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs uppercase tracking-widest shadow-sm transition flex items-center justify-center gap-1.5 cursor-pointer">
                            Enter Admin Portal
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Details Section -->
    <div class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-6 sm:px-12">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-[#9a3845] subtitle-tracking">DIGITIZED WORKFLOW</span>
                    <h3 class="text-3xl font-extrabold text-slate-950 mt-3 tracking-tight">Parametric operations built for agricultural trust.</h3>
                    <p class="text-slate-600 mt-6 leading-relaxed font-light text-sm">
                        We solve the core challenges of traditional farming insurance: excessive manual surveying times, paperwork disputes, and opaque payout timelines. By introducing a direct digital underwriting relationship, data checks are conducted automatically and claim evaluations are locked transparently in the database logs.
                    </p>
                </div>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-8">
                    <div>
                        <h4 class="font-extrabold text-lg text-slate-900">01 / Dynamic Plans</h4>
                        <p class="text-xs text-slate-500 leading-relaxed font-light mt-2">
                            Underwriters design plans dynamically adjusting premium limits for crops by geographical parameters.
                        </p>
                    </div>
                    <div>
                        <h4 class="font-extrabold text-lg text-slate-900">02 / Audited Claims</h4>
                        <p class="text-xs text-slate-500 leading-relaxed font-light mt-2">
                            Every crop loss event undergoes step-by-step verification, keeping underwriters and farmers in perfect alignment.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Corporate Minimalist Footer -->
    <footer class="bg-[#0f1115] text-slate-400 py-16">
        <div class="max-w-7xl mx-auto px-6 sm:px-12 flex flex-col md:flex-row justify-between items-center gap-8 text-xs">
            <div class="flex items-center gap-2">
                <span class="font-extrabold text-xl text-white tracking-tighter">
                    AgriShield<span class="inline-block w-2 h-2 rounded-full bg-[#9a3845] ml-1"></span>
                </span>
            </div>
            <p>&copy; {{ date('Y') }} AgriShield Risk Management Systems. Structured under clean institutional parameters.</p>
        </div>
    </footer>
</body>
</html>

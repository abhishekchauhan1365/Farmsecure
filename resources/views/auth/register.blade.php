<x-guest-layout>

    <h1 class="form-title">Create your<br>Account</h1>
    <p class="form-subtitle">Join AgriShield — secure your agricultural investments</p>

    <p class="switch-line">
        Already have an account? <a href="{{ route('login') }}">Sign in here</a>
    </p>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        {{-- Name --}}
        <div class="field-block">
            <label class="field-label" for="name">Full Name</label>
            <div class="field-wrap">
                <div class="field-icon-box">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <input id="name" class="field-input" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="John Doe"/>
            </div>
            @error('name')
                <div class="field-error">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width:11px;height:11px;flex-shrink:0;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ $message }}
                </div>
            @enderror
        </div>

        {{-- Email --}}
        <div class="field-block">
            <label class="field-label" for="email">Email Address</label>
            <div class="field-wrap">
                <div class="field-icon-box">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <input id="email" class="field-input" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" placeholder="name@company.com"/>
            </div>
            @error('email')
                <div class="field-error">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width:11px;height:11px;flex-shrink:0;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ $message }}
                </div>
            @enderror
        </div>

        {{-- Role --}}
        <div class="field-block">
            <label class="field-label" for="role">Register As</label>
            <div class="field-wrap">
                <div class="field-icon-box">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <select id="role" name="role" required class="field-input">
                    <option value="" disabled {{ old('role') ? '' : 'selected' }}>Select your role…</option>
                    <option value="farmer"   {{ old('role') === 'farmer'   ? 'selected' : '' }}>🌾 Farmer</option>
                    <option value="proposer" {{ old('role') === 'proposer' ? 'selected' : '' }}>🏢 Insurance Provider</option>
                </select>
            </div>
            @error('role')
                <div class="field-error">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width:11px;height:11px;flex-shrink:0;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ $message }}
                </div>
            @enderror
        </div>

        {{-- Password --}}
        <div class="field-block">
            <label class="field-label" for="password">Password</label>
            <div class="field-wrap">
                <div class="field-icon-box">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                </div>
                <input id="password" class="field-input" type="password" name="password" required autocomplete="new-password" placeholder="Min. 8 characters"/>
            </div>
            @error('password')
                <div class="field-error">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width:11px;height:11px;flex-shrink:0;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ $message }}
                </div>
            @enderror
            <div class="pwd-hints">
                <span class="hint"><span class="hint-dot"></span>8+ chars</span>
                <span class="hint"><span class="hint-dot"></span>Number or symbol</span>
                <span class="hint"><span class="hint-dot"></span>Upper &amp; lowercase</span>
            </div>
        </div>

        {{-- Confirm Password --}}
        <div class="field-block">
            <label class="field-label" for="password_confirmation">Confirm Password</label>
            <div class="field-wrap">
                <div class="field-icon-box">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <input id="password_confirmation" class="field-input" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Re-enter your password"/>
            </div>
            @error('password_confirmation')
                <div class="field-error">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width:11px;height:11px;flex-shrink:0;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ $message }}
                </div>
            @enderror
        </div>

        {{-- Submit --}}
        <button type="submit" class="submit-btn" style="margin-top: 1.1rem;">
            Create Account
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
            </svg>
        </button>

        <p style="font-size:0.66rem;color:#94a3b8;margin-top:0.8rem;text-align:center;line-height:1.5;">
            By signing up, you agree to our
            <a href="#" style="color:#9a3845;font-weight:600;text-decoration:none;">Terms</a>
            &amp; <a href="#" style="color:#9a3845;font-weight:600;text-decoration:none;">Privacy Policy</a>.
        </p>

    </form>

</x-guest-layout>

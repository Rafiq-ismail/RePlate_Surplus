<x-layouts::auth>
    <style>
        * {
            box-sizing: border-box;
        }

        .rp-login-shell {
            display: grid !important;
            grid-template-columns: minmax(0, 1.02fr) minmax(0, .98fr);
            width: 100%;
            min-height: 100vh;
            background: #10100f;
            color: white;
        }

        .rp-visual {
            position: relative;
            display: flex;
            min-width: 0;
            min-height: 100vh;
            padding: 22px;
        }

        .rp-visual-inner {
            position: relative;
            display: flex;
            flex: 1;
            flex-direction: column;
            justify-content: space-between;
            min-height: calc(100vh - 44px);
            overflow: hidden;
            padding: 42px;
            border-radius: 30px 30px 100px 30px;
            isolation: isolate;
            background: #292019;
        }

        .rp-visual-inner::before {
            content: "";
            position: absolute;
            inset: 0;
            z-index: -2;
            background-image: url("{{ asset('images/food-bg.png') }}");
            background-size: cover;
            background-position: center;
            transform: scale(1.02);
        }

        .rp-visual-inner::after {
            content: "";
            position: absolute;
            inset: 0;
            z-index: -1;
            background:
                linear-gradient(90deg, rgba(15,12,9,.78), rgba(15,12,9,.12)),
                linear-gradient(0deg, rgba(15,12,9,.85), transparent 70%);
        }

        .rp-brand {
            display: flex;
            align-items: center;
            gap: 13px;
            width: fit-content;
            text-decoration: none;
            color: white;
        }

        .rp-brand-icon {
            display: flex;
            width: 48px;
            height: 48px;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(255,255,255,.25);
            border-radius: 15px;
            background: rgba(255,255,255,.12);
            color: #ffc16b;
            backdrop-filter: blur(12px);
        }

        .rp-brand-name {
            font-size: 25px;
            font-weight: 900;
            letter-spacing: -1px;
        }

        .rp-brand-subtitle {
            margin-top: 2px;
            color: rgba(255,255,255,.7);
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 3px;
            text-transform: uppercase;
        }

        .rp-hero-copy {
            max-width: 540px;
            margin-top: auto;
            margin-bottom: auto;
            padding-top: 70px;
            padding-bottom: 55px;
        }

        .rp-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 25px;
            padding: 10px 15px;
            border: 1px solid rgba(255,193,107,.4);
            border-radius: 30px;
            background: rgba(0,0,0,.28);
            color: #ffe0b0;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
            backdrop-filter: blur(10px);
        }

        .rp-eyebrow-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #ffbd63;
            box-shadow: 0 0 10px #ffbd63;
        }

        .rp-hero-title {
            max-width: 530px;
            margin: 0;
            color: white;
            font-size: clamp(40px, 4vw, 65px);
            font-weight: 900;
            line-height: 1.08;
            letter-spacing: -2.5px;
        }

        .rp-hero-highlight {
            display: block;
            margin-top: 8px;
            color: #ffbd63;
        }

        .rp-hero-description {
            max-width: 420px;
            margin-top: 24px;
            color: rgba(255,255,255,.78);
            font-size: 15px;
            line-height: 1.8;
        }

        .rp-features {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 30px;
        }

        .rp-feature {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 12px 15px;
            border: 1px solid rgba(255,255,255,.2);
            border-radius: 12px;
            background: rgba(0,0,0,.25);
            color: white;
            font-size: 11px;
            font-weight: 700;
            backdrop-filter: blur(10px);
        }

        .rp-feature-icon {
            font-size: 16px;
        }

        .rp-visual-footer {
            color: rgba(255,255,255,.58);
            font-size: 11px;
        }

        .rp-form-panel {
            position: relative;
            display: flex;
            min-width: 0;
            min-height: 100vh;
            align-items: center;
            justify-content: center;
            padding: 55px 45px;
            overflow: hidden;
            background:
                radial-gradient(ellipse at 85% 10%, rgba(245,166,35,.07), transparent 35%),
                radial-gradient(ellipse at 10% 90%, rgba(245,166,35,.04), transparent 35%),
                #10100f;
        }

        .rp-form-content {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 430px;
            margin: auto;
        }

        .rp-mobile-brand {
            display: none;
        }

        .rp-form-eyebrow {
            margin-bottom: 12px;
            color: #ffbd63;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 3px;
            text-transform: uppercase;
        }

        .rp-form-title {
            margin: 0;
            color: white;
            font-size: 48px;
            font-weight: 900;
            line-height: 1.1;
            letter-spacing: -2px;
        }

        .rp-form-description {
            margin-top: 15px;
            margin-bottom: 30px;
            color: rgba(255,255,255,.52);
            font-size: 13px;
            line-height: 1.8;
        }

        .rp-passkey {
            width: 100%;
            margin-bottom: 24px;
        }

        .rp-passkey button {
            width: 100% !important;
            min-height: 48px;
            border-radius: 11px !important;
        }

        .rp-field {
            margin-bottom: 21px;
        }

        .rp-label-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 9px;
        }

        .rp-label {
            color: rgba(255,255,255,.85);
            font-size: 12px;
            font-weight: 750;
        }

        .rp-input {
            display: block;
            width: 100%;
            height: 51px;
            padding: 0 15px;
            border: 1px solid rgba(255,255,255,.13);
            border-radius: 11px;
            outline: none;
            background: #1b1b19;
            color: white;
            font-size: 13px;
            transition: border-color .2s, box-shadow .2s;
        }

        .rp-input::placeholder {
            color: #77736d;
        }

        .rp-input:focus {
            border-color: #e9a23b;
            box-shadow: 0 0 0 3px rgba(245,166,35,.12);
        }

        .rp-forgot {
            color: #ffbd63;
            font-size: 11px;
            font-weight: 700;
            text-decoration: none;
        }

        .rp-forgot:hover,
        .rp-register-link:hover {
            color: #ffe0b0;
        }

        .rp-error {
            margin-top: 7px;
            color: #ff8989;
            font-size: 11px;
        }

        .rp-remember-row {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 2px 0 24px;
        }

        .rp-remember {
            width: 16px;
            height: 16px;
            accent-color: #f5a623;
            cursor: pointer;
        }

        .rp-remember-label {
            color: rgba(255,255,255,.65);
            font-size: 12px;
            cursor: pointer;
        }

        .rp-submit {
            display: flex;
            width: 100%;
            height: 52px;
            align-items: center;
            justify-content: center;
            border: 0;
            border-radius: 11px;
            background: linear-gradient(110deg, #ffd18a, #f5a623 60%, #df791c);
            color: #211609;
            font-size: 13px;
            font-weight: 900;
            letter-spacing: .5px;
            cursor: pointer;
            box-shadow: 0 8px 24px rgba(245,166,35,.15);
            transition: .2s ease;
        }

        .rp-submit:hover {
            transform: translateY(-2px);
            filter: brightness(1.06);
            box-shadow: 0 12px 28px rgba(245,166,35,.25);
        }

        .rp-register {
            margin-top: 25px;
            color: rgba(255,255,255,.5);
            font-size: 12px;
            text-align: center;
        }

        .rp-register-link {
            color: #ffbd63;
            font-weight: 800;
            text-decoration: none;
        }

        .rp-form-footer {
            margin-top: 42px;
            padding-top: 20px;
            border-top: 1px solid rgba(255,255,255,.1);
            color: rgba(255,255,255,.35);
            font-size: 10px;
            line-height: 1.7;
            text-align: center;
        }

        @media (max-width: 950px) {
            .rp-login-shell {
                grid-template-columns: 1fr;
            }

            .rp-visual {
                display: none !important;
            }

            .rp-form-panel {
                min-height: 100vh;
                padding: 45px 25px;
            }

            .rp-form-content {
                max-width: 440px;
            }

            .rp-mobile-brand {
                display: flex;
                align-items: center;
                gap: 12px;
                margin-bottom: 55px;
                text-decoration: none;
                color: white;
            }
        }

        @media (max-width: 480px) {
            .rp-form-panel {
                padding: 35px 22px;
            }

            .rp-form-title {
                font-size: 40px;
            }

            .rp-mobile-brand {
                margin-bottom: 45px;
            }
        }
    </style>

    <main class="rp-login-shell">

        <section class="rp-visual">
            <div class="rp-visual-inner">

                <a href="{{ route('home') }}" class="rp-brand">
                    <div class="rp-brand-icon">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 21c-4.5-2.5-7-6-7-10a7 7 0 0 1 14 0c0 4-2.5 7.5-7 10Z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 17c0-4 1.5-7 5-9"/>
                        </svg>
                    </div>
                    <div>
                        <div class="rp-brand-name">Re<span style="color:#ffbd63">Plate</span></div>
                        <div class="rp-brand-subtitle">Food Marketplace</div>
                    </div>
                </a>

                <div class="rp-hero-copy">
                    <div class="rp-eyebrow">
                        <span class="rp-eyebrow-dot"></span>
                        Good food. Better future.
                    </div>

                    <h1 class="rp-hero-title">
                        Good food deserves
                        <span class="rp-hero-highlight">a second chance.</span>
                    </h1>

                    <p class="rp-hero-description">
                        Discover delicious food, save more money and help reduce food waste with RePlate.
                    </p>

                    <div class="rp-features">
                        <div class="rp-feature">
                            <span class="rp-feature-icon">♻️</span>
                            Reduce Waste
                        </div>
                        <div class="rp-feature">
                            <span class="rp-feature-icon">💰</span>
                            Save Money
                        </div>
                        <div class="rp-feature">
                            <span class="rp-feature-icon">🍽️</span>
                            Enjoy More
                        </div>
                    </div>
                </div>

                <div class="rp-visual-footer">
                    © {{ date('Y') }} RePlate. Making every meal matter.
                </div>

            </div>
        </section>


        <section class="rp-form-panel">
            <div class="rp-form-content">

                <a href="{{ route('home') }}" class="rp-mobile-brand">
                    <div class="rp-brand-icon">
                        <svg width="25" height="25" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 21c-4.5-2.5-7-6-7-10a7 7 0 0 1 14 0c0 4-2.5 7.5-7 10Z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 17c0-4 1.5-7 5-9"/>
                        </svg>
                    </div>
                    <div>
                        <div class="rp-brand-name">Re<span style="color:#ffbd63">Plate</span></div>
                        <div class="rp-brand-subtitle">Food Marketplace</div>
                    </div>
                </a>

                <div class="rp-form-eyebrow">Welcome back</div>

                <h2 class="rp-form-title">
                    Sign in<span style="color:#ffbd63">.</span>
                </h2>

                <p class="rp-form-description">
                    Welcome back! Sign in to discover great food and amazing deals.
                </p>

                <x-auth-session-status class="mb-5" :status="session('status')" />

                <div class="rp-passkey">
                    <x-passkey-verify />
                </div>

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="rp-field">
                        <div class="rp-label-row">
                            <label for="email" class="rp-label">Email Address</label>
                        </div>

                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="email"
                            placeholder="you@example.com"
                            class="rp-input"
                        >

                        @error('email')
                            <p class="rp-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="rp-field">
                        <div class="rp-label-row">
                            <label for="password" class="rp-label">Password</label>

                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" wire:navigate class="rp-forgot">
                                    Forgot password?
                                </a>
                            @endif
                        </div>

                        <input
                            id="password"
                            name="password"
                            type="password"
                            required
                            autocomplete="current-password"
                            placeholder="Enter your password"
                            class="rp-input"
                        >

                        @error('password')
                            <p class="rp-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="rp-remember-row">
                        <input
                            id="remember"
                            name="remember"
                            type="checkbox"
                            value="1"
                            {{ old('remember') ? 'checked' : '' }}
                            class="rp-remember"
                        >
                        <label for="remember" class="rp-remember-label">
                            Remember me
                        </label>
                    </div>

                    <button type="submit" class="rp-submit">
                        Sign In
                    </button>
                </form>

                @if (Route::has('register'))
                    <div class="rp-register">
                        Don't have an account?
                        <a href="{{ route('register') }}" wire:navigate class="rp-register-link">
                            Create account
                        </a>
                    </div>
                @endif

                <div class="rp-form-footer">
                    © {{ date('Y') }} RePlate · Good food deserves a second chance.
                </div>

            </div>
        </section>

    </main>
</x-layouts::auth>

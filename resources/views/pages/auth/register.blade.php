<x-layouts::auth :title="__('Register')">

    <style>
        * {
            box-sizing: border-box;
        }

        .rp-register-shell {
            display: grid !important;
            grid-template-columns: minmax(0, 1.02fr) minmax(0, .98fr);
            width: 100%;
            min-height: 100vh;
            background: #10100f;
            color: white;
        }

        .rp-register-visual {
            position: relative;
            display: flex;
            min-width: 0;
            min-height: 100vh;
            padding: 22px;
        }

        .rp-register-visual-inner {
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

        .rp-register-visual-inner::before {
            content: "";
            position: absolute;
            inset: 0;
            z-index: -2;
            background-image: url("{{ asset('images/food-bg.png') }}");
            background-size: cover;
            background-position: center;
        }

        .rp-register-visual-inner::after {
            content: "";
            position: absolute;
            inset: 0;
            z-index: -1;
            background:
                linear-gradient(90deg, rgba(15,12,9,.78), rgba(15,12,9,.12)),
                linear-gradient(0deg, rgba(15,12,9,.85), transparent 70%);
        }

        .rp-register-brand {
            display: flex;
            align-items: center;
            gap: 13px;
            width: fit-content;
            color: white;
            text-decoration: none;
        }

        .rp-register-brand-icon {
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

        .rp-register-brand-name {
            font-size: 25px;
            font-weight: 900;
            letter-spacing: -1px;
        }

        .rp-register-brand-subtitle {
            margin-top: 2px;
            color: rgba(255,255,255,.7);
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 3px;
            text-transform: uppercase;
        }

        .rp-register-hero {
            max-width: 540px;
            margin-top: auto;
            margin-bottom: auto;
            padding-top: 70px;
            padding-bottom: 55px;
        }

        .rp-register-eyebrow {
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

        .rp-register-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #ffbd63;
            box-shadow: 0 0 10px #ffbd63;
        }

        .rp-register-hero-title {
            margin: 0;
            color: white;
            font-size: clamp(40px, 4vw, 65px);
            font-weight: 900;
            line-height: 1.08;
            letter-spacing: -2.5px;
        }

        .rp-register-hero-highlight {
            display: block;
            margin-top: 8px;
            color: #ffbd63;
        }

        .rp-register-hero-description {
            max-width: 420px;
            margin-top: 24px;
            color: rgba(255,255,255,.78);
            font-size: 15px;
            line-height: 1.8;
        }

        .rp-register-features {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 30px;
        }

        .rp-register-feature {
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

        .rp-register-visual-footer {
            color: rgba(255,255,255,.58);
            font-size: 11px;
        }

        .rp-register-panel {
            position: relative;
            display: flex;
            min-width: 0;
            min-height: 100vh;
            align-items: center;
            justify-content: center;
            padding: 45px;
            overflow: hidden;
            background:
                radial-gradient(ellipse at 85% 10%, rgba(245,166,35,.07), transparent 35%),
                radial-gradient(ellipse at 10% 90%, rgba(245,166,35,.04), transparent 35%),
                #10100f;
        }

        .rp-register-content {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 430px;
            margin: auto;
        }

        .rp-register-mobile-brand {
            display: none;
        }

        .rp-register-form-eyebrow {
            margin-bottom: 12px;
            color: #ffbd63;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 3px;
            text-transform: uppercase;
        }

        .rp-register-form-title {
            margin: 0;
            color: white;
            font-size: 45px;
            font-weight: 900;
            line-height: 1.1;
            letter-spacing: -2px;
        }

        .rp-register-form-description {
            margin-top: 13px;
            margin-bottom: 27px;
            color: rgba(255,255,255,.52);
            font-size: 13px;
            line-height: 1.8;
        }

        .rp-register-field {
            margin-bottom: 17px;
        }

        .rp-register-label {
            display: block;
            margin-bottom: 9px;
            color: rgba(255,255,255,.85);
            font-size: 12px;
            font-weight: 750;
        }

        .rp-register-input-wrap {
            position: relative;
        }

        .rp-register-input {
            display: block;
            width: 100%;
            height: 49px;
            padding: 0 15px;
            border: 1px solid rgba(255,255,255,.13);
            border-radius: 11px;
            outline: none;
            background: #1b1b19;
            color: white;
            font-size: 13px;
            transition: border-color .2s, box-shadow .2s;
        }

        .rp-register-input::placeholder {
            color: #77736d;
        }

        .rp-register-input:focus {
            border-color: #e9a23b;
            box-shadow: 0 0 0 3px rgba(245,166,35,.12);
        }

        .rp-register-input.has-toggle {
            padding-right: 48px;
        }

        .rp-register-toggle {
            position: absolute;
            top: 50%;
            right: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 25px;
            height: 25px;
            transform: translateY(-50%);
            border: 0;
            background: transparent;
            color: #a9a39a;
            cursor: pointer;
        }

        .rp-register-toggle:hover {
            color: #ffbd63;
        }

        .rp-register-error {
            margin-top: 7px;
            color: #ff8989;
            font-size: 11px;
        }

        .rp-register-submit {
            display: flex;
            width: 100%;
            height: 52px;
            align-items: center;
            justify-content: center;
            margin-top: 24px;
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

        .rp-register-submit:hover {
            transform: translateY(-2px);
            filter: brightness(1.06);
            box-shadow: 0 12px 28px rgba(245,166,35,.25);
        }

        .rp-register-login {
            margin-top: 24px;
            color: rgba(255,255,255,.5);
            font-size: 12px;
            text-align: center;
        }

        .rp-register-login a {
            color: #ffbd63;
            font-weight: 800;
            text-decoration: none;
        }

        .rp-register-login a:hover {
            color: #ffe0b0;
        }

        .rp-register-footer {
            margin-top: 32px;
            padding-top: 18px;
            border-top: 1px solid rgba(255,255,255,.1);
            color: rgba(255,255,255,.35);
            font-size: 10px;
            line-height: 1.7;
            text-align: center;
        }

        @media (max-width: 950px) {
            .rp-register-shell {
                grid-template-columns: 1fr;
            }

            .rp-register-visual {
                display: none !important;
            }

            .rp-register-panel {
                min-height: 100vh;
                padding: 40px 25px;
            }

            .rp-register-content {
                max-width: 440px;
            }

            .rp-register-mobile-brand {
                display: flex;
                align-items: center;
                gap: 12px;
                margin-bottom: 45px;
                color: white;
                text-decoration: none;
            }
        }

        @media (max-width: 480px) {
            .rp-register-panel {
                padding: 30px 22px;
            }

            .rp-register-form-title {
                font-size: 39px;
            }

            .rp-register-mobile-brand {
                margin-bottom: 35px;
            }
        }
    </style>

    <main class="rp-register-shell">

        <section class="rp-register-visual">
            <div class="rp-register-visual-inner">

                <a href="{{ route('home') }}" class="rp-register-brand">
                    <div class="rp-register-brand-icon">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 21c-4.5-2.5-7-6-7-10a7 7 0 0 1 14 0c0 4-2.5 7.5-7 10Z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 17c0-4 1.5-7 5-9"/>
                        </svg>
                    </div>

                    <div>
                        <div class="rp-register-brand-name">
                            Re<span style="color:#ffbd63">Plate</span>
                        </div>
                        <div class="rp-register-brand-subtitle">Food Marketplace</div>
                    </div>
                </a>

                <div class="rp-register-hero">

                    <div class="rp-register-eyebrow">
                        <span class="rp-register-dot"></span>
                        Join the RePlate community
                    </div>

                    <h1 class="rp-register-hero-title">
                        Every meal
                        <span class="rp-register-hero-highlight">makes a difference.</span>
                    </h1>

                    <p class="rp-register-hero-description">
                        Create your account, discover amazing food deals and become part of a community that cares about reducing food waste.
                    </p>

                    <div class="rp-register-features">
                        <div class="rp-register-feature">
                            <span>♻️</span>
                            Reduce Waste
                        </div>

                        <div class="rp-register-feature">
                            <span>💰</span>
                            Save Money
                        </div>

                        <div class="rp-register-feature">
                            <span>🍽️</span>
                            Enjoy More
                        </div>
                    </div>

                </div>

                <div class="rp-register-visual-footer">
                    © {{ date('Y') }} RePlate. Making every meal matter.
                </div>

            </div>
        </section>

        <section class="rp-register-panel">

            <div class="rp-register-content">

                <a href="{{ route('home') }}" class="rp-register-mobile-brand">
                    <div class="rp-register-brand-icon">
                        <svg width="25" height="25" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 21c-4.5-2.5-7-6-7-10a7 7 0 0 1 14 0c0 4-2.5 7.5-7 10Z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 17c0-4 1.5-7 5-9"/>
                        </svg>
                    </div>

                    <div>
                        <div class="rp-register-brand-name">
                            Re<span style="color:#ffbd63">Plate</span>
                        </div>
                        <div class="rp-register-brand-subtitle">Food Marketplace</div>
                    </div>
                </a>

                <div class="rp-register-form-eyebrow">Get started today</div>

                <h2 class="rp-register-form-title">
                    Create account<span style="color:#ffbd63">.</span>
                </h2>

                <p class="rp-register-form-description">
                    Join RePlate and start discovering great food at amazing prices.
                </p>

                <x-auth-session-status class="mb-5" :status="session('status')" />

                <form method="POST" action="{{ route('register.store') }}">
                    @csrf

                    <div class="rp-register-field">
                        <label for="name" class="rp-register-label">
                            Full Name
                        </label>

                        <input
                            id="name"
                            name="name"
                            type="text"
                            value="{{ old('name') }}"
                            required
                            autofocus
                            autocomplete="name"
                            placeholder="Enter your full name"
                            class="rp-register-input"
                        >

                        @error('name')
                            <p class="rp-register-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="rp-register-field">
                        <label for="email" class="rp-register-label">
                            Email Address
                        </label>

                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            required
                            autocomplete="email"
                            placeholder="email@example.com"
                            class="rp-register-input"
                        >

                        @error('email')
                            <p class="rp-register-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="rp-register-field">
                        <label for="password" class="rp-register-label">
                            Password
                        </label>

                        <div class="rp-register-input-wrap">
                            <input
                                id="password"
                                name="password"
                                type="password"
                                required
                                autocomplete="new-password"
                                placeholder="Create a password"
                                passwordrules="{{ \Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString() }}"
                                class="rp-register-input has-toggle"
                            >

                            <button
                                type="button"
                                class="rp-register-toggle"
                                data-password-toggle="password"
                                aria-label="Show password"
                            >
                                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.5 12s3.5-7 9.5-7 9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7Z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                        </div>

                        @error('password')
                            <p class="rp-register-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="rp-register-field">
                        <label for="password_confirmation" class="rp-register-label">
                            Confirm Password
                        </label>

                        <div class="rp-register-input-wrap">
                            <input
                                id="password_confirmation"
                                name="password_confirmation"
                                type="password"
                                required
                                autocomplete="new-password"
                                placeholder="Re-enter your password"
                                passwordrules="{{ \Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString() }}"
                                class="rp-register-input has-toggle"
                            >

                            <button
                                type="button"
                                class="rp-register-toggle"
                                data-password-toggle="password_confirmation"
                                aria-label="Show password"
                            >
                                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.5 12s3.5-7 9.5-7 9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7Z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                        </div>

                        @error('password_confirmation')
                            <p class="rp-register-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <button
                        type="submit"
                        class="rp-register-submit"
                        data-test="register-user-button"
                    >
                        Create Account
                    </button>

                </form>

                <div class="rp-register-login">
                    Already have an account?
                    <a href="{{ route('login') }}" wire:navigate>
                        Log in
                    </a>
                </div>

                <div class="rp-register-footer">
                    © {{ date('Y') }} RePlate · Good food deserves a second chance.
                </div>

            </div>
        </section>

    </main>

    <script>
        document.querySelectorAll('[data-password-toggle]').forEach((button) => {
            button.addEventListener('click', () => {
                const inputId = button.getAttribute('data-password-toggle');
                const input = document.getElementById(inputId);

                if (!input) return;

                const isPassword = input.type === 'password';
                input.type = isPassword ? 'text' : 'password';

                button.setAttribute(
                    'aria-label',
                    isPassword ? 'Hide password' : 'Show password'
                );
            });
        });
    </script>

</x-layouts::auth>

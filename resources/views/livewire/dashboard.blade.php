@php
    $user = auth()->user();

    $isStudent = $user->isStudent();
    $isVendor = $user->isVendor();
    $isAdmin = $user->isAdmin();

    $backgroundImage = $isVendor
        ? 'images/vendor-dashboard-bg.jpg'
        : ($isAdmin
            ? 'images/admin-dashboard-bg.jpg'
            : 'images/dashboard-hero.jpg');

    $roleLabel = $isStudent
        ? 'Student Account'
        : ($isVendor ? 'Vendor Account' : 'Administrator');

    $roleHeading = $isStudent
        ? 'Discover Good Food.'
        : ($isVendor ? 'Manage Your Business.' : 'Manage RePlate.');

    $roleDescription = $isStudent
        ? 'Explore affordable surplus food, discover amazing deals and make every meal count.'
        : ($isVendor
            ? 'Manage your food listings, reach more customers and give surplus food a second chance.'
            : 'Monitor marketplace activities and help build a more sustainable food community.');

    $actions = [];

    if ($isStudent) {
        $actions = [
            [
                'number' => '01',
                'icon' => 'search',
                'title' => 'Explore Marketplace',
                'description' => 'Discover affordable surplus food and exclusive deals.',
                'button' => 'Browse Food',
                'route' => route('marketplace.index'),
            ],
            [
                'number' => '02',
                'icon' => 'clipboard',
                'title' => 'My Reservations',
                'description' => 'View and manage your food reservations.',
                'button' => 'View Reservations',
                'route' => route('student.reservations.index'),
            ],
        ];
    } elseif ($isVendor) {
        $actions = [
            [
                'number' => '01',
                'icon' => 'store',
                'title' => 'My Food Listings',
                'description' => 'Manage your available surplus food.',
                'button' => 'Manage Listings',
                'route' => route('vendor.listings.index'),
            ],
            [
                'number' => '02',
                'icon' => 'plus',
                'title' => 'Add New Food',
                'description' => 'Create a new food listing for customers.',
                'button' => 'Add Food',
                'route' => route('vendor.listings.create'),
            ],
            [
                'number' => '03',
                'icon' => 'package',
                'title' => 'Manage Pickups',
                'description' => 'Keep track of customer food pickups.',
                'button' => 'View Pickups',
                'route' => route('vendor.pickups.index'),
            ],
        ];
    } elseif ($isAdmin) {
        $actions = [
            [
                'number' => '01',
                'icon' => 'layout',
                'title' => 'Marketplace Overview',
                'description' => 'Explore the food marketplace and available listings.',
                'button' => 'View Marketplace',
                'route' => route('marketplace.index'),
            ],
        ];
    }
@endphp

<style>
    .rp-dashboard {
        min-height: 100vh;
        padding: 30px;
        background: #10100f;
        color: #fff;
    }

    .rp-dashboard-inner {
        width: 100%;
        max-width: 1500px;
        margin: 0 auto;
    }

    .rp-dashboard-hero {
        position: relative;
        display: flex;
        min-height: 390px;
        flex-direction: column;
        justify-content: space-between;
        overflow: hidden;
        padding: 38px 45px;
        border: 1px solid rgba(255,255,255,.1);
        border-radius: 28px;
        isolation: isolate;
        background: #292019;
    }

    .rp-dashboard-hero::before {
        position: absolute;
        z-index: -2;
        inset: 0;
        content: "";
        background-image: url("{{ asset($backgroundImage) }}");
        background-size: cover;
        background-position: center;
        transform: scale(1.02);
    }

    .rp-dashboard-hero::after {
        position: absolute;
        z-index: -1;
        inset: 0;
        content: "";
        background:
            linear-gradient(90deg, rgba(12,11,9,.91) 0%, rgba(12,11,9,.65) 48%, rgba(12,11,9,.12) 100%),
            linear-gradient(0deg, rgba(12,11,9,.65), transparent 65%);
    }

    .rp-dashboard-brand {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .rp-dashboard-brand-icon {
        display: flex;
        width: 45px;
        height: 45px;
        align-items: center;
        justify-content: center;
        border: 1px solid rgba(255,255,255,.25);
        border-radius: 14px;
        background: rgba(255,255,255,.12);
        color: #ffc16b;
        backdrop-filter: blur(12px);
    }

    .rp-dashboard-brand-name {
        font-size: 23px;
        font-weight: 900;
        letter-spacing: -1px;
    }

    .rp-dashboard-brand-subtitle {
        color: rgba(255,255,255,.65);
        font-size: 9px;
        font-weight: 700;
        letter-spacing: 2.5px;
        text-transform: uppercase;
    }

    .rp-dashboard-hero-content {
        max-width: 650px;
        margin-top: 45px;
        margin-bottom: 20px;
    }

    .rp-dashboard-role {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 14px;
        border: 1px solid rgba(255,193,107,.4);
        border-radius: 30px;
        background: rgba(0,0,0,.3);
        color: #ffdcaa;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.7px;
        text-transform: uppercase;
        backdrop-filter: blur(10px);
    }

    .rp-dashboard-role-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #ffbd63;
        box-shadow: 0 0 9px #ffbd63;
    }

    .rp-dashboard-welcome {
        margin: 20px 0 0;
        color: white;
        font-size: clamp(30px, 4vw, 50px);
        font-weight: 900;
        line-height: 1.15;
        letter-spacing: -1.8px;
    }

    .rp-dashboard-welcome span {
        color: #ffbd63;
    }

    .rp-dashboard-hero-description {
        max-width: 520px;
        margin-top: 14px;
        color: rgba(255,255,255,.75);
        font-size: 14px;
        line-height: 1.8;
    }

    .rp-dashboard-hero-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        color: rgba(255,255,255,.55);
        font-size: 11px;
    }

    .rp-dashboard-section {
        margin-top: 38px;
    }

    .rp-dashboard-section-heading {
        display: flex;
        align-items: end;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 20px;
    }

    .rp-dashboard-section-eyebrow {
        margin-bottom: 7px;
        color: #ffbd63;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 2.5px;
        text-transform: uppercase;
    }

    .rp-dashboard-section-title {
        margin: 0;
        color: #fff;
        font-size: 25px;
        font-weight: 850;
        letter-spacing: -.7px;
    }

    .rp-dashboard-section-subtitle {
        margin-top: 7px;
        color: #88847d;
        font-size: 12px;
    }

    .rp-dashboard-cards {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
    }

    .rp-dashboard-card {
        position: relative;
        display: flex;
        min-width: 0;
        min-height: 235px;
        flex-direction: column;
        padding: 24px;
        overflow: hidden;
        border: 1px solid rgba(255,255,255,.09);
        border-radius: 19px;
        background: linear-gradient(145deg, #20201d, #171715);
        transition: transform .25s ease, border-color .25s ease, background .25s ease;
    }

    .rp-dashboard-card:hover {
        transform: translateY(-5px);
        border-color: rgba(245,166,35,.4);
        background: linear-gradient(145deg, #29241c, #191816);
    }

    .rp-dashboard-card-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .rp-dashboard-card-icon {
        display: flex;
        width: 48px;
        height: 48px;
        align-items: center;
        justify-content: center;
        border: 1px solid rgba(245,166,35,.25);
        border-radius: 14px;
        background: rgba(245,166,35,.1);
        color: #ffbd63;
    }

    .rp-dashboard-card-number {
        color: rgba(255,255,255,.23);
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 1px;
    }

    .rp-dashboard-card-title {
        margin-top: 24px;
        color: white;
        font-size: 17px;
        font-weight: 800;
    }

    .rp-dashboard-card-description {
        margin-top: 8px;
        color: #929087;
        font-size: 12px;
        line-height: 1.7;
    }

    .rp-dashboard-card-link {
        display: inline-flex;
        width: fit-content;
        align-items: center;
        justify-content: center;
        margin-top: auto;
        padding: 11px 16px;
        border: 1px solid rgba(245,166,35,.3);
        border-radius: 9px;
        background: rgba(245,166,35,.1);
        color: #ffbd63;
        font-size: 11px;
        font-weight: 800;
        text-decoration: none;
        transition: .2s ease;
    }

    .rp-dashboard-card-link:hover {
        border-color: #f5a623;
        background: #f5a623;
        color: #211609;
    }

    .rp-dashboard-bottom {
        margin-top: 38px;
        padding: 20px 0 5px;
        border-top: 1px solid rgba(255,255,255,.08);
        color: #68665f;
        font-size: 10px;
        text-align: center;
    }

    /* RESPONSIVE */
    @media (max-width: 900px) {
        .rp-dashboard-cards {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .rp-dashboard {
            padding: 15px;
        }

        .rp-dashboard-hero {
            min-height: 390px;
            padding: 25px;
            border-radius: 20px;
        }

        .rp-dashboard-hero::after {
            background:
                linear-gradient(90deg, rgba(12,11,9,.85), rgba(12,11,9,.35)),
                linear-gradient(0deg, rgba(12,11,9,.7), transparent 80%);
        }

        .rp-dashboard-hero-content {
            margin-top: 50px;
        }

        .rp-dashboard-welcome {
            font-size: 34px;
        }

        .rp-dashboard-hero-description {
            font-size: 12px;
        }

        .rp-dashboard-hero-footer {
            align-items: start;
            flex-direction: column;
        }

        .rp-dashboard-cards {
            grid-template-columns: 1fr;
        }

        .rp-dashboard-section-title {
            font-size: 22px;
        }

        .rp-dashboard-card {
            min-height: 220px;
        }
    }
</style>

<div class="rp-dashboard">
    <div class="rp-dashboard-inner">

        <section class="rp-dashboard-hero">

            <div class="rp-dashboard-brand">
                <div class="rp-dashboard-brand-icon">
                    <svg width="25" height="25" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21c-4.5-2.5-7-6-7-10a7 7 0 0 1 14 0c0 4-2.5 7.5-7 10Z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 17c0-4 1.5-7 5-9"/>
                    </svg>
                </div>

                <div>
                    <div class="rp-dashboard-brand-name">
                        Re<span style="color:#ffbd63">Plate</span>
                    </div>
                    <div class="rp-dashboard-brand-subtitle">
                        Food Marketplace
                    </div>
                </div>
            </div>

            <div class="rp-dashboard-hero-content">

                <div class="rp-dashboard-role">
                    <span class="rp-dashboard-role-dot"></span>
                    {{ $roleLabel }}
                </div>

                <h1 class="rp-dashboard-welcome">
                    Welcome,
                    <span>{{ $user->name }}!</span>
                    <br>
                    {{ $roleHeading }}
                </h1>

                <p class="rp-dashboard-hero-description">
                    {{ $roleDescription }}
                </p>

            </div>

            <div class="rp-dashboard-hero-footer">
                <span>GOOD FOOD. BETTER FUTURE.</span>
                <span>© {{ date('Y') }} RePlate</span>
            </div>

        </section>

        <section class="rp-dashboard-section">

            <div class="rp-dashboard-section-heading">
                <div>
                    <div class="rp-dashboard-section-eyebrow">
                        Your workspace
                    </div>

                    <h2 class="rp-dashboard-section-title">
                        {{ $isAdmin ? 'Administration' : 'Quick Actions' }}
                    </h2>

                    <p class="rp-dashboard-section-subtitle">
                        Choose what you would like to do today.
                    </p>
                </div>
            </div>


            <div class="rp-dashboard-cards">

                @foreach ($actions as $action)

                    <article class="rp-dashboard-card">

                        <div class="rp-dashboard-card-top">

                            <div class="rp-dashboard-card-icon">

                                @if ($action['icon'] === 'search')
                                    <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <circle cx="10.8" cy="10.8" r="6.8"/>
                                        <path stroke-linecap="round" d="m16 16 5 5"/>
                                    </svg>

                                @elseif ($action['icon'] === 'clipboard')
                                    <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <rect x="5" y="4" width="14" height="17" rx="2"/>
                                        <path stroke-linecap="round" d="M9 4V2h6v2M9 10h6M9 14h6M9 18h3"/>
                                    </svg>

                                @elseif ($action['icon'] === 'store')
                                    <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18l-2-7H5l-2 7Z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 10v10h16V10M9 20v-6h6v6"/>
                                    </svg>

                                @elseif ($action['icon'] === 'plus')
                                    <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" d="M12 5v14M5 12h14"/>
                                    </svg>

                                @elseif ($action['icon'] === 'package')
                                    <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m12 3 9 5-9 5-9-5 9-5Z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 8v10l9 5 9-5V8M12 13v10"/>
                                    </svg>

                                @else
                                    <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <rect x="3" y="3" width="8" height="8" rx="1"/>
                                        <rect x="13" y="3" width="8" height="8" rx="1"/>
                                        <rect x="3" y="13" width="8" height="8" rx="1"/>
                                        <rect x="13" y="13" width="8" height="8" rx="1"/>
                                    </svg>
                                @endif

                            </div>

                            <span class="rp-dashboard-card-number">
                                {{ $action['number'] }}
                            </span>

                        </div>

                        <h3 class="rp-dashboard-card-title">
                            {{ $action['title'] }}
                        </h3>

                        <p class="rp-dashboard-card-description">
                            {{ $action['description'] }}
                        </p>

                        <a href="{{ $action['route'] }}" class="rp-dashboard-card-link">
                            {{ $action['button'] }}
                        </a>

                    </article>

                @endforeach

            </div>
        </section>


        <footer class="rp-dashboard-bottom">
            RePlate · Making every meal matter.
        </footer>

    </div>
</div>

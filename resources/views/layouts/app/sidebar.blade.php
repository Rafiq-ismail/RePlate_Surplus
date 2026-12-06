<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    @include('partials.head')

    <style>
        :root {
            --rp-gold: #E8B45A;
            --rp-gold-light: #F6D69A;
            --rp-bg: #151515;
            --rp-text: #F4F1EA;
            --rp-muted: #92908B;
            --rp-line: rgba(255,255,255,.075);
        }

        body {
            background: #101010 !important;
        }

        .rp-sidebar {
            background:
                radial-gradient(ellipse at 10% 0%, rgba(232,180,90,.075), transparent 36%),
                linear-gradient(180deg, #191919 0%, #141414 100%) !important;
            border-right: 1px solid var(--rp-line) !important;
            color: var(--rp-text) !important;
            box-shadow: 12px 0 45px rgba(0,0,0,.16);
        }

        .rp-brand {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 17px 10px 25px;
            text-decoration: none;
        }

        .rp-brand-icon {
            width: 45px;
            height: 45px;
            flex-shrink: 0;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(145deg, #F8D99C 0%, #D99A3D 55%, #A96C20 100%);
            color: #21170C;
            font-size: 25px;
            font-weight: 900;
            font-family: Georgia, serif;
            box-shadow:
                0 5px 20px rgba(232,180,90,.18),
                inset 0 1px 1px rgba(255,255,255,.55);
        }

        .rp-brand-name {
            color: #F7F4ED;
            font-size: 22px;
            font-weight: 850;
            letter-spacing: -.9px;
            line-height: 1.1;
        }

        .rp-brand-tagline {
            color: #A9A092;
            font-size: 9px;
            font-weight: 600;
            letter-spacing: 1.65px;
            margin-top: 5px;
        }

        .rp-section-heading {
            color: #77746D !important;
            font-size: 9px !important;
            font-weight: 800 !important;
            letter-spacing: 1.8px !important;
            text-transform: uppercase;
            padding: 13px 12px 8px !important;
        }

        .rp-sidebar a[data-flux-sidebar-item] {
            position: relative;
            color: #B5B1A9 !important;
            border-radius: 12px !important;
            margin: 4px 0 !important;
            padding-top: 11px !important;
            padding-bottom: 11px !important;
            transition: background .25s ease, color .25s ease, transform .25s ease;
        }

        .rp-sidebar a[data-flux-sidebar-item] svg {
            color: #8D8980 !important;
            transition: color .25s ease;
        }

        .rp-sidebar a[data-flux-sidebar-item]:hover {
            background: rgba(255,255,255,.045) !important;
            color: #FFFFFF !important;
            transform: translateX(2px);
        }

        .rp-sidebar a[data-flux-sidebar-item]:hover svg {
            color: var(--rp-gold-light) !important;
        }

        .rp-sidebar a[data-current],
        .rp-sidebar a[aria-current="page"] {
            background: linear-gradient(
                100deg,
                rgba(232,180,90,.17),
                rgba(232,180,90,.055)
            ) !important;
            color: var(--rp-gold-light) !important;
            font-weight: 700 !important;
            box-shadow: inset 0 0 0 1px rgba(232,180,90,.13);
        }

        .rp-sidebar a[data-current]::before,
        .rp-sidebar a[aria-current="page"]::before {
            content: "";
            position: absolute;
            left: 0;
            top: 25%;
            height: 50%;
            width: 3px;
            border-radius: 0 5px 5px 0;
            background: linear-gradient(180deg, #F6D69A, #D99A3D);
            box-shadow: 0 0 12px rgba(232,180,90,.5);
        }

        .rp-sidebar a[data-current] svg,
        .rp-sidebar a[aria-current="page"] svg {
            color: var(--rp-gold) !important;
        }

        .rp-user-area {
            border-top: 1px solid var(--rp-line);
            padding: 15px 4px 5px;
            margin-top: 15px;
            background: linear-gradient(
                180deg,
                transparent,
                rgba(232,180,90,.025)
            );
        }

        .rp-user-area [data-flux-profile] {
            border-radius: 13px;
        }

        .rp-mobile-header {
            background: rgba(23,23,23,.96) !important;
            border-bottom: 1px solid var(--rp-line) !important;
            color: white !important;
            backdrop-filter: blur(16px);
        }

        .rp-sidebar ::-webkit-scrollbar {
            width: 4px;
        }

        .rp-sidebar ::-webkit-scrollbar-thumb {
            background: rgba(232,180,90,.22);
            border-radius: 10px;
        }
    </style>
</head>

<body class="min-h-screen bg-neutral-950 antialiased">

    <flux:sidebar sticky collapsible="mobile" class="rp-sidebar">

        <flux:sidebar.header>
            <a href="{{ route('dashboard') }}" wire:navigate class="rp-brand w-full">

                <div class="flex flex-col">
                 <span class="rp-brand-name">Re<span style="color: #E8B45A;">Plate</span></span>
                 <span class="rp-brand-tagline">SAVE FOOD. SAVE FUTURE.</span>
                  </div>

            </a>

            <flux:sidebar.collapse class="lg:hidden text-white" />
        </flux:sidebar.header>

        <flux:sidebar.nav>

            <flux:sidebar.group heading="WORKSPACE" class="grid rp-section-heading">

                <flux:sidebar.item
                    icon="home"
                    :href="route('dashboard')"
                    :current="request()->routeIs('dashboard')"
                    wire:navigate>
                    Dashboard
                </flux:sidebar.item>

                <flux:sidebar.item
                    icon="building-storefront"
                    :href="route('marketplace.index')"
                    :current="request()->routeIs('marketplace.*')"
                    wire:navigate>
                    Marketplace
                </flux:sidebar.item>

            </flux:sidebar.group>

            @auth

                @if (auth()->user()->isStudent())

                    <flux:sidebar.group heading="MY ACTIVITIES" class="grid rp-section-heading">

                        <flux:sidebar.item
                            icon="shopping-bag"
                            :href="route('student.reservations.index')"
                            :current="request()->routeIs('student.reservations.*')"
                            wire:navigate>
                            My Reservations
                        </flux:sidebar.item>

                    </flux:sidebar.group>

                @endif

                @if (auth()->user()->isVendor() || auth()->user()->isAdmin())

                    <flux:sidebar.group heading="FOOD MANAGEMENT" class="grid rp-section-heading">

                        <flux:sidebar.item
                            icon="squares-2x2"
                            :href="route('vendor.listings.index')"
                            :current="request()->routeIs('vendor.listings.*')"
                            wire:navigate>
                            My Food Listings
                        </flux:sidebar.item>

                        <flux:sidebar.item
                            icon="plus-circle"
                            :href="route('vendor.listings.create')"
                            :current="request()->routeIs('vendor.listings.create')"
                            wire:navigate>
                            Add Food Item
                        </flux:sidebar.item>

                        <flux:sidebar.item
                            icon="archive-box"
                            :href="route('vendor.pickups.index')"
                            :current="request()->routeIs('vendor.pickups.*')"
                            wire:navigate>
                            Manage Pickups
                        </flux:sidebar.item>

                    </flux:sidebar.group>

                @endif

            @endauth

        </flux:sidebar.nav>

        <flux:spacer />

        @auth

            <div class="rp-user-area">

                <x-desktop-user-menu
                    class="hidden lg:block"
                    :name="auth()->user()->name" />

            </div>

        @else

            <div class="p-4 hidden lg:block">

                <flux:button
                    href="{{ route('login') }}"
                    variant="primary"
                    class="w-full"
                    wire:navigate>
                    Log in
                </flux:button>

            </div>

        @endauth

    </flux:sidebar>

    <flux:header class="rp-mobile-header lg:hidden">

        <flux:sidebar.toggle
            class="lg:hidden"
            icon="bars-2"
            inset="left" />

        <div class="flex items-center gap-2 ml-2">

            <span class="text-lg font-extrabold text-white tracking-tight">
              Re<span style="color: #E8B45A;">Plate</span>
            </span>

        </div>

        <flux:spacer />

        @auth

            <flux:dropdown position="top" align="end">

                <flux:profile
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevron-down" />

                <flux:menu>

                    <flux:menu.radio.group>

                        <div class="p-2 text-sm">

                            <div class="flex items-center gap-2">

                                <flux:avatar
                                    :name="auth()->user()->name"
                                    :initials="auth()->user()->initials()" />

                                <div class="grid flex-1 text-start">

                                    <flux:heading class="truncate">
                                        {{ auth()->user()->name }}
                                    </flux:heading>

                                    <flux:text class="truncate">
                                        {{ auth()->user()->email }}
                                    </flux:text>

                                </div>

                            </div>

                        </div>

                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.item
                        :href="route('profile.edit')"
                        icon="cog"
                        wire:navigate>
                        Settings
                    </flux:menu.item>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}">

                        @csrf

                        <flux:menu.item
                            as="button"
                            type="submit"
                            icon="arrow-right-start-on-rectangle"
                            class="w-full cursor-pointer">
                            Log out
                        </flux:menu.item>

                    </form>

                </flux:menu>

            </flux:dropdown>

        @else

            <flux:button
                href="{{ route('login') }}"
                size="sm"
                variant="primary"
                wire:navigate>
                Log in
            </flux:button>

        @endauth

    </flux:header>

    {{ $slot }}

    @persist('toast')
        <flux:toast.group>
            <flux:toast />
        </flux:toast.group>
    @endpersist

    @fluxScripts

</body>
</html>

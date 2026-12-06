<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">

<head>
    @include('partials.head')
</head>

<body class="min-h-screen bg-[#111111] antialiased">

    <main class="relative min-h-screen w-full overflow-hidden bg-[#111111]">

        <div class="pointer-events-none fixed inset-0 overflow-hidden">

            <div class="absolute -right-40 -top-40 h-96 w-96 rounded-full bg-[#F5A623]/[0.06] blur-[100px]"></div>

            <div class="absolute -bottom-40 -left-40 h-96 w-96 rounded-full bg-[#F5A623]/[0.04] blur-[100px]"></div>

        </div>

        <div class="relative z-10 flex min-h-screen w-full items-center justify-center p-0">

            <div class="w-full">

                {{ $slot }}

            </div>

        </div>

    </main>

    @persist('toast')
        <flux:toast.group>
            <flux:toast />
        </flux:toast.group>
    @endpersist

    @fluxScripts

</body>
</html>

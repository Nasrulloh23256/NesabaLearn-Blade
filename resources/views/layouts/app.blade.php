{{-- Layout utama untuk halaman aplikasi internal NesabaLearn. --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ config('app.name', 'NesabaLearn') }} - @yield('title')</title>

    {{-- Memuat aset CSS & JS utama melalui Vite. --}}    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=sora:100,200,300,400,500,600,700,800" rel="stylesheet">

    {{-- Slot untuk menyuntikkan stylesheet tambahan dari child view. --}}
    @stack('styles')
</head>
<body class="bg-[var(--color-background)] font-sans text-[var(--color-primary-dark)]">
    <div class="min-h-screen flex flex-col">
        {{-- Komponen topbar berisi informasi pengguna serta navigasi utama. --}}
        <x-app.topbar />

        <div class="flex-1 flex">
            {{-- Sidebar navigasi aplikasi. --}}
            <x-app.sidebar />

            <!-- Toast Notifications -->
            <x-app.toast position="bottom-right" />

            {{-- Area konten utama yang akan diisi oleh setiap halaman. --}}
            <main class="flex-1 p-4 pb-28 md:p-6 md:pb-28 lg:p-8 lg:pl-80 lg:pb-28 w-full">
                @yield('content')
            </main>
        </div>

        {{-- Footer aplikasi. --}}
        <x-app.footer />
    </div>

    {{-- Slot untuk menyuntikkan script tambahan dari child view. --}}
    @stack('scripts')
</body>
</html>

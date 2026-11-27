<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Admin') - Dapur Ayam Geprek</title>
    @include('layouts.admin.css')
</head>
<body class="bg-light">
    {{-- Sidebar Fixed Kiri --}}
    @include('layouts.admin.sidebar')

    {{-- Pembungkus Konten Utama (Bergeser 260px ke kanan) --}}
    <div class="main-wrapper d-flex flex-column min-vh-100" style="margin-left: 260px;">
        {{-- Header Atas --}}
        @include('layouts.admin.header')

        {{-- Konten Utama --}}
        <main class="p-4 flex-grow-1">
            <x-alert />
            @yield('content')
        </main>

        {{-- Footer Bawah --}}
        @include('layouts.admin.footer')
    </div>

    @include('layouts.admin.js')
</body>
</html>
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
    <div class="sidebar-backdrop" id="adminSidebarBackdrop"></div>

    {{-- Pembungkus Konten Utama (Bergeser 260px ke kanan) --}}
    <div class="main-wrapper d-flex flex-column min-vh-100">
        {{-- Header Atas --}}
        @include('layouts.admin.header')

        {{-- Konten Utama --}}
        <main class="admin-content flex-grow-1">
            <x-alert />
            @yield('content')
        </main>

        {{-- Footer Bawah --}}
        @include('layouts.admin.footer')
    </div>

    @include('layouts.admin.js')
</body>
</html>
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Portal Siswa') - Survei Siswa</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full font-sans text-slate-800 antialiased">
    <div class="flex min-h-screen">
        <!-- Sidebar Partial Siswa -->
        @include('layouts.partials_siswa.sidebar')

        <!-- Mobile Overlay -->
        <div id="siswa-sidebar-overlay" class="fixed inset-0 z-30 bg-slate-900/50 backdrop-blur-sm hidden lg:hidden"></div>

        <!-- Main Wrapper -->
        <div class="flex flex-1 flex-col min-w-0">
            <!-- Header Partial Siswa -->
            @include('layouts.partials_siswa.header')

            <!-- Main Content Area -->
            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                @yield('content')
            </main>

            <!-- Footer Partial Siswa -->
            @include('layouts.partials_siswa.footer')
        </div>
    </div>

    <!-- Toggle Script for Mobile Sidebar Siswa -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sidebar = document.getElementById('siswa-sidebar');
            const toggleBtn = document.getElementById('siswa-sidebar-toggle');
            const closeBtn = document.getElementById('siswa-sidebar-close');
            const overlay = document.getElementById('siswa-sidebar-overlay');

            function openSidebar() {
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('hidden');
            }

            function closeSidebar() {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('hidden');
            }

            if (toggleBtn) toggleBtn.addEventListener('click', openSidebar);
            if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
            if (overlay) overlay.addEventListener('click', closeSidebar);
        });
    </script>
</body>
</html>
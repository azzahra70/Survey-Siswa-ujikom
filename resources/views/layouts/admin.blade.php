<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-50">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin Dashboard') - Survei Siswa</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="h-full font-sans text-slate-800 antialiased">
    <div class="flex min-h-screen">
        <!-- Sidebar Partial -->
        @include('layouts.partials.sidebar')

        <!-- Mobile Overlay -->
        <div id="sidebar-overlay" class="fixed inset-0 z-30 bg-slate-900/50 backdrop-blur-sm hidden lg:hidden"></div>

        <!-- Main Wrapper -->
        <div class="flex flex-1 flex-col min-w-0">
            <!-- Header Partial -->
            @include('layouts.partials.header')

            <!-- Main Content Area -->
            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                @yield('content')
            </main>

            <!-- Footer Partial -->
            @include('layouts.partials.footer')
        </div>
    </div>

    <!-- Toggle Script for Mobile Sidebar -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const toggleBtn = document.getElementById('sidebar-toggle');
            const closeBtn = document.getElementById('sidebar-close');
            const overlay = document.getElementById('sidebar-overlay');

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

    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Script Konfirmasi Hapus Menggunakan SweetAlert2 -->
    <script>
        function confirmDelete(event, judul) {
            event.preventDefault(); // Tahan form agar tidak langsung submit

            Swal.fire({
                title: 'Hapus Survei Ini?',
                text: `Survei "${judul}" akan dihapus permanen dari sistem.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#e11d48', // Warna merah rose modern
                cancelButtonColor: '#64748b', // Warna slate lembut
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                customClass: {
                    popup: 'rounded-3xl border border-slate-100 shadow-xl',
                    confirmButton: 'rounded-2xl px-5 py-2.5 text-sm font-bold shadow-md',
                    cancelButton: 'rounded-2xl px-5 py-2.5 text-sm font-bold shadow-md'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    // Jika user klik "Ya, Hapus!", submit form-nya
                    event.target.submit();
                }
            });
        }
    </script>


</body>

</html>
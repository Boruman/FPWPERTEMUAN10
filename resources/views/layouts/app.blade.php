<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100 dark:bg-gray-900">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @if (isset($header))
                <header class="bg-white dark:bg-gray-800 shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
</html>

<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@if (session('success'))
    <script>
        Swal.fire({
            title: 'Success!',
            text: "{{ session('success') }}",
            icon: 'success',
            color: '#111827',
            iconColor: '#10B981',
            showConfirmButton: false,
            confirmButtonText: 'Oke',
            confirmButtonColor: '#10B981',
            timer: 10000,
            timerProgressBar: true,
            customClass: {
                popup: 'rounded-2xl shadow-lg backdrop-blur-lg border border-gray-200',
                title: 'text-xl font-semibold',
                htmlContainer: 'text-gray-700 text-sm'
            },
            didOpen: () => {
                // animasi progress bar jalan terus
                const b = Swal.getTimerProgressBar();
                b.style.background = '#10B981';
            },
        }).then(() => {
            window.location.href = "{{ route('product-index') }}";
        });
    </script>
@endif

@if (session('error'))
    <script>
        Swal.fire({
            title: 'error!',
            text: "{{ session('error') }}",
            icon: 'error',
            color: '#111827',
            iconColor: '#EF4444',
            showConfirmButton: true,
            confirmButtonText: 'Coba Lagi',
            confirmButtonColor: '#EF4444',
            timerProgressBar: true,
            customClass: {
                popup: 'rounded-2xl shadow-lg backdrop-blur-lg border border-gray-200',
                title: 'text-xl font-semibold',
                htmlContainer: 'text-gray-700 text-sm'
            },
        });
    </script>
@endif

<script>
    function confirmDelete(url) {
        Swal.fire({
            title: 'Yakin ingin menghapus?',
            text: "Data produk ini akan dihapus secara permanen.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#EF4444',
            cancelButtonColor: '#6B7280',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            background: 'rgba(255,255,255,0.95)',
            color: '#111827',
            iconColor: '#F87171',
            customClass: {
                popup: 'rounded-2xl shadow-lg backdrop-blur-md border border-gray-200 p-4',
                title: 'text-lg font-semibold',
                htmlContainer: 'text-gray-700 text-sm text-center'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                // Ambil form tersembunyi
                const form = document.getElementById('delete-form');
                form.action = url;
                form.submit();
            }
        });
    }
</script>




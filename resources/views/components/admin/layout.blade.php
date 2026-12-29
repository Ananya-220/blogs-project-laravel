@props(['title'])

<!DOCTYPE html>
<html lang="en">

<head>

    <base href="./">

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        {{ auth()->check() ? auth()->user()->getRoleNames()->first() . ' - ' : '' }}{{ $title }}
    </title>

    <link rel="icon" href="{{ asset('favicon.png') }}">

    <script src="{{ asset('admin/js/config.js') }}"></script>
    <script src="{{ asset('admin/js/color-modes.js') }}"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link rel="stylesheet" href="{{ asset('admin/css/vendors/simplebar/css/simplebar.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/css/examples.css') }}">
    <script src="https://code.jquery.com/jquery-4.1.0.min.js"
        integrity="sha256-hjRvPkFLO1JGZFMXGrzdpG6TlsHDyjp4PQeqLWRcMzk=" crossorigin="anonymous"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>


<body>

    <x-admin.alerts />

    <x-admin.sidebar />

    <div class="wrapper d-flex flex-column min-vh-100">

        <x-admin.navbar />

        <main class="body grow">
            <div class="container-lg px-4">
                {{ $slot }}
            </div>
        </main>

        <x-admin.footer />

    </div>


    <script src="{{ asset('admin/css/vendors/@coreui/coreui/js/coreui.bundle.min.js') }}"></script>

    <script src="{{ asset('admin/css/vendors/simplebar/js/simplebar.min.js') }}"></script>


    <script>
        window.addEventListener('load', function() {
            setTimeout(function() {
                $('.flash-message').fadeOut(500);
            }, 3000);
        });
    </script>


    @stack('scripts')


</body>

</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'University ERP — Excellence in Education')</title>
    <meta name="description" content="@yield('meta_description', 'University ERP - explore our faculties, programs, and apply for admission online.')">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Inter:wght@400;500;600;700&display=swap">

    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/public.css') }}">

    @stack('styles')
</head>
<body class="pub-body">

    @include('public.partials.navbar')

    <main class="pub-main">
        @yield('content')
    </main>

    @include('public.partials.footer')

    <script src="{{ asset('js/jquery.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/public.js') }}"></script>

    @stack('scripts')
</body>
</html>



{{-- componenets/layouts/app.blade.php --}}

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8" />
    <title>{{ $title ?? 'Dashboard' }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @livewireStyles
</head>
<body>
    @include('admin.dashboard.header')
    @include('admin.dashboard.sidebar')

    <main>
        {{ $slot }}
    </main>

    @include('admin.dashboard.footer')
    <script src="{{ asset('js/app.js') }}"></script>
    @livewireScripts
</body>
</html>

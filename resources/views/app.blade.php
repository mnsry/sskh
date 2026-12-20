
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/logo/icon.png') }}">

    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/logo/icon.png') }}">

    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/logo/icon.png') }}">

    <link rel="preload" href="{{ asset('fonts/fa.woff2') }}" as="font" type="font/woff2" crossorigin>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @inertiaHead
</head>

<body>
    @inertia
</body>
</html>

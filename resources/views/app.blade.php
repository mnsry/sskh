<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title inertia>MANSORY SMART | مهندس برق و نرم‌افزار</title>
    <meta name="description" content="مسعود منصوری، مهندس برق و نرم‌افزار؛ فعال در زمینه برق صنعتی، اتوماسیون صنعتی، برنامه‌نویسی PLC و HMI، طراحی سیستم‌های هوشمند و توسعه نرم‌افزارهای صنعتی.">
    <meta name="robots" content="index, follow">

    <meta name="author" content="مسعود منصوری">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="fa_IR">
    <meta property="og:site_name" content="MANSORY SMART">
    <meta property="og:image" content="{{ asset('images/logo/banner.png') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:image" content="{{ asset('images/logo/banner.png') }}">
    <link
        rel="icon"
        type="image/png"
        sizes="32x32"
        href="{{ asset('images/logo/icon.png') }}"
    >
    <link
        rel="icon"
        type="image/png"
        sizes="16x16"
        href="{{ asset('images/logo/icon.png') }}"
    >
    <link
        rel="apple-touch-icon"
        sizes="180x180"
        href="{{ asset('images/logo/icon.png') }}"
    >
    <link
        rel="preload"
        href="{{ asset('fonts/fa.woff2') }}"
        as="font"
        type="font/woff2"
        crossorigin
    >

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @inertiaHead
</head>
<body>
    @inertia
</body>
</html>

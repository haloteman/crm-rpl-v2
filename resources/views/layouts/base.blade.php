<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#d7f15a">
    <title>@yield('title', 'CRM') - Media Creative</title>

    {{-- favicon: logo Media Creative (lingkaran lime + kotak ungu), tanpa file gambar --}}
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Ccircle cx='14' cy='14' r='12' fill='%23d7f15a' stroke='%23121826' stroke-width='2.5'/%3E%3Cpath d='M8 19l1-4 8-8 3 3-8 8z' fill='none' stroke='%23121826' stroke-width='2' stroke-linejoin='round'/%3E%3Crect x='18' y='18' width='11' height='11' rx='3' fill='%234f36d8' stroke='%23121826' stroke-width='2.5'/%3E%3C/svg%3E">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,700;12..96,800&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen font-sans">
    @yield('body')
</body>
</html>
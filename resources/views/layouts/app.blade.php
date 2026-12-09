<!DOCTYPE html>
<html lang="id" class="scroll-smooth motion-reduce:scroll-auto">
<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Phalamas Wiramusti')</title>

    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="16x16 32x32 48x48">
    <link rel="icon" href="{{ asset('images/phalamas-mark.svg') }}" type="image/svg+xml" sizes="any">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Stack+Sans+Text:wght@400;500;600;700&display=swap"
        rel="stylesheet"
>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="company-site flex min-h-screen flex-col bg-white font-sans text-[#16232A] antialiased">
    <x-navbar />

    <main id="main-content" class="w-full flex-1">
        @yield('content')
    </main>

    <x-footer />
    <x-whatsapp-button />
</body>
</html>

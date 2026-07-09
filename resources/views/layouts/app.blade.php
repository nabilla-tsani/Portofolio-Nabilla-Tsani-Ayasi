<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Portfolio | Nabilla Tsani Ayasi</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    @vite(['resources/css/app.css','resources/js/app.js'])

    @stack('styles')
</head>

<body class="min-h-full antialiased flex flex-col w-full overflow-x-hidden relative bg-slate-930">

    <!-- LAYER 1: Background Image Fixed (Mengunci Gambar Latar Belakang) -->
    <div style="
        position: fixed;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        background-image: url('{{ asset('images/bg.png') }}');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        z-index: -2;
    "></div>

    <!-- LAYER 2: Overlay Hitam Fixed (Mengunci Kegelapan Latar Belakang) -->
    <div style="
        position: fixed;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        background-color: rgba(0, 0, 0, 0.5); /* bg-black/50 */
        backdrop-filter: blur(2px);
        -webkit-backdrop-filter: blur(2px);
        z-index: -1;
    "></div>

    <!-- LAYER 3: Tempat Konten Utama (Bisa Di-scroll dengan Aman) -->
    <div class="flex-grow w-full flex flex-col overflow-x-hidden relative z-10">

        @yield('content')

    </div>

    @stack('scripts')

</body>
</html>
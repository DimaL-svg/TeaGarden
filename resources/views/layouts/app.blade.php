<!DOCTYPE html>

<html lang="uk" class="scroll-smooth"> <head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <meta name="csrf-token" content="{{ csrf_token() }}">
<meta property="og:type" content="website">
<meta property="og:title" content="@yield('title', 'Tea Garden — Світ елітного чаю')">
<meta property="og:description" content="@yield('meta_description', 'Чайний часопис та інтернет-магазин Club Puer від Tea Garden.')">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:image" content="@yield('og_image', asset('favicon.png'))">

<meta property="twitter:card" content="summary_large_image">
<meta property="twitter:title" content="@yield('title', 'Tea Garden — Світ елітного чаю')">
<meta property="twitter:description" content="@yield('meta_description', 'Чайний часопис та інтернет-магазин Club Puer від Tea Garden.')">
<meta property="twitter:image" content="@yield('og_image', asset('favicon.png'))">
    <title>@yield('title', 'Tea Garden — Світ елітного чаю')</title>
    <meta name="description" content="@yield('meta_description', 'Чайний часопис та інтернет-магазин Club Puer від Tea Garden — мистецтво чаювання, гайди з пуерів та заварювання для розробників.')">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&family=Lora:ital,wght@0,400;0,700;1,400&family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="bg-[#F5F2E9] text-[#1A2E23] font-sans antialiased selection:bg-[#C4A46D] selection:text-white flex flex-col min-h-screen">

    

    @include('partials.header')



    <main class="flex-grow"> 

        @yield('content')

        

    </main>

    

    @include('partials.footer')



    @stack('scripts')



    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

    <script>

      AOS.init({

        duration: 1000,

        once: true,

      });

    </script>

</body>

</html>
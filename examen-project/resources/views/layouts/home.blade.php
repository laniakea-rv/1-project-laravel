<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>
     <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    <!-- Styles / Scripts --> 
     @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
    @vite(['resources/css/app.css', 'resources/js/app.js']) @endif
</head>

<body class="bg-white">
    <nav>
        <div class="bg-[#838181] flex items-center justify-evenly p-4">
            <form action="{{ route('logout') }}" method="POST"> @csrf <button type="submit"
                    class="bg-white text-gray-900 px-5 py-2.5 rounded-xl"> Uitloggen </button> </form>
            <p class="text-4xl font-semibold text-white"> Welkom, {{ Auth::user()->name }} </p> <a
                href="{{ route('user') }}" class="bg-white text-gray-900 px-6 py-3 rounded-xl"> Profiel </a>
        </div>
    </nav>
    <div> @yield('content') </div>
</body>

</html>
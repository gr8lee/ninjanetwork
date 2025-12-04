<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('Ninja Network', 'Laravel') }}</title>

    {{-- Load Tailwind from Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Google Font --}}
    <link href="https://fonts.googleapis.com/css2?family=Rubik:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
@if (session('success'))
    <div id="flash" class="p-4 text-center bg-green-50 text-green-500 font-bold">
        {{session('success')}}

    </div>

 @endif   
@if (session('biz'))
    <div id="flash" class="p-4 text-center bg-red-50 text-red-500 font-bold">
        {{session('biz')}}

    </div>

 @endif   
<body>
    <header>
        <nav>
            
<img src="{{ asset('/images/ninja.png') }}" alt="Ninja" style="width:70px; height:auto;" > <h1>Ninja Network</h1>
            <a href="{{route('ninja.index')}}">All Ninjas</a>
            <a href="{{route('ninja.create')}}">Create Ninja</a>
        </nav>
    </header>
   
    <main class="container">
        {{ $slot }}
    </main>
</body>
</html>

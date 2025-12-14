<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0" 
             style="background-image: url('/images/students.jpg'); background-size: cover; background-position: center;">
            <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white/90 backdrop-blur-sm shadow-xl overflow-hidden sm:rounded-lg">
                <div class="flex justify-end items-center mb-6">
                    <div class="space-x-4">
                        @auth
                            <a href="{{ route('subjects.index') }}" class="btn btn-ghost btn-sm">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-ghost btn-sm">Log in</a>
                            <a href="{{ route('register') }}" class="btn btn-ghost btn-sm">Register</a>
                        @endauth
                    </div>
                </div>

                {{ $slot }}
            </div>
        </div>
    </body>
</html>

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'MedAgenda AO') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/ts/app.ts'])
    </head>
    <body class="font-sans antialiased bg-gradient-to-br from-blue-50 via-indigo-100 to-purple-100 min-h-screen flex items-center justify-center p-4">
        <div class="w-full max-w-md">
            <div class="text-center mb-8">
                <a href="/" class="inline-block">
                    <x-application-logo class="h-16 w-auto fill-current text-blue-600" />
                </a>
                <h1 class="mt-4 text-2xl font-bold text-gray-800">MedAgenda AO</h1>
                <p class="text-gray-600">Sistema de Gestão Hospitalar</p>
            </div>

            <div class="bg-white/80 backdrop-blur-sm shadow-xl rounded-2xl p-8 border border-white/20">
                {{ $slot }}
            </div>

            <div class="text-center mt-6 text-sm text-gray-500">
                &copy; {{ date('Y') }} MedAgenda AO. Todos os direitos reservados.
            </div>
        </div>
    </body>
</html>
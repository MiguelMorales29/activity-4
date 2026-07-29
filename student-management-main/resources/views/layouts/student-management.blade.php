<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', 'Student Records') · Campus Records</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-100 font-sans text-slate-900">
        <a href="#main-content" class="sr-only z-50 rounded-md bg-white px-4 py-3 font-semibold text-indigo-950 shadow focus:not-sr-only focus:fixed focus:left-4 focus:top-4">
            Skip to main content
        </a>

        <div class="flex min-h-screen flex-col">
            @include('layouts.navigation')

            <main id="main-content" class="flex-1">
                @yield('content')
            </main>

            <footer class="border-t border-slate-200 bg-white">
                <div class="mx-auto w-full max-w-7xl px-4 py-6 text-center text-sm text-slate-500 sm:px-6 lg:px-8">
                    Student Management System · Laravel MVC Laboratory
                </div>
            </footer>
        </div>
    </body>
</html>

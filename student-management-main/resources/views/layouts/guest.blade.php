<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Campus Records · Student Management System</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-100 font-sans text-slate-900">
        <a href="#auth-content" class="sr-only z-50 rounded-md bg-white px-4 py-3 font-semibold text-indigo-950 shadow focus:not-sr-only focus:fixed focus:left-4 focus:top-4">
            Skip to authentication form
        </a>

        <main id="auth-content" class="flex min-h-screen items-center justify-center px-4 py-8 sm:px-6">
            <div class="w-full max-w-4xl overflow-hidden rounded-xl border border-slate-200 bg-white shadow-lg lg:grid lg:grid-cols-[0.9fr_1.1fr]">
                <section class="flex flex-col justify-between bg-indigo-950 px-6 py-8 text-white sm:px-10 sm:py-10" aria-labelledby="campus-records-heading">
                    <div>
                        <a href="{{ route('students.index') }}" class="inline-flex items-center gap-3 rounded-md">
                            <x-application-logo class="h-14 w-14 text-base" />
                            <span>
                                <span id="campus-records-heading" class="block text-xl font-bold tracking-tight">Campus Records</span>
                                <span class="block text-sm text-indigo-200">Student Management System</span>
                            </span>
                        </a>
                        <p class="mt-8 max-w-sm text-sm leading-6 text-indigo-100 sm:text-base">
                            Sign in or create an account to access the Campus Records dashboard and account tools.
                        </p>
                    </div>

                    <a href="{{ route('students.index') }}" class="mt-8 inline-flex min-h-11 w-fit items-center rounded-md border border-indigo-700 px-4 py-3 text-sm font-semibold text-indigo-100 transition hover:bg-white/10">
                        Back to Student Records
                    </a>
                </section>

                <section class="px-6 py-8 sm:px-10 sm:py-10" aria-label="Account access">
                    {{ $slot }}
                </section>
            </div>
        </main>
    </body>
</html>

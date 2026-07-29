<nav x-data="{ open: false }" class="bg-indigo-950 text-white shadow-lg" aria-label="Primary navigation">
    <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex min-h-20 items-center justify-between gap-4 py-4">
            <a href="{{ route(auth()->check() ? 'dashboard' : 'students.index') }}" class="flex min-w-0 items-center gap-3 rounded-md">
                <x-application-logo class="h-11 w-11 shrink-0 text-sm" />
                <span class="min-w-0">
                    <span class="block truncate text-lg font-bold tracking-tight">Campus Records</span>
                    <span class="block truncate text-xs font-medium text-indigo-200">Student Management System</span>
                </span>
            </a>

            <div class="hidden items-center gap-1 lg:flex">
                @auth
                    <a href="{{ route('dashboard') }}" class="inline-flex min-h-11 items-center rounded-md px-4 py-2.5 text-sm font-semibold transition hover:bg-white/10 {{ request()->routeIs('dashboard') ? 'bg-white/15 text-white' : 'text-indigo-100' }}" @if(request()->routeIs('dashboard')) aria-current="page" @endif>
                        Dashboard
                    </a>
                @endauth

                <a href="{{ route('students.index') }}" class="inline-flex min-h-11 items-center rounded-md px-4 py-2.5 text-sm font-semibold transition hover:bg-white/10 {{ request()->routeIs('students.index') ? 'bg-white/15 text-white' : 'text-indigo-100' }}" @if(request()->routeIs('students.index')) aria-current="page" @endif>
                    Student Records
                </a>
                @auth
                    <a href="{{ route('students.create') }}" class="inline-flex min-h-11 items-center rounded-md px-4 py-2.5 text-sm font-semibold transition hover:bg-white/10 {{ request()->routeIs('students.create') ? 'bg-white/15 text-white' : 'text-indigo-100' }}" @if(request()->routeIs('students.create')) aria-current="page" @endif>
                        Add Student
                    </a>

                    <div class="ml-2">
                        <x-dropdown align="right" width="48">
                            <x-slot name="trigger">
                                <button type="button" class="inline-flex min-h-11 items-center gap-2 rounded-md border border-indigo-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-white/10" aria-haspopup="true" x-bind:aria-expanded="open.toString()">
                                    <span class="max-w-40 truncate">{{ auth()->user()->name }}</span>
                                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M5.22 7.22a.75.75 0 0 1 1.06 0L10 10.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 8.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <x-dropdown-link :href="route('profile.edit')">
                                    Profile
                                </x-dropdown-link>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full px-4 py-2 text-start text-sm leading-5 text-gray-700 transition hover:bg-gray-100 focus:bg-gray-100 focus:outline-none">
                                        Log out
                                    </button>
                                </form>
                            </x-slot>
                        </x-dropdown>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="ml-2 inline-flex min-h-11 items-center rounded-md border border-indigo-700 px-4 py-2.5 text-sm font-semibold text-indigo-100 transition hover:bg-white/10">
                        Log in
                    </a>
                    <a href="{{ route('register') }}" class="inline-flex min-h-11 items-center rounded-md bg-blue-500 px-4 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-blue-400">
                        Register
                    </a>
                @endauth
            </div>

            <button type="button" @click="open = ! open" class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-md border border-indigo-700 text-indigo-100 transition hover:bg-white/10 lg:hidden" aria-controls="mobile-navigation" x-bind:aria-expanded="open.toString()">
                <span class="sr-only">Toggle navigation</span>
                <svg x-show="! open" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <svg x-show="open" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" style="display: none;">
                    <path stroke-linecap="round" d="m6 6 12 12M18 6 6 18" />
                </svg>
            </button>
        </div>
    </div>

    <div id="mobile-navigation" x-show="open" @click.outside="open = false" class="border-t border-indigo-800 lg:hidden" style="display: none;">
        <div class="mx-auto w-full max-w-7xl space-y-1 px-4 py-4 sm:px-6">
            @auth
                <div class="mb-3 rounded-lg bg-white/10 px-4 py-3">
                    <p class="text-xs font-semibold uppercase tracking-wider text-indigo-300">Signed in as</p>
                    <p class="mt-1 truncate text-sm font-bold text-white">{{ auth()->user()->name }}</p>
                </div>
                <a href="{{ route('dashboard') }}" class="flex min-h-11 items-center rounded-md px-4 py-3 text-sm font-semibold {{ request()->routeIs('dashboard') ? 'bg-white/15 text-white' : 'text-indigo-100 hover:bg-white/10' }}" @if(request()->routeIs('dashboard')) aria-current="page" @endif>
                    Dashboard
                </a>
            @endauth

            <a href="{{ route('students.index') }}" class="flex min-h-11 items-center rounded-md px-4 py-3 text-sm font-semibold {{ request()->routeIs('students.index') ? 'bg-white/15 text-white' : 'text-indigo-100 hover:bg-white/10' }}" @if(request()->routeIs('students.index')) aria-current="page" @endif>
                Student Records
            </a>
            @auth
                <a href="{{ route('students.create') }}" class="flex min-h-11 items-center rounded-md px-4 py-3 text-sm font-semibold {{ request()->routeIs('students.create') ? 'bg-white/15 text-white' : 'text-indigo-100 hover:bg-white/10' }}" @if(request()->routeIs('students.create')) aria-current="page" @endif>
                    Add Student
                </a>

                <a href="{{ route('profile.edit') }}" class="flex min-h-11 items-center rounded-md px-4 py-3 text-sm font-semibold {{ request()->routeIs('profile.edit') ? 'bg-white/15 text-white' : 'text-indigo-100 hover:bg-white/10' }}" @if(request()->routeIs('profile.edit')) aria-current="page" @endif>
                    Profile
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex min-h-11 w-full items-center rounded-md px-4 py-3 text-start text-sm font-semibold text-indigo-100 transition hover:bg-white/10">
                        Log out
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="flex min-h-11 items-center rounded-md px-4 py-3 text-sm font-semibold text-indigo-100 transition hover:bg-white/10">
                    Log in
                </a>
                <a href="{{ route('register') }}" class="mt-2 flex min-h-11 items-center justify-center rounded-md bg-blue-500 px-4 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-blue-400">
                    Register
                </a>
            @endauth
        </div>
    </div>
</nav>

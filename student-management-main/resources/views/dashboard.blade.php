<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-blue-700">Campus Records</p>
            <h1 class="mt-1 text-xl font-bold tracking-tight text-slate-950">Dashboard</h1>
        </div>
    </x-slot>

    <div class="mx-auto w-full max-w-7xl px-4 py-8 sm:px-6 sm:py-12 lg:px-8">
        <section class="overflow-hidden rounded-xl bg-indigo-950 px-5 py-8 text-white shadow-lg sm:px-8 sm:py-10" aria-labelledby="welcome-heading">
            <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
                <div class="max-w-3xl">
                    <p class="text-sm font-bold uppercase tracking-[0.2em] text-blue-300">Campus Records</p>
                    <h2 id="welcome-heading" class="mt-3 text-3xl font-bold tracking-tight sm:text-4xl">Welcome back, {{ $userName }}</h2>
                    <p class="mt-3 max-w-2xl text-sm leading-6 text-indigo-100 sm:text-base">
                        Manage student records and review the latest entries from one place.
                    </p>
                </div>
                <a href="{{ route('students.create') }}" class="inline-flex min-h-12 items-center justify-center rounded-lg bg-blue-500 px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-blue-400">
                    Add New Student
                </a>
            </div>
        </section>

        <section class="mt-6 grid gap-4 md:grid-cols-3" aria-label="Dashboard summary">
            <article class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm font-semibold text-slate-500">Total Students</p>
                <p class="mt-3 text-4xl font-bold tracking-tight text-indigo-950">{{ $studentCount }}</p>
                <p class="mt-2 text-sm text-slate-500">{{ $studentCount }} {{ Str::plural('student', $studentCount) }} registered</p>
            </article>

            <a href="{{ route('students.index') }}" class="group rounded-xl border border-slate-200 bg-white p-6 shadow-sm transition hover:border-blue-300 hover:shadow-md">
                <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-50 text-blue-700" aria-hidden="true">
                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M3 4.75A1.75 1.75 0 0 1 4.75 3h10.5A1.75 1.75 0 0 1 17 4.75v10.5A1.75 1.75 0 0 1 15.25 17H4.75A1.75 1.75 0 0 1 3 15.25V4.75Zm3.25 1.5a.75.75 0 0 0 0 1.5h7.5a.75.75 0 0 0 0-1.5h-7.5Zm0 3a.75.75 0 0 0 0 1.5h7.5a.75.75 0 0 0 0-1.5h-7.5Zm0 3a.75.75 0 0 0 0 1.5h4.5a.75.75 0 0 0 0-1.5h-4.5Z" />
                    </svg>
                </span>
                <h3 class="mt-4 text-lg font-bold text-slate-950 group-hover:text-blue-700">Student Records</h3>
                <p class="mt-2 text-sm leading-6 text-slate-500">View every student currently saved in the directory.</p>
            </a>

            <a href="{{ route('students.create') }}" class="group rounded-xl border border-slate-200 bg-white p-6 shadow-sm transition hover:border-blue-300 hover:shadow-md">
                <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-50 text-blue-700" aria-hidden="true">
                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M10 3a.75.75 0 0 1 .75.75v5.5h5.5a.75.75 0 0 1 0 1.5h-5.5v5.5a.75.75 0 0 1-1.5 0v-5.5h-5.5a.75.75 0 0 1 0-1.5h5.5v-5.5A.75.75 0 0 1 10 3Z" />
                    </svg>
                </span>
                <h3 class="mt-4 text-lg font-bold text-slate-950 group-hover:text-blue-700">Add New Student</h3>
                <p class="mt-2 text-sm leading-6 text-slate-500">Register a new student in the Campus Records directory.</p>
            </a>
        </section>

        <section class="mt-6 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm" aria-labelledby="recent-students-heading">
            <div class="flex flex-col gap-3 border-b border-slate-200 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                <div>
                    <h2 id="recent-students-heading" class="text-lg font-bold text-slate-950">Recent Students</h2>
                    <p class="mt-1 text-sm text-slate-500">The latest student records added to the directory.</p>
                </div>
                <a href="{{ route('students.index') }}" class="inline-flex min-h-11 w-fit items-center rounded-md px-3 py-2 text-sm font-bold text-blue-700 transition hover:bg-blue-50 hover:text-blue-900">
                    View Student Records
                </a>
            </div>

            @forelse ($recentStudents as $student)
                @if ($loop->first)
                    <ul class="divide-y divide-slate-100" aria-label="Five newest student records">
                @endif
                        <li class="flex flex-col gap-3 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                            <div class="min-w-0">
                                <p class="truncate font-bold text-slate-950">{{ $student->full_name }}</p>
                                <p class="mt-1 text-sm font-medium text-slate-500">{{ $student->student_number }}</p>
                            </div>
                            <span class="w-fit max-w-full rounded-full bg-indigo-50 px-3 py-1.5 text-xs font-bold text-indigo-700">{{ $student->course }}</span>
                        </li>
                @if ($loop->last)
                    </ul>
                @endif
            @empty
                <div class="px-5 py-14 text-center sm:px-6">
                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-blue-50 text-xl font-bold text-blue-700" aria-hidden="true">+</div>
                    <h3 class="mt-4 text-lg font-bold text-slate-950">No student records yet.</h3>
                    <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-500">Add the first student to begin building the Campus Records directory.</p>
                    <a href="{{ route('students.create') }}" class="mt-5 inline-flex min-h-11 items-center justify-center rounded-lg bg-blue-600 px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-blue-700">
                        Add New Student
                    </a>
                </div>
            @endforelse
        </section>
    </div>
</x-app-layout>

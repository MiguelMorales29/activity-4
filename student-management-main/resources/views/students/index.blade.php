@extends('layouts.student-management')

@section('title', 'Student Records')

@section('content')
    <div class="mx-auto w-full max-w-7xl px-4 py-8 sm:px-6 sm:py-12 lg:px-8">
        <section class="overflow-hidden rounded-xl bg-indigo-950 px-5 py-8 text-white shadow-lg sm:px-8 sm:py-10" aria-labelledby="page-title">
            <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
                <div class="max-w-3xl">
                    <p class="text-sm font-bold uppercase tracking-[0.2em] text-blue-300">Student Directory</p>
                    <h1 id="page-title" class="mt-3 text-3xl font-bold tracking-tight sm:text-4xl">Student Records</h1>
                    <p class="mt-3 max-w-2xl text-sm leading-6 text-indigo-100 sm:text-base">
                        View the students currently registered in Campus Records or add a new student to the directory.
                    </p>
                </div>
                @auth
                    <a href="{{ route('students.create') }}" class="inline-flex min-h-12 items-center justify-center rounded-lg bg-blue-500 px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-blue-400">
                        Add New Student
                    </a>
                @else
                    <div class="flex flex-col items-start gap-2 md:items-end">
                        <p class="text-sm text-indigo-100">Log in to register a new student.</p>
                        <a href="{{ route('login') }}" class="inline-flex min-h-11 items-center justify-center rounded-lg border border-white/25 bg-white/10 px-5 py-3 text-sm font-bold text-white transition hover:bg-white/20">
                            Log in
                        </a>
                    </div>
                @endauth
            </div>
        </section>

        @if (session('success'))
            <div class="mt-6 flex items-start gap-3 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-4 text-emerald-900 shadow-sm" role="status">
                <svg class="mt-0.5 h-5 w-5 shrink-0 text-emerald-600" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M16.704 5.292a1 1 0 0 1 .004 1.416l-7 7a1 1 0 0 1-1.416 0l-3-3a1 1 0 1 1 1.416-1.416L9 11.584l6.292-6.292a1 1 0 0 1 1.412 0Z" clip-rule="evenodd" />
                </svg>
                <p class="text-sm font-semibold">{{ session('success') }}</p>
            </div>
        @endif

        <section class="mt-6 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm" aria-labelledby="records-heading">
            <div class="flex flex-col gap-2 border-b border-slate-200 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                <div>
                    <h2 id="records-heading" class="text-lg font-bold text-slate-950">Registered students</h2>
                    <p class="mt-1 text-sm text-slate-500">Student information saved in the school directory.</p>
                </div>
                <p class="inline-flex w-fit rounded-full bg-blue-50 px-3 py-1.5 text-sm font-bold text-blue-700">
                    {{ $students->count() }} {{ Str::plural('student', $students->count()) }}
                </p>
            </div>

            @forelse ($students as $student)
                @if ($loop->first)
                    <div class="table-scroll overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                            <caption class="sr-only">Registered student records</caption>
                            <thead class="bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-600">
                                <tr>
                                    <th scope="col" class="whitespace-nowrap px-5 py-4 sm:px-6">Student Number</th>
                                    <th scope="col" class="whitespace-nowrap px-5 py-4 sm:px-6">Full Name</th>
                                    <th scope="col" class="whitespace-nowrap px-5 py-4 sm:px-6">Email Address</th>
                                    <th scope="col" class="whitespace-nowrap px-5 py-4 sm:px-6">Course</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 bg-white">
                @endif
                                <tr class="transition hover:bg-blue-50/60">
                                    <td class="whitespace-nowrap px-5 py-4 font-semibold text-slate-900 sm:px-6">{{ $student->student_number }}</td>
                                    <td class="whitespace-nowrap px-5 py-4 text-slate-700 sm:px-6">{{ $student->full_name }}</td>
                                    <td class="whitespace-nowrap px-5 py-4 sm:px-6">
                                        <a href="mailto:{{ $student->email }}" class="font-medium text-blue-700 underline decoration-blue-200 underline-offset-4 hover:text-blue-900">{{ $student->email }}</a>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 sm:px-6">
                                        <span class="inline-flex rounded-full bg-indigo-50 px-3 py-1 text-xs font-bold text-indigo-700">{{ $student->course }}</span>
                                    </td>
                                </tr>
                @if ($loop->last)
                            </tbody>
                        </table>
                    </div>
                @endif
            @empty
                <div class="px-5 py-14 text-center sm:px-6">
                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-blue-50 text-xl font-bold text-blue-700" aria-hidden="true">+</div>
                    <h3 class="mt-4 text-lg font-bold text-slate-950">No student records yet</h3>
                    @auth
                        <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-500">Register the first student to begin building the campus directory.</p>
                        <a href="{{ route('students.create') }}" class="mt-5 inline-flex min-h-11 items-center justify-center rounded-lg bg-blue-600 px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-blue-700">
                            Add First Student
                        </a>
                    @else
                        <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-500">Log in to register the first student in the campus directory.</p>
                        <a href="{{ route('login') }}" class="mt-5 inline-flex min-h-11 items-center justify-center rounded-lg bg-blue-600 px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-blue-700">
                            Log in to add a student
                        </a>
                    @endauth
                </div>
            @endforelse
        </section>
    </div>
@endsection

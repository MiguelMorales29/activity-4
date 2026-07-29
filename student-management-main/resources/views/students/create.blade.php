@extends('layouts.student-management')

@section('title', 'Add New Student')

@section('content')
    <div class="mx-auto w-full max-w-4xl px-4 py-8 sm:px-6 sm:py-12 lg:px-8">
        <div class="mb-6">
            <p class="text-sm font-bold uppercase tracking-[0.2em] text-blue-700">Student Registration</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950 sm:text-4xl">Add New Student</h1>
            <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-600 sm:text-base">Enter the student’s official information below. All fields are required.</p>
        </div>

        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm" aria-labelledby="form-heading">
            <div class="border-b border-slate-200 bg-slate-50 px-5 py-5 sm:px-8">
                <h2 id="form-heading" class="text-lg font-bold text-slate-950">Student information</h2>
                <p class="mt-1 text-sm text-slate-500"><span class="font-bold text-rose-600">*</span> Required fields</p>
            </div>

            @if ($errors->any())
                <div class="mx-5 mt-6 rounded-lg border border-rose-200 bg-rose-50 px-4 py-4 text-sm text-rose-900 sm:mx-8" role="alert">
                    <p class="font-bold">Please correct the highlighted fields and try again.</p>
                </div>
            @endif

            <form action="{{ route('students.store') }}" method="POST" class="space-y-6 px-5 py-6 sm:px-8 sm:py-8" novalidate>
                @csrf

                <div class="grid gap-6 md:grid-cols-2">
                    <div>
                        <label for="student_number" class="block text-sm font-bold text-slate-800">Student Number <span class="text-rose-600" aria-hidden="true">*</span></label>
                        <input id="student_number" name="student_number" type="text" value="{{ old('student_number') }}" maxlength="50" placeholder="e.g. 2026-00123" required
                            @error('student_number') aria-invalid="true" aria-describedby="student_number_error" @enderror
                            class="mt-2 block min-h-12 w-full rounded-lg border px-3.5 py-3 text-sm shadow-sm placeholder:text-slate-400 focus:border-blue-500 focus:ring-blue-500 @error('student_number') border-rose-400 bg-rose-50 @else border-slate-300 bg-white @enderror">
                        @error('student_number')
                            <p id="student_number_error" class="mt-2 text-sm font-semibold text-rose-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="full_name" class="block text-sm font-bold text-slate-800">Full Name <span class="text-rose-600" aria-hidden="true">*</span></label>
                        <input id="full_name" name="full_name" type="text" value="{{ old('full_name') }}" maxlength="255" autocomplete="name" placeholder="Enter the student’s full name" required
                            @error('full_name') aria-invalid="true" aria-describedby="full_name_error" @enderror
                            class="mt-2 block min-h-12 w-full rounded-lg border px-3.5 py-3 text-sm shadow-sm placeholder:text-slate-400 focus:border-blue-500 focus:ring-blue-500 @error('full_name') border-rose-400 bg-rose-50 @else border-slate-300 bg-white @enderror">
                        @error('full_name')
                            <p id="full_name_error" class="mt-2 text-sm font-semibold text-rose-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-bold text-slate-800">Email Address <span class="text-rose-600" aria-hidden="true">*</span></label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" maxlength="255" autocomplete="email" placeholder="student@example.com" required
                            @error('email') aria-invalid="true" aria-describedby="email_error" @enderror
                            class="mt-2 block min-h-12 w-full rounded-lg border px-3.5 py-3 text-sm shadow-sm placeholder:text-slate-400 focus:border-blue-500 focus:ring-blue-500 @error('email') border-rose-400 bg-rose-50 @else border-slate-300 bg-white @enderror">
                        @error('email')
                            <p id="email_error" class="mt-2 text-sm font-semibold text-rose-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="course" class="block text-sm font-bold text-slate-800">Course <span class="text-rose-600" aria-hidden="true">*</span></label>
                        <input id="course" name="course" type="text" value="{{ old('course') }}" maxlength="100" placeholder="e.g. Bachelor of Science in Information Technology" required
                            @error('course') aria-invalid="true" aria-describedby="course_error" @enderror
                            class="mt-2 block min-h-12 w-full rounded-lg border px-3.5 py-3 text-sm shadow-sm placeholder:text-slate-400 focus:border-blue-500 focus:ring-blue-500 @error('course') border-rose-400 bg-rose-50 @else border-slate-300 bg-white @enderror">
                        @error('course')
                            <p id="course_error" class="mt-2 text-sm font-semibold text-rose-700">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex flex-col-reverse gap-3 border-t border-slate-200 pt-6 sm:flex-row sm:items-center sm:justify-end">
                    <a href="{{ route('students.index') }}" class="inline-flex min-h-12 items-center justify-center rounded-lg border border-slate-300 bg-white px-5 py-3 text-sm font-bold text-slate-700 shadow-sm transition hover:bg-slate-50">
                        Back to Student Records
                    </a>
                    <button type="submit" class="inline-flex min-h-12 items-center justify-center rounded-lg bg-blue-600 px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-blue-700">
                        Save Student
                    </button>
                </div>
            </form>
        </section>
    </div>
@endsection

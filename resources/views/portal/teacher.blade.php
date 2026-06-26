@extends('layouts.portal', ['title' => 'Teacher Portal'])

@section('content')
    <h1 class="text-2xl font-semibold">Teacher Dashboard</h1>
    <p class="text-slate-600">{{ $teacher?->name ?? auth()->user()->name }}</p>

    <section class="mt-6 grid gap-6 lg:grid-cols-[0.9fr_1.1fr]">
        <div class="rounded-lg border border-slate-200 bg-white p-5">
            <h2 class="font-semibold">Enter Mark</h2>
            <form method="POST" action="{{ route('portal.marks.store') }}" class="mt-4 space-y-4">
                @csrf
                <select class="w-full rounded-md border border-slate-300 px-3 py-2" name="student_id" required>
                    <option value="">Select student</option>
                    @foreach ($students as $student)
                        <option value="{{ $student->id }}">{{ $student->name }} - {{ $student->student_id }}</option>
                    @endforeach
                </select>
                <select class="w-full rounded-md border border-slate-300 px-3 py-2" name="course_id" required>
                    <option value="">Select course</option>
                    @foreach ($courses as $course)
                        <option value="{{ $course->id }}">{{ $course->name }}</option>
                    @endforeach
                </select>
                <input class="w-full rounded-md border border-slate-300 px-3 py-2" name="academic_year" value="{{ date('Y') }}" required>
                <input class="w-full rounded-md border border-slate-300 px-3 py-2" name="score" type="number" min="0" max="100" placeholder="Score" required>
                <textarea class="w-full rounded-md border border-slate-300 px-3 py-2" name="remarks" rows="3" placeholder="Remarks"></textarea>
                <button class="w-full rounded-md bg-slate-900 px-4 py-2 text-white" type="submit">Save Mark</button>
            </form>
        </div>

        <div class="space-y-6">
            <div class="rounded-lg border border-slate-200 bg-white p-5">
                <h2 class="font-semibold">My Courses</h2>
                <div class="mt-4 divide-y divide-slate-100">
                    @forelse ($courses as $course)
                        <div class="py-3">
                            <p class="font-medium">{{ $course->name }}</p>
                            <p class="text-sm text-slate-600">{{ $course->course_code }} {{ $course->room ? '- '.$course->room->name : '' }}</p>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">No courses assigned yet.</p>
                    @endforelse
                </div>
            </div>

            <div class="rounded-lg border border-slate-200 bg-white p-5">
                <h2 class="font-semibold">Recent Marks</h2>
                <div class="mt-4 divide-y divide-slate-100">
                    @forelse ($marks as $mark)
                        <div class="flex justify-between gap-3 py-3">
                            <div>
                                <p class="font-medium">{{ $mark->student_name }}</p>
                                <p class="text-sm text-slate-600">{{ $mark->course_name }} - {{ $mark->academic_year }}</p>
                            </div>
                            <p class="font-semibold">{{ $mark->score }}</p>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">No marks entered yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </section>
@endsection

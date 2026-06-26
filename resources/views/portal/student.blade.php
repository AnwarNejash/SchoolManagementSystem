@extends('layouts.portal', ['title' => 'Student Portal'])

@section('content')
    <h1 class="text-2xl font-semibold">Student Dashboard</h1>
    <p class="text-slate-600">{{ $student?->name ?? auth()->user()->name }}</p>

    <section class="mt-6 grid gap-6 lg:grid-cols-[1.2fr_0.8fr]">
        <div class="rounded-lg border border-slate-200 bg-white p-5">
            <h2 class="font-semibold">My Report</h2>
            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-slate-200 text-slate-500">
                        <tr>
                            <th class="py-2">Course</th>
                            <th class="py-2">Year</th>
                            <th class="py-2">Score</th>
                            <th class="py-2">Remarks</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($marks as $mark)
                            <tr>
                                <td class="py-3">{{ $mark->course_name }}</td>
                                <td class="py-3">{{ $mark->academic_year }}</td>
                                <td class="py-3 font-semibold">{{ $mark->score }}</td>
                                <td class="py-3">{{ $mark->remarks }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td class="py-3 text-slate-500" colspan="4">No marks available yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="rounded-lg border border-slate-200 bg-white p-5">
            <h2 class="font-semibold">Events</h2>
            <div class="mt-4 divide-y divide-slate-100">
                @forelse ($events as $event)
                    <div class="py-3">
                        <p class="font-medium">{{ $event->title }}</p>
                        <p class="text-sm text-slate-600">{{ $event->starts_at?->format('M d, Y h:i A') }}</p>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">No events yet.</p>
                @endforelse
            </div>
        </div>
    </section>
@endsection

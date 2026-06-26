@extends('layouts.portal', ['title' => 'Admin Portal'])

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-semibold">Admin Dashboard</h1>
            <p class="text-slate-600">School overview, reports, and quick access.</p>
        </div>
        <a class="rounded-md bg-slate-900 px-4 py-2 text-white" href="{{ url('/admin') }}">Open Filament Admin</a>
    </div>

    <section class="mt-6 grid gap-4 md:grid-cols-4">
        @foreach ([['Students', $studentsCount], ['Teachers', $teachersCount], ['Courses', $coursesCount], ['Rooms', $roomsCount]] as [$label, $value])
            <div class="rounded-lg border border-slate-200 bg-white p-5">
                <p class="text-sm text-slate-500">{{ $label }}</p>
                <p class="mt-2 text-3xl font-semibold">{{ $value }}</p>
            </div>
        @endforeach
    </section>

    <section class="mt-8 rounded-lg border border-slate-200 bg-white p-5">
        <h2 class="font-semibold">Published Events</h2>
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
    </section>
@endsection

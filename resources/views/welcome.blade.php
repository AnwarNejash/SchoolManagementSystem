@extends('layouts.portal', ['title' => 'Mulis School Management System'])

@section('content')
    <section class="grid gap-8 lg:grid-cols-[1.3fr_0.7fr]">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-amber-700">School Management Portal</p>
            <h1 class="mt-3 text-4xl font-bold tracking-tight text-slate-950">Mulis School Management System</h1>
            <p class="mt-4 max-w-2xl text-lg text-slate-600">
                Manage students, teachers, courses, rooms, marks, reports, events, and role-based dashboards from one system.
            </p>
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ route('login') }}" class="rounded-md bg-slate-900 px-4 py-2 text-white">Login</a>
                <a href="{{ url('/admin') }}" class="rounded-md border border-slate-300 px-4 py-2">Open Admin Panel</a>
            </div>
        </div>

        <div class="rounded-lg border border-slate-200 bg-white p-5">
            <h2 class="text-base font-semibold">Upcoming Events</h2>
            <div class="mt-4 space-y-4">
                @forelse ($events as $event)
                    <article class="border-b border-slate-100 pb-3 last:border-0 last:pb-0">
                        <h3 class="font-medium">{{ $event->title }}</h3>
                        <p class="text-sm text-slate-600">{{ $event->starts_at?->format('M d, Y h:i A') }}</p>
                        @if ($event->location)
                            <p class="text-sm text-slate-500">{{ $event->location }}</p>
                        @endif
                    </article>
                @empty
                    <p class="text-sm text-slate-500">No published events yet.</p>
                @endforelse
            </div>
        </div>
    </section>

    <section class="mt-10 grid gap-4 md:grid-cols-3">
        @foreach (['Admin dashboard and reports', 'Teacher courses and marks', 'Student marks and events'] as $item)
            <div class="rounded-lg border border-slate-200 bg-white p-5">
                <p class="font-medium">{{ $item }}</p>
            </div>
        @endforeach
    </section>
@endsection

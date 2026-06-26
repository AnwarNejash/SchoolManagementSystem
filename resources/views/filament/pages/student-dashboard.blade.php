<x-filament-panels::page>
    <x-filament::section>
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <div class="text-lg font-semibold">{{ auth()->user()->name }}</div>
                <div class="text-sm text-gray-500">{{ auth()->user()->email }}</div>
            </div>
            <x-filament::badge color="info">Student Role Active</x-filament::badge>
        </div>
    </x-filament::section>

    <div class="grid gap-4 md:grid-cols-4">
        @foreach ([['Courses', $this->stats()['courses']], ['Marks', $this->stats()['marks']], ['Average Score', $this->stats()['average']], ['Events', $this->stats()['events']]] as [$label, $value])
            <x-filament::section>
                <div class="text-sm text-gray-500">{{ $label }}</div>
                <div class="mt-2 text-2xl font-semibold">{{ $value }}</div>
            </x-filament::section>
        @endforeach
    </div>

    <div class="grid gap-6 lg:grid-cols-[1.2fr_0.8fr]">
        <x-filament::section>
            <x-slot name="heading">My Report Cards</x-slot>
            <div class="grid gap-4">
                @forelse ($this->reportCards() as $card)
                    <div class="rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <div class="font-medium">{{ $card['course'] }}</div>
                                <div class="text-sm text-gray-500">{{ $card['course_code'] }} - {{ $card['academic_year'] }}</div>
                            </div>
                            <div class="text-right">
                                <div class="text-xs text-gray-500">Both Semester Total</div>
                                <div class="text-2xl font-semibold">{{ $card['year_total'] ?: '-' }}</div>
                                <div class="text-xs text-gray-500">Average: {{ $card['year_average'] ?? '-' }}</div>
                            </div>
                        </div>

                        <div class="mt-4 grid gap-3 md:grid-cols-2">
                            @foreach ([['First Semester', $card['first_semester']], ['Second Semester', $card['second_semester']]] as [$semesterLabel, $mark])
                                <div class="rounded-lg bg-gray-50 p-3 dark:bg-gray-900">
                                    <div class="flex items-center justify-between gap-3">
                                        <div class="font-medium">{{ $semesterLabel }}</div>
                                        <div class="text-right">
                                            <div class="text-lg font-semibold">{{ $mark?->total_score ?? '-' }}</div>
                                            <div class="text-xs text-gray-500">Avg: {{ $mark?->average_score ?? '-' }}</div>
                                        </div>
                                    </div>

                                    @if ($mark)
                                        <div class="mt-3 grid grid-cols-2 gap-2 text-sm text-gray-600 dark:text-gray-300">
                                            <div>Assignment: {{ $mark->assignment_score }}</div>
                                            <div>Test: {{ $mark->test_score }}</div>
                                            <div>Mid Exam: {{ $mark->mid_exam_score }}</div>
                                            <div>Final Exam: {{ $mark->final_exam_score }}</div>
                                            <div>Attendance: {{ $mark->attendance_score }}</div>
                                        </div>

                                        @if ($mark->remarks)
                                            <div class="mt-3 text-sm text-gray-500">{{ $mark->remarks }}</div>
                                        @endif
                                    @else
                                        <div class="mt-3 text-sm text-gray-500">No result posted yet.</div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-500">No report cards available yet.</p>
                @endforelse
            </div>
        </x-filament::section>

        <x-filament::section>
            <x-slot name="heading">My Courses</x-slot>
            <div class="space-y-3">
                @forelse ($this->courses() as $course)
                    <div class="rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                        <div class="font-medium">{{ $course->name }}</div>
                        <div class="text-sm text-gray-500">{{ $course->course_code }} {{ $course->teacher ? '- '.$course->teacher->name : '' }}</div>
                    </div>
                @empty
                    <p class="text-sm text-gray-500">No courses assigned yet.</p>
                @endforelse
            </div>
        </x-filament::section>
    </div>

    <x-filament::section>
        <x-slot name="heading">Events</x-slot>
        <div class="grid gap-3 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($this->events() as $event)
                <div class="rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                    <div class="font-medium">{{ $event->title }}</div>
                    <div class="text-sm text-gray-500">{{ $event->starts_at?->format('M d, Y h:i A') }}</div>
                </div>
            @empty
                <p class="text-sm text-gray-500">No events yet.</p>
            @endforelse
        </div>
    </x-filament::section>
</x-filament-panels::page>

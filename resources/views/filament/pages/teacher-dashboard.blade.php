<x-filament-panels::page>
    <x-filament::section>
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <div class="text-lg font-semibold">{{ auth()->user()->name }}</div>
                <div class="text-sm text-gray-500">{{ auth()->user()->email }}</div>
            </div>
            <x-filament::badge color="success">Teacher Role Active</x-filament::badge>
        </div>
    </x-filament::section>

    <div class="grid gap-4 md:grid-cols-4">
        @foreach ([['Courses', $this->stats()['courses']], ['Students', $this->stats()['students']], ['Marks', $this->stats()['marks']], ['Events', $this->stats()['events']]] as [$label, $value])
            <x-filament::section>
                <div class="text-sm text-gray-500">{{ $label }}</div>
                <div class="mt-2 text-2xl font-semibold">{{ $value }}</div>
            </x-filament::section>
        @endforeach
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        <x-filament::section>
            <x-slot name="heading">My Courses</x-slot>
            <div class="space-y-3">
                @forelse ($this->teacherCourses() as $course)
                    <div class="rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                        <div class="font-medium">{{ $course->name }}</div>
                        <div class="text-sm text-gray-500">
                            {{ $course->course_code }} {{ $course->room ? '- '.$course->room->name : '' }}
                            - {{ $course->students_count }} students
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-500">No courses assigned yet.</p>
                @endforelse
            </div>
        </x-filament::section>

        <x-filament::section>
            <x-slot name="heading">Recent Marks</x-slot>
            <div class="space-y-3">
                @forelse ($this->recentMarks() as $mark)
                    <div class="flex items-center justify-between rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                        <div>
                            <div class="font-medium">{{ $mark->student_name }}</div>
                            <div class="text-sm text-gray-500">
                                {{ $mark->course_name }} - {{ $mark->academic_year }}
                                - {{ $mark->semester === 'semester_2' ? 'Second Semester' : 'First Semester' }}
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-lg font-semibold">{{ $mark->total_score }}</div>
                            <div class="text-xs text-gray-500">Avg: {{ $mark->average_score }}</div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-500">No marks entered yet.</p>
                @endforelse
            </div>
        </x-filament::section>
    </div>
</x-filament-panels::page>

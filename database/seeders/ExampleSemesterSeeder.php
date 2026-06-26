<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Mark;
use App\Models\Room;
use App\Models\Schedule;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ExampleSemesterSeeder extends Seeder
{
    public function run(): void
    {
        Mark::where('course_code', 'CSC101')->delete();
        Course::where('course_code', 'CSC101')->delete();
        Student::where('student_id', 'S-EX-001')->delete();
        Teacher::where('teacher_id', 'T-EX-001')->delete();
        User::whereIn('email', ['teacher.example@mulis.test', 'student.example@mulis.test'])->delete();

        $teacherNames = [
            'Mhamad',
            'Usman',
            'Faxe',
            'Amina',
            'Hassan',
            'Maryan',
            'Abdi',
        ];

        $teachers = collect($teacherNames)->map(function (string $name, int $index): Teacher {
            $number = $index + 1;
            $email = strtolower($name).'.teacher@mulis.test';

            $user = User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $name,
                    'password' => Hash::make('password'),
                ],
            );
            $user->assignRole('Teacher');

            return Teacher::updateOrCreate(
                ['teacher_id' => 'T-'.str_pad((string) $number, 3, '0', STR_PAD_LEFT)],
                [
                    'user_id' => $user->id,
                    'name' => $name,
                    'email' => $email,
                    'phone' => '071000000'.$number,
                    'department' => 'Academic',
                    'qualification' => 'Degree in Education',
                    'hire_date' => now()->toDateString(),
                ],
            );
        });

        $studentRows = [
            ['Ali Noor', 'Grade 9'],
            ['Sara Ahmed', 'Grade 9'],
            ['Omar Yusuf', 'Grade 10'],
            ['Hodan Jama', 'Grade 10'],
            ['Ibrahim Aden', 'Grade 11'],
            ['Fatima Osman', 'Grade 11'],
            ['Khalid Hassan', 'Grade 12'],
        ];

        $students = collect($studentRows)->map(function (array $studentRow, int $index): Student {
            [$name, $grade] = $studentRow;
            $number = $index + 1;
            $email = 'student'.$number.'@mulis.test';

            $user = User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $name,
                    'password' => Hash::make('password'),
                ],
            );
            $user->assignRole('Student');

            return Student::updateOrCreate(
                ['student_id' => 'S-'.str_pad((string) $number, 3, '0', STR_PAD_LEFT)],
                [
                    'user_id' => $user->id,
                    'name' => $name,
                    'email' => $email,
                    'phone' => '072000000'.$number,
                    'class_level' => $grade,
                    'guardian_name' => 'Guardian '.$number,
                    'guardian_phone' => '073000000'.$number,
                    'admission_date' => now()->toDateString(),
                ],
            );
        });

        $courseRows = [
            ['ENG101', 'English', 0, 'R-101'],
            ['PHY101', 'Physics', 1, 'R-102'],
            ['HIS101', 'History', 2, 'R-103'],
            ['CHE101', 'Chemistry', 3, 'LAB-201'],
            ['BIO101', 'Biology', 4, 'LAB-202'],
        ];

        $roomRows = [
            ['R-101', 'Grade 9 Room', 35, 'Classroom', 'Main Block', 'Whiteboard, desks, projector'],
            ['R-102', 'Grade 10 Room', 40, 'Classroom', 'Main Block', 'Whiteboard, desks'],
            ['R-103', 'Grade 11 Room', 45, 'Classroom', 'Main Block', 'Whiteboard, projector'],
            ['LAB-201', 'Chemistry Lab', 30, 'Laboratory', 'Science Block', 'Lab benches, safety equipment'],
            ['LAB-202', 'Biology Lab', 30, 'Laboratory', 'Science Block', 'Microscopes, lab benches'],
        ];

        $rooms = collect($roomRows)->mapWithKeys(function (array $roomRow): array {
            [$code, $name, $capacity, $type, $building, $resources] = $roomRow;

            return [
                $code => Room::updateOrCreate(
                    ['room_code' => $code],
                    [
                        'name' => $name,
                        'capacity' => $capacity,
                        'type' => $type,
                        'building' => $building,
                        'resources' => $resources,
                    ],
                ),
            ];
        });

        $courses = collect($courseRows)->map(function (array $courseRow) use ($teachers, $students, $rooms): Course {
            [$code, $name, $teacherIndex, $roomCode] = $courseRow;

            $course = Course::updateOrCreate(
                ['course_code' => $code],
                [
                    'name' => $name,
                    'teacher_id' => $teachers[$teacherIndex]->id,
                    'room_id' => $rooms[$roomCode]->id,
                    'class_level' => 'Grade 9 - Grade 12',
                    'credit_hours' => 3,
                    'description' => $name.' example course.',
                ],
            );

            $course->students()->syncWithoutDetaching(
                $students->mapWithKeys(fn (Student $student): array => [
                    $student->id => ['enrolled_at' => now()->toDateString()],
                ])->all()
            );

            return $course;
        });

        $courses->each(function (Course $course, int $courseIndex) use ($students): void {
            $student = $students[$courseIndex];
            $assignment = 15 + $courseIndex;
            $test = 14 + $courseIndex;
            $midExam = 20 + $courseIndex;
            $finalExam = 30 + $courseIndex;
            $attendance = 8 + $courseIndex;

            Mark::updateOrCreate(
                [
                    'student_identifier' => $student->student_id,
                    'course_code' => $course->course_code,
                    'academic_year' => '2026',
                    'semester' => 'semester_1',
                ],
                [
                    'student_id' => $student->id,
                    'course_id' => $course->id,
                    'teacher_id' => $course->teacher_id,
                    'student_name' => $student->name,
                    'course_name' => $course->name,
                    'assignment_score' => $assignment,
                    'test_score' => $test,
                    'mid_exam_score' => $midExam,
                    'final_exam_score' => $finalExam,
                    'attendance_score' => $attendance,
                    'remarks' => 'Example first-semester mark for '.$course->name.'.',
                ],
            );
        });

        $scheduleRows = [
            'ENG101' => ['Monday', '08:00', '09:00'],
            'PHY101' => ['Tuesday', '09:00', '10:00'],
            'HIS101' => ['Wednesday', '10:00', '11:00'],
            'CHE101' => ['Thursday', '11:00', '12:00'],
            'BIO101' => ['Friday', '12:00', '13:00'],
        ];

        $courses->each(function (Course $course) use ($students, $scheduleRows): void {
            [$day, $start, $end] = $scheduleRows[$course->course_code];

            $students->each(function (Student $student) use ($course, $day, $start, $end): void {
                Schedule::updateOrCreate(
                    [
                        'course_id' => $course->id,
                        'student_id' => $student->id,
                        'academic_year' => '2026',
                        'semester' => 'semester_1',
                        'day_of_week' => $day,
                        'starts_at' => $start,
                    ],
                    [
                        'teacher_id' => $course->teacher_id,
                        'room_id' => $course->room_id,
                        'ends_at' => $end,
                        'notes' => 'Example first-semester schedule.',
                    ],
                );
            });
        });
    }
}

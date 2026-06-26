<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Event;
use App\Models\Mark;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class PortalController extends Controller
{
    public function home(): View
    {
        return view('welcome', [
            'events' => Event::query()
                ->where('is_published', true)
                ->where('starts_at', '>=', now()->subDay())
                ->orderBy('starts_at')
                ->limit(4)
                ->get(),
        ]);
    }

    public function loginForm(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'role' => ['required', 'in:Admin,Teacher,Student'],
        ]);

        if (! Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password']], $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Email ykn password sirrii miti.'])->onlyInput('email');
        }

        $request->session()->regenerate();

        $allowedForSelectedRole = match ($credentials['role']) {
            'Admin' => $request->user()->hasAnyRole(['Admin', 'admin', 'super_admin']),
            'Teacher' => $request->user()->hasAnyRole(['Teacher', 'teacher']),
            'Student' => $request->user()->hasAnyRole(['Student', 'student']),
        };

        if (! $allowedForSelectedRole) {
            Auth::logout();

            return back()->withErrors(['role' => 'Role filatte account kanaaf hin hayyamamne.'])->onlyInput('email');
        }

        return redirect()->route('portal.dashboard');
    }

    public function registerForm(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'role' => ['required', 'in:Teacher,Student'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', 'min:8'],
            'identifier' => ['required', 'string', 'max:50'],
            'phone' => ['nullable', 'string', 'max:50'],
            'class_level' => ['required_if:role,Student', 'nullable', 'string', 'max:100'],
            'department' => ['required_if:role,Teacher', 'nullable', 'string', 'max:100'],
        ]);

        $idRule = $data['role'] === 'Student'
            ? Student::where('student_id', $data['identifier'])->exists()
            : Teacher::where('teacher_id', $data['identifier'])->exists();

        if ($idRule) {
            return back()->withErrors(['identifier' => 'ID kun duraan galmaaheera.'])->withInput();
        }

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'password' => Hash::make($data['password']),
        ]);
        $user->assignRole($data['role']);

        if ($data['role'] === 'Student') {
            Student::create([
                'user_id' => $user->id,
                'student_id' => $data['identifier'],
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'class_level' => $data['class_level'],
                'admission_date' => now()->toDateString(),
            ]);
        } else {
            Teacher::create([
                'user_id' => $user->id,
                'teacher_id' => $data['identifier'],
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'department' => $data['department'],
                'hire_date' => now()->toDateString(),
            ]);
        }

        Auth::login($user);

        return redirect()->route('portal.dashboard');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    public function dashboard(Request $request): View
    {
        $user = $request->user();
        $events = Event::where('is_published', true)->orderBy('starts_at')->limit(6)->get();

        if ($user->hasAnyRole(['Teacher', 'teacher'])) {
            $teacher = $user->teacher;

            return view('portal.teacher', [
                'teacher' => $teacher,
                'courses' => Course::where('teacher_id', $teacher?->id)->with('room')->get(),
                'students' => Student::orderBy('name')->get(),
                'marks' => Mark::where('teacher_id', $teacher?->id)->latest()->limit(10)->get(),
                'events' => $events,
            ]);
        }

        if ($user->hasAnyRole(['Student', 'student'])) {
            $student = $user->student;

            return view('portal.student', [
                'student' => $student,
                'marks' => Mark::where('student_id', $student?->id)->orderByDesc('academic_year')->get(),
                'events' => $events,
            ]);
        }

        return view('portal.admin', [
            'studentsCount' => Student::count(),
            'teachersCount' => Teacher::count(),
            'coursesCount' => Course::count(),
            'roomsCount' => \App\Models\Room::count(),
            'events' => $events,
        ]);
    }

    public function storeMark(Request $request): RedirectResponse
    {
        abort_unless($request->user()->hasAnyRole(['Teacher', 'teacher']), 403);

        $teacher = $request->user()->teacher;
        abort_unless($teacher, 403);

        $data = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'course_id' => ['required', 'exists:courses,id'],
            'academic_year' => ['required', 'string', 'max:20'],
            'score' => ['required', 'integer', 'between:0,100'],
            'remarks' => ['nullable', 'string', 'max:1000'],
        ]);

        $course = Course::where('id', $data['course_id'])->where('teacher_id', $teacher->id)->firstOrFail();
        $student = Student::findOrFail($data['student_id']);

        Mark::updateOrCreate(
            [
                'student_identifier' => $student->student_id,
                'course_code' => $course->course_code,
                'academic_year' => $data['academic_year'],
            ],
            [
                'student_id' => $student->id,
                'course_id' => $course->id,
                'teacher_id' => $teacher->id,
                'student_name' => $student->name,
                'course_name' => $course->name,
                'score' => $data['score'],
                'remarks' => $data['remarks'] ?? null,
            ]
        );

        return back()->with('status', 'Mark saved successfully.');
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'phone' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string', 'max:255'],
        ]);

        $request->user()->update($data);
        $request->user()->student?->update(['phone' => $data['phone'] ?? null]);
        $request->user()->teacher?->update(['phone' => $data['phone'] ?? null]);

        return back()->with('status', 'Profile updated.');
    }
}

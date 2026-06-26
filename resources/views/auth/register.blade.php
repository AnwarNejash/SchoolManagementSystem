@extends('layouts.portal', ['title' => 'Register'])

@section('content')
    <div class="mx-auto max-w-2xl rounded-lg border border-slate-200 bg-white p-6">
        <h1 class="text-2xl font-semibold">Create Portal Account</h1>

        <form method="POST" action="{{ route('portal.register.store') }}" class="mt-6 grid gap-4 md:grid-cols-2">
            @csrf
            <div>
                <label class="text-sm font-medium" for="role">Role</label>
                <select class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2" id="role" name="role" required>
                    @foreach (['Student', 'Teacher'] as $role)
                        <option value="{{ $role }}" @selected(old('role') === $role)>{{ $role }}</option>
                    @endforeach
                </select>
                @error('role') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="text-sm font-medium" for="identifier">Student/Teacher ID</label>
                <input class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2" id="identifier" name="identifier" value="{{ old('identifier') }}" required>
                @error('identifier') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="text-sm font-medium" for="name">Full name</label>
                <input class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2" id="name" name="name" value="{{ old('name') }}" required>
                @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="text-sm font-medium" for="email">Email</label>
                <input class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2" id="email" name="email" type="email" value="{{ old('email') }}" required>
                @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="text-sm font-medium" for="phone">Phone</label>
                <input class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2" id="phone" name="phone" value="{{ old('phone') }}">
            </div>
            <div>
                <label class="text-sm font-medium" for="class_level">Class level</label>
                <input class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2" id="class_level" name="class_level" value="{{ old('class_level') }}">
                @error('class_level') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="text-sm font-medium" for="department">Department</label>
                <input class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2" id="department" name="department" value="{{ old('department') }}">
                @error('department') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="text-sm font-medium" for="password">Password</label>
                <input class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2" id="password" name="password" type="password" required>
                @error('password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="text-sm font-medium" for="password_confirmation">Confirm password</label>
                <input class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2" id="password_confirmation" name="password_confirmation" type="password" required>
            </div>
            <div class="md:col-span-2">
                <button class="w-full rounded-md bg-slate-900 px-4 py-2 text-white" type="submit">Create Account</button>
            </div>
        </form>
    </div>
@endsection

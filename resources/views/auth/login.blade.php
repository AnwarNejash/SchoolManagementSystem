@extends('layouts.portal', ['title' => 'Login'])

@section('content')
    <div class="mx-auto max-w-md rounded-lg border border-slate-200 bg-white p-6">
        <h1 class="text-2xl font-semibold">Login</h1>

        <form method="POST" action="{{ route('portal.login') }}" class="mt-6 space-y-4">
            @csrf
            <div>
                <label class="text-sm font-medium" for="role">Role</label>
                <select class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2" id="role" name="role" required>
                    @foreach (['Admin', 'Teacher', 'Student'] as $role)
                        <option value="{{ $role }}" @selected(old('role') === $role)>{{ $role }}</option>
                    @endforeach
                </select>
                @error('role') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="text-sm font-medium" for="email">Email</label>
                <input class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2" id="email" name="email" type="email" value="{{ old('email') }}" required>
                @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="text-sm font-medium" for="password">Password</label>
                <input class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2" id="password" name="password" type="password" required>
                @error('password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <label class="flex items-center gap-2 text-sm">
                <input class="rounded border-slate-300" type="checkbox" name="remember" value="1">
                Remember me
            </label>
            <button class="w-full rounded-md bg-slate-900 px-4 py-2 text-white" type="submit">Login</button>
        </form>
    </div>
@endsection

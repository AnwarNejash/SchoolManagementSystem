<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Mulis School Management System' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-50 text-slate-900">
    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4">
            <a href="{{ route('home') }}" class="text-lg font-semibold">Mulis School</a>
            <nav class="flex items-center gap-3 text-sm">
                @auth
                    <a class="rounded-md px-3 py-2 hover:bg-slate-100" href="{{ route('portal.dashboard') }}">Portal</a>
                    <a class="rounded-md px-3 py-2 hover:bg-slate-100" href="{{ url('/admin') }}">Admin</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="rounded-md bg-slate-900 px-3 py-2 text-white" type="submit">Logout</button>
                    </form>
                @else
                    <a class="rounded-md px-3 py-2 hover:bg-slate-100" href="{{ route('login') }}">Login</a>
                    <a class="rounded-md bg-slate-900 px-3 py-2 text-white" href="{{ route('portal.register') }}">Register</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="mx-auto max-w-6xl px-4 py-8">
        @if (session('status'))
            <div class="mb-6 rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                {{ session('status') }}
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>

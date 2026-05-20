<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full text-slate-800 antialiased">
    <header class="bg-white shadow-sm">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4">
            <a href="{{ url('/') }}" class="text-lg font-semibold text-indigo-600">
                {{ config('app.name', 'Booking') }}
            </a>
            <nav class="flex items-center gap-4 text-sm">
                @auth
                    <a href="{{ route('dashboard') }}" class="text-slate-600 hover:text-indigo-600">Dashboard</a>
                    <a href="{{ route('hotels.index') }}" class="text-slate-600 hover:text-indigo-600">Hotels</a>
                    <a href="{{ route('rooms.index') }}" class="text-slate-600 hover:text-indigo-600">Rooms</a>
                @endauth
                <a href="{{ route('search.index') }}" class="text-slate-600 hover:text-indigo-600">Search</a>
                <a href="{{ url('/docs') }}" class="text-slate-600 hover:text-indigo-600">API docs</a>
                @auth
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-slate-600 hover:text-indigo-600">Logout ({{ auth()->user()->name }})</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="rounded bg-indigo-600 px-3 py-1.5 text-white hover:bg-indigo-700">Login</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="mx-auto max-w-6xl px-4 py-8">
        @if (session('status'))
            <div class="mb-4 rounded border border-green-200 bg-green-50 px-4 py-2 text-sm text-green-800">
                {{ session('status') }}
            </div>
        @endif

        {{ $slot ?? '' }}
        @yield('content')
    </main>

    <footer class="mt-12 py-6 text-center text-xs text-slate-400">
        &copy; {{ date('Y') }} {{ config('app.name') }}
    </footer>
</body>
</html>

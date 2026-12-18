<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'JelajahAceh')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-50 text-slate-800 min-h-screen">

    <nav class="bg-emerald-900 text-white shadow">
        <div class="max-w-6xl mx-auto px-4 py-4 flex flex-wrap items-center justify-between gap-4">

            <a href="{{ route('places.index') }}" class="font-bold text-xl">
                🌿 JelajahAceh
            </a>

            @auth
                <div class="flex flex-wrap items-center gap-5 text-sm">
                    <a href="{{ route('places.index') }}" class="hover:text-emerald-200">
                        Jelajah Tempat
                    </a>

                    <a href="{{ route('tasks.index') }}" class="hover:text-emerald-200">
                        Rencana Kunjungan Saya
                    </a>

                    <span class="text-emerald-200">
                        {{ auth()->user()->name }}
                    </span>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="underline hover:text-emerald-200">
                            Keluar
                        </button>
                    </form>
                </div>
            @else
                <div class="flex gap-4">
                    <a href="{{ route('login') }}" class="hover:text-emerald-200">
                        Masuk
                    </a>

                    <a href="{{ route('register') }}" class="hover:text-emerald-200">
                        Daftar
                    </a>
                </div>
            @endauth

        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4 py-8">

        @if(session('success'))
            <div class="mb-5 rounded-lg bg-emerald-100 text-emerald-800 p-3">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-5 rounded-lg bg-red-100 text-red-700 p-3">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')

    </main>

    <footer class="text-center text-slate-500 text-sm py-8">
        JelajahAceh — Temukan pesona wisata dan kuliner Aceh.
    </footer>

</body>
</html>

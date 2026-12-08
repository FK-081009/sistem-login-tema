<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $judul }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen">
    <nav class="{{ $warna }} text-white px-6 py-4 flex items-center justify-between shadow">
        <span class="font-bold text-lg">{{ $judul }}</span>
        <div class="flex items-center gap-4">
            <span class="text-sm">{{ auth()->user()->name }}</span>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="bg-white text-slate-800 text-sm font-semibold px-3 py-1.5 rounded">
                    Logout
                </button>
            </form>
        </div>
    </nav>

    <main class="max-w-4xl mx-auto p-6">
        <div class="bg-white rounded-xl shadow p-6">
            <h2 class="text-base font-semibold text-slate-700 mb-4">
                Role Aktif: {{ auth()->user()->role }}
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @foreach ($menu as $item)
                    <div class="border border-slate-200 rounded-lg p-4 bg-slate-50 font-medium text-slate-800">
                        {{ $item }}
                    </div>
                @endforeach
            </div>
        </div>
    </main>
</body>
</html>
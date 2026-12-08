<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Multi-Tema</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-md rounded-xl shadow p-6">
        <h1 class="text-2xl font-bold text-slate-800 text-center mb-6">Login Sistem</h1>

        @if (session('error'))
            <div class="mb-4 p-3 rounded bg-red-100 text-red-700 text-sm">
                {{ session('error') }}
            </div>
        @endif

        @if (session('success'))
            <div class="mb-4 p-3 rounded bg-green-100 text-green-700 text-sm">
                {{ session('success') }}
            </div>
        @endif

        <form action="/login" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                       class="w-full border border-slate-300 rounded-lg px-3 py-2">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                <input type="password" name="password" required
                       class="w-full border border-slate-300 rounded-lg px-3 py-2">
            </div>

            <button type="submit"
                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 rounded-lg">
                Masuk
            </button>
        </form>

        <div class="mt-6 pt-4 border-t text-xs text-slate-600 space-y-1">
            <p class="font-semibold">Akun uji coba (password: <code>password123</code>):</p>
            <p>1. Rumah Sakit: <code>rs@gmail.com</code></p>
            <p>2. Rumah Makan: <code>rm@gmail.com</code></p>
            <p>3. Toko: <code>toko@gmail.com</code></p>
        </div>
    </div>
</body>
</html>
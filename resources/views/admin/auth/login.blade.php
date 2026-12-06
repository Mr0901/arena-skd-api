<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — Arena SKD</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-[#172554] via-[#1E40AF] to-blue-900 flex items-center justify-center p-4 font-sans antialiased">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl overflow-hidden border border-blue-100/20">
        <div class="bg-[#1E40AF] px-8 py-6 text-white border-b-4 border-[#F59E0B]">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl bg-[#F59E0B] text-blue-950 font-extrabold text-lg flex items-center justify-center shadow">
                    AS
                </div>
                <div>
                    <h1 class="text-xl font-extrabold tracking-tight">Arena SKD</h1>
                    <p class="text-xs text-blue-100">Portal Administrator & Quality Assurance Soal</p>
                </div>
            </div>
        </div>

        <div class="p-8 space-y-5">
            @if (session('success'))
                <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-700 mb-1.5">Email Admin</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                           placeholder="admin@arenaskd.id"
                           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#1E40AF] focus:border-[#1E40AF]">
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-slate-700 mb-1.5">Kata Sandi</label>
                    <input id="password" type="password" name="password" required
                           placeholder="••••••••"
                           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#1E40AF] focus:border-[#1E40AF]">
                </div>

                <div class="flex items-center justify-between text-sm">
                    <label class="inline-flex items-center gap-2 text-slate-600 cursor-pointer">
                        <input type="checkbox" name="remember" value="1" class="rounded border-slate-300 text-[#1E40AF] focus:ring-[#1E40AF]">
                        <span>Ingat sesi saya</span>
                    </label>
                </div>

                <button type="submit"
                        class="w-full py-3 px-4 rounded-xl bg-[#1E40AF] hover:bg-blue-900 text-white font-bold text-sm shadow-md transition flex items-center justify-center gap-2">
                    <span>Masuk ke Panel Admin</span>
                    <span class="w-2 h-2 rounded-full bg-[#F59E0B]"></span>
                </button>
            </form>

            <div class="pt-4 border-t border-slate-100 text-center text-xs text-slate-400">
                Simulasi CAT CPNS Berstandar KepmenPANRB No. 674 Tahun 2026
            </div>
        </div>
    </div>
</body>
</html>

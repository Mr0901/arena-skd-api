<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') — Arena SKD</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        korpri: {
                            DEFAULT: '#1E40AF',
                            dark: '#172554',
                            light: '#DBEAFE',
                        },
                        emas: {
                            DEFAULT: '#F59E0B',
                            dark: '#D97706',
                            light: '#FEF3C7',
                        },
                    },
                },
            },
        };
    </script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased font-sans">
    @php
        $openReportsBadge = \App\Models\QuestionReport::query()->open()->count();
    @endphp

    <div class="min-h-screen flex flex-col lg:flex-row">
        <!-- Sidebar -->
        <aside class="w-full lg:w-64 bg-[#1E40AF] text-white flex-shrink-0 flex flex-col shadow-xl">
            <div class="px-6 py-5 border-b border-blue-700/60 flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-[#F59E0B] text-blue-950 font-extrabold flex items-center justify-center shadow">
                    AS
                </div>
                <div>
                    <div class="font-bold text-lg leading-tight tracking-tight">Arena SKD</div>
                    <div class="text-xs text-blue-200 font-medium">Admin & QA Panel</div>
                </div>
            </div>

            <nav class="flex-1 px-4 py-5 space-y-1.5 text-sm font-medium">
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.dashboard') ? 'bg-white/15 text-white shadow-sm ring-1 ring-[#F59E0B]/60' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                    <span>Dashboard Utama</span>
                    @if(request()->routeIs('admin.dashboard'))
                        <span class="w-2 h-2 rounded-full bg-[#F59E0B]"></span>
                    @endif
                </a>

                <a href="{{ route('admin.packages.index') }}"
                   class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.packages.*') ? 'bg-white/15 text-white shadow-sm ring-1 ring-[#F59E0B]/60' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                    <span>Paket Tryout</span>
                    @if(request()->routeIs('admin.packages.*'))
                        <span class="w-2 h-2 rounded-full bg-[#F59E0B]"></span>
                    @endif
                </a>

                <a href="{{ route('admin.questions.index') }}"
                   class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.questions.*') ? 'bg-white/15 text-white shadow-sm ring-1 ring-[#F59E0B]/60' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                    <span>Bank Soal & QA</span>
                    @if(request()->routeIs('admin.questions.*'))
                        <span class="w-2 h-2 rounded-full bg-[#F59E0B]"></span>
                    @endif
                </a>

                <a href="{{ route('admin.reports.index') }}"
                   class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.reports.*') ? 'bg-white/15 text-white shadow-sm ring-1 ring-[#F59E0B]/60' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                    <span>Tiket Laporan Soal</span>
                    @if($openReportsBadge > 0)
                        <span class="px-2 py-0.5 text-xs font-bold rounded-full bg-[#F59E0B] text-blue-950">
                            {{ $openReportsBadge }}
                        </span>
                    @endif
                </a>
            </nav>

            <div class="p-4 border-t border-blue-700/60 bg-blue-950/30 text-xs text-blue-200">
                <div class="font-semibold text-white">Standar KepmenPANRB</div>
                <div>No. 674 Tahun 2026</div>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col min-w-0">
            <header class="bg-white border-b border-slate-200 px-6 py-4 flex items-center justify-between gap-4">
                <div>
                    <h1 class="text-xl font-bold text-slate-900">@yield('page_title', 'Dashboard')</h1>
                    @hasSection('page_subtitle')
                        <p class="text-sm text-slate-500 mt-0.5">@yield('page_subtitle')</p>
                    @endif
                </div>

                <div class="flex items-center gap-4">
                    <div class="hidden sm:block text-right">
                        <div class="text-sm font-semibold text-slate-800">{{ auth()->user()->name }}</div>
                        <div class="text-xs text-[#1E40AF] font-medium">Administrator</div>
                    </div>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit"
                                class="px-3.5 py-2 text-xs font-semibold rounded-lg border border-slate-200 text-slate-700 hover:bg-red-50 hover:text-red-700 hover:border-red-200 transition">
                            Keluar
                        </button>
                    </form>
                </div>
            </header>

            <main class="flex-1 p-6 max-w-7xl w-full mx-auto space-y-6">
                @if (session('success'))
                    <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800 font-medium flex items-center justify-between">
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800 font-medium">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800">
                        <div class="font-bold mb-1">Periksa kembali isian formulir:</div>
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>

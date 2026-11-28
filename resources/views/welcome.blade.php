<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Aplikasi Pengelolaan Data') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex flex-col justify-between relative overflow-x-hidden">

    <!-- Efek cahaya halus di latar belakang -->
    <div class="pointer-events-none fixed inset-0 -z-10 overflow-hidden">
        <div class="absolute -top-40 left-1/2 -translate-x-1/2 w-[42rem] h-[24rem] rounded-full bg-indigo-600/20 blur-3xl"></div>
        <div class="absolute bottom-0 right-1/4 w-[28rem] h-[16rem] rounded-full bg-sky-500/10 blur-3xl"></div>
    </div>

    <!-- Header minimal -->
    <header class="w-full max-w-4xl mx-auto px-6 py-6 flex items-center justify-between">
        <div class="flex items-center gap-2.5">
            </div>
            <span class="font-semibold text-sm text-slate-900 tracking-tight">Pengelolaan Data Laravel</span>
        </div>
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-white text-emerald-700 border border-slate-200 shadow-xs">
            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
            Online
        </span>
    </header>

    <!-- Konten Utama -->
    <main class="w-full max-w-3xl mx-auto px-6 py-12 text-center">
        <div class="inline-block px-3.5 py-1.5 rounded-full bg-indigo-50 border border-indigo-100 text-indigo-700 text-xs font-semibold tracking-wide mb-6">
            PRAKTIKUM PEMROGRAMAN WEB PERTEMUAN 13
        </div>

        <h1 class="text-3xl sm:text-5xl font-bold text-slate-900 tracking-tight leading-tight">
            {{ config('app.name', 'Aplikasi Pengelolaan Data') }}
        </h1>

        <p class="mt-5 text-base sm:text-lg text-slate-600 max-w-xl mx-auto leading-relaxed">
            Halaman resmi website pengelolaan data berbasis framework Laravel yang telah di-deploy secara online dengan koneksi HTTPS.
        </p>

        <!-- Informasi Ringkas Sistem -->
        <div class="mt-10 bg-white/90 backdrop-blur border border-slate-200 rounded-2xl p-6 shadow-sm max-w-xl mx-auto">
            <div class="grid grid-cols-3 gap-4 divide-x divide-slate-100">
                <div>
                    <p class="text-[11px] uppercase tracking-wider text-slate-400 font-semibold">Framework</p>
                    <p class="text-sm font-semibold text-slate-800 mt-1">Laravel {{ Illuminate\Foundation\Application::VERSION }}</p>
                </div>
                <div>
                    <p class="text-[11px] uppercase tracking-wider text-slate-400 font-semibold">Runtime</p>
                    <p class="text-sm font-semibold text-slate-800 mt-1">PHP {{ PHP_MAJOR_VERSION }}.{{ PHP_MINOR_VERSION }}</p>
                </div>
                <div>
                    <p class="text-[11px] uppercase tracking-wider text-slate-400 font-semibold">Mode</p>
                    <p class="text-sm font-semibold text-indigo-600 mt-1 capitalize">{{ app()->environment() }}</p>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="w-full max-w-4xl mx-auto px-6 py-6 text-center text-xs text-slate-400">
        &copy; {{ date('Y') }} Bagas Rizvito Akbar Ramadhan &bull; Aplikasi Pengelolaan Data
    </footer>

</body>
</html>
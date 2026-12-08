<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - PunkLaundry</title>
    <!-- Gunakan Vite di production: @vite('resources/css/app.css') -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .glass-panel {
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }
    </style>
</head>
<body class="bg-slate-950 text-slate-300 font-sans h-screen flex overflow-hidden selection:bg-cyan-500 selection:text-white">

    <!-- Sidebar -->
    <aside class="w-64 glass-panel flex flex-col shadow-2xl z-20">
        <div class="h-16 flex items-center justify-center border-b border-white/10">
            <h1 class="text-xl font-black text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-blue-500 tracking-wider">
                LAUNDRY.SYS
            </h1>
        </div>
        <nav class="flex-1 p-4 space-y-2 overflow-y-auto">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/5 transition-all {{ request()->routeIs('dashboard') ? 'bg-cyan-500/20 text-cyan-400 border border-cyan-500/30' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                Dashboard
            </a>
            <a href="{{ route('transaksi.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/5 transition-all {{ request()->routeIs('transaksi.*') ? 'bg-cyan-500/20 text-cyan-400 border border-cyan-500/30' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                Transaksi
            </a>
            <!-- Tambahkan link Karyawan, Pelanggan, Jenis Barang di sini -->
        </nav>
    </aside>

    <!-- Main Wrapper -->
    <main class="flex-1 flex flex-col relative">
        <!-- Background Ornaments -->
        <div class="absolute top-[-10%] left-[-10%] w-96 h-96 bg-cyan-600/20 rounded-full blur-[100px] pointer-events-none"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-96 h-96 bg-blue-600/10 rounded-full blur-[100px] pointer-events-none"></div>

        <!-- Topbar -->
        <header class="h-16 glass-panel flex items-center justify-between px-8 z-10 border-b border-white/10">
            <h2 class="text-lg font-semibold text-slate-200">@yield('title')</h2>
            <div class="flex items-center gap-4">
                <span class="text-sm text-slate-400">Admin</span>
                <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-cyan-500 to-blue-500 p-[2px]">
                    <div class="w-full h-full bg-slate-900 rounded-full border border-slate-800"></div>
                </div>
            </div>
        </header>

        <!-- Dynamic Content -->
        <div class="flex-1 overflow-y-auto p-8 z-10">
            @yield('content')
        </div>
    </main>

    @stack('scripts')
</body>
</html>
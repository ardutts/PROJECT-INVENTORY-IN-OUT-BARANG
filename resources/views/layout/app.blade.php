<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventaris Pro - Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .sidebar-gradient { background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%); }
        .glass-card { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(12px); border: 1px solid rgba(226, 232, 240, 0.8); }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
    </style>
</head>
<body class="bg-[#f8fafc] flex h-screen overflow-hidden">

    <aside class="w-72 sidebar-gradient text-slate-400 flex-shrink-0 hidden lg:flex flex-col shadow-2xl">
        <div class="p-8 flex items-center gap-4">
            <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center shadow-lg shadow-indigo-500/30 transition-transform hover:scale-105">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 11m8 4V11"></path>
                </svg>
            </div>
            <div class="flex flex-col">
                <span class="font-bold text-white text-lg leading-none tracking-tight">Inventaris<span class="text-indigo-400">Pro</span></span>
                <span class="text-[10px] uppercase tracking-[0.2em] font-bold text-slate-500 mt-1">Management System</span>
            </div>
        </div>

        <nav class="flex-1 px-6 space-y-1.5 mt-4">
            <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest px-3 mb-4">Main Menu</p>
            
            <a href="/inventaris" class="flex items-center gap-3.5 px-4 py-3 rounded-xl transition-all duration-300 group
                {{ request()->is('inventaris') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/20' : 'hover:bg-slate-800/50 hover:text-white' }}">
                <svg class="w-5 h-5 {{ request()->is('inventaris') ? 'text-white' : 'text-slate-500 group-hover:text-indigo-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 11m8 4V11"></path>
                </svg>
                <span class="font-semibold text-sm">Stok Barang</span>
            </a>

            <a href="/users" class="flex items-center gap-3.5 px-4 py-3 rounded-xl transition-all duration-300 group
                {{ request()->is('users') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/20' : 'hover:bg-slate-800/50 hover:text-white' }}">
                 <svg class="w-5 h-5 {{ Request::is('users*') ? 'text-white' : 'text-indigo-300 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
                <span class="font-semibold text-sm">Manajemen User</span>
            </a>
        </nav>

        <div class="p-6">
            <div class="bg-slate-800/40 rounded-2xl p-4 border border-slate-700/50">
                <form action="/logout" method="POST">
                    @csrf
                    <button class="flex items-center justify-center gap-2 w-full py-2.5 rounded-lg text-red-400 font-bold text-xs hover:bg-red-500/10 transition-colors uppercase tracking-widest">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                        </svg>
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <main class="flex-1 flex flex-col min-w-0 overflow-hidden relative">
        <header class="bg-white/80 backdrop-blur-md border-b border-slate-200 h-20 flex items-center justify-between px-10 flex-shrink-0 z-20">
            <div>
                <h2 class="text-xl font-bold text-slate-800 tracking-tight">@yield('page-title', 'Dashboard')</h2>
                <p class="text-xs text-slate-400 font-medium">Selamat datang kembali, {{ explode(' ', Auth::user()->name ?? 'Administrator')[0] }}!</p>
            </div>
            
            <div class="flex items-center gap-6">
                <div class="h-8 w-[1px] bg-slate-200 hidden sm:block"></div>
                <div class="flex items-center gap-4 group cursor-pointer">
                    <div class="text-right hidden sm:block">
                        <p class="text-sm font-bold text-slate-800 group-hover:text-indigo-600 transition-colors">{{ Auth::user()->name ?? 'Admin' }}</p>
                        <span class="px-2 py-0.5 bg-indigo-50 text-indigo-600 rounded text-[10px] font-bold uppercase tracking-wider">
                            {{ Auth::user()->role->name ?? 'Superadmin' }}
                        </span>
                    </div>
                    <div class="relative">
                        <div class="w-11 h-11 rounded-xl bg-gradient-to-tr from-indigo-600 to-violet-500 flex items-center justify-center text-white font-bold shadow-lg shadow-indigo-200 ring-2 ring-white">
                            {{ strtoupper(substr(Auth::user()->name ?? 'A',0,1)) }}
                        </div>
                        <div class="absolute -bottom-1 -right-1 w-4 h-4 bg-green-500 border-2 border-white rounded-full"></div>
                    </div>
                </div>
            </div>
        </header>

        <section class="p-10 overflow-y-auto scroll-smooth h-full">
            <div class="max-w-7xl mx-auto">
                @yield('content')
            </div>
        </section>
    </main>

</body>
</html>
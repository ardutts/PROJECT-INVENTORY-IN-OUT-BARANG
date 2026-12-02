<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen User - Inventaris Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
        .sidebar-indigo { background: linear-gradient(180deg, #1e1b4b 0%, #312e81 100%); }
        .glass-card { background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px); border: 1px solid rgba(226, 232, 240, 0.8); }
        @keyframes slideIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .animate-slide { animation: slideIn 0.4s ease-out forwards; }
    </style>
</head>
<body class="flex h-screen overflow-hidden text-slate-700">

    <aside class="w-72 sidebar-indigo text-indigo-100 flex-shrink-0 hidden lg:flex flex-col shadow-2xl">
        <div class="p-8 flex items-center gap-3">
            <div class="w-10 h-10 bg-indigo-500 rounded-xl flex items-center justify-center shadow-lg">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
            </div>
            <span class="font-bold text-xl tracking-tight text-white">Inventaris<span class="text-indigo-400">Pro</span></span>
        </div>

        <nav class="flex-1 px-6 space-y-2">
            <a href="/dashboard" class="flex items-center gap-4 p-4 rounded-2xl {{ Request::is('dashboard') ? 'bg-indigo-500/20 text-white border border-indigo-400/30 shadow-inner' : 'hover:bg-white/5 transition-all group' }}">
                <svg class="w-5 h-5 {{ Request::is('dashboard') ? 'text-white' : 'text-indigo-300 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
                <span class="{{ Request::is('dashboard') ? 'font-bold' : 'font-medium group-hover:text-white' }}">Dashboard Admin</span>
            </a>

            <a href="/inventaris" class="flex items-center gap-4 p-4 rounded-2xl {{ Request::is('inventaris') ? 'bg-indigo-500/20 text-white border border-indigo-400/30 shadow-inner' : 'hover:bg-white/5 transition-all group' }}">
                                <svg class="w-5 h-5 text-indigo-300 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>

                <span class="{{ Request::is('inventaris') ? 'font-bold' : 'font-medium group-hover:text-white' }}">Stok Barang</span>
            </a>

            <a href="/users" class="flex items-center gap-4 p-4 rounded-2xl {{ Request::is('users*') ? 'bg-indigo-500/20 text-white border border-indigo-400/30 shadow-inner' : 'hover:bg-white/5 transition-all group' }}">
                <svg class="w-5 h-5 {{ Request::is('users*') ? 'text-white' : 'text-indigo-300 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
                <span class="{{ Request::is('users*') ? 'font-bold' : 'font-medium group-hover:text-white' }}">Manajemen User</span>
            </a>

            <a href="/laporan" class="flex items-center gap-4 p-4 rounded-2xl {{ Request::is('laporan*') ? 'bg-indigo-500/20 text-white border border-indigo-400/30 shadow-inner' : 'hover:bg-white/5 transition-all group' }}">
                <svg class="w-5 h-5 {{ Request::is('laporan*') ? 'text-white' : 'text-indigo-300 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
</svg>
                <span class="{{ Request::is('laporan*') ? 'font-bold' : 'font-medium group-hover:text-white' }}">Laporan & Riwayat</span>
            </a>
        </nav>

        <div class="p-6 border-t border-indigo-800/50">
            <form action="/logout" method="POST">@csrf
                <button class="flex items-center gap-3 w-full p-4 rounded-2xl text-rose-300 hover:bg-rose-500/10 transition-all font-semibold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 overflow-y-auto">
        <header class="bg-white/80 backdrop-blur-md border-b border-slate-200 h-20 flex items-center justify-between px-10 sticky top-0 z-20">
            <div>
                <h2 class="font-bold text-slate-800 text-xl tracking-tight">Pengguna Sistem</h2>
                <p class="text-xs text-slate-400 font-medium uppercase tracking-wider">Dashboard / Akses Kontrol</p>
            </div>
            <div class="flex items-center gap-4 bg-slate-50 p-2 rounded-2xl border border-slate-100 shadow-sm">
                <div class="text-right px-2">
                    <p class="text-sm font-bold text-slate-800">{{ auth()->user()->name }}</p>
                    <span class="text-[10px] font-bold text-indigo-500 uppercase tracking-tighter">{{ auth()->user()->role->name ?? 'Admin' }}</span>
                </div>
                <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center font-bold text-white shadow-lg">
                    {{ substr(auth()->user()->name,0,1) }}
                </div>
            </div>
        </header>

        <div class="p-10 space-y-8 animate-slide">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div>
                    <h3 class="text-3xl font-extrabold text-slate-900 tracking-tight">Daftar Pengguna</h3>
                    <p class="text-slate-500 mt-1">Kelola peran dan izin akses setiap pengguna.</p>
                </div>
                
                <form action="/users" method="GET" class="flex flex-wrap gap-3">
                    <div class="relative">
                        <input type="text" name="search" placeholder="Cari nama atau email..." value="{{ request('search') }}" 
                            class="pl-10 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none w-64 transition-all">
                        <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                    </div>
                    <select name="role_filter" onchange="this.form.submit()" class="bg-white border border-slate-200 rounded-xl px-4 py-2.5 text-sm font-semibold text-slate-600 outline-none focus:ring-4 focus:ring-indigo-500/10 transition-all">
                        <option value="">Semua Role</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}" {{ request('role_filter') == $role->id ? 'selected' : '' }}>{{ $role->name }}</option>
                        @endforeach
                    </select>
                </form>
            </div>

            @if(session('success'))
                <div class="p-4 bg-emerald-50 border border-emerald-100 text-emerald-600 rounded-2xl font-bold flex items-center gap-3 animate-slide shadow-sm">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                    {{ session('success') }}
                </div>
            @endif

            <form id="bulk-form" action="/users/bulk-change-role" method="POST">
                @csrf @method('PUT')
                <div id="bulk-action-bar" class="hidden fixed bottom-10 left-1/2 -translate-x-1/2 z-50 bg-indigo-900 text-white px-8 py-4 rounded-[2rem] shadow-2xl items-center gap-6 border border-indigo-400/30 animate-slide">
                    <span id="selected-count" class="text-sm font-bold">0 User Terpilih</span>
                    <div class="h-8 w-px bg-indigo-700"></div>
                    <div class="flex items-center gap-3">
                        <select name="new_role_id" required class="bg-indigo-800 border border-indigo-600 rounded-xl px-4 py-2 text-xs font-bold outline-none">
                            <option value="">Pilih Role Baru</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->id }}">{{ $role->name }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="bg-white text-indigo-900 px-6 py-2 rounded-xl text-xs font-extrabold hover:bg-indigo-50">UPDATE MASAL</button>
                    </div>
                </div>
            </form>

            <div class="glass-card rounded-[2rem] shadow-xl overflow-hidden min-w-full">
                <div class="bg-slate-50/50 text-slate-400 text-[11px] font-bold uppercase tracking-[0.2em] border-b border-slate-100 flex items-center">
                    <div class="w-20 p-6 text-center flex-shrink-0">
                        <input type="checkbox" id="select-all" class="w-5 h-5 rounded-lg border-slate-300 text-indigo-600 cursor-pointer">
                    </div>
                    <div class="flex-1 p-6 text-left">Informasi Pengguna</div>
                    <div class="flex-1 p-6 text-left">Email Resmi</div>
                    <div class="w-80 p-6 text-center flex-shrink-0">Pengaturan Peran</div>
                </div>

                <div class="divide-y divide-slate-50">
                    @foreach($users as $user)
                    <div class="hover:bg-indigo-50/30 transition-colors group flex items-center">
                        <div class="w-20 py-6 text-center flex-shrink-0">
                            <input type="checkbox" name="user_ids[]" value="{{ $user->id }}" form="bulk-form" class="user-checkbox w-5 h-5 rounded-lg border-slate-300 text-indigo-600 cursor-pointer">
                        </div>

                        <div class="flex-1 py-6 px-4 min-w-0">
                            <span class="font-bold text-slate-800 text-lg tracking-tight block truncate">{{ $user->name }}</span>
                            <div class="text-[10px] text-indigo-500 font-bold uppercase mt-0.5 tracking-tighter">ID: #{{ $user->id }}</div>
                        </div>

                        <div class="flex-1 py-6 px-4 text-slate-500 font-medium text-sm truncate min-w-0">
                            {{ $user->email }}
                        </div>

                        <div class="w-80 py-6 px-6 flex-shrink-0">
                            <form action="/users/{{ $user->id }}/change-role" method="POST" class="flex items-center gap-2">
                                @csrf @method('PUT')
                                <div class="relative flex-1">
                                    <select name="role_id" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-sm font-bold text-slate-700 outline-none focus:ring-4 focus:ring-indigo-500/10 transition-all appearance-none pr-8">
                                        @foreach($roles as $role)
                                            <option value="{{ $role->id }}" {{ $user->role_id == $role->id ? 'selected' : '' }}>{{ $role->name }}</option>
                                        @endforeach
                                    </select>
                                    <div class="absolute right-2 top-1/2 -translate-y-1/2 pointer-events-none text-slate-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                    </div>
                                </div>
                                <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-xl text-[10px] font-extrabold hover:bg-indigo-700 transition-all shadow-md active:scale-95 flex-shrink-0">
                                    SIMPAN
                                </button>
                            </form>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </main>

    <script>
        const selectAll = document.getElementById('select-all');
        const userCheckboxes = document.querySelectorAll('.user-checkbox');
        const bulkActionBar = document.getElementById('bulk-action-bar');
        const selectedCountDisp = document.getElementById('selected-count');

        function updateActionBar() {
            const checkedCount = document.querySelectorAll('.user-checkbox:checked').length;
            selectedCountDisp.textContent = `${checkedCount} User Terpilih`;
            bulkActionBar.classList.toggle('hidden', checkedCount === 0);
            bulkActionBar.classList.toggle('flex', checkedCount > 0);
        }

        selectAll.addEventListener('change', function() {
            userCheckboxes.forEach(checkbox => checkbox.checked = this.checked);
            updateActionBar();
        });

        userCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                if (!this.checked) selectAll.checked = false;
                if (document.querySelectorAll('.user-checkbox:checked').length === userCheckboxes.length) selectAll.checked = true;
                updateActionBar();
            });
        });
    </script>
</body>
</html>
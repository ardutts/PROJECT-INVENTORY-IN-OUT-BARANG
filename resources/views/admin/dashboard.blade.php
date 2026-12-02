<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Inventaris Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
        .sidebar-indigo { background: linear-gradient(180deg, #1e1b4b 0%, #312e81 100%); }
        @keyframes slideIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .animate-slide { animation: slideIn 0.4s ease-out forwards; }
    </style>
</head>
<body class="flex h-screen overflow-hidden text-slate-700">

    <aside class="w-72 sidebar-indigo text-indigo-100 flex-shrink-0 hidden lg:flex flex-col shadow-2xl">
        <div class="p-8 flex items-center gap-3">
            <div class="w-10 h-10 bg-indigo-500 rounded-xl flex items-center justify-center shadow-lg">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 11m8 4V11"></path></svg>
            </div>
            <span class="font-bold text-xl tracking-tight text-white">Inventaris<span class="text-indigo-400">Pro</span></span>
        </div>

        <nav class="flex-1 px-6 space-y-2">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-4 p-4 rounded-2xl bg-indigo-500/20 text-white border border-indigo-400/30 shadow-inner transition-all">
<svg class="w-5 h-5 {{ Request::is('dashboard') ? 'text-white' : 'text-indigo-300 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>                <span class="font-bold">Dashboard Admin</span>
            </a>

            <a href="/inventaris" class="flex items-center gap-4 p-4 rounded-2xl hover:bg-white/5 transition-all group">
                <svg class="w-5 h-5 text-indigo-300 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>

                <span class="font-medium group-hover:text-white">Stok Barang</span>
            </a>

            <a href="/users" class="flex items-center gap-4 p-4 rounded-2xl hover:bg-white/5 transition-all group">
 <svg class="w-5 h-5 {{ Request::is('users*') ? 'text-white' : 'text-indigo-300 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>                <span class="font-medium group-hover:text-white">Manajemen User</span>
            </a>

            <a href="{{ route('laporan.index') }}" class="flex items-center gap-4 p-4 rounded-2xl hover:bg-white/5 transition-all group">
<svg class="w-5 h-5 {{ Request::is('laporan*') ? 'text-white' : 'text-indigo-300 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
</svg>       
         <span class="font-medium group-hover:text-white">Laporan & Riwayat</span>
            </a>
        </nav>

        <div class="p-6 border-t border-indigo-800/50">
            <form action="{{ route('logout') }}" method="POST">@csrf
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
                <h2 class="font-bold text-slate-800 text-xl tracking-tight">Dashboard Ringkasan</h2>
                <p class="text-xs text-slate-400 font-medium uppercase tracking-wider">Minggu Ini: {{ now()->startOfWeek()->format('d M') }} - {{ now()->endOfWeek()->format('d M Y') }}</p>
            </div>
            
            <div class="flex items-center gap-4 bg-slate-50 p-2 rounded-2xl border border-slate-100">
                <div class="text-right px-2">
                    <p class="text-sm font-bold text-slate-800 leading-none">{{ auth()->user()->name }}</p>
                    <span class="text-[10px] font-bold text-indigo-500 uppercase tracking-tighter">Administrator</span>
                </div>
                <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center font-bold text-white shadow-lg">
                    {{ substr(auth()->user()->name,0,1) }}
                </div>
            </div>
        </header>

        <div class="p-10 space-y-8 animate-slide">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white p-8 rounded-[2rem] shadow-sm border-b-4 border-indigo-500">
                    <div class="p-3 w-fit bg-indigo-50 rounded-2xl text-indigo-600 mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 118 0m-3.35 12.35A9.23 9.23 0 0112 23.5c-5.25 0-9.5-4.25-9.5-9.5a9.23 9.23 0 011.15-4.35M13.5 10.5V6a4.5 4.5 0 10-9 0v4.5"></path></svg>
                    </div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Terjual (Seller)</p>
                    <h2 class="text-4xl font-black text-slate-800 mt-2">{{ $barangTerjualMingguIni }} <span class="text-sm font-bold text-slate-400">Unit</span></h2>
                </div>

                <div class="bg-white p-8 rounded-[2rem] shadow-sm border-b-4 border-emerald-500">
                    <div class="p-3 w-fit bg-emerald-50 rounded-2xl text-emerald-600 mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Dibeli (Customer)</p>
                    <h2 class="text-4xl font-black text-slate-800 mt-2">{{ $barangMasukMingguIni }} <span class="text-sm font-bold text-slate-400">Unit</span></h2>
                </div>

                <div class="bg-indigo-600 p-8 rounded-[2rem] shadow-xl text-white">
                    <p class="text-xs font-bold text-indigo-200 uppercase tracking-widest">Arsip Bulanan</p>
                    <h2 class="text-2xl font-bold mt-2">Data Laporan</h2>
                    <p class="text-indigo-100 text-sm mt-1">Siap cetak periode bulan ini.</p>
                    <a href="{{ route('laporan.index') }}" class="inline-block mt-4 text-sm font-bold bg-white/20 px-4 py-2 rounded-xl hover:bg-white/30 transition-all">Lihat Laporan Bulanan →</a>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100">
                    <h3 class="font-extrabold text-slate-800 mb-6 flex items-center gap-2 italic">
                        <span class="w-2 h-6 bg-orange-500 rounded-full"></span> TOP 5 PRODUK TERLARIS
                    </h3>
                    <div class="space-y-4">
                        @foreach($topProducts as $top)
                        <div class="flex items-center justify-between p-5 bg-slate-50 rounded-3xl border border-slate-100">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 bg-orange-100 text-orange-600 rounded-xl flex items-center justify-center font-black text-sm">
                                    {{ $loop->iteration }}
                                </div>
                                <span class="font-bold text-slate-700">{{ $top->product?->name ?? 'Produk Tidak Diketahui' }}</span>
                            </div>
                            <span class="bg-white text-orange-600 px-4 py-1.5 rounded-xl border border-orange-100 font-black text-xs">{{ $top->total_qty }}x Terbeli</span>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100">
                    <h3 class="font-extrabold text-slate-800 mb-6 flex items-center gap-2 italic">
                        <span class="w-2 h-6 bg-indigo-500 rounded-full"></span> PANTAUAN TRANSAKSI SELLER
                    </h3>
                    <div class="overflow-hidden">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="text-[10px] text-slate-400 uppercase font-bold tracking-[0.2em] border-b border-slate-100">
                                    <th class="pb-4">Nama Seller</th>
                                    <th class="pb-4">Produk</th>
                                    <th class="pb-4 text-right">Unit</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @foreach($sellerActivity as $act)
                                <tr class="group">
                                    <td class="py-4 text-sm font-bold text-indigo-600">{{ $act->user?->name ?? 'User Terhapus' }}</td>
                                    <td class="py-4 text-sm text-slate-600 font-medium">{{ $act->product?->name ?? 'Produk Terhapus' }}</td>
                                    <td class="py-4 text-sm text-right font-black text-slate-800">{{ $act->quantity }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
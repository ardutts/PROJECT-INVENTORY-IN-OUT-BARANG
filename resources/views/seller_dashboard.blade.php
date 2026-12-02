<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Seller - Inventaris Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
        .sidebar-indigo { background: linear-gradient(180deg, #1e1b4b 0%, #312e81 100%); }
        .animate-slide { animation: slideIn 0.4s ease-out forwards; }
        @keyframes slideIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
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
            @if(auth()->user()->role->name === 'Admin')
            <a href="/dashboard" class="flex items-center gap-4 p-4 rounded-2xl hover:bg-white/5 transition-all group">
<svg class="w-5 h-5 {{ Request::is('dashboard') ? 'text-white' : 'text-indigo-300 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>                <span class="font-medium group-hover:text-white">Dashboard Admin</span>
            </a>
            @endif

            <a href="/seller/dashboard" class="flex items-center gap-4 p-4 rounded-2xl bg-indigo-500/20 text-white border border-indigo-400/30 shadow-inner">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span class="font-bold text-white">Dashboard Seller</span>
            </a>

            <a href="/inventaris" class="flex items-center gap-4 p-4 rounded-2xl hover:bg-white/5 transition-all group">
                <svg class="w-5 h-5 text-indigo-300 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                <span class="font-medium group-hover:text-white">Stok Barang</span>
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
                <h2 class="font-bold text-slate-800 text-xl tracking-tight">Performa Seller</h2>
                <p class="text-xs text-slate-400 font-medium uppercase tracking-wider">Ringkasan Aktivitas Penjualan</p>
            </div>
            <div class="flex items-center gap-4 bg-slate-50 p-2 rounded-2xl border border-slate-100">
                <div class="text-right px-2">
                    <p class="text-sm font-bold text-slate-800 leading-none">{{ auth()->user()->name }}</p>
                    <span class="text-[10px] font-bold text-indigo-500 uppercase tracking-tighter">Seller Account</span>
                </div>
                <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center font-bold text-white">
                    {{ substr(auth()->user()->name,0,1) }}
                </div>
            </div>
        </header>

        <div class="p-10 space-y-8 animate-slide">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="bg-white p-8 rounded-[2rem] shadow-sm border-b-4 border-indigo-500">
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Total Barang Anda Jual ke Etalase</p>
                    <h2 class="text-5xl font-black text-slate-800 mt-2">{{ $totalTerjual }} <span class="text-sm font-bold text-slate-400">Unit</span></h2>
                </div>
                <div class="bg-indigo-600 p-8 rounded-[2rem] shadow-xl text-white">
                    <h2 class="text-2xl font-bold">Siap Berjualan?</h2>
                    <p class="text-indigo-100 mt-1">Kelola stok etalase Anda sekarang melalui menu inventaris.</p>
                    <a href="/inventaris" class="inline-block mt-4 bg-white text-indigo-600 px-6 py-3 rounded-xl font-bold text-sm">Buka Inventaris</a>
                </div>
            </div>

            <div class="bg-white rounded-[2rem] shadow-xl overflow-hidden">
                <div class="p-8 border-b border-slate-100">
                    <h3 class="font-bold text-lg text-slate-800">Riwayat Transaksi Terakhir</h3>
                </div>
                <table class="w-full">
                    <tr class="bg-slate-50 text-slate-400 text-[10px] font-bold uppercase tracking-widest">
                        <th class="p-6 text-left">Produk</th>
                        <th class="p-6 text-center">Jumlah</th>
                        <th class="p-6 text-right">Waktu</th>
                    </tr>
                    @foreach($logs as $log)
                    <tr class="border-b border-slate-50">
                        <td class="p-6 font-bold text-slate-700">{{ $log->product->name }}</td>
                        <td class="p-6 text-center text-indigo-600 font-bold">+{{ $log->quantity }}</td>
                        <td class="p-6 text-right text-slate-400 text-xs">{{ $log->created_at->diffForHumans() }}</td>
                    </tr>
                    @endforeach
                </table>
            </div>
        </div>
    </main>
</body>
</html>
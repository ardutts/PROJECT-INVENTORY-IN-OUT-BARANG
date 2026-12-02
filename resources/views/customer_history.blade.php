<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Belanja - Inventaris Pro</title>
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
            <div class="w-10 h-10 bg-indigo-500 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 11m8 4V11"></path></svg>
            </div>
            <span class="font-bold text-xl tracking-tight text-white">Inventaris<span class="text-indigo-400">Pro</span></span>
        </div>

        <nav class="flex-1 px-6 space-y-2">
            <a href="/inventaris" class="flex items-center gap-4 p-4 rounded-2xl hover:bg-white/5 transition-all group">
                <svg class="w-5 h-5 text-indigo-300 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 11-8 0m-3.35 12.35A9.23 9.23 0 0112 23.5c-5.25 0-9.5-4.25-9.5-9.5a9.23 9.23 0 011.15-4.35M13.5 10.5V6a4.5 4.5 0 10-9 0v4.5"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9h18l-2 9H5L3 9z"></path>
                </svg>
                <span class="font-medium group-hover:text-white">Katalog Belanja</span>
            </a>

            <a href="/riwayat-saya" class="flex items-center gap-4 p-4 rounded-2xl bg-indigo-500/20 text-white border border-indigo-400/30 shadow-inner">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span class="font-bold text-white">Riwayat Belanja</span>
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
                <h2 class="font-bold text-slate-800 text-xl tracking-tight">Riwayat Belanja</h2>
                <p class="text-xs text-slate-400 font-medium uppercase tracking-wider">Aktivitas Belanja Anda</p>
            </div>
            <div class="flex items-center gap-4 bg-slate-50 p-2 rounded-2xl border border-slate-100">
                <div class="text-right px-2">
                    <p class="text-sm font-bold text-slate-800">{{ auth()->user()->name }}</p>
                    <span class="text-[10px] font-bold text-emerald-500 uppercase tracking-tighter">Verified Customer</span>
                </div>
                <div class="w-10 h-10 bg-emerald-600 rounded-xl flex items-center justify-center font-bold text-white uppercase">
                    {{ substr(auth()->user()->name, 0, 1) }}
                </div>
            </div>
        </header>

        <div class="p-10 space-y-8 animate-slide">
            <div class="bg-white rounded-[2rem] shadow-xl overflow-hidden border border-slate-100">
                <div class="p-8 flex justify-between items-center border-b border-slate-50">
                    <h3 class="font-bold text-slate-800 text-lg">Daftar Transaksi</h3>
                    <span class="px-4 py-1.5 bg-indigo-50 text-indigo-600 rounded-full text-xs font-bold uppercase tracking-wider">
                        {{ $history->count() }} Pembelian
                    </span>
                </div>
                
                @if($history->isEmpty())
                <div class="p-20 text-center">
                    <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 118 0m-3.35 12.35A9.23 9.23 0 0112 23.5c-5.25 0-9.5-4.25-9.5-9.5a9.23 9.23 0 011.15-4.35M13.5 10.5V6a4.5 4.5 0 10-9 0v4.5"></path></svg>
                    </div>
                    <p class="text-slate-400 font-medium italic">Anda belum memiliki riwayat belanja.</p>
                    <a href="/inventaris" class="mt-4 inline-block text-indigo-600 font-bold hover:underline">Mulai belanja sekarang →</a>
                </div>
                @else
                <table class="w-full">
                    <thead>
                        <tr class="bg-slate-50/50 text-slate-400 text-[10px] font-bold uppercase tracking-widest border-b border-slate-50">
                            <th class="p-6 text-left">Produk</th>
                            <th class="p-6 text-center">Jumlah</th>
                            <th class="p-6 text-right">Tanggal Pembelian</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach($history as $item)
                        <tr class="hover:bg-indigo-50/10 transition-colors">
                            <td class="p-6">
                                <span class="font-bold text-slate-700">{{ $item->product->name }}</span>
                            </td>
                            <td class="p-6 text-center">
                                <span class="px-3 py-1 bg-emerald-50 text-emerald-600 rounded-lg text-xs font-bold">{{ $item->quantity }} Unit</span>
                            </td>
                            <td class="p-6 text-right text-slate-400 text-sm">
                                {{ $item->created_at->format('d M Y, H:i') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @endif
            </div>
        </div>
    </main>
</body>
</html>
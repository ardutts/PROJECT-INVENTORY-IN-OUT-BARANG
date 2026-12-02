<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan - Inventaris Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
        .sidebar-indigo { background: linear-gradient(180deg, #1e1b4b 0%, #312e81 100%); }
        .glass-card { background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px); border: 1px solid rgba(226, 232, 240, 0.8); }
        @keyframes slideIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .animate-slide { animation: slideIn 0.4s ease-out forwards; }

        @media print {
            aside, header, .no-print, form, .pagination, button, nav, .dropdown-menu { display: none !important; }
            body { background-color: white !important; overflow: visible !important; height: auto !important; }
            main { position: absolute !important; left: 0 !important; top: 0 !important; width: 100% !important; margin: 0 !important; padding: 0 !important; }
            .glass-card { border: none !important; box-shadow: none !important; background: white !important; width: 100% !important; }
            table { width: 100% !important; table-layout: auto !important; border-collapse: collapse !important; }
            th, td { border: 1px solid #e2e8f0 !important; padding: 12px 8px !important; }
            .img-thumbnail { width: 40px !important; height: 40px !important; }
        }
    </style>
</head>
<body class="flex h-screen overflow-hidden text-slate-700">

    <aside class="w-72 sidebar-indigo text-indigo-100 flex-shrink-0 hidden lg:flex flex-col shadow-2xl no-print">
        <div class="p-8 flex items-center gap-3">
            <div class="w-10 h-10 bg-indigo-500 rounded-xl flex items-center justify-center shadow-lg">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 11m8 4V11"></path></svg>
            </div>
            <span class="font-bold text-xl tracking-tight text-white">Inventaris<span class="text-indigo-400">Pro</span></span>
        </div>
        <nav class="flex-1 px-6 space-y-2">
            <a href="/dashboard" class="flex items-center gap-4 p-4 rounded-2xl hover:bg-white/5 transition-all group">
<svg class="w-5 h-5 {{ Request::is('dashboard') ? 'text-white' : 'text-indigo-300 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>                <span class="font-medium group-hover:text-white">Dashboard Admin</span>
            </a>
            <a href="/inventaris" class="flex items-center gap-4 p-4 rounded-2xl hover:bg-white/5 transition-all group">
                <svg class="w-5 h-5 text-indigo-300 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                <span class="font-medium group-hover:text-white">Stok Barang</span>
            </a>
            @if(auth()->user()->role->name === 'Admin')
            <a href="/users" class="flex items-center gap-4 p-4 rounded-2xl hover:bg-white/5 transition-all group">
 <svg class="w-5 h-5 {{ Request::is('users*') ? 'text-white' : 'text-indigo-300 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>                <span class="font-medium group-hover:text-white">Manajemen User</span>
            </a>
            <a href="/laporan" class="flex items-center gap-4 p-4 rounded-2xl bg-indigo-500/20 text-white border border-indigo-400/30 shadow-inner">
<svg class="w-5 h-5 {{ Request::is('laporan*') ? 'text-white' : 'text-indigo-300 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
</svg>                
<span class="font-bold">Laporan & Riwayat</span>
            </a>
            @endif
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
        <header class="bg-white/80 backdrop-blur-md border-b border-slate-200 h-20 flex items-center justify-between px-10 sticky top-0 z-20 no-print">
            <div>
                <h2 class="font-bold text-slate-800 text-xl tracking-tight">Laporan & Analitik</h2>
                <p class="text-xs text-slate-400 font-medium uppercase tracking-wider">Ringkasan Aktivitas Gudang & Penjualan</p>
            </div>
            <div class="flex items-center gap-4 bg-slate-50 p-2 rounded-2xl border border-slate-100 shadow-sm">
                <div class="text-right px-2">
                    <p class="text-sm font-bold text-slate-800 leading-none">{{ auth()->user()->name }}</p>
                    <span class="text-[10px] font-bold text-indigo-500 uppercase tracking-tighter">{{ auth()->user()->role->name }}</span>
                </div>
                <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center font-bold text-white shadow-lg shadow-indigo-200">
                    {{ substr(auth()->user()->name,0,1) }}
                </div>
            </div>
        </header>

        <div class="p-10 space-y-8 animate-slide">
            
            <div class="no-print grid grid-cols-1 lg:grid-cols-3 gap-6 items-center bg-white p-6 rounded-[2.5rem] border border-slate-100 shadow-sm">
                <div class="lg:col-span-1">
                    <h3 class="text-lg font-bold text-slate-800 tracking-tight">Cetak Dokumen Laporan</h3>
                    <p class="text-xs text-slate-400 mt-1 italic">*Pilih kategori laporan di tombol kanan</p>
                </div>
                
                <div class="lg:col-span-1">
                    <form action="/laporan" method="GET" class="flex gap-2">
                        <input type="text" name="search" placeholder="Cari produk atau user..." 
                               class="w-full px-5 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none transition-all"
                               value="{{ request('search') }}">
                        <button type="submit" class="p-3 bg-slate-800 text-white rounded-2xl hover:bg-slate-700 transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </button>
                    </form>
                </div>

                <div class="flex justify-end relative" x-data="{ open: false }">
                    <button @click="open = !open" class="flex items-center gap-3 px-8 py-4 bg-indigo-600 text-white rounded-[1.5rem] font-bold shadow-xl shadow-indigo-200 hover:bg-indigo-700 hover:scale-105 active:scale-95 transition-all">
                        <svg class="w-5 h-5 text-indigo-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                        Cetak Laporan
                        <svg class="w-4 h-4 transition-transform duration-300" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>

                    <div x-show="open" @click.away="open = false" 
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                         class="absolute right-0 mt-16 w-72 bg-white rounded-[2rem] shadow-2xl border border-slate-100 overflow-hidden z-50 p-2">
                        
                        <a href="{{ route('laporan.cetak', ['type' => 'stok']) }}" target="_blank" class="flex items-center gap-4 p-4 hover:bg-indigo-50 rounded-2xl group transition-all">
                            <div class="w-10 h-10 bg-indigo-100 text-indigo-600 rounded-xl flex items-center justify-center font-bold group-hover:bg-indigo-600 group-hover:text-white transition-all">ST</div>
                            <div>
                                <p class="text-sm font-bold text-slate-800 leading-none">Stok Barang</p>
                                <p class="text-[10px] text-slate-400 mt-1">Status gudang & etalase</p>
                            </div>
                        </a>

                        <a href="{{ route('laporan.cetak', ['type' => 'masuk']) }}" target="_blank" class="flex items-center gap-4 p-4 hover:bg-emerald-50 rounded-2xl group transition-all">
                            <div class="w-10 h-10 bg-emerald-100 text-emerald-600 rounded-xl flex items-center justify-center font-bold group-hover:bg-emerald-600 group-hover:text-white transition-all">BM</div>
                            <div>
                                <p class="text-sm font-bold text-slate-800 leading-none">Barang Masuk</p>
                                <p class="text-[10px] text-slate-400 mt-1">Riwayat tambah produk admin</p>
                            </div>
                        </a>

                        <a href="{{ route('laporan.cetak', ['type' => 'keluar']) }}" target="_blank" class="flex items-center gap-4 p-4 hover:bg-blue-50 rounded-2xl group transition-all">
                            <div class="w-10 h-10 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center font-bold group-hover:bg-blue-600 group-hover:text-white transition-all">BK</div>
                            <div>
                                <p class="text-sm font-bold text-slate-800 leading-none">Barang Keluar</p>
                                <p class="text-[10px] text-slate-400 mt-1">Distribusi ke etalase</p>
                            </div>
                        </a>

                        <a href="{{ route('laporan.cetak', ['type' => 'terjual']) }}" target="_blank" class="flex items-center gap-4 p-4 hover:bg-rose-50 rounded-2xl group transition-all border-t border-slate-50 mt-1">
                            <div class="w-10 h-10 bg-rose-100 text-rose-600 rounded-xl flex items-center justify-center font-bold group-hover:bg-rose-600 group-hover:text-white transition-all">BT</div>
                            <div>
                                <p class="text-sm font-bold text-slate-800 leading-none">Barang Terjual</p>
                                <p class="text-[10px] text-slate-400 mt-1">Pesanan dari customer</p>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-white p-6 rounded-[2.5rem] shadow-sm border border-slate-100">
                    <p class="text-slate-400 text-[10px] font-extrabold uppercase tracking-[0.2em]">Total Jenis Barang</p>
                    <h4 class="text-3xl font-black text-slate-900 mt-1">{{ $jumlahBarang }} <span class="text-xs font-medium text-slate-400 uppercase">Sku</span></h4>
                </div>
                
                <div class="bg-white p-6 rounded-[2.5rem] shadow-sm border border-slate-100">
                    <p class="text-slate-400 text-[10px] font-extrabold uppercase tracking-[0.2em]">Masuk (Admin)</p>
                    <h4 class="text-3xl font-black text-emerald-600 mt-1">{{ number_format($jumlahBarangMasuk, 0, ',', '.') }} <span class="text-xs font-medium text-slate-400 uppercase">Unit</span></h4>
                </div>

                <div class="bg-white p-6 rounded-[2.5rem] shadow-sm border border-slate-100 border-l-4 border-l-blue-500">
                    <p class="text-slate-400 text-[10px] font-extrabold uppercase tracking-[0.2em]">Distribusi (Seller)</p>
                    <h4 class="text-3xl font-black text-slate-900 mt-1">{{ $jumlahBarangDijual }} <span class="text-xs font-medium text-slate-400 uppercase">Unit</span></h4>
                    <p class="text-sm font-bold text-blue-600 mt-1">Rp{{ number_format($nominalDijual, 0, ',', '.') }}</p>
                </div>

                <div class="bg-white p-6 rounded-[2.5rem] shadow-sm border border-slate-100 border-l-4 border-l-rose-500">
                    <p class="text-slate-400 text-[10px] font-extrabold uppercase tracking-[0.2em]">Terjual (Customer)</p>
                    <h4 class="text-3xl font-black text-slate-900 mt-1">{{ $jumlahBarangDibeli }} <span class="text-xs font-medium text-slate-400 uppercase">Unit</span></h4>
                    <p class="text-sm font-bold text-rose-600 mt-1">Rp{{ number_format($nominalDibeli, 0, ',', '.') }}</p>
                </div>
            </div>

            <div class="glass-card rounded-[3rem] shadow-xl overflow-hidden">
                <div class="p-8 border-b border-slate-50 flex justify-between items-center bg-white/50">
                    <h3 class="font-bold text-slate-800 text-lg tracking-tight">Log Transaksi Real-time</h3>
                    <span class="px-4 py-1.5 bg-indigo-50 text-indigo-600 rounded-xl text-[10px] font-black uppercase tracking-widest border border-indigo-100 italic">Data Sinkron</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-slate-50/50 text-slate-400 text-[10px] font-extrabold uppercase tracking-[0.2em]">
                                <th class="p-6 text-left">Waktu Transaksi</th>
                                <th class="p-6 text-left">Informasi Produk</th>
                                <th class="p-6 text-left">Pelaku/User</th>
                                <th class="p-6 text-center">Tipe Log</th>
                                <th class="p-6 text-center">Qty</th>
                                <th class="p-6 text-right">Nilai Transaksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @forelse($riwayat as $log)
                            <tr class="hover:bg-slate-50/80 transition-all text-sm group">
                                <td class="p-6 text-slate-500 font-medium">
                                    {{ $log->created_at->format('d M Y') }} <br> 
                                    <span class="text-[10px] text-slate-300 font-bold tracking-widest">{{ $log->created_at->format('H:i') }} WIB</span>
                                </td>
                                <td class="p-6">
                                    <div class="flex items-center gap-4">
                                        <div class="w-12 h-12 rounded-xl overflow-hidden bg-slate-100 border border-slate-200 flex-shrink-0 shadow-sm img-thumbnail">
                                            @if($log->product && $log->product->image)
                                                <img src="{{ asset('storage/' . $log->product->image) }}" alt="produk" class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center bg-slate-50 text-slate-300">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                                </div>
                                            @endif
                                        </div>
                                        <span class="font-bold text-slate-800 group-hover:text-indigo-600 transition-colors">
                                            {{ $log->product->name ?? 'Produk Dihapus' }}
                                        </span>
                                    </div>
                                </td>
                                <td class="p-6">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-lg flex items-center justify-center text-[10px] font-black 
                                            @if($log->type === 'purchase') bg-emerald-100 text-emerald-600 
                                            @elseif($log->type === 'sale') bg-blue-100 text-blue-600 
                                            @else bg-rose-100 text-rose-600 @endif">
                                            {{ substr($log->user->name ?? '?', 0, 1) }}
                                        </div>
                                        <div>
                                            <span class="font-bold text-slate-700 block leading-tight">{{ $log->user->name ?? 'System' }}</span>
                                            <span class="text-[9px] px-2 py-0.5 bg-slate-100 rounded-md text-slate-400 uppercase font-black tracking-tighter">
                                                {{ $log->user->role->name ?? '-' }}
                                            </span>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-6 text-center">
                                    @if($log->type === 'purchase')
                                        <span class="px-3 py-1 bg-emerald-100 text-emerald-700 rounded-lg text-[10px] font-black uppercase tracking-tighter border border-emerald-200">Masuk</span>
                                    @elseif($log->type === 'sale')
                                        <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-lg text-[10px] font-black uppercase tracking-tighter border border-blue-200">Etalase</span>
                                    @elseif($log->type === 'buy')
                                        <span class="px-3 py-1 bg-rose-100 text-rose-700 rounded-lg text-[10px] font-black uppercase tracking-tighter border border-rose-200">Terjual</span>
                                    @elseif($log->type === 'return')
                                        <span class="px-3 py-1 bg-amber-400 to-orange-700 text-white rounded-lg text-[10px] font-black uppercase tracking-tighter border border-orange-600">Retur</span>                                    @endif
                                </td>
                                <td class="p-6 text-center font-black text-slate-700">{{ number_format($log->quantity, 0, ',', '.') }}</td>
                                <td class="p-6 text-right font-mono font-bold text-slate-900 bg-slate-50/30">
                                    Rp{{ number_format($log->quantity * $log->price_at_transaction, 0, ',', '.') }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="p-20 text-center">
                                    <p class="text-slate-400 font-bold italic">Data transaksi tidak ditemukan.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div class="mt-6 no-print flex justify-between items-center bg-white p-4 rounded-3xl border border-slate-100 shadow-sm">
                <p class="text-xs text-slate-400 font-medium ml-4">
                    Menampilkan {{ $riwayat->firstItem() ?? 0 }} - {{ $riwayat->lastItem() ?? 0 }} dari {{ $riwayat->total() }} data
                </p>
                <div class="inline-block p-1">
                    {{ $riwayat->links() }}
                </div>
            </div>
        </div>
    </main>
</body>
</html>
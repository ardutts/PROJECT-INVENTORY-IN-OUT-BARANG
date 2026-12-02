<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventaris Pro - Professional Stock</title>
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
            <div class="w-10 h-10 bg-indigo-500 rounded-xl flex items-center justify-center shadow-lg transition-transform hover:scale-110">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 11m8 4V11"></path></svg>
            </div>
            <span class="font-bold text-xl tracking-tight text-white">Inventaris<span class="text-indigo-400">Pro</span></span>
        </div>

        <nav class="flex-1 px-6 space-y-2">
            @if(auth()->user()->role->name === 'Admin')
            <a href="/dashboard" class="flex items-center gap-4 p-4 rounded-2xl {{ Request::is('dashboard') ? 'bg-indigo-500/20 text-white border border-indigo-400/30 shadow-inner' : 'hover:bg-white/5 transition-all group' }}">
<svg class="w-5 h-5 {{ Request::is('dashboard') ? 'text-white' : 'text-indigo-300 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>                <span class="{{ Request::is('dashboard') ? 'font-bold' : 'font-medium group-hover:text-white' }}">Dashboard Admin</span>
            </a>
            @endif

            @if (auth()->user()->role->name === 'Seller')
            <a href="/seller/dashboard" class="flex items-center gap-4 p-4 rounded-2xl {{ Request::is('seller/dashboard') ? 'bg-indigo-500/20 text-white border border-indigo-400/30 shadow-inner' : 'hover:bg-white/5 transition-all group' }}">
                <svg class="w-5 h-5 {{ Request::is('seller/dashboard') ? 'text-white' : 'text-indigo-300 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span class="{{ Request::is('seller/dashboard') ? 'font-bold' : 'font-medium group-hover:text-white' }}">Dashboard Seller</span>
            </a>
            @endif

            <a href="/inventaris" class="flex items-center gap-4 p-4 rounded-2xl {{ Request::is('inventaris') ? 'bg-indigo-500/20 text-white border border-indigo-400/30 shadow-inner' : 'hover:bg-white/5 transition-all group' }}">
                                <svg class="w-5 h-5 text-indigo-300 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>

                <span class="{{ Request::is('inventaris') ? 'font-bold' : 'font-medium group-hover:text-white' }}">
                    {{ in_array(auth()->user()->role->name, ['Customer', 'Pelanggan']) ? 'Katalog Belanja' : 'Stok Barang' }}
                </span>
            </a>

            @if(in_array(auth()->user()->role->name, ['Customer', 'Pelanggan']))
            <a href="/riwayat-saya" class="flex items-center gap-4 p-4 rounded-2xl {{ Request::is('riwayat-saya') ? 'bg-indigo-500/20 text-white border border-indigo-400/30 shadow-inner' : 'hover:bg-white/5 transition-all group' }}">
                <svg class="w-5 h-5 {{ Request::is('riwayat-saya') ? 'text-white' : 'text-indigo-300 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span class="{{ Request::is('riwayat-saya') ? 'font-bold' : 'font-medium group-hover:text-white' }}">Riwayat Belanja</span>
            </a>
            @endif

            @if(auth()->user()->role->name === 'Admin')
            <a href="/users" class="flex items-center gap-4 p-4 rounded-2xl {{ Request::is('users') ? 'bg-indigo-500/20 text-white border border-indigo-400/30 shadow-inner' : 'hover:bg-white/5 transition-all group' }}">
                 <svg class="w-5 h-5 {{ Request::is('users*') ? 'text-white' : 'text-indigo-300 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
                <span class="{{ Request::is('users') ? 'font-bold' : 'font-medium group-hover:text-white' }}">Manajemen User</span>
            </a>

            <a href="/laporan" class="flex items-center gap-4 p-4 rounded-2xl {{ Request::is('laporan*') ? 'bg-indigo-500/20 text-white border border-indigo-400/30 shadow-inner' : 'hover:bg-white/5 transition-all group' }}">
               <svg class="w-5 h-5 {{ Request::is('laporan*') ? 'text-white' : 'text-indigo-300 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
</svg>
                <span class="{{ Request::is('laporan*') ? 'font-bold' : 'font-medium group-hover:text-white' }}">Laporan & Riwayat</span>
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
        <header class="bg-white/80 backdrop-blur-md border-b border-slate-200 h-20 flex items-center justify-between px-10 sticky top-0 z-20">
            <div>
                <h2 class="font-bold text-slate-800 text-xl tracking-tight">
                    {{ in_array(auth()->user()->role->name, ['Customer', 'Pelanggan']) ? 'Katalog Belanja' : 'Manajemen Stok' }}
                </h2>
                <p class="text-xs text-slate-400 font-medium uppercase tracking-wider">Dashboard / Inventaris</p>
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
            @if(auth()->user()->role->name === 'Admin')
            <div class="flex flex-col md:flex-row justify-between items-end gap-4">
                <div>
                    <h3 class="text-3xl font-extrabold text-slate-900 tracking-tight">Katalog Produk</h3>
                    <p class="text-slate-500 mt-1">Pantau ketersediaan barang dan lakukan transaksi.</p>
                </div>
                <button id="btnTambah" class="bg-indigo-600 text-white px-8 py-4 rounded-2xl font-bold hover:bg-indigo-700 transition-all flex items-center gap-3 shadow-xl shadow-indigo-200 active:scale-95">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
                    Tambah Produk Baru
                </button>
            </div>
            @endif

            <div class="flex flex-wrap gap-4 items-center bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
                <div class="flex-1 min-w-[300px] relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </span>
                    <input type="text" id="liveSearch" value="{{ request('search') }}" class="w-full bg-slate-50 border border-slate-100 rounded-2xl py-3 pl-12 pr-4 focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none transition-all font-medium" placeholder="Cari nama produk...">
                </div>
                <select id="filterStatus" class="bg-slate-50 border border-slate-100 rounded-2xl py-3 px-6 focus:ring-4 focus:ring-indigo-500/10 outline-none font-bold text-slate-600 cursor-pointer">
                    <option value="">Semua Stok</option>
                    <option value="tersedia" {{ request('status') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="habis" {{ request('status') == 'habis' ? 'selected' : '' }}>Habis</option>
                </select>
            </div>

            <div class="glass-card rounded-[2rem] shadow-xl overflow-hidden">
                <table class="w-full border-collapse">
                    <thead>
                        <tr class="bg-slate-50/50 text-slate-400 text-[11px] font-bold uppercase tracking-[0.2em] border-b border-slate-100">
                            <th class="p-6 text-center w-24">No</th>
                            <th class="p-6 text-left">Detail Produk</th>     
                            <th class="p-6 text-left">Harga Satuan</th>
                            <th class="p-6 text-left">Status Stok</th>
                            <th class="p-6 text-center">Aksi Cepat</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach($products as $product)
                        <tr class="hover:bg-indigo-50/30 transition-colors group">
                            <td class="p-6 text-center">
                                <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-slate-100 text-slate-500 font-bold text-sm group-hover:bg-indigo-600 group-hover:text-white transition-all">
                                    {{ sprintf('%02d', $products->firstItem() + $loop->index) }}
                                </span>
                            </td>
                            <td class="p-6">
                                <div class="flex items-center gap-4">
                                    <div class="w-14 h-14 rounded-2xl overflow-hidden bg-slate-100 border border-slate-200 flex-shrink-0">
                                        @if($product->image)
                                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center bg-indigo-50 text-indigo-300">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                            </div>
                                        @endif
                                    </div>
                                    <span class="font-bold text-slate-800 text-lg tracking-tight">{{ $product->name }}</span>
                                </div>
                            </td>
                            <td class="p-6"><span class="font-bold text-slate-700 font-mono tracking-tight">Rp{{ number_format($product->price,0,',','.') }}</span></td>
                            
                            <td class="p-6">
                                <div class="flex flex-col gap-1">
                                    @php
                                        $isAdminSeller = in_array(auth()->user()->role->name, ['Admin', 'Seller']);
                                        $displayValue = $isAdminSeller ? $product->stock : $product->display_stock;
                                    @endphp
                                    <span class="px-3 py-1 w-fit rounded-lg text-[10px] font-extrabold uppercase tracking-widest {{ $displayValue > 0 ? 'bg-emerald-100 text-emerald-600' : 'bg-rose-100 text-rose-600' }}">
                                        {{ $displayValue > 0 ? 'Tersedia' : 'Habis' }}
                                    </span>
                                    <p class="text-xs font-semibold text-slate-400 ml-1">
                                        {{ $isAdminSeller ? 'Gudang: ' . $product->stock : 'Tersedia: ' . $product->display_stock }} unit
                                    </p>
                                    @if($isAdminSeller)
                                        <p class="text-[10px] text-indigo-500 font-bold ml-1 italic">Di Etalase: {{ $product->display_stock }}</p>
                                    @endif
                                </div>
                            </td>

                            <td class="p-6">
                                <div class="flex justify-center gap-2">
                                    @if(auth()->user()->role->name === 'Admin' || auth()->user()->role->name === 'Seller')
                                    <form class="sellForm flex items-center gap-2 bg-white border border-slate-200 p-1.5 rounded-2xl shadow-sm hover:border-indigo-300 transition-all" data-stock="{{ $product->stock }}" action="/products/{{ $product->id }}/sell" method="POST">
                                        @csrf
                                        <input type="number" name="quantity" min="1" value="1" class="w-10 border-none bg-transparent focus:ring-0 text-sm font-bold text-center">
                                        <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-xl text-[10px] font-bold hover:bg-indigo-700 transition-all">JUAL</button>
                                    </form>

                                    @if($product->display_stock > 0)
<form action="/products/{{ $product->id }}/return" method="POST" class="flex items-center gap-2 bg-white border border-slate-200 p-1.5 rounded-2xl shadow-sm hover:border-amber-300 transition-all">
    @csrf
    <input type="number" name="quantity" min="1" max="{{ $product->display_stock }}" value="1" class="w-10 border-none bg-transparent focus:ring-0 text-sm font-bold text-center">
        <button type="submit" class="bg-amber-500 text-white px-4 py-2 rounded-xl text-[10px] font-bold hover:bg-amber-600 transition-all">RETUR</button>        </svg>
    </button>
</form>
@endif
                                    @endif

                                    @if(in_array(auth()->user()->role->name, ['Customer','Pelanggan']))
                                    <form class="sellForm flex items-center gap-2 bg-white border border-slate-200 p-1.5 rounded-2xl shadow-sm hover:border-emerald-300 transition-all" data-stock="{{ $product->display_stock }}" action="/products/{{ $product->id }}/buy" method="POST">
                                        @csrf
                                        <input type="number" name="quantity" min="1" value="1" class="w-12 border-none bg-transparent focus:ring-0 text-sm font-bold text-center">
                                        <button type="submit" class="bg-emerald-600 text-white px-5 py-2 rounded-xl text-xs font-bold hover:bg-emerald-700 transition-all">BELI</button>
                                    </form>
                                    @endif

                                    @if(auth()->user()->role->name === 'Admin')
                                    <form action="{{ route('inventaris.destroy', $product->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 bg-rose-100 text-rose-600 rounded-xl hover:bg-rose-600 hover:text-white transition-all">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-6">{{ $products->links() }}</div>
        </div>
    </main>

    @if(auth()->user()->role->name === 'Admin')
    <div id="modalTambah" class="fixed inset-0 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm opacity-0 pointer-events-none transition-all duration-300 z-[100]">
        <div class="bg-white rounded-[2.5rem] shadow-2xl w-full max-w-md p-10 transform scale-95 transition-transform duration-300">
            <h3 class="text-3xl font-extrabold text-slate-900 mb-2">Produk Baru</h3>
            <p class="text-slate-500 mb-8 font-medium">Lengkapi detail barang di bawah ini.</p>
            
            <form action="/products" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                <div class="space-y-2">
                    <label class="text-xs font-bold text-slate-400 uppercase tracking-widest ml-1">Nama Barang</label>
                    <input type="text" name="name" class="w-full bg-slate-50 border border-slate-200 rounded-2xl p-4 outline-none font-semibold focus:border-indigo-500 transition-all" placeholder="Contoh: Kopi Robusta" required>
                </div>

                <div class="space-y-2">
                    <label class="text-xs font-bold text-slate-400 uppercase tracking-widest ml-1">Foto Produk</label>
                    <input type="file" name="image" accept="image/*" class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 transition-all cursor-pointer bg-slate-50 border border-slate-200 rounded-2xl p-2">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-400 uppercase tracking-widest ml-1">Harga</label>
                        <input type="number" name="price" class="w-full bg-slate-50 border border-slate-200 rounded-2xl p-4 outline-none font-semibold focus:border-indigo-500" placeholder="0" required>
                    </div>
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-400 uppercase tracking-widest ml-1">Stok Gudang</label>
                        <input type="number" name="stock" class="w-full bg-slate-50 border border-slate-200 rounded-2xl p-4 outline-none font-semibold focus:border-indigo-500" placeholder="0" required>
                    </div>
                </div>

                <div class="flex gap-3 pt-4">
                    <button type="button" id="closeModal" class="flex-1 bg-slate-100 text-slate-600 py-4 rounded-2xl font-bold hover:bg-slate-200 transition-all">Batal</button>
                    <button type="submit" class="flex-[2] bg-indigo-600 text-white py-4 rounded-2xl font-bold shadow-lg shadow-indigo-200 hover:bg-indigo-700 transition-all">Simpan Barang</button>
                </div>
            </form>
        </div>
    </div>
    @endif

    <script>
        // Modal Logic
        const btnTambah = document.getElementById('btnTambah');
        const modal = document.getElementById('modalTambah');
        const modalContent = modal?.querySelector('div');
        const closeModal = document.getElementById('closeModal');

        btnTambah?.addEventListener('click', () => {
            modal.classList.remove('opacity-0','pointer-events-none');
            modalContent.classList.remove('scale-95');
        });

        const hideModal = () => {
            modal.classList.add('opacity-0','pointer-events-none');
            modalContent.classList.add('scale-95');
        }
        closeModal?.addEventListener('click', hideModal);

        // Search logic
        let searchTimer;
        const liveSearch = document.getElementById('liveSearch');
        const filterStatus = document.getElementById('filterStatus');

        function performSearch() {
            const searchTerm = liveSearch.value;
            const status = filterStatus.value;
            const url = new URL(window.location.href);
            url.searchParams.set('search', searchTerm);
            url.searchParams.set('status', status);
            url.searchParams.delete('page');
            window.location.href = url.toString();
        }

        liveSearch.addEventListener('input', () => {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(performSearch, 700);
        });
        filterStatus.addEventListener('change', performSearch);

        // Validation & Toast
        function showToast(message){
            const toast = document.createElement('div');
            toast.className = 'fixed bottom-8 right-8 bg-rose-600 text-white px-8 py-4 rounded-2xl shadow-2xl z-[200] font-bold animate-slide border border-rose-500';
            toast.innerText = message;
            document.body.appendChild(toast);
            setTimeout(() => toast.remove(), 3000);
        }

        document.querySelectorAll('.sellForm').forEach(form => {
            form.addEventListener('submit', function(e){
                e.preventDefault();
                const stock = parseInt(this.dataset.stock);
                const qtyInput = this.querySelector('input[name="quantity"]');
                const qty = parseInt(qtyInput.value);
                
                if(qty > stock || stock <= 0) {
                    showToast(`⚠️ Stok Tidak Cukup! Tersisa ${stock}`);
                    return;
                }
                this.submit();
            });
        });
    </script>
</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pelanggan - Inventaris Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-gradient-to-tr from-slate-50 to-slate-100 flex items-center justify-center h-screen p-4">

    <div class="w-full max-w-md">
        <div class="bg-white p-10 rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100">
            
            <div class="text-center mb-8">
                {{-- Warna Icon berbeda (Slate) untuk membedakan secara visual dengan Seller --}}
                <div class="w-12 h-12 bg-slate-800 rounded-2xl mx-auto flex items-center justify-center text-white font-bold text-xl mb-4 shadow-lg shadow-slate-200">C</div>
                <h1 class="text-3xl font-bold text-slate-900 tracking-tight">Daftar Pelanggan</h1>
                <p class="text-slate-500 mt-2 text-sm">Buat akun untuk melihat katalog produk kami</p>
            </div>

            @if ($errors->any())
                <div class="bg-red-50 border border-red-100 text-red-600 px-4 py-3 rounded-xl mb-6 text-sm">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Form ini mengirim khusus ke endpoint Customer --}}
            <form action="/register/customer" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Nama Lengkap</label>
                    <input type="text" name="name" placeholder="Nama Lengkap Anda" class="w-full border-slate-200 border p-3.5 rounded-xl focus:ring-2 focus:ring-slate-500 focus:border-transparent outline-none transition" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Email</label>
                    <input type="email" name="email" placeholder="pembeli@email.com" class="w-full border-slate-200 border p-3.5 rounded-xl focus:ring-2 focus:ring-slate-500 focus:border-transparent outline-none transition" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Kata Sandi</label>
                    <input type="password" name="password" placeholder="••••••••" class="w-full border-slate-200 border p-3.5 rounded-xl focus:ring-2 focus:ring-slate-500 focus:border-transparent outline-none transition" required>
                </div>
                <button type="submit" class="w-full bg-slate-800 text-white py-4 rounded-xl font-semibold hover:bg-slate-900 shadow-lg shadow-slate-200 transition-all active:scale-[0.98]">
                    Daftar Sebagai Customer
                </button>
            </form>
            
            <p class="text-center text-slate-500 text-xs mt-8">Sudah punya akun? <a href="/login" class="text-blue-600 font-bold hover:underline">Masuk</a></p>
        </div>
    </div>

</body>
</html>
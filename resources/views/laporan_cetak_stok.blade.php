<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; padding: 40px; color: #1e293b; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 3px double #334155; padding-bottom: 20px; }
        .header h1 { margin: 0; font-size: 24px; color: #0f172a; }
        .header p { margin: 5px 0 0; color: #64748b; font-size: 14px; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #cbd5e1; padding: 12px 10px; text-align: left; font-size: 12px; }
        th { background-color: #f1f5f9; font-weight: bold; text-transform: uppercase; color: #475569; }
        
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .font-mono { font-family: monospace; }
        .badge { padding: 4px 8px; border-radius: 4px; font-weight: bold; font-size: 10px; }
        .bg-success { background: #dcfce7; color: #166534; }
        .bg-danger { background: #fee2e2; color: #991b1b; }

        .footer { margin-top: 50px; }
        .signature-box { float: right; text-align: center; width: 250px; }
        
        @media print {
            body { padding: 0; }
            .no-print { display: none; }
            tr { page-break-inside: avoid; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="header">
        <h1>INVENTARIS PRO - LAPORAN STOK</h1>
        <p>Posisi Stok Barang per Tanggal: {{ date('d F Y') }} | Jam: {{ date('H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center">No</th>
                <th>Nama Produk</th>
                <th class="text-right">Harga Satuan</th>
                <th class="text-center">Stok Gudang</th>
                <th class="text-center">Stok Etalase</th>
                <th class="text-center">Total Stok</th>
                <th class="text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            @php $totalNilaiAset = 0; @endphp
            @foreach($data as $key => $product)
            @php 
                $totalStok = $product->stock + $product->display_stock; 
                $totalNilaiAset += ($totalStok * $product->price);
            @endphp
            <tr>
                <td class="text-center">{{ $key + 1 }}</td>
                <td><strong>{{ $product->name }}</strong></td>
                <td class="text-right font-mono">Rp{{ number_format($product->price, 0, ',', '.') }}</td>
                <td class="text-center">{{ $product->stock }}</td>
                <td class="text-center">{{ $product->display_stock }}</td>
                <td class="text-center"><strong>{{ $totalStok }}</strong></td>
                <td class="text-center">
                    @if($totalStok <= 0)
                        <span class="badge bg-danger">HABIS</span>
                    @elseif($totalStok <= 10)
                        <span class="badge bg-danger">KRITIS</span>
                    @else
                        <span class="badge bg-success">AMAN</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr style="background-color: #f8fafc;">
                <td colspan="5" class="text-right"><strong>ESTIMASI NILAI ASET (HARGA JUAL):</strong></td>
                <td colspan="2" class="text-right font-mono"><strong>Rp{{ number_format($totalNilaiAset, 0, ',', '.') }}</strong></td>
            </tr>
        </tfoot>
    </table>

    

    <div class="footer">
        <div style="float: left; font-size: 12px; color: #64748b;">
            <p>* Laporan ini dihasilkan otomatis oleh sistem InventarisPro.</p>
        </div>
        <div class="signature-box">
            <p>Petugas Inventaris,</p>
            <br><br><br>
            <p><strong>( {{ auth()->user()->name }} )</strong></p>
            <p style="font-size: 11px; color: #64748b;">ID Petugas: #{{ auth()->user()->id }}</p>
        </div>
    </div>
</body>
</html>
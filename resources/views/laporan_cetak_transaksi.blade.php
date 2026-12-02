<!DOCTYPE html>
<html>
<head>
    <title>{{ $title }}</title>
    <style>
        body { font-family: sans-serif; padding: 20px; color: #333; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #000; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #f8f9fa; font-size: 12px; text-transform: uppercase; }
        .footer { margin-top: 50px; text-align: right; }
        .signature { margin-top: 80px; font-weight: bold; }
        .text-center { text-align: center; }
    </style>
</head>
<body onload="window.print()">
    <div class="header">
        <h1>{{ strtoupper($title) }}</h1>
        <p>Periode: {{ now()->translatedFormat('F Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center">No</th>
                <th>Tanggal</th>
                <th>Produk</th>
                <th>{{ $type === 'terjual' ? 'Pembeli' : 'Petugas' }}</th>
                <th class="text-center">Jumlah</th>
                <th>Harga Satuan</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @php $grandTotal = 0; @endphp
            @foreach($data as $index => $item)
            @php $subTotal = $item->quantity * $item->price_at_transaction; $grandTotal += $subTotal; @endphp
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $item->created_at->format('d/m/Y H:i') }}</td>
                <td>{{ $item->product->name ?? 'Produk Dihapus' }}</td>
                <td>{{ $item->user->name ?? 'System' }} ({{ $item->user->role->name ?? '-' }})</td>
                <td class="text-center">{{ $item->quantity }}</td>
                <td>Rp{{ number_format($item->price_at_transaction, 0, ',', '.') }}</td>
                <td>Rp{{ number_format($subTotal, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr style="background: #eee; font-weight: bold;">
                <td colspan="6" style="text-align: right;">GRAND TOTAL :</td>
                <td>Rp{{ number_format($grandTotal, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        <p>Dicetak pada: {{ date('d/m/Y') }}</p>
        <div class="signature">
            ( ____________________ )<br>
            Admin Inventaris
        </div>
    </div>
</body>
</html>
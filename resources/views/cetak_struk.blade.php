<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: 'Courier New', Courier, monospace; font-size: 12px; line-height: 1.2; }
        .text-center { text-align: center; }
        .divider { border-top: 1px dashed #000; margin: 10px 0; }
        .flex { display: flex; justify-content: space-between; }
    </style>
</head>
<body>
    <div class="text-center">
        <h3 style="margin-bottom: 0;">INVENTARIS PRO</h3>
        <p style="margin-top: 0;">Struk Belanja Digital</p>
    </div>
    <div class="divider"></div>
    <p>ID Trans: #{{ $transaction->id }}</p>
    <p>Tanggal: {{ $transaction->created_at->format('d/m/Y H:i') }}</p>
    <p>Customer: {{ $transaction->user->name }}</p>
    <div class="divider"></div>
    <div style="margin-bottom: 5px;">
        <strong>{{ $transaction->product->name }}</strong><br>
        {{ $transaction->quantity }} x Rp{{ number_format($transaction->price_at_transaction) }}
    </div>
    <div class="divider"></div>
    <p style="text-align: right; font-size: 14px;"><strong>TOTAL: Rp{{ number_format($transaction->quantity * $transaction->price_at_transaction) }}</strong></p>
    <div class="divider"></div>
    <p class="text-center">Terima Kasih Atas Kunjungannya!</p>
</body>
</html>
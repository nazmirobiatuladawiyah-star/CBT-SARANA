<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Pembayaran</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #111827; margin: 24px; }
        .receipt { max-width: 360px; margin: 0 auto; }
        .title { text-align: center; font-size: 16px; font-weight: bold; margin-bottom: 4px; }
        .subtitle { text-align: center; color: #6b7280; font-size: 11px; margin-bottom: 16px; }
        .row { display: table; width: 100%; margin-bottom: 6px; }
        .label { display: table-cell; color: #6b7280; }
        .value { display: table-cell; text-align: right; font-weight: bold; }
        hr { border: 0; border-top: 1px dashed #9ca3af; margin: 12px 0; }
        .total { font-size: 15px; font-weight: bold; }
        .status { text-align: center; margin-top: 16px; font-weight: bold; color: #166534; }
        .item-name { font-weight: bold; margin-bottom: 4px; }
    </style>
</head>
<body>
    <div class="receipt">
        <div class="title">SARANA</div>
        <div class="subtitle">Struk Pembayaran</div>

        <div class="row">
            <span class="label">No. Pesanan</span>
            <span class="value">{{ $transaction->order_id }}</span>
        </div>
        <div class="row">
            <span class="label">Tanggal</span>
            <span class="value">{{ $transaction->created_at->format('d/m/Y H:i') }}</span>
        </div>
        <div class="row">
            <span class="label">Nama</span>
            <span class="value">{{ $transaction->user?->name ?? '-' }}</span>
        </div>

        <hr>

        <div class="item-name">{{ $transaction->product?->product_name ?? '-' }}</div>
        <div class="row">
            <span class="label">{{ $transaction->quantity }} x Rp {{ number_format((float) $transaction->unit_price, 0, ',', '.') }}</span>
            <span class="value">Rp {{ number_format((float) $transaction->total_amount, 0, ',', '.') }}</span>
        </div>

        <hr>

        <div class="row total">
            <span class="label">TOTAL</span>
            <span class="value">Rp {{ number_format((float) $transaction->total_amount, 0, ',', '.') }}</span>
        </div>

        <div class="status">PEMBAYARAN BERHASIL</div>
    </div>
</body>
</html>

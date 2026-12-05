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
    </style>
</head>
<body>
    <div class="receipt">
        <div class="title">SARANA</div>
        <div class="subtitle">Struk Pembayaran</div>

        <div class="row">
            <span class="label">No.</span>
            <span class="value">#{{ $income->id }}</span>
        </div>
        <div class="row">
            <span class="label">Tanggal</span>
            <span class="value">{{ $income->income_date->format('d/m/Y') }}</span>
        </div>
        <div class="row">
            <span class="label">Status</span>
            <span class="value">{{ $income->status ?? 'Berhasil' }}</span>
        </div>

        <hr>

        <div style="margin-bottom: 6px; font-weight: bold;">Keterangan</div>
        <div style="margin-bottom: 10px;">{{ $income->description }}</div>

        <div class="row">
            <span class="label">Jumlah</span>
            <span class="value">Rp {{ number_format((float) $income->amount, 2, ',', '.') }}</span>
        </div>

        <hr>

        <div class="row total">
            <span class="label">TOTAL</span>
            <span class="value">Rp {{ number_format((float) $income->amount, 2, ',', '.') }}</span>
        </div>

        <div class="status">{{ strtoupper($income->status ?? 'BERHASIL') }}</div>
    </div>
</body>
</html>

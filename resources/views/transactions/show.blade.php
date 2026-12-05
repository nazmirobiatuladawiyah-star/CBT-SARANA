@extends('layouts.app')

@section('title', 'Pembayaran - ' . $transaction->order_id)

@section('content')
    <div class="card mx-auto mt-4 border-0 shadow-sm rounded-4" style="max-width: 460px;">
        <div class="card-body p-4 font-monospace">
            <div class="d-flex justify-content-between gap-3">
                <span class="text-secondary">No. Pesanan</span>
                <span class="fw-semibold text-end">{{ $transaction->order_id }}</span>
            </div>
            <div class="d-flex justify-content-between gap-3 mt-1">
                <span class="text-secondary">Tanggal</span>
                <span class="text-end">{{ $transaction->created_at->format('d/m/Y H:i') }}</span>
            </div>
            <div class="d-flex justify-content-between gap-3 mt-1">
                <span class="text-secondary">Nama</span>
                <span class="text-end">{{ $transaction->user?->name ?? '-' }}</span>
            </div>

            <hr>

            <div class="mb-2">
                <div class="fw-bold">{{ $transaction->product?->product_name ?? '-' }}</div>
                <div class="d-flex justify-content-between">
                    <span>{{ $transaction->quantity }} x Rp {{ number_format((float) $transaction->unit_price, 0, ',', '.') }}</span>
                    <span>Rp {{ number_format((float) $transaction->total_amount, 0, ',', '.') }}</span>
                </div>
            </div>

            <hr>

            <div class="d-flex justify-content-between fw-bold fs-5">
                <span>TOTAL</span>
                <span>Rp {{ number_format((float) $transaction->total_amount, 0, ',', '.') }}</span>
            </div>

            <hr>

            <div class="text-center">
                @if ($transaction->payment_status === 'pending')
                    <div id="payment-success-state" class="d-none">
                        <div class="alert alert-success mb-0" role="status">
                            <i class="bi bi-check-circle-fill me-2"></i>Pembayaran berhasil, menyimpan transaksi...
                        </div>
                    </div>
                    <div id="payment-action">
                        @if ($transaction->snap_token)
                            <button id="pay-button" class="btn btn-primary-custom w-100">Bayar Sekarang</button>
                        @else
                            <div class="alert alert-warning mb-0">Pembayaran belum siap. Muat ulang halaman ini.</div>
                        @endif
                    </div>
                @elseif ($transaction->payment_status === 'paid')
                    <div class="alert alert-success mb-0" role="status">
                        <i class="bi bi-check-circle-fill me-2"></i>Pembayaran berhasil
                    </div>
                    <a href="{{ route('transactions.export', $transaction) }}" class="btn btn-outline-primary w-100 mt-3">
                        <i class="bi bi-file-earmark-pdf me-2"></i>Download Struk PDF
                    </a>
                @else
                    <span class="badge bg-danger-subtle text-danger-emphasis px-3 py-2">{{ strtoupper($transaction->payment_status) }}</span>
                @endif
            </div>
        </div>
    </div>

    @if ($transaction->payment_status === 'pending' && $transaction->snap_token)
        <form id="payment-success-form" action="{{ route('transactions.success', $transaction) }}" method="POST"
            class="d-none">
            @csrf
        </form>
        <script src="{{ $snapJsUrl }}" data-client-key="{{ $midtransClientKey }}"></script>
        <script>
            const payButton = document.querySelector('#pay-button');
            payButton?.addEventListener('click', function (e) {
                e.preventDefault();

                snap.pay(@json($transaction->snap_token), {
                    onSuccess: function (result) {
                        document.getElementById('payment-action')?.classList.add('d-none');
                        document.getElementById('payment-success-state')?.classList.remove('d-none');
                        document.getElementById('payment-success-form')?.submit();
                    },
                    onPending: function (result) {
                        console.log(result);
                    },
                    onError: function (result) {
                        console.log(result);
                    }
                });
            });
        </script>
    @endif
@endsection

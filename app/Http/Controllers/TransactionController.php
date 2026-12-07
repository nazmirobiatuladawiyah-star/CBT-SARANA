<?php

namespace App\Http\Controllers;

use App\Models\Income;
use App\Models\Product;
use App\Models\Transaction;
use App\Services\Midtrans\CallbackService;
use App\Services\Midtrans\MidtransService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function show(Transaction $transaction, MidtransService $midtrans): View
    {
        $transaction->load(['product', 'user']);

        if ($transaction->payment_status === 'pending' && empty($transaction->snap_token)) {
            $snapToken = $midtrans->createSnapToken([
                'transaction_details' => [
                    'order_id' => $transaction->order_id,
                    'gross_amount' => (int) $transaction->total_amount,
                ],
                'item_details' => [
                    [
                        'id' => (string) $transaction->product_id,
                        'price' => (int) $transaction->unit_price,
                        'quantity' => (int) $transaction->quantity,
                        'name' => substr((string) ($transaction->product?->product_name ?? 'Produk'), 0, 50),
                    ],
                ],
                'customer_details' => [
                    'first_name' => substr((string) ($transaction->user?->name ?? 'Admin'), 0, 50),
                    'email' => (string) ($transaction->user?->email ?? ''),
                ],
            ]);

            $transaction->update(['snap_token' => $snapToken]);
        }

        return view('transactions.show', [
            'transaction' => $transaction,
            'snapJsUrl' => (string) config('midtrans.snap_js_url'),
            'midtransClientKey' => (string) config('midtrans.client_key'),
        ]);
    }

    public function exportPdf(Transaction $transaction): Response
    {
        abort_unless($transaction->payment_status === 'paid', 403, 'Struk hanya tersedia untuk transaksi yang sudah dibayar.');

        $transaction->load(['product', 'user']);

        $pdf = Pdf::loadView('transactions.receipt', compact('transaction'))
            ->setPaper('a5', 'portrait');

        return $pdf->download('struk-' . $transaction->order_id . '.pdf');
    }

    public function success(Transaction $transaction, MidtransService $midtrans): RedirectResponse
    {
        if ($transaction->payment_status === 'paid') {
            return redirect()->route('transactions.show', $transaction)
                ->with('success', 'Transaksi sudah dibayar.');
        }

        try {
            $midtransStatus = $midtrans->getSuccessfulTransactionStatus(
                $transaction->order_id,
                (string) $transaction->total_amount,
            );
        } catch (\Exception $e) {
            report($e);

            return redirect()->route('transactions.show', $transaction)
                ->with('error', 'Status pembayaran belum dapat diverifikasi. Silakan coba beberapa saat lagi.');
        }

        if ($midtransStatus === null) {
            return redirect()->route('transactions.show', $transaction)
                ->with('error', 'Midtrans belum mengonfirmasi pembayaran berhasil.');
        }

        try {
            $paymentType = isset($midtransStatus->payment_type) ? (string) $midtransStatus->payment_type : null;
            $this->markAsPaid($transaction, $paymentType);
        } catch (\RuntimeException $e) {
            return redirect()->route('transactions.show', $transaction)
                ->with('error', $e->getMessage());
        }

        return redirect()->route('transactions.show', $transaction)
            ->with('success', 'Pembayaran berhasil. Stok dan pemasukan diperbarui.');
    }

    public function receive(): JsonResponse
    {
        $callback = new CallbackService();

        if (! $callback->isSignatureKeyVerified()) {
            return response()->json([
                'error' => true,
                'message' => 'Signature key not verified',
            ], 403);
        }

        $transaction = $callback->getTransaction();

        if (! $transaction) {
            return response()->json([
                'error' => true,
                'message' => 'Transaction not found',
            ], 404);
        }

        if ($callback->isSuccess()) {
            $this->markAsPaid($transaction, $callback->getPaymentType());
        }

        if ($callback->isExpire()) {
            if ($transaction->payment_status === 'pending') {
                $transaction->update(['payment_status' => 'expired']);
            }
        }

        if ($callback->isCancelled()) {
            if ($transaction->payment_status === 'pending') {
                $transaction->update(['payment_status' => 'failed']);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Notification successfully processed',
        ]);
    }

    private function markAsPaid(Transaction $transaction, ?string $paymentType = null): void
    {
        DB::transaction(function () use ($transaction, $paymentType): void {
            $locked = Transaction::query()->lockForUpdate()->findOrFail($transaction->id);
            if ($locked->payment_status === 'paid') {
                return;
            }

            $product = Product::query()->lockForUpdate()->findOrFail($locked->product_id);
            if ($locked->quantity > $product->stock) {
                throw new \RuntimeException('Stok produk tidak mencukupi.');
            }

            $product->decrement('stock', $locked->quantity);

            Income::firstOrCreate(
                ['transaction_id' => $locked->id],
                [
                    'income_date' => now()->toDateString(),
                    'description' => 'Penjualan ' . $product->product_name . ' (' . $locked->quantity . ' pcs) - ' . $locked->order_id,
                    'amount' => $locked->total_amount,
                    'status' => 'Berhasil',
                ]
            );

            $locked->update([
                'payment_status' => 'paid',
                'payment_type' => $paymentType,
                'paid_at' => now(),
            ]);
        });
    }
}

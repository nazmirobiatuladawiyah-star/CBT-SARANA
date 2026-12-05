<?php

namespace App\Services\Midtrans;

use App\Models\Transaction;
use Midtrans\Snap;

class CreateSnapTokenService extends MidtransService
{
    public function __construct(protected Transaction $transaction)
    {
        parent::__construct();
    }

    public function getSnapToken(): string
    {
        $this->transaction->loadMissing(['product', 'user']);

        $params = [
            'transaction_details' => [
                'order_id' => $this->transaction->order_id,
                'gross_amount' => (int) $this->transaction->total_amount,
            ],
            'item_details' => [
                [
                    'id' => (string) $this->transaction->product_id,
                    'price' => (int) $this->transaction->unit_price,
                    'quantity' => (int) $this->transaction->quantity,
                    'name' => substr((string) ($this->transaction->product?->product_name ?? 'Produk'), 0, 50),
                ],
            ],
            'customer_details' => [
                'first_name' => substr((string) ($this->transaction->user?->name ?? 'Admin'), 0, 50),
                'email' => (string) ($this->transaction->user?->email ?? ''),
            ],
        ];

        /** @var string $snapToken */
        $snapToken = Snap::getSnapToken($params);

        return $snapToken;
    }
}

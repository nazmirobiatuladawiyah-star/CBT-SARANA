<?php

namespace App\Services\Midtrans;

use App\Models\Transaction;
use Midtrans\Notification;

class CallbackService extends MidtransService
{
    protected Notification $notification;
    protected ?Transaction $transaction = null;

    public function __construct()
    {
        parent::__construct();
        $this->handleNotification();
    }

    public function isSignatureKeyVerified(): bool
    {
        return hash_equals($this->createLocalSignatureKey(), (string) $this->notification->signature_key);
    }

    public function isSuccess(): bool
    {
        $statusCode = (int) $this->notification->status_code;
        $transactionStatus = (string) $this->notification->transaction_status;
        $fraudStatus = ! empty($this->notification->fraud_status)
            ? $this->notification->fraud_status === 'accept'
            : true;

        return $statusCode === 200 && $fraudStatus
            && in_array($transactionStatus, ['capture', 'settlement'], true);
    }

    public function isExpire(): bool
    {
        return $this->notification->transaction_status === 'expire';
    }

    public function isCancelled(): bool
    {
        return in_array($this->notification->transaction_status, ['cancel', 'deny'], true);
    }

    public function getNotification(): Notification
    {
        return $this->notification;
    }

    public function getTransaction(): ?Transaction
    {
        return $this->transaction;
    }

    public function getPaymentType(): ?string
    {
        return $this->notification->payment_type ?? null;
    }

    protected function createLocalSignatureKey(): string
    {
        $orderId = (string) $this->notification->order_id;
        $statusCode = (string) $this->notification->status_code;
        $grossAmount = (string) $this->notification->gross_amount;
        $serverKey = (string) config('midtrans.server_key');

        return hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);
    }

    protected function handleNotification(): void
    {
        $notification = new Notification();
        $this->notification = $notification;
        $this->transaction = Transaction::where('order_id', $notification->order_id)->first();
    }
}

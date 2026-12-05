<?php

namespace App\Services\Midtrans;

use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction as MidtransTransaction;

class MidtransService
{
    public function __construct()
    {
        Config::$serverKey = (string) config('midtrans.server_key');
        Config::$isProduction = (bool) config('midtrans.is_production', false);
        Config::$isSanitized = (bool) config('midtrans.is_sanitized', true);
        Config::$is3ds = (bool) config('midtrans.is_3ds', true);
    }

    /**
     * @param  array<string, mixed>  $params
     */
    public function createSnapToken(array $params): string
    {
        /** @var string $snapToken */
        $snapToken = Snap::getSnapToken($params);

        return $snapToken;
    }

    public function getSuccessfulTransactionStatus(string $orderId, string $grossAmount): ?object
    {
        $status = MidtransTransaction::status($orderId);
        $fraudStatus = $status->fraud_status ?? null;
        $reportedAmount = $status->gross_amount ?? null;
        $grossAmountMatches = is_numeric($reportedAmount)
            && number_format((float) $reportedAmount, 2, '.', '') === number_format((float) $grossAmount, 2, '.', '');

        if (
            (int) ($status->status_code ?? 0) !== 200
            || ! hash_equals($orderId, (string) ($status->order_id ?? ''))
            || ! $grossAmountMatches
            || ! in_array((string) ($status->transaction_status ?? ''), ['capture', 'settlement'], true)
            || (! empty($fraudStatus) && $fraudStatus !== 'accept')
        ) {
            return null;
        }

        return $status;
    }
}

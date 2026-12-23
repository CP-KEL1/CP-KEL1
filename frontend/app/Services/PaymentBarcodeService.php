<?php

namespace App\Services;

use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;

class PaymentBarcodeService
{
    /**
     * Generate QR barcode pembayaran instan (QRIS / Transfer) sebagai data URI base64.
     */
    public static function generate(
        string $method,
        string $reference,
        string $tableLabel,
        float $amount
    ): array {
        $normalizedMethod = strcasecmp($method, 'Transfer') === 0 ? 'Transfer' : 'QRIS';
        $merchantName = 'Kedai Karo New';
        $bankName = 'Bank BCA';
        $accountNumber = '1234 5678 90';
        $accountHolder = 'Kedai Karo New';
        $cleanAmount = (int) round($amount);

        $payload = $normalizedMethod === 'Transfer'
            ? "TRANSFER|BCA-1234567890|KEDAI KARO NEW|REF:{$reference}|MEJA:{$tableLabel}|AMOUNT:{$cleanAmount}"
            : "QRIS|KEDAI KARO NEW|REF:{$reference}|MEJA:{$tableLabel}|AMOUNT:{$cleanAmount}";

        $options = new QROptions([
            'scale' => 6,
            'outputBase64' => true,
        ]);

        $qrImage = (new QRCode($options))->render($payload);

        return [
            'method' => $normalizedMethod,
            'qr_image' => $qrImage,
            'merchant_name' => $merchantName,
            'reference' => $reference,
            'amount' => (float) $amount,
            'amount_formatted' => 'Rp ' . number_format($amount, 0, ',', '.'),
            'bank_name' => $bankName,
            'account_number' => $accountNumber,
            'account_holder' => $accountHolder,
        ];
    }
}

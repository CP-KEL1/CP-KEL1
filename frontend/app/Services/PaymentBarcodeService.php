<?php

namespace App\Services;

use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;

class PaymentBarcodeService
{
    private const DEFAULT_STATIC_QRIS = '00020101021126610014COM.GO-JEK.WWW01189360091432555190890210G2555190890303UMI51440014ID.CO.QRIS.WWW0215ID10265076498990303UMI5204581253033605802ID5914KEDAI KARO NEW6006SLEMAN61055528162070703A026304F09F';

    /**
     * Hitung checksum CRC16-CCITT (FALSE) sesuai standar EMVCo QRIS.
     */
    public static function crc16Ccitt(string $payload): string
    {
        $crc = 0xFFFF;
        $len = strlen($payload);

        for ($i = 0; $i < $len; $i++) {
            $crc ^= (ord($payload[$i]) << 8);
            for ($bit = 0; $bit < 8; $bit++) {
                if (($crc & 0x8000) !== 0) {
                    $crc = (($crc << 1) ^ 0x1021) & 0xFFFF;
                } else {
                    $crc = ($crc << 1) & 0xFFFF;
                }
            }
        }

        return strtoupper(str_pad(dechex($crc), 4, '0', STR_PAD_LEFT));
    }

    /**
     * Konversi string QRIS Statis EMVCo menjadi QRIS Dinamis sesuai nominal.
     */
    public static function buildDynamicQrisPayload(string $staticPayload, int $amount): string
    {
        $raw = trim($staticPayload);
        $len = strlen($raw);
        $pos = 0;
        $fields = [];

        while ($pos + 4 <= $len) {
            $tag = substr($raw, $pos, 2);
            $valueLenStr = substr($raw, $pos + 2, 2);

            if (!ctype_digit($valueLenStr)) {
                break;
            }

            $valueLen = (int) $valueLenStr;
            if ($pos + 4 + $valueLen > $len) {
                break;
            }

            $value = substr($raw, $pos + 4, $valueLen);
            $pos += 4 + $valueLen;

            // Lewati CRC lama (63) dan nominal lama (54)
            if ($tag === '63' || $tag === '54') {
                continue;
            }

            // Ubah Point of Initiation Method dari Statis (11) ke Dinamis (12)
            if ($tag === '01' && $value === '11') {
                $value = '12';
            }

            $fields[] = [$tag, $value];
        }

        $rebuilt = '';
        $amountInserted = false;
        $amountStr = $amount > 0 ? (string) $amount : '';

        foreach ($fields as [$tag, $value]) {
            if (!$amountInserted && $amountStr !== '' && $tag === '58') {
                $rebuilt .= '54' . str_pad((string) strlen($amountStr), 2, '0', STR_PAD_LEFT) . $amountStr;
                $amountInserted = true;
            }

            $rebuilt .= $tag . str_pad((string) strlen($value), 2, '0', STR_PAD_LEFT) . $value;
        }

        if (!$amountInserted && $amountStr !== '') {
            $rebuilt .= '54' . str_pad((string) strlen($amountStr), 2, '0', STR_PAD_LEFT) . $amountStr;
        }

        $withoutCrc = $rebuilt . '6304';

        return $withoutCrc . self::crc16Ccitt($withoutCrc);
    }

    /**
     * Generate QR barcode pembayaran instan (QRIS Dinamis Merchant / Transfer) sebagai data URI base64.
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
        $orderAmount = (int) round($amount);
        $nmid = (string) config('services.qris.nmid', 'ID1026507649899');
        $staticPayload = (string) config('services.qris.static_payload', self::DEFAULT_STATIC_QRIS);
        if (trim($staticPayload) === '') {
            $staticPayload = self::DEFAULT_STATIC_QRIS;
        }

        $adminFee = $normalizedMethod === 'QRIS'
            ? max(0, (int) config('services.qris.admin_fee', 500))
            : 0;
        $payableAmount = $orderAmount + $adminFee;

        $payload = $normalizedMethod === 'Transfer'
            ? "TRANSFER|BCA-1234567890|KEDAI KARO NEW|REF:{$reference}|MEJA:{$tableLabel}|AMOUNT:{$payableAmount}"
            : self::buildDynamicQrisPayload($staticPayload, $payableAmount);

        $options = new QROptions([
            'scale' => 6,
            'outputBase64' => true,
        ]);

        $qrImage = (new QRCode($options))->render($payload);

        return [
            'method' => $normalizedMethod,
            'qr_image' => $qrImage,
            'payload' => $payload,
            'nmid' => $nmid,
            'merchant_name' => $merchantName,
            'reference' => $reference,
            'order_amount' => (float) $orderAmount,
            'order_amount_formatted' => 'Rp ' . number_format($orderAmount, 0, ',', '.'),
            'admin_fee' => (float) $adminFee,
            'admin_fee_formatted' => 'Rp ' . number_format($adminFee, 0, ',', '.'),
            'amount' => (float) $payableAmount,
            'amount_formatted' => 'Rp ' . number_format($payableAmount, 0, ',', '.'),
            'bank_name' => $bankName,
            'account_number' => $accountNumber,
            'account_holder' => $accountHolder,
        ];
    }
}

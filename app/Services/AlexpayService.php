<?php

namespace App\Services;

use App\PaymentSetting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AlexpayService
{
    /**
     * Initialize a payment with Alexpay.
     *
     * @param array $data Payment details
     * @return array API response data
     * @throws \Exception
     */
    public static function initPayment(array $data): array
    {
        $baseUrl = PaymentSetting::getAlexpayApiBaseUrl();
        $publicKey = PaymentSetting::getAlexpayPublicKey();
        $secretKey = PaymentSetting::getAlexpaySecretKey();

        $phone = !empty($data['phone_number']) ? preg_replace('/[^0-9+]/', '', (string)$data['phone_number']) : '0240000000';
        $firstName = !empty($data['customer_first_name']) ? trim($data['customer_first_name']) : 'Subscriber';
        $lastName  = !empty($data['customer_last_name']) ? trim($data['customer_last_name']) : 'User';

        $payload = [
            'currency'            => $data['currency'] ?? 'GHS',
            'country'             => $data['country'] ?? 'GH',
            'narration'           => $data['narration'] ?? 'Subscription payment',
            'method'              => $data['method'] ?? 'mobilemoney',
            'amount'              => (float) $data['amount'],
            'email'               => $data['email'],
            'customer_first_name' => $firstName,
            'customer_last_name'  => $lastName,
            'phone_number'        => $phone,
            'redirect_url'        => $data['redirect_url'],
            'webhook_url'         => $data['webhook_url'] ?? '',
        ];

        // Include optional reference
        if (!empty($data['reference'])) {
            $payload['reference'] = $data['reference'];
        }

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
            'public-key'   => $publicKey,
            'secret-key'   => $secretKey,
        ])->post(rtrim($baseUrl, '/') . '/v1/payment/init', $payload);

        if (!$response->successful()) {
            Log::error('Alexpay init payment failed', [
                'status'  => $response->status(),
                'body'    => $response->body(),
                'payload' => array_diff_key($payload, array_flip(['email'])),
            ]);
            throw new \Exception('Failed to initialize Alexpay payment: ' . ($response->json('message') ?? 'Unknown error'));
        }

        $body = $response->json();

        if (($body['status'] ?? '') !== 'success') {
            throw new \Exception('Alexpay init payment returned non-success: ' . ($body['message'] ?? 'Unknown error'));
        }

        return $body['data'] ?? [];
    }

    /**
     * Get payment details by reference.
     *
     * @param string $reference Payment reference
     * @return array API response data
     */
    public static function getPaymentDetails(string $reference): array
    {
        $baseUrl = PaymentSetting::getAlexpayApiBaseUrl();
        $publicKey = PaymentSetting::getAlexpayPublicKey();
        $secretKey = PaymentSetting::getAlexpaySecretKey();

        $response = Http::withHeaders([
            'public-key' => $publicKey,
            'secret-key' => $secretKey,
        ])->get(rtrim($baseUrl, '/') . '/v1/payment/' . $reference);

        if (!$response->successful()) {
            Log::error('Alexpay get payment details failed', [
                'reference' => $reference,
                'status'    => $response->status(),
                'body'      => $response->body(),
            ]);
            return [];
        }

        $body = $response->json();
        return $body['data'] ?? [];
    }

    /**
     * Verify a payment status by reference.
     *
     * @param string $reference
     * @return bool Whether the payment is successful
     */
    public static function verifyPayment(string $reference): bool
    {
        $details = self::getPaymentDetails($reference);
        $status = strtolower($details['status'] ?? '');
        return in_array($status, ['successful', 'success', 'paid', 'completed']);
    }
}

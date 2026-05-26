<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

class XenditService
{
    public function __construct(
        private readonly ?string $secretKey = null,
        private readonly ?string $webhookToken = null,
        private readonly bool $isProduction = false,
    ) {}

    public function createInvoice(Order $order): array
    {
        $response = $this->client()->post('/v2/invoices', [
            'external_id' => $order->order_code,
            'amount' => $order->total,
            'description' => "VoltShare Order {$order->order_code}",
            'invoice_duration' => 86400,
            'customer' => [
                'given_names' => $order->consumer->name,
                'email' => $order->consumer->email,
            ],
            'success_redirect_url' => url('/consumer/orders'),
            'failure_redirect_url' => url('/marketplace'),
        ]);

        $this->ensureOk($response);

        return $response->json();
    }

    public function verifyWebhookToken(string $token): bool
    {
        return $this->webhookToken !== null
            && hash_equals($this->webhookToken, $token);
    }

    private function client()
    {
        $secret = $this->secretKey ?? (string) config('services.xendit.secret');

        return Http::baseUrl('https://api.xendit.co')
            ->withBasicAuth($secret, '')
            ->acceptJson()
            ->asJson();
    }

    private function ensureOk(Response $response): void
    {
        if (! $response->successful()) {
            throw new \RuntimeException('Xendit error: ' . $response->body());
        }
    }
}

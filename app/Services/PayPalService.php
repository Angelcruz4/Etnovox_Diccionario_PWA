<?php
// app/Services/PayPalService.php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\Plan;
use App\Models\User;
use App\Models\Transaction;
use App\Models\Subscription;

class PayPalService
{
    protected $clientId;
    protected $clientSecret;
    protected $baseUrl;
    protected $isSandbox;

    public function __construct()
    {
        $this->clientId = config('services.paypal.client_id');
        $this->clientSecret = config('services.paypal.client_secret');
        $this->isSandbox = config('services.paypal.mode') === 'sandbox';
        $this->baseUrl = $this->isSandbox 
            ? 'https://api-m.sandbox.paypal.com'
            : 'https://api-m.paypal.com';
    }

    /**
     * Obtener token de acceso de PayPal
     */
    public function getAccessToken()
    {
        $response = Http::withBasicAuth($this->clientId, $this->clientSecret)
            ->asForm()
            ->post($this->baseUrl . '/v1/oauth2/token', [
                'grant_type' => 'client_credentials'
            ]);

        if ($response->failed()) {
            Log::error('Error obteniendo token de PayPal', [
                'response' => $response->json()
            ]);
            throw new \Exception('Error al obtener token de PayPal: ' . $response->body());
        }

        return $response->json()['access_token'];
    }

    /**
     * Crear un pago único (order) en PayPal
     */
    public function createOrder(Plan $plan, User $user, $returnUrl, $cancelUrl)
    {
        $token = $this->getAccessToken();

        $response = Http::withToken($token)
            ->post($this->baseUrl . '/v2/checkout/orders', [
                'intent' => 'CAPTURE',
                'purchase_units' => [
                    [
                        'reference_id' => 'plan_' . $plan->id . '_user_' . $user->id,
                        'description' => 'Plan ' . $plan->name . ' - EtnoVox',
                        'amount' => [
                            'currency_code' => 'MXN',
                            'value' => number_format($plan->price, 2, '.', '')
                        ]
                    ]
                ],
                'application_context' => [
                    'brand_name' => 'EtnoVox',
                    'locale' => 'es-MX',
                    'shipping_preference' => 'NO_SHIPPING',
                    'user_action' => 'PAY_NOW',
                    'return_url' => $returnUrl,
                    'cancel_url' => $cancelUrl
                ]
            ]);

        if ($response->failed()) {
            Log::error('Error creando orden en PayPal', [
                'response' => $response->json()
            ]);
            throw new \Exception('Error al crear la orden en PayPal: ' . $response->body());
        }

        $orderData = $response->json();

        // Buscar el link de aprobación
        $approvalLink = null;
        foreach ($orderData['links'] as $link) {
            if ($link['rel'] === 'approve') {
                $approvalLink = $link['href'];
                break;
            }
        }

        return [
            'order_id' => $orderData['id'],
            'approval_link' => $approvalLink,
            'order_data' => $orderData
        ];
    }

    /**
     * Capturar un pago en PayPal (después de la aprobación del usuario)
     */
    public function captureOrder($orderId)
    {
        $token = $this->getAccessToken();

        // ✅ IMPORTANTE: Enviar un objeto JSON vacío, NO un array vacío
        $response = Http::withToken($token)
            ->withBody('{}', 'application/json') // ← CLAVE: Enviar "{}" como string
            ->post($this->baseUrl . '/v2/checkout/orders/' . $orderId . '/capture');

        if ($response->failed()) {
            Log::error('Error capturando orden en PayPal', [
                'order_id' => $orderId,
                'status' => $response->status(),
                'response' => $response->json(),
                'body_sent' => '{}'
            ]);
            throw new \Exception('Error al capturar el pago en PayPal: ' . $response->body());
        }

        return $response->json();
    }

    /**
     * Obtener el estado de una orden en PayPal
     */
    public function getOrderStatus($orderId)
    {
        $token = $this->getAccessToken();

        $response = Http::withToken($token)
            ->get($this->baseUrl . '/v2/checkout/orders/' . $orderId);

        if ($response->failed()) {
            Log::error('Error obteniendo orden de PayPal', [
                'order_id' => $orderId,
                'response' => $response->json()
            ]);
            return null;
        }

        return $response->json();
    }

    /**
     * Verificar un webhook de PayPal
     */
    public function verifyWebhook($payload, $headers)
    {
        $token = $this->getAccessToken();

        $response = Http::withToken($token)
            ->post($this->baseUrl . '/v1/notifications/verify-webhook-signature', [
                'auth_algo' => $headers['paypal-auth-algo'] ?? '',
                'cert_url' => $headers['paypal-cert-url'] ?? '',
                'transmission_id' => $headers['paypal-transmission-id'] ?? '',
                'transmission_sig' => $headers['paypal-transmission-sig'] ?? '',
                'transmission_time' => $headers['paypal-transmission-time'] ?? '',
                'webhook_id' => config('services.paypal.webhook_id'),
                'webhook_event' => $payload
            ]);

        if ($response->failed()) {
            Log::error('Error verificando webhook de PayPal', [
                'response' => $response->json()
            ]);
            return false;
        }

        $result = $response->json();
        return $result['verification_status'] === 'SUCCESS';
    }

    /**
     * Procesar evento de webhook de PayPal (para pagos únicos)
     */
    public function handleWebhook($payload)
    {
        $eventType = $payload['event_type'] ?? null;
        $resource = $payload['resource'] ?? null;

        if (!$eventType || !$resource) {
            Log::warning('Webhook de PayPal inválido', ['payload' => $payload]);
            return;
        }

        Log::info('Procesando webhook de PayPal', [
            'event_type' => $eventType,
            'resource_id' => $resource['id'] ?? null
        ]);

        switch ($eventType) {
            case 'PAYMENT.CAPTURE.COMPLETED':
                return $this->handlePaymentCaptureCompleted($resource);
            
            case 'PAYMENT.CAPTURE.DENIED':
                return $this->handlePaymentCaptureDenied($resource);
            
            default:
                Log::info('Evento de PayPal no manejado', ['event_type' => $eventType]);
                return;
        }
    }

    private function handlePaymentCaptureCompleted($resource)
    {
        // Obtener order_id de diferentes formas posibles
        $orderId = null;
        
        if (isset($resource['supplementary_data']['related_ids']['order_id'])) {
            $orderId = $resource['supplementary_data']['related_ids']['order_id'];
        } elseif (isset($resource['order_id'])) {
            $orderId = $resource['order_id'];
        } elseif (isset($resource['invoice_id'])) {
            $orderId = $resource['invoice_id'];
        }
        
        if (!$orderId) {
            Log::warning('No se encontró order_id en el webhook', ['resource' => $resource]);
            return;
        }

        // Buscar transacción por order_id
        $transaction = Transaction::where('transaction_id', 'ORDER_' . $orderId)->first();

        if (!$transaction) {
            Log::warning('Transacción no encontrada para order_id: ' . $orderId);
            return;
        }

        // ✅ Actualizar transacción
        $transaction->update([
            'status' => 'approved',
            'paypal_payment_id' => $resource['id'] ?? null,
            'paid_at' => now(),
            'metadata' => array_merge($transaction->metadata ?? [], [
                'paypal_capture' => $resource
            ])
        ]);

        // ✅ Activar suscripción si existe
        if ($transaction->subscription_id) {
            $subscription = Subscription::find($transaction->subscription_id);
            if ($subscription && $subscription->status !== 'active') {
                $subscription->activate();
            }
        }

        Log::info('Pago completado procesado', [
            'transaction_id' => $transaction->id,
            'order_id' => $orderId
        ]);
    }

    private function handlePaymentCaptureDenied($resource)
    {
        $orderId = $resource['supplementary_data']['related_ids']['order_id'] ?? null;
        
        if (!$orderId) {
            return;
        }

        $transaction = Transaction::where('transaction_id', 'ORDER_' . $orderId)->first();

        if ($transaction) {
            $transaction->update([
                'status' => 'rejected',
                'metadata' => array_merge($transaction->metadata ?? [], [
                    'paypal_denied' => $resource
                ])
            ]);
        }

        Log::warning('Pago denegado', ['order_id' => $orderId]);
    }
}
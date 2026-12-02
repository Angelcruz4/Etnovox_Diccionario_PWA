<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\PayPalService;
use Illuminate\Support\Facades\Log;

class PayPalWebhookController extends Controller
{
    protected $paypalService;

    public function __construct(PayPalService $paypalService)
    {
        $this->paypalService = $paypalService;
    }

    public function handle(Request $request)
    {
        Log::info('=== WEBHOOK DE PAYPAL RECIBIDO ===');
        Log::info('Headers:', $request->headers->all());
        Log::info('Body:', $request->all());

        try {
            $payload = $request->all();

            // Verificar firma del webhook (opcional pero recomendado)
            // $verified = $this->paypalService->verifyWebhook($payload, $request->headers->all());
            // if (!$verified) {
            //     Log::warning('Webhook de PayPal no verificado');
            //     return response()->json(['status' => 'unverified'], 400);
            // }

            // Procesar el evento
            $this->paypalService->handleWebhook($payload);

            return response()->json(['status' => 'processed'], 200);

        } catch (\Exception $e) {
            Log::error('Error procesando webhook de PayPal', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json(['status' => 'error'], 500);
        }
    }
}
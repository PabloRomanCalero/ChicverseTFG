<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PaymentController extends Controller
{
    /**
     * Create a Stripe PaymentIntent without exposing the secret key.
     */
    public function createIntent(Request $request)
    {
        $data = $request->validate([
            'amount' => 'required|numeric|min:0.5',
        ]);

        $secret = config('services.stripe.secret');
        abort_if(empty($secret), 500, 'Falta configurar STRIPE_SECRET.');

        $response = Http::withToken($secret)
            ->asForm()
            ->post('https://api.stripe.com/v1/payment_intents', [
                'amount' => (int) round($data['amount'] * 100),
                'currency' => 'eur',
                'automatic_payment_methods[enabled]' => 'true',
            ]);

        if ($response->failed()) {
            return response()->json(['message' => 'No se ha podido iniciar el pago.'], 502);
        }

        return response()->json(['client_secret' => $response->json('client_secret')], 200);
    }
}

<?php

// app/Http/Controllers/StripeWebhookController.php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Stripe\Webhook;
use Stripe\Stripe;
use App\Models\Order;
use App\Models\OrderPayment;
use Symfony\Component\HttpFoundation\Response;

class StripeWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $secret = config('services.stripe.webhook_secret');

        try {
            Stripe::setApiKey(config('services.stripe.secret'));
            $event = Webhook::constructEvent($payload, $sigHeader, $secret);
        } catch (\Throwable $e) {
            \Log::error('Stripe Webhook Error: '.$e->getMessage());
            return new Response('Invalid', 400);
        }

        // أهم الأحداث:
        // checkout.session.completed  -> الدفع نجح
        // payment_intent.payment_failed -> فشل
        switch ($event->type) {
            case 'checkout.session.completed':
                $session = $event->data->object; // \Stripe\Checkout\Session
                $orderId = $session->metadata->order_id ?? null;

                if ($orderId) {
                    $order = Order::find($orderId);
                    if ($order && $order->payment) {
                        $order->payment->update([
                            'status'    => 'paid',
                            'reference' => $session->id, // session id أو payment_intent
                        ]);
                        // ممكن تحدّث حالة الطلب
                        // $order->update(['status' => 'confirmed']);
                    }
                }
                break;

            case 'payment_intent.payment_failed':
                $pi = $event->data->object;
                // لو حفظت payment_intent id كمرجع، تقدر تجيبه وتفشل الدفع
                // هذا اختياري لأن checkout.session.completed يغطي النجاح
                break;
        }

        return new Response('OK', 200);
    }
}

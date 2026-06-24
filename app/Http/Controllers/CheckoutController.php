<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Stripe\StripeClient;
use App\Models\Order;

class CheckoutController extends Controller
{
    public function startOnline(Order $order)
    {
        if ($order->total_price <= 0) {
            return redirect()->route('orders.view')->with('error','Order total is zero.');
        }

        $payment = $order->payment; // hasOne
        if (!$payment || $payment->method !== 'card') {
            return redirect()->route('orders.view')->with('error','Payment record missing or not card.');
        }
        if ($payment->status === 'paid') {
            return redirect()->route('checkout.thankyou', $order)->with('info','Order already paid.');
        }

        $stripe = new StripeClient(config('services.stripe.secret'));
        $currency = config('services.stripe.currency', 'usd');

        $session = $stripe->checkout->sessions->create([
            'mode' => 'payment',
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => $currency,
                    'product_data' => ['name' => 'Order #'.$order->id],
                    'unit_amount' => (int) round($order->total_price * 100),
                ],
                'quantity' => 1,
            ]],
            'metadata' => ['order_id' => (string) $order->id],
            'success_url' => route('payments.success', $order) . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url'  => route('payments.cancel', $order),
        ]);

        $payment->update([
            'reference' => $session->id,   // نخزّن session id
            'status'    => 'pending',
        ]);

        return redirect($session->url);
    }

    // ✅ حدّث الدفع محليًا عند الرجوع من Stripe لو الجلسة مدفوعة
    public function success(Request $request, Order $order)
    {
        $sessionId = $request->query('session_id');

        if ($sessionId) {
            $stripe = new StripeClient(config('services.stripe.secret'));
            $session = $stripe->checkout->sessions->retrieve($sessionId, ['expand' => ['payment_intent']]);

            if (($session->payment_status ?? null) === 'paid') {
                // تأكيد idempotent
                if ($order->payment && $order->payment->status !== 'paid') {
                    $order->payment->update([
                        'status'    => 'paid',
                        'reference' => $session->payment_intent->id ?? $session->id,
                    ]);
                    // اختياري: حالة الطلب
                    $order->update(['status' => 'in_progress']);
                }

                return redirect()
                    ->route('checkout.thankyou', $order)
                    ->with('success', 'Payment confirmed.');
            }
        }

        // لو ما اتأكدت بعد (ينتظر الويبهوك)
        return redirect()
            ->route('checkout.thankyou', $order)
            ->with('info', 'Payment processing… you will see PAID once confirmed.');
    }

    public function cancel(Order $order)
    {
        if ($order->payment) {
            $order->payment->update(['status' => 'failed']);
        }
        return redirect()->route('orders.view')->with('error','Payment canceled.');
    }

    // ✅ أضِف هذه لضمان تحميل العلاقة وتجنّب أخطاء الـ Blade
    public function thankYou(Order $order)
    {
        $order->load('payment');
        return view('checkout.thank-you', compact('order'));
    }
}

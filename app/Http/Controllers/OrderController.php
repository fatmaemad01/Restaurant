<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\User;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderPayment;
use Illuminate\Http\Request;
use App\Events\OrderStatusUpdate;
use App\Events\OrderStatusUpdated;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\OrderRequest;
use App\Notifications\OrderCanceled;
use Illuminate\Support\Facades\Auth;
use App\Notifications\OrderStatusChanged;
use App\Notifications\NewOrderNotification;
use Illuminate\Support\Facades\Notification;

class OrderController extends Controller
{
    public function view(Request $request)
    {
        $count = Cart::where('user_id', Auth::id())->count();

        if (Auth::user()->usertype == '1') {
            $query = Order::query();

            if ($request->filled('status')) {
                $query->where('status', $request->input('status'));
            }

            $orders = $query->paginate(10);

            return view('admin.orders', compact('orders'));
        } else {
            $query = Order::with('items.food')->where('user_id', auth()->id());

            if ($request->filled('status')) {
                $query->where('status', $request->input('status'));
            }

            $orders = $query->orderBy('created_at', 'desc')->paginate(10);

            return view('orders', compact('orders', 'count'));
        }
    }


    // public function store(OrderRequest $request)
    // {
    //     try {
    //         $user = Auth::user();

    //         $cartItems = Cart::where('user_id', $user->id)->get();

    //         if ($cartItems->isEmpty()) {
    //             return redirect()->back()->with('error', 'Cart is empty');
    //         }

    //         $total = 0;
    //         foreach ($cartItems as $item) {
    //             $total += $item->food->price * $item->quantity;
    //         }

    //         $order = Order::create([
    //             'user_id' => $user->id,
    //             'name' => $user->name,
    //             'phone' => $request->phone,
    //             'address' => $request->address,
    //             'total_price' => $total,
    //         ]);

    //         foreach ($cartItems as $item) {
    //             OrderItem::create([
    //                 'order_id' => $order->id,
    //                 'food_id' => $item->food_id,
    //                 'quantity' => $item->quantity,
    //                 'price' => $item->food->price,
    //             ]);
    //         }



    //         foreach (User::where('usertype', 1)->get() as $admin) {
    //             $admin->notify(new NewOrderNotification($order));
    //         }

    //         Cart::where('user_id', $user->id)->delete();

    //         return redirect()->route('orders.view')->with('success', 'Order placed, Track status');
    //     } catch (\Exception $e) {
    //         \Log::error('Order Store Error: ' . $e->getMessage());

    //         return redirect()->back()->with('error', 'Failed to place order. Please try again.');
    //     }
    // }




    public function store(OrderRequest $request)
    {
        $user = Auth::user();

        // تأكد أن الـ OrderRequest يحقق payment_method: in:cod,card
        // مثال في OrderRequest:
        // 'payment_method' => 'required|in:cod,card'

        // قلل الـ N+1
        $cartItems = Cart::with('food:id,price')
            ->where('user_id', $user->id)
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->back()->with('error', 'Cart is empty');
        }

        // احسب الإجمالي بأمان حتى لو في صنف ناقص
        $total = $cartItems->sum(function ($item) {
            $price = optional($item->food)->price ?? 0;
            return $price * $item->quantity;
        });

        try {
            return DB::transaction(function () use ($request, $user, $cartItems, $total) {
                // 1) إنشاء الطلب
                $order = Order::create([
                    'user_id' => $user->id,
                    'name' => $user->name,
                    'phone' => $request->phone,
                    'address' => $request->address,
                    'total_price' => $total,
                ]);

                // 2) عناصر الطلب
                foreach ($cartItems as $item) {
                    $price = optional($item->food)->price ?? 0;

                    OrderItem::create([
                        'order_id' => $order->id,
                        'food_id' => $item->food_id,
                        'quantity' => $item->quantity,
                        'price' => $price,
                    ]);
                }

                // 3) إنشاء سجل الدفع (جدول order_payments)
                $payment = OrderPayment::create([
                    'order_id' => $order->id,
                    'method' => $request->payment_method, // 'cod' أو 'card'
                    'status' => 'pending',
                    'reference' => null,          // سنملؤها من بوابة الدفع لاحقًا
                    'amount' => $total,
                ]);

                // 4) إشعار الإداريين
                foreach (User::where('usertype', 1)->cursor() as $admin) {
                    $admin->notify(new NewOrderNotification($order));
                }

                // 5) تفريغ السلة
                Cart::where('user_id', $user->id)->delete();

                // 6) التوجيه حسب نوع الدفع
                if ($request->payment_method === 'card') {
                    // بوابة الدفع لاحقًا (Stripe/محلية)
                    // جهّز route('payments.start', $order)
                    return redirect()
                        ->route('payments.start', $order)
                        ->with('info', 'Redirecting to payment...');
                }

                // COD: خلّص الطلب مباشرة
                return redirect()
                    ->route('orders.view')
                    ->with('success', 'Order placed (Cash on Delivery). Track status.');
            });
        } catch (\Throwable $e) {
            \Log::error('Order Store Error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to place order. Please try again.');
        }
    }

    public function updateStatus(OrderRequest $request, $orderId)
    {
        try {
            $order = Order::findOrFail($orderId);

            $order->status = $request->status;

            if ($request->status == 'canceled') {
                $order->cancel_reason = $request->cancel_reason;
            }

            $order->save();

            event(new OrderStatusUpdated($order));

            $order->user->notify(new OrderStatusChanged($order));

            return redirect()->route('orders.view')->with('success', 'Your request status updated to - ' . $order->status);

        } catch (\Exception $e) {

            \Log::error('Order Status Update Error: ' . $e->getMessage());

            return redirect()->route('orders.view')->with('error', 'Failed to update order status. Please try again.' . $e->getMessage());
        }
    }


    // public function cancel(Request $request, $id)
    // {
    //     $order = Order::findOrFail($id);

    //     if (auth()->user()->usertype != '1' && $order->user_id !== auth()->id()) {
    //         abort(403);
    //     }

    //     if ($order->status !== 'pending') {
    //         return redirect()->back()->with('error', 'You can only cancel pending orders.');
    //     }

    //     $request->validate([
    //         'cancel_reason' => 'required|string|max:1000',
    //     ]);

    //     $order->status = 'canceled';
    //     $order->cancel_reason = $request->cancel_reason;
    //     $order->save();

    //     if (auth()->user()->usertype == '1') {
    //         $order->user->notify(new OrderCanceled($order)); // إشعار للمستخدم
    //     } else {
    //     }

    //     return redirect()->back()->with('success', 'Order has been canceled successfully.');
    // }


    public function oneOrderDetails($id)
    {
        $order = Order::with('items.food', 'user')->findOrFail($id);
        if (Auth::user()->usertype == '1') {
            $pageTitle = 'Order #' . $order->id . ' Details ';
            return view('admin.orderDetail', compact('order', 'pageTitle'));
        } else {
            $count = Cart::where('user_id', Auth::id())->count();

            return view('orderDetail', compact('count', 'order'));
        }
    }

}

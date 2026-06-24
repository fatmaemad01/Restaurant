<?php

use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
|
| Here you may register all of the event broadcasting channels that your
| application supports. The given channel authorization callbacks are
| used to check if an authenticated user can listen to the channel.
|
*/

// قناة لبث تحديث حالة الطلب للمستخدم صاحب الطلب
Broadcast::channel('order.status.{orderId}', function ($user, $orderId) {
    // تحققي إن المستخدم هو صاحب الطلب
    return $user->id === \App\Models\Order::find($orderId)?->user_id;
});

Broadcast::channel('order.{userId}', function ($user, $userId) {
    return (int) $user->id === (int) $userId;
});
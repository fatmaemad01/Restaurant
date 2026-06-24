<?php

use App\Models\Food;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\UserTypeAdmin;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ChefController;
use App\Http\Controllers\FoodController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ReservationsController;
use App\Http\Controllers\StripeWebhookController;

Route::get('/', function () {
    return view('welcome');
});

// routes/web.php
Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/reservation', [ReservationsController::class, 'reservation'])->name('reservation');
Route::get('/food/menu', [FoodController::class, 'foodmenu'])->name('food.menu');



Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    // Route::get('/payments/{order}/start', [CheckoutController::class, 'startOnline'])
    //     ->name('payments.start');


    // Route::get('/checkout', [CheckoutController::class, 'create'])->name('checkout.create');
    // Route::get('/order/{order}/thank-you', [CheckoutController::class, 'thankYou'])->name('checkout.thankyou');

    // // للدفع الأونلاين (placeholder الآن)
    // Route::get('/payments/{order}/start', [CheckoutController::class, 'startOnline'])->name('payments.start');

    // // لمسار محاكاة الدفع مؤقتًا (success/failed) — مفيد للتجارب
    // Route::get('/payments/{order}/simulate', [CheckoutController::class, 'simulateCallback'])->name('payments.simulate');

    Route::get('/payments/{order}/start', [CheckoutController::class, 'startOnline'])->name('payments.start');
    Route::get('/payments/success/{order}', [CheckoutController::class, 'success'])->name('payments.success');
    Route::get('/payments/cancel/{order}', [CheckoutController::class, 'cancel'])->name('payments.cancel');
Route::get('/order/{order}/thank-you', [CheckoutController::class,'thankYou'])->name('checkout.thankyou');

    // Webhook (Stripe يضربه في الخلفية لتأكيد الدفع)
    Route::post('/stripe/webhook', [StripeWebhookController::class, 'handle']);

    Route::get('/redirect', [HomeController::class, 'redirect'])->name('dashboard');
    Route::get('/orders', [OrderController::class, 'view'])->name('orders.view');
    Route::post('/checkout', [OrderController::class, 'store'])->name('checkout');
    Route::put('/orders/cancel/{id}', [OrderController::class, 'cancel'])->name('orders.cancel');

    Route::get('/orders/{id}', [OrderController::class, 'oneOrderDetails'])->name('orders.show');

    // Route::post('/addcart/{id}', [CartController::class, 'store'])->name('addcart');
    // Route::get('/showcart/{id}', [CartController::class, 'view'])->name('showcart');
    // Route::delete('/deletecart/{id}', [CartController::class, 'delete'])->name('deleteCart');

    // Route::get('/chefs', [ChefController::class, 'view'])->name('chef.view');

    Route::prefix('cart')->name('cart.')->group(function () {
        Route::post('/add/{id}', [CartController::class, 'store'])->name('add');
        Route::get('/show/{id}', [CartController::class, 'view'])->name('show');
        Route::delete('/delete/{id}', [CartController::class, 'delete'])->name('delete');
    });
});


Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
    UserTypeAdmin::class
])->group(function () {
    Route::get('/search', [SearchController::class, 'search'])->name('search');


    // ✅ User Management (Admin)
    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', [AdminController::class, 'users'])->name('list');
        Route::get('/new/admin', [AdminController::class, 'newAdmin'])->name('create.admin');
        Route::post('/new/admin', [AdminController::class, 'storeAdmin'])->name('store.admin');
        Route::delete('/delete/{id}', [AdminController::class, 'deleteUser'])->name('delete');
    });

    // ✅ Food Menu
    Route::prefix('food')->name('food.')->group(function () {
        Route::get('/create', [FoodController::class, 'createfood'])->name('create');
        Route::post('/create', [FoodController::class, 'storefood'])->name('store');
        Route::get('/edit/{id}', [FoodController::class, 'editfood'])->name('edit');
        Route::put('/edit/{id}', [FoodController::class, 'updatefood'])->name('update');
        Route::delete('/delete/{id}', [FoodController::class, 'deletefood'])->name('delete');
    });

    // ✅ Reservations
    Route::get('/reservations', [ReservationsController::class, 'showReservation'])->name('admin.reservation');

    // ✅ Orders

    // Route لتحديث حالة الطلب   
    Route::put('/orders/update-status/{order}', [OrderController::class, 'updateStatus'])->name('admin.orders.updateStatus');

    // ✅ Chefs
    Route::prefix('chefs')->name('chef.')->group(function () {
        Route::get('/', [ChefController::class, 'view'])->name('view');
        Route::get('/create', [ChefController::class, 'create'])->name('create');
        Route::post('/create', [ChefController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [ChefController::class, 'edit'])->name('edit');
        Route::put('/edit/{id}', [ChefController::class, 'update'])->name('update');
        Route::delete('/{id}', [ChefController::class, 'destroy'])->name('delete');
    });
});

Route::middleware(['auth'])->get('/my-profile', function () {
    $user = auth()->user();
    $pageTitle = 'Profile';
    if ($user->usertype == '1') {
        return view('admin.profile', compact('user', 'pageTitle'));
    } else {
        return view('profile', compact('user'));
    }
})->name('custom.profile');


Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/redirect', [HomeController::class, 'redirect'])->name('dashboard');
});

Route::delete('/user', function (\Illuminate\Http\Request $request) {
    app(\Laravel\Jetstream\Contracts\DeletesUsers::class)->delete($request->user());

    \Illuminate\Support\Facades\Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/');
})->middleware(['auth'])->name('user.destroy');


Route::post('/force-confirm-2fa', function () {
    $user = Auth::user();
    if ($user->two_factor_secret && !$user->two_factor_confirmed_at) {
        $user->forceFill([
            'two_factor_confirmed_at' => now(),
        ])->save();
    }
    return redirect()->back()->with('status', 'Two Factor Confirmed!');
})->middleware(['auth'])->name('two-factor.force-confirm');


Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

// تحديث كلمة المرور
Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');

// تسجيل الخروج من باقي الجلسات (لو تستخدمين Jetstream/Fortify)
// Route::delete('/profile/sessions', [ProfileController::class, 'destroyOtherSessions'])->name('other-browser-sessions.destroy');

// حذف الحساب
Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
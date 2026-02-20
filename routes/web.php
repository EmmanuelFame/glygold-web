<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PricingController;
use App\Http\Controllers\Payment\FlutterwaveController;
use App\Http\Controllers\Webhooks\FlutterwaveWebhookController;
use App\Http\Controllers\Dashboard\OrdersController as DashboardOrdersController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\LeadController as AdminLeadController;
use App\Http\Controllers\Admin\PlanController as AdminPlanController;
use App\Http\Controllers\Admin\CustomerController as AdminCustomerController;
use App\Http\Controllers\Admin\StoreOrderController as AdminStoreOrderController;
use App\Http\Controllers\Admin\InvoiceController as AdminInvoiceController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\PaymentSettingsController as AdminPaymentSettingsController;
use App\Http\Controllers\Admin\SubscriptionController as AdminSubscriptionController;
use App\Http\Middleware\AdminMiddleware;

Route::aliasMiddleware('admin', AdminMiddleware::class);

Route::get('/auth/google', [GoogleController::class, 'redirect'])->name('auth.google.redirect');
Route::get('/auth/google/callback', [GoogleController::class, 'callback'])->name('auth.google.callback');

Route::view('/', 'marketing.home')->name('marketing.home');
Route::view('/features', 'marketing.features')->name('marketing.features');
Route::get('/pricing', [PricingController::class, 'index'])->name('marketing.pricing');
Route::view('/demo', 'marketing.demo')->name('marketing.demo');
Route::view('/faq', 'marketing.faq')->name('marketing.faq');
Route::view('/contact', 'marketing.contact')->name('marketing.contact');
Route::view('/terms', 'marketing.terms')->name('marketing.terms');
Route::view('/privacy', 'marketing.privacy')->name('marketing.privacy');
Route::post('/leads', [LeadController::class, 'store'])->middleware('throttle:10,1')->name('leads.store');

Route::get('/robots.txt', function () {
    $appUrl = rtrim(config('app.url', url('/')), '/');
    $content = "User-agent: *\nAllow: /\nSitemap: {$appUrl}/sitemap.xml";

    return response($content, 200)->header('Content-Type', 'text/plain');
});

Route::get('/sitemap.xml', function () {
    $appUrl = rtrim(config('app.url', url('/')), '/');
    $paths = ['/', '/features', '/pricing', '/demo', '/faq', '/contact', '/terms', '/privacy'];

    $urls = collect($paths)->map(function ($path) use ($appUrl) {
        return '<url><loc>' . htmlspecialchars($appUrl . $path, ENT_QUOTES, 'UTF-8') . '</loc></url>';
    })->implode('');

    $xml = '<?xml version="1.0" encoding="UTF-8"?>'
        . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'
        . $urls
        . '</urlset>';

    return response()->make($xml, 200)->header('Content-Type', 'application/xml');
});

Route::post('/webhooks/flutterwave', [FlutterwaveWebhookController::class, 'handle'])
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class])
    ->name('webhooks.flutterwave');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/order/{plan:slug}', [OrderController::class, 'create'])->name('order.create');
    Route::post('/order/{plan:slug}', [OrderController::class, 'store'])->name('order.store');
    Route::get('/checkout/{invoice}', [OrderController::class, 'checkout'])->name('checkout.show');
    Route::post('/checkout/{invoice}/manual', [OrderController::class, 'manual'])->name('checkout.manual');
    Route::post('/checkout/{invoice}/manual/init', [OrderController::class, 'manualInit'])->name('checkout.manual.init');
    Route::post('/checkout/{invoice}/manual/proof', [OrderController::class, 'manualProof'])->name('checkout.manual.proof');
    Route::post('/pay/flutterwave/{invoice}', [FlutterwaveController::class, 'start'])->name('pay.flutterwave.start');
    Route::get('/payment/flutterwave/callback', [FlutterwaveController::class, 'callback'])->name('payment.flutterwave.callback');
    Route::get('/dashboard/orders', [DashboardOrdersController::class, 'index'])->name('dashboard.orders');
    Route::get('/portal/orders', [DashboardOrdersController::class, 'index'])->name('portal.orders');

    Route::get('/dashboard/invoices', function () {
        $customer = \App\Models\Customer::where('user_id', auth()->id())->first();

        $invoices = $customer
            ? $customer->invoices()->with(['storeOrder.plan', 'payments'])->latest()->paginate(20)
            : \App\Models\Invoice::query()->whereRaw('1 = 0')->paginate(20);

        return view('dashboard.invoices', compact('invoices', 'customer'));
    })->name('dashboard.invoices');

    Route::get('/portal/invoices', function () {
        return redirect()->route('dashboard.invoices');
    })->name('portal.invoices');
    Route::get('/dashboard/orders/{order}', function (\App\Models\StoreOrder $order) {
        abort_unless(auth()->id() === $order->customer?->user_id, 403);
        $order->load('plan', 'invoices.payments', 'events');

        return view('dashboard.order-show', compact('order'));
    })->name('dashboard.orders.show');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
    'admin',
])->prefix('admin')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/leads', [AdminLeadController::class, 'index'])->name('admin.leads');
    Route::get('/plans', [AdminPlanController::class, 'index'])->name('admin.plans');
    Route::get('/plans/{plan}/edit', [AdminPlanController::class, 'edit'])->name('admin.plans.edit');
    Route::match(['put', 'patch'], '/plans/{plan}', [AdminPlanController::class, 'update'])->name('admin.plans.update');
    Route::get('/customers', [AdminCustomerController::class, 'index'])->name('admin.customers');
    Route::get('/orders', [AdminStoreOrderController::class, 'index'])->name('admin.orders');
    Route::get('/orders/{order}', [AdminStoreOrderController::class, 'show'])->name('admin.orders.show');
    Route::post('/orders/{order}/status', [AdminStoreOrderController::class, 'updateStatus'])->name('admin.orders.status');
    Route::post('/orders/{order}/delivery', [AdminStoreOrderController::class, 'updateDelivery'])->name('admin.orders.delivery');
    Route::get('/invoices', [AdminInvoiceController::class, 'index'])->name('admin.invoices');
    Route::get('/payments', [AdminPaymentController::class, 'index'])->name('admin.payments');
    Route::get('/subscriptions', [AdminSubscriptionController::class, 'index'])->name('admin.subscriptions');
    Route::get('/payments/{payment}', [AdminPaymentController::class, 'show'])->name('admin.payments.show');
    Route::post('/payments/{payment}/approve', [AdminPaymentController::class, 'approve'])->name('admin.payments.approve');
    Route::post('/payments/{payment}/reject', [AdminPaymentController::class, 'reject'])->name('admin.payments.reject');
    Route::get('/settings/payments', [AdminPaymentSettingsController::class, 'edit'])->name('admin.settings.payments.edit');
    Route::post('/settings/payments', [AdminPaymentSettingsController::class, 'update'])->name('admin.settings.payments.update');
});






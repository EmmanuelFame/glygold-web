<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Support\PaymentStateService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function __construct(private PaymentStateService $stateService)
    {
    }

    public function index()
    {
        $payments = Payment::with('invoice.storeOrder')->latest()->paginate(20);

        return view('admin.payments.index', compact('payments'));
    }

    public function show(Payment $payment)
    {
        $payment->load('invoice.storeOrder.events.user', 'invoice.customer');
        $timeline = $payment->invoice?->storeOrder?->events()?->with('user')->latest()->get() ?? collect();

        return view('admin.payments.show', compact('payment', 'timeline'));
    }

    public function approve(Payment $payment)
    {
        $payment->load('invoice.storeOrder');

        if (!($payment->provider === 'manual' && in_array($payment->status, ['pending', 'submitted'], true))) {
            return back()->with('error', 'Only manual pending/submitted payments can be approved.');
        }

        abort_if(!$payment->invoice_id || !$payment->invoice, 404, 'Payment invoice not found.');

        $this->stateService->markSucceeded($payment, auth()->id());

        return back()->with('success', 'Payment approved successfully.');
    }

    public function reject(Request $request, Payment $payment)
    {
        $payment->load('invoice.storeOrder');

        if (!($payment->provider === 'manual' && in_array($payment->status, ['pending', 'submitted'], true))) {
            return back()->with('error', 'Only manual pending/submitted payments can be rejected.');
        }

        $reason = trim((string) $request->input('reason', ''));
        $this->stateService->markRejected($payment, auth()->id(), $reason !== '' ? $reason : null);

        return back()->with('success', 'Payment rejected.');
    }
}

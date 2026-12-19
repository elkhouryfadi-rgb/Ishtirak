<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\Payment;
use App\Models\PaymentSubmission;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function __construct(private PaymentService $payments) {}

    // Transfers to confirm + bills + payment history
    public function index(Request $request)
    {
        $method = $request->query('method');
        if ($method && ! array_key_exists($method, Payment::METHODS)) $method = null;

        $bills = Bill::with(['subscriber.route', 'billingPeriod', 'payments', 'submissions'])->get()->sortBy('subscriber_id');
        $open  = $bills->filter(fn ($b) => $b->left > 0.005);

        $toCheck = PaymentSubmission::pending()
            ->with('bill.subscriber', 'bill.billingPeriod', 'bill.payments')
            ->oldest()->get();

        $history = Payment::with('bill.subscriber', 'bill.billingPeriod')
            ->where('status', 'confirmed')
            ->when($method, fn ($q) => $q->where('method', $method))
            ->latest()->get();

        return view('payments.index', [
            'bills'     => $bills,
            'openCount' => $open->count(),
            'toCollect' => $open->sum('left'),
            'toCheck'   => $toCheck,
            'history'   => $history,
            'method'    => $method,
        ]);
    }

    // Choose which bill to record a payment for
    public function pick(Request $request)
    {
        $q = trim((string) $request->query('q'));

        $bills = Bill::with(['subscriber.route', 'billingPeriod', 'payments', 'submissions'])->get()
            ->filter(fn ($b) => $b->left > 0.005)
            ->filter(fn ($b) => $q === '' || str_contains(
                strtolower($b->subscriber->name . ' ' . $b->subscriber->phone . ' ' . $b->subscriber->building . ' ' . $b->number),
                strtolower($q)
            ))
            ->sortBy('subscriber_id');

        return view('payments.pick', compact('bills', 'q'));
    }

    // Staff records a payment (collector / office)
    public function create(Bill $bill)
    {
        $bill->load(['subscriber', 'billingPeriod', 'reading', 'payments', 'submissions']);

        if ($bill->left < 0.005) {
            return redirect()->route('payments.index')->with('success', 'This bill is already paid.');
        }

        return view('payments.create', compact('bill'));
    }

    public function store(Request $request, Bill $bill)
    {
        $bill->load(['payments', 'billingPeriod']);

        $data = $request->validate([
            'amount'    => ['required', 'numeric', 'min:0.01', 'max:' . $bill->left],
            'type'      => ['required', 'in:cash,transfer'],
            'provider'  => ['required_if:type,transfer', 'nullable', 'in:whish,omt'],
            'reference' => ['required_if:type,transfer', 'nullable', 'string', 'max:40'],
        ], [
            'amount.max'            => 'The amount can\'t be more than what is left (' . usd($bill->left) . ').',
            'provider.required_if'  => 'Choose Whish or OMT.',
            'reference.required_if' => 'Enter the Whish / OMT transfer number.',
        ]);

        // Locks the bill, saves the payment, updates the bill and writes the audit log, all in one transaction.
        $payment = $this->payments->record(
            billId: $bill->id,
            amount: (float) $data['amount'],
            method: $data['type'] === 'cash' ? 'cash' : $data['provider'],
            reference: $data['type'] === 'cash' ? null : $data['reference'],
            note: null,
            clientUuid: (string) Str::uuid(),
            collectorId: $request->user()->id,
            source: 'field',
        );

        return redirect()->route('payments.show', $payment)->with('success', 'Payment recorded');
    }

    public function show(Payment $payment)
    {
        $payment->load('bill.subscriber', 'bill.billingPeriod', 'bill.payments', 'collector');

        return view('payments.receipt', compact('payment'));
    }

    // Owner checked Whish / OMT and the money arrived → create the real payment
    public function confirm(PaymentSubmission $submission)
    {
        abort_unless($submission->payment_status === 'pending', 422);

        $bill = $submission->bill()->with(['subscriber', 'payments', 'billingPeriod'])->first();
        $amount = min($submission->amount, $bill->left);

        DB::transaction(function () use ($submission, $bill, $amount) {
            $bill->payments()->create([
                'client_uuid'  => (string) Str::uuid(),
                'collector_id' => auth()->id(),
                'paid_at'      => $submission->created_at,
                'amount'       => $amount,
                'method'       => $submission->method,
                'reference'    => $submission->transaction_id,
                'status'       => 'confirmed',
                'source'       => 'subscriber',
                'confirmed_at' => now(),
            ]);

            $submission->update([
                'payment_status' => 'approved',
                'reviewed_by'    => auth()->id(),
                'reviewed_at'    => now(),
            ]);

            $bill->syncPaid();
        });

        return back()->with('success', 'Transfer confirmed · ' . usd($amount) . ' from ' . $bill->subscriber->name);
    }

    // Owner couldn't find the transfer
    public function reject(PaymentSubmission $submission)
    {
        abort_unless($submission->payment_status === 'pending', 422);

        $submission->update([
            'payment_status' => 'rejected',
            'reject_reason'  => 'Transfer not found in account',
            'reviewed_by'    => auth()->id(),
            'reviewed_at'    => now(),
        ]);

        return back()->with('success', 'Transfer marked as not received. The subscriber will see it on their page.');
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

// The page subscribers open from their link: /pay/{code}
class PayPageController extends Controller
{
    public function show(string $code)
    {
        $bill = $this->findBill($code);
        $latest = $bill->submissions->sortByDesc('id')->first();

        return view('pay.show', [
            'bill'      => $bill,
            'pending'   => $bill->submissions->where('payment_status', 'pending')->sortByDesc('id')->first(),
            'rejected'  => $latest?->payment_status === 'rejected' ? $latest : null,
            'confirmed' => $bill->payments->where('status', 'confirmed')->sortByDesc('id')->values(),
        ]);
    }

    // Subscriber says they sent a Whish / OMT transfer → saved in payment_submissions as "pending"
    public function store(Request $request, string $code)
    {
        $bill = $this->findBill($code);

        if ($bill->left < 0.005) {
            return redirect()->route('pay.show', $code);
        }

        if ($bill->submissions->contains('payment_status', 'pending')) {
            return redirect()->route('pay.show', $code)
                ->with('error', 'We are still checking your last transfer. Please wait for it to be confirmed.');
        }

        $data = $request->validate([
            'provider'  => ['required', 'in:whish,omt'],
            'reference' => [
                'required', 'string', 'min:4', 'max:50',
                // The same Whish / OMT transfer can only be reported once.
                Rule::unique('payment_submissions', 'transaction_id')->where('method', $request->input('provider')),
            ],
            'amount'    => ['required', 'numeric', 'min:1', 'max:' . $bill->left],
        ], [
            'reference.required' => 'Enter the transfer number you got from Whish or OMT.',
            'reference.unique'   => 'This transfer number was already sent.',
            'amount.max'         => 'The amount can\'t be more than what you owe (' . usd($bill->left) . ').',
        ]);

        $bill->submissions()->create([
            'method'         => $data['provider'],
            'transaction_id' => trim($data['reference']),
            'amount'         => $data['amount'],
            'payment_status' => 'pending',
        ]);

        return redirect()->route('pay.show', $code)->with('sent', true);
    }

    private function findBill(string $code): Bill
    {
        return Bill::where('public_code', $code)
            ->with(['subscriber', 'billingPeriod', 'reading', 'payments', 'submissions'])
            ->firstOrFail();
    }
}

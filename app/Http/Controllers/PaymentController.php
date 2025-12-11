<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function store(Invoice $invoice, Request $request)
    {
        $amount = $invoice->total_amount;

        Payment::create([
            'invoice_id' => $invoice->id,
            'amount'     => $amount,
            'method'     => 'simulated',
            'status'     => 'paid',
            'paid_at'    => now(),
        ]);

        $invoice->payment_status = 'paid';
        $invoice->save();

        return redirect()
            ->route('invoices.show', $invoice)
            ->with('success', 'Pago simulado realizado. La factura ha sido marcada como pagada.');
    }
}

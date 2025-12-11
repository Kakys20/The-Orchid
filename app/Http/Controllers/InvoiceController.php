<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class InvoiceController extends Controller
{
    public function index(){

        
        $invoices = Invoice::with(['reservation.customer', 'reservation.room'])
            ->orderBy('issued_at', 'desc')
            ->paginate(10);

        return view('invoices.index', compact('invoices'));
    }

    public function createFromReservation(Reservation $reservation){
        // Si hay factura -> Redirect al show
        if ($reservation->invoice) {
            return redirect()
                ->route('invoices.show', $reservation->invoice)
                ->with('info', 'Esta reserva ya tiene una factura generada.');
        }

        // Calcular total
        $reservation->load(['services']);

        $servicesTotal = $reservation->services->sum(function ($service) {
            return $service->price * ($service->pivot->quantity ?? 1);
        });

        $total = $reservation->base_price + $servicesTotal;

        return view('invoices.create_from_reservation', [
            'reservation'    => $reservation,
            'servicesTotal'  => $servicesTotal,
            'total'          => $total,
        ]);
    }

    public function storeFromReservation(Request $request, Reservation $reservation){
        if ($reservation->invoice) {
            return redirect()
                ->route('invoices.show', $reservation->invoice)
                ->with('info', 'Esta reserva ya tiene una factura.');
        }

        // Recalculo
        $reservation->load(['services']);

        $servicesTotal = $reservation->services->sum(function ($service) {
            return $service->price * ($service->pivot->quantity ?? 1);
        });

        $total = $reservation->base_price + $servicesTotal;

        // Generar número de factura
        $invoiceNumber = 'INV-' . now()->format('Ymd-His') . '-' . Str::random(4);

        $invoice = Invoice::create([
            'reservation_id' => $reservation->id,
            'invoice_number' => $invoiceNumber,
            'total_amount'   => $total,
            'issued_at'      => now(),
            'payment_status' => 'pending',
        ]);

        return redirect()
            ->route('invoices.show', $invoice)
            ->with('success', 'Factura generada correctamente.');
    }

    public function show(Invoice $invoice){
        $invoice->load(['reservation.room', 'reservation.customer', 'reservation.services']);

        return view('invoices.show', compact('invoice'));
    }
}

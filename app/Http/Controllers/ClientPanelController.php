<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Customer;
use App\Models\Room;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ClientPanelController extends Controller
{
    public function reservations()
    {
        $customer = $this->getOrCreateCustomerForUser();

        $reservations = Reservation::with(['room', 'invoice'])
            ->where('customer_id', $customer->id)
            ->orderBy('check_in_date', 'desc')
            ->get();

        return view('client.reservations.index', compact('reservations'));
    }

    public function createReservation()
    {
        $rooms = Room::with('roomType')
            ->orderBy('number')
            ->get();

        return view('client.reservations.create', compact('rooms'));
    }

    public function storeReservation(Request $request)
    {
        $customer = $this->getOrCreateCustomerForUser();

        $validated = $request->validate([
            'room_id'        => ['required', 'exists:rooms,id'],
            'check_in_date'  => ['required', 'date'],
            'check_out_date' => ['required', 'date', 'after:check_in_date'],
            'notes'          => ['nullable', 'string'],
        ]);

        $checkIn  = Carbon::parse($validated['check_in_date']);
        $checkOut = Carbon::parse($validated['check_out_date']);

        $nights = $checkIn->diffInDays($checkOut);
        if ($nights < 1) {
            $nights = 1;
        }

        $basePrice = $nights * 50;

        Reservation::create([
            'room_id'        => $validated['room_id'],
            'customer_id'    => $customer->id,
            'check_in_date'  => $validated['check_in_date'],
            'check_out_date' => $validated['check_out_date'],
            'base_price'     => $basePrice,
            'status'         => 'pending', 
            'notes'          => $validated['notes'] ?? null,
        ]);

        return redirect()
            ->route('client.reservations')
            ->with('success', 'Reserva creada. El hotel la confirmará en breve.');
    }

    public function invoices()
    {
        $customer = $this->getOrCreateCustomerForUser();

        $invoices = Invoice::with(['reservation.room'])
            ->whereHas('reservation', function ($q) use ($customer) {
                $q->where('customer_id', $customer->id);
            })
            ->orderBy('issued_at', 'desc')
            ->get();

        return view('client.invoices.index', compact('invoices'));
    }

    
    // Vincula el usuario logueado con un Customer. Si no existe, lo crea usando el email ynombre del user.
    
    
    protected function getOrCreateCustomerForUser(): Customer
    {
        $user = Auth::user();

        return Customer::firstOrCreate(
            ['email' => $user->email],
            [
                'name'        => $user->name,
                'phone'       => null,
                'document_id' => null,
            ]
        );
    }
}

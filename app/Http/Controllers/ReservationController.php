<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Room;
use App\Models\Customer;
use App\Models\Service;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index()
    {
        $reservations = Reservation::with(['room', 'customer'])
            ->orderBy('check_in_date', 'desc')
            ->paginate(10);

        return view('reservations.index', compact('reservations'));
    }

    public function create()
    {
        $rooms = Room::orderBy('number')->get();
        $customers = Customer::orderBy('name')->get();

        return view('reservations.create', compact('rooms', 'customers'));
    }

    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_id'        => ['required', 'exists:rooms,id'],
            'customer_id'    => ['required', 'exists:customers,id'],
            'check_in_date'  => ['required', 'date'],
            'check_out_date' => ['required', 'date', 'after:check_in_date'],
            'base_price'     => ['required', 'numeric', 'min:0'],
            'status'         => ['required', 'in:pending,confirmed,cancelled,completed'],
            'notes'          => ['nullable', 'string'],
        ]);

        Reservation::create($validated);

        return redirect()
            ->route('reservations.index')
            ->with('success', 'La reserva se ha creado correctamente. ');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Reservation $reservation)
    {
        $rooms = Room::orderBy('number')->get();
        $customers = Customer::orderBy('name')->get();
        $services = Service::where('active', true)->orderBy('name')->get();

        // Carga serv. asociados a la reserva
        $reservation->load(['room', 'customer', 'services']);

        return view('reservations.edit', compact(
            'reservation',
            'rooms',
            'customers',
            'services'
    ));
    }

   
    public function update(Request $request, Reservation $reservation)
    {
        $validated = $request->validate([
            'room_id'        => ['required', 'exists:rooms,id'],
            'customer_id'    => ['required', 'exists:customers,id'],
            'check_in_date'  => ['required', 'date'],
            'check_out_date' => ['required', 'date', 'after:check_in_date'],
            'base_price'     => ['required', 'numeric', 'min:0'],
            'status'         => ['required', 'in:pending,confirmed,cancelled,completed'],
            'notes'          => ['nullable', 'string'],
        ]);

        $reservation->update($validated);

        return redirect()
            ->route('reservations.index')
            ->with('success', 'Reserva actualizada correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Reservation $reservation)
    {
        $reservation->delete();

        return redirect()
            ->route('reservations.index')
            ->with('success', 'Reserva eliminada correctamente.');
    }
}

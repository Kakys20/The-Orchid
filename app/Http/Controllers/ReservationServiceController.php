<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Service;
use Illuminate\Http\Request;

class ReservationServiceController extends Controller
{
   
    public function store(Request $request, Reservation $reservation)
    {
        $validated = $request->validate([
            'service_id' => ['required', 'exists:services,id'],
            'quantity'   => ['required', 'integer', 'min:1'],
        ]);

        $serviceId = (int) $validated['service_id'];
        $qtyToAdd  = (int) $validated['quantity'];

        
        $existing = $reservation->services()
            ->where('services.id', $serviceId)
            ->first();

        if ($existing) {
            $currentQty = (int) ($existing->pivot->quantity ?? 0);
            $newQty = $currentQty + $qtyToAdd;

            $reservation->services()->updateExistingPivot($serviceId, [
                'quantity' => $newQty,
            ]);
        } else {
            $reservation->services()->attach($serviceId, [
                'quantity' => $qtyToAdd,
            ]);
        }

        return redirect()
            ->route('reservations.edit', $reservation)
            ->with('success', 'Servicio añadido/actualizado correctamente en la reserva.');
    }

   
    public function destroy(Reservation $reservation, Service $service)
    {
        $reservation->services()->detach($service->id);

        return redirect()
            ->route('reservations.edit', $reservation)
            ->with('success', 'Servicio eliminado de la reserva.');
    }
}


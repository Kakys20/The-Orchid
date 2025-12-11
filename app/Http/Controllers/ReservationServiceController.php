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

        // Añade o actualiza la fila en la tabla pivote reservation_service
        $reservation->services()->syncWithoutDetaching([
            $validated['service_id'] => [
                'quantity' => $validated['quantity'],
            ],
        ]);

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


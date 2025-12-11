<?php

namespace App\Http\Controllers;

use App\Models\RoomType;
use Illuminate\Http\Request;

class RoomTypeController extends Controller
{
    public function index()
    {
        $roomTypes = RoomType::orderBy('name')->get();

        return view('room_types.index', compact('roomTypes'));
    }

    
    public function create()
    {
        return view('room_types.create');
    }

    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'           => ['required', 'string', 'max:255'],
            'max_occupancy'  => ['required', 'integer', 'min:1', 'max:10'],
            'status'         => ['required', 'in:active,inactive'],
        ]);

        RoomType::create($validated);

        return redirect()
            ->route('room-types.index')
            ->with('success', 'Tipo de habitación creado correctamente.');
    }

    
    public function show(RoomType $roomType)
    {
        //
    }

    
    public function edit(RoomType $roomType)
    {
        return view('room_types.edit', compact('roomType'));
    }

    
    public function update(Request $request, RoomType $roomType)
    {
       {
        $validated = $request->validate([
            'name'           => ['required', 'string', 'max:255'],
            'max_occupancy'  => ['required', 'integer', 'min:1', 'max:10'],
            'status'         => ['required', 'in:active,inactive'],
        ]);

        $roomType->update($validated);

        return redirect()
            ->route('room-types.index')
            ->with('success', 'Tipo de habitación actualizado correctamente.');
    }
    }

    
    public function destroy(RoomType $roomType)
    {
        $roomType->delete();

        return redirect()
            ->route('room-types.index')
            ->with('success', 'Tipo de habitacion eliminado correctamente. ');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $rooms = Room::with('roomType')
            ->orderBy('number')
            ->get();

        return view('rooms.index', compact('rooms'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $roomTypes = RoomType::where('status', 'active')
            ->orderBy('name')
            ->get();

        return view('rooms.create', compact('roomTypes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'number'        => ['required', 'string', 'max:50'],
            'floor'         => ['required', 'string', 'max:50'],
            'status'        => ['required', 'in:available,occupied,mainteance'],
            'room_type_id'  => ['required', 'exists:room_types,id'],
            'notes'         => ['nullable', 'string'],
        ]);

        Room::create($validated);

        return redirect()
            ->route('rooms.index')
            ->with('success', 'Habitacion creada correctamente. ');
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
    public function edit(Room $room)
    {
        $roomTypes = RoomType::where('status', 'active')
            ->orderBy('name')
            ->get();

        return view('rooms.edit', compact('room', 'roomTypes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Room $room)
    {
        $validated = $request->validate([
            'number'        => ['required', 'string', 'max:50'],
            'floor'         => ['required', 'string', 'max:50'],
            'status'        => ['required', 'in:available,occupied,mainteance'],
            'room_type_id'  => ['required', 'exists:room_types,id'],
            'notes'         => ['nullable', 'string'],
        ]);

        $room->update($validated);

        return redirect()
            ->route('rooms.index')
            ->with('success', 'Habitacion actualizada con exito. ');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Room $room)
    {
        $room->delete();

        return redirect()
        ->route('rooms.index')
        ->with('success' , 'Habitacion eliminada correctamente');
    }
}

@csrf


<div class="mb-4">
    <label class="block text-sm font-medium text-gray-700">Habitación</label>
    <select name="room_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
        <option value="">Selecciona una habitación</option>
        @foreach ($rooms as $room)
            <option value="{{ $room->id }}"
                {{ old('room_id', $reservation->room_id ?? '') == $room->id ? 'selected' : '' }}>
                {{ $room->number }}
            </option>
        @endforeach
    </select>
    @error('room_id')
        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
    @enderror
</div>


<div class="mb-4">
    <label class="block text-sm font-medium text-gray-700">Cliente</label>
    <select name="customer_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
        <option value="">Selecciona un cliente</option>
        @foreach ($customers as $customer)
            <option value="{{ $customer->id }}"
                {{ old('customer_id', $reservation->customer_id ?? '') == $customer->id ? 'selected' : '' }}>
                {{ $customer->name }}
            </option>
        @endforeach
    </select>
    @error('customer_id')
        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
    @enderror
</div>


<div class="grid grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium text-gray-700">Check-in</label>
        <input type="date" name="check_in_date"
            value="{{ old('check_in_date', $reservation->check_in_date ?? '') }}"
            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Check-out</label>
        <input type="date" name="check_out_date"
            value="{{ old('check_out_date', $reservation->check_out_date ?? '') }}"
            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
    </div>
</div>


<div class="mt-4">
    <label class="block text-sm font-medium text-gray-700">Precio base (€)</label>
    <input type="number" step="0.01" name="base_price"
        value="{{ old('base_price', $reservation->base_price ?? '') }}"
        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
</div>


<div class="mt-4">
    <label class="block text-sm font-medium text-gray-700">Estado</label>
    <select name="status"
            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
        @foreach (['pending', 'confirmed', 'cancelled', 'completed'] as $state)
            <option value="{{ $state }}"
                {{ old('status', $reservation->status ?? '') == $state ? 'selected' : '' }}>
                {{ ucfirst($state) }}
            </option>
        @endforeach
    </select>
</div>


<div class="mt-4">
    <label class="block text-sm font-medium text-gray-700">Notas</label>
    <textarea name="notes" rows="3"
        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">{{ old('notes', $reservation->notes ?? '') }}</textarea>
</div>

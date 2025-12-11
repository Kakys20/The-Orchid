<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Editar reserva #{{ $reservation->id }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto space-y-6">


            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif


            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    <p class="font-semibold">Hay errores en el formulario:</p>
                    <ul class="mt-2 list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif


            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('reservations.update', $reservation) }}" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Habitación</label>
                            <select name="room_id"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                @foreach ($rooms as $room)
                                    <option value="{{ $room->id }}"
                                        {{ old('room_id', $reservation->room_id) == $room->id ? 'selected' : '' }}>
                                        {{ $room->number }} ({{ $room->roomType?->name ?? 'Sin tipo' }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Cliente</label>
                            <select name="customer_id"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                @foreach ($customers as $customer)
                                    <option value="{{ $customer->id }}"
                                        {{ old('customer_id', $reservation->customer_id) == $customer->id ? 'selected' : '' }}>
                                        {{ $customer->name }} ({{ $customer->email }})
                                    </option>
                                @endforeach
                            </select>
                        </div>


                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Check-in</label>
                                <input type="date" name="check_in_date"
                                       value="{{ old('check_in_date', $reservation->check_in_date) }}"
                                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Check-out</label>
                                <input type="date" name="check_out_date"
                                       value="{{ old('check_out_date', $reservation->check_out_date) }}"
                                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            </div>
                        </div>


                        <div>
                            <label class="block text-sm font-medium text-gray-700">Precio base (€)</label>
                            <input type="number" step="0.01" min="0" name="base_price"
                                   value="{{ old('base_price', $reservation->base_price) }}"
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        </div>


                        <div>
                            <label class="block text-sm font-medium text-gray-700">Estado</label>
                            <select name="status"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                @foreach (['pending', 'confirmed', 'cancelled', 'completed'] as $status)
                                    <option value="{{ $status }}"
                                        {{ old('status', $reservation->status) == $status ? 'selected' : '' }}>
                                        {{ ucfirst($status) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>


                        <div>
                            <label class="block text-sm font-medium text-gray-700">Notas</label>
                            <textarea name="notes" rows="3"
                                      class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">{{ old('notes', $reservation->notes) }}</textarea>
                        </div>

                        <div class="flex justify-end gap-2">
                            <a href="{{ route('reservations.index') }}"
                               class="px-4 py-2 border rounded-md text-sm">
                                Cancelar
                            </a>
                            <button type="submit"
                                    class="px-4 py-2 bg-blue-600 text-white text-sm font-semibold rounded-md hover:bg-blue-700">
                                Guardar cambios
                            </button>
                        </div>
                    </form>
                </div>
            </div>


            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 space-y-4">
                    <h3 class="font-semibold text-lg mb-2">Servicios de la reserva</h3>


                    <form method="POST" action="{{ route('reservations.services.store', $reservation) }}"
                          class="flex flex-col sm:flex-row gap-3 items-end">
                        @csrf

                        <div class="flex-1">
                            <label class="block text-sm font-medium text-gray-700">Servicio</label>
                            <select name="service_id"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                @foreach ($services as $service)
                                    <option value="{{ $service->id }}">
                                        {{ $service->name }} ({{ number_format($service->price, 2) }} €)
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Cantidad</label>
                            <input type="number" name="quantity" min="1" value="1"
                                   class="mt-1 block w-24 border-gray-300 rounded-md shadow-sm">
                        </div>

                        <div>
                            <button type="submit"
                                    class="px-4 py-2 bg-green-600 text-white text-sm font-semibold rounded-md hover:bg-green-700">
                                Añadir servicio
                            </button>
                        </div>
                    </form>
                    @if ($reservation->services->isEmpty())
                        <p class="text-gray-500 text-sm mt-4">
                            Esta reserva todavía no tiene servicios asociados.
                        </p>
                    @else
                        <table class="min-w-full text-left text-sm mt-4">
                            <thead>
                                <tr>
                                    <th class="px-4 py-2">Servicio</th>
                                    <th class="px-4 py-2">Precio unidad</th>
                                    <th class="px-4 py-2">Cantidad</th>
                                    <th class="px-4 py-2">Total</th>
                                    <th class="px-4 py-2"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($reservation->services as $service)
                                    @php
                                        $total = $service->price * $service->pivot->quantity;
                                    @endphp
                                    <tr class="border-t">
                                        <td class="px-4 py-2">{{ $service->name }}</td>
                                        <td class="px-4 py-2">
                                            {{ number_format($service->price, 2) }} €
                                        </td>
                                        <td class="px-4 py-2">{{ $service->pivot->quantity }}</td>
                                        <td class="px-4 py-2">
                                            {{ number_format($total, 2) }} €
                                        </td>
                                        <td class="px-4 py-2">
                                            <form method="POST"
                                                  action="{{ route('reservations.services.destroy', [$reservation, $service]) }}"
                                                  onsubmit="return confirm('¿Quitar este servicio de la reserva?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="text-red-600 hover:underline text-sm">
                                                    Quitar
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>


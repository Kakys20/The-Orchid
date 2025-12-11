<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Nueva reserva') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('client.reservations.store') }}">
                        @csrf


                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">
                                Habitación
                            </label>
                            <select name="room_id"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                <option value="">Selecciona una habitación</option>
                                @foreach ($rooms as $room)
                                    <option value="{{ $room->id }}"
                                        {{ old('room_id') == $room->id ? 'selected' : '' }}>
                                        {{ $room->number }}
                                        – {{ $room->roomType?->name ?? 'Sin tipo' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('room_id')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>


                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">
                                Check-in
                            </label>
                            <input type="date" name="check_in_date"
                                   value="{{ old('check_in_date') }}"
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            @error('check_in_date')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>


                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">
                                Check-out
                            </label>
                            <input type="date" name="check_out_date"
                                   value="{{ old('check_out_date') }}"
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            @error('check_out_date')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>


                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700">
                                Comentarios
                            </label>
                            <textarea name="notes" rows="3"
                                      class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">{{ old('notes') }}</textarea>
                            @error('notes')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex justify-end gap-2">
                            <a href="{{ route('client.reservations') }}"
                               class="px-4 py-2 border rounded-md text-sm">
                                Cancelar
                            </a>
                            <button type="submit"
                                    class="px-4 py-2 bg-blue-600 text-white text-sm font-semibold rounded-md hover:bg-blue-700">
                                Enviar reserva
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

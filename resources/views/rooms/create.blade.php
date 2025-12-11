<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Crear habitación') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg max-w-xl mx-auto">
            <div class="p-6 text-gray-900">
                <form method="POST" action="{{ route('rooms.store') }}">
                    @csrf


                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">
                            Número
                        </label>
                        <input type="text" name="number" value="{{ old('number') }}"
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        @error('number')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>


                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">
                            Planta
                        </label>
                        <input type="text" name="floor" value="{{ old('floor') }}"
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        @error('floor')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">
                            Estado
                        </label>
                        <select name="status"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            <option value="available" {{ old('status') == 'available' ? 'selected' : '' }}>Disponible</option>
                            <option value="occupied" {{ old('status') == 'occupied' ? 'selected' : '' }}>Ocupada</option>
                            <option value="maintenance" {{ old('status') == 'maintenance' ? 'selected' : '' }}>Mantenimiento</option>
                        </select>
                        @error('status')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700">
                            Tipo de habitación
                        </label>
                        <select name="room_type_id"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            <option value="">Selecciona un tipo</option>
                            @foreach ($roomTypes as $type)
                                <option value="{{ $type->id }}"
                                    {{ old('room_type_id') == $type->id ? 'selected' : '' }}>
                                    {{ $type->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('room_type_id')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-end gap-2">
                        <a href="{{ route('rooms.index') }}"
                           class="px-4 py-2 border rounded-md text-sm">
                            Cancelar
                        </a>
                        <button type="submit"
                                class="px-4 py-2 bg-blue-600 text-white text-sm font-semibold rounded-md hover:bg-blue-700">
                            Guardar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
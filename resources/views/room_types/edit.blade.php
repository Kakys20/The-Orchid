<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar tipo de habitación') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg max-w-xl mx-auto">
            <div class="p-6 text-gray-900">
                <form method="POST" action="{{ route('room-types.update', $roomType) }}">
                    @csrf
                    @method('PUT')


                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">
                            Nombre
                        </label>
                        <input type="text" name="name" value="{{ old('name', $roomType->name) }}"
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        @error('name')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>


                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">
                            Ocupación máxima
                        </label>
                        <input type="number" name="max_occupancy"
                               value="{{ old('max_occupancy', $roomType->max_occupancy) }}"
                               min="1" max="10"
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        @error('max_occupancy')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700">
                            Estado
                        </label>
                        <select name="status"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            <option value="active" {{ old('status', $roomType->status) == 'active' ? 'selected' : '' }}>
                                Activo
                            </option>
                            <option value="inactive" {{ old('status', $roomType->status) == 'inactive' ? 'selected' : '' }}>
                                Inactivo
                            </option>
                        </select>
                        @error('status')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-end gap-2">
                        <a href="{{ route('room-types.index') }}"
                           class="px-4 py-2 border rounded-md text-sm">
                            Cancelar
                        </a>
                        <button type="submit"
                                class="px-4 py-2 bg-blue-600 text-white text-sm font-semibold rounded-md hover:bg-blue-700">
                            Actualizar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

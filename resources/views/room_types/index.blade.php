<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Tipos de habitación') }}
            </h2>
            <a href="{{ route('room-types.create') }}"
               class="px-4 py-2 bg-blue-600 text-white text-sm font-semibold rounded-md hover:bg-blue-700">
                {{ __('Nuevo tipo') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">

                @if(session('success'))
                    <div class="mb-4 text-sm text-green-700 bg-green-100 border border-green-200 rounded p-3">
                        {{ session('success') }}
                    </div>
                @endif

                <table class="min-w-full text-left text-sm">
                    <thead>
                    <tr>
                        <th class="px-4 py-2">Nombre</th>
                        <th class="px-4 py-2">Ocupación máxima</th>
                        <th class="px-4 py-2">Estado</th>
                        <th class="px-4 py-2">Acciones</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse ($roomTypes as $type)
                        <tr class="border-t">
                            <td class="px-4 py-2">{{ $type->name }}</td>
                            <td class="px-4 py-2">{{ $type->max_occupancy }}</td>
                            <td class="px-4 py-2">
                                @if($type->status === 'active')
                                    <span class="px-2 py-1 text-xs rounded bg-green-100 text-green-800">Activo</span>
                                @else
                                    <span class="px-2 py-1 text-xs rounded bg-gray-200 text-gray-700">Inactivo</span>
                                @endif
                            </td>
                            <td class="px-4 py-2">
                                <div class="flex gap-2">
                                    <a href="{{ route('room-types.edit', $type) }}"
                                       class="text-blue-600 hover:underline text-sm">
                                        Editar
                                    </a>

                                    <form method="POST" action="{{ route('room-types.destroy', $type) }}"
                                          onsubmit="return confirm('¿Seguro que deseas eliminar este tipo?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="text-red-600 hover:underline text-sm">
                                            Eliminar
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-4 text-gray-500">
                                No hay tipos de habitación creados todavía.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</x-app-layout>

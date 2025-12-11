<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Habitaciones') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="flex justify-end mb-4">
            <a href="{{ route('rooms.create') }}"
                class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-semibold rounded-md hover:bg-blue-700">
                 Nueva habitación
            </a>
</div>
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <table class="min-w-full text-left text-sm">
                        <thead>
                            <tr>
                                <th class="px-4 py-2">ID</th>
                                <th class="px-4 py-2">Número</th>
                                <th class="px-4 py-2">Planta</th>
                                <th class="px-4 py-2">Estado</th>
                                <th class="px-4 py-2">Tipo</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($rooms as $room)
                                <tr class="border-t">
                                    <td class="px-4 py-2">{{ $room->id }}</td>
                                    <td class="px-4 py-2">{{ $room->number }}</td>
                                    <td class="px-4 py-2">{{ $room->floor }}</td>
                                    <td class="px-4 py-2">{{ $room->status }}</td>
                                    <td class="px-4 py-2">
                                        {{ $room->roomType?->name ?? 'Sin tipo' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    @if ($rooms->isEmpty())
                        <p class="mt-4 text-gray-500">No hay habitaciones registradas todavía.</p>
                    @endif
                </div>
        </div>
    </div>
</x-app-layout>
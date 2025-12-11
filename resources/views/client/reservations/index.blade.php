<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Mis reservas') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 text-sm text-green-700 bg-green-100 border border-green-300 px-4 py-2 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if ($reservations->isEmpty())
                        <p class="text-gray-500 mb-4">
                            No tienes reservas todavía.
                        </p>
                        <a href="{{ route('client.reservations.create') }}"
                           class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-semibold rounded-md hover:bg-blue-700">
                            Hacer una reserva
                        </a>
                    @else
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="font-semibold text-lg">Listado de reservas</h3>
                            <a href="{{ route('client.reservations.create') }}"
                               class="inline-flex items-center px-3 py-2 bg-blue-600 text-white text-sm font-semibold rounded-md hover:bg-blue-700">
                                Nueva reserva
                            </a>
                        </div>

                        <table class="min-w-full text-left text-sm">
                            <thead>
                                <tr>
                                    <th class="px-4 py-2">ID</th>
                                    <th class="px-4 py-2">Habitación</th>
                                    <th class="px-4 py-2">Fechas</th>
                                    <th class="px-4 py-2">Estado</th>
                                    <th class="px-4 py-2">Importe base</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($reservations as $reservation)
                                    <tr class="border-t">
                                        <td class="px-4 py-2">{{ $reservation->id }}</td>
                                        <td class="px-4 py-2">
                                            {{ $reservation->room?->number ?? 'N/A' }}
                                        </td>
                                        <td class="px-4 py-2">
                                            {{ $reservation->check_in_date }} → {{ $reservation->check_out_date }}
                                        </td>
                                        <td class="px-4 py-2">
                                            {{ ucfirst($reservation->status) }}
                                        </td>
                                        <td class="px-4 py-2">
                                            {{ number_format($reservation->base_price, 2) }} €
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

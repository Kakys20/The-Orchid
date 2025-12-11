<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Reservas') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">

                <div class="mb-4 flex justify-end">
                    <a href="{{ route('reservations.create') }}"
                       class="px-4 py-2 bg-blue-600 text-white rounded-md">
                        Nueva reserva
                    </a>
                </div>

                @forelse ($reservations as $reservation)
                    <div class="border-b py-3 flex justify-between items-center">
                        <div>
                            <p class="font-semibold">
                                Reserva #{{ $reservation->id }}
                                – Habitación {{ $reservation->room?->number ?? 'N/A' }}
                            </p>
                            <p class="text-sm text-gray-600">
                                Cliente: {{ $reservation->customer?->name ?? 'Sin cliente' }}<br>
                                Fechas: {{ $reservation->check_in_date }} → {{ $reservation->check_out_date }}<br>
                                Estado: {{ ucfirst($reservation->status) }}<br>
                                Importe base: {{ number_format($reservation->base_price, 2) }} €
                            </p>
                        </div>

                        <div class="flex gap-2">
                            <a href="{{ route('reservations.edit', $reservation) }}"
                               class="px-3 py-1 border rounded-md text-sm">
                                Editar
                            </a>

                            <form method="POST" action="{{ route('reservations.destroy', $reservation) }}">
                                @csrf
                                @method('DELETE')
                                <button class="px-3 py-1 bg-red-600 text-white rounded-md text-sm"
                                        onclick="return confirm('¿Eliminar reserva?')">
                                    Eliminar
                                </button>
                            </form>
                            @if ($reservation->invoice)
                                <a href="{{ route('invoices.show', $reservation->invoice) }}"
                                    class="text-sm text-green-600 hover:underline">
                                    Ver factura
                                </a>
                            @else
                                <a href="{{ route('reservations.invoice.create', $reservation) }}"
                                    class="text-sm text-blue-600 hover:underline">
                                    Generar factura
                                </a>
                            @endif
                        </div>
                    </div>

                @empty
                    <p class="text-gray-500 mt-4">
                        No hay reservas registradas todavía.
                    </p>
                @endforelse

                <div class="mt-4">
                    {{ $reservations->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

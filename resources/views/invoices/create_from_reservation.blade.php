<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Generar factura') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">
                        Reserva #{{ $reservation->id }} – Habitación {{ $reservation->room?->number ?? 'N/A' }}
                    </h3>

                    <p class="mb-2">
                        Cliente: <strong>{{ $reservation->customer?->name ?? 'Sin cliente' }}</strong>
                    </p>

                    <p class="mb-2">
                        Fechas:
                        <strong>{{ $reservation->check_in_date }} → {{ $reservation->check_out_date }}</strong>
                    </p>

                    <p class="mb-2">
                        Importe base:
                        <strong>{{ number_format($reservation->base_price, 2) }} €</strong>
                    </p>

                    <p class="mb-2">
                        Servicios:
                        <strong>{{ number_format($servicesTotal, 2) }} €</strong>
                    </p>

                    <p class="mb-4">
                        Total factura:
                        <strong>{{ number_format($total, 2) }} €</strong>
                    </p>

                    <form method="POST"
                          action="{{ route('reservations.invoice.store', $reservation) }}">
                        @csrf

                        <div class="flex justify-end gap-2">
                            <a href="{{ route('reservations.index') }}"
                               class="px-4 py-2 border rounded-md text-sm">
                                Cancelar
                            </a>
                            <button type="submit"
                                    class="px-4 py-2 bg-blue-600 text-white text-sm font-semibold rounded-md hover:bg-blue-700">
                                Confirmar factura
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

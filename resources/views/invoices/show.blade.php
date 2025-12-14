<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Factura ') . $invoice->invoice_number }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto space-y-4">

            @if (session('success'))
                <div class="p-3 bg-green-100 text-green-800 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <p class="mb-2">
                        <strong>Factura:</strong> {{ $invoice->invoice_number }}<br>
                        <strong>Fecha emisión:</strong>
                        {{ optional($invoice->issued_at)->format('Y-m-d H:i') }}
                    </p>

                    <p class="mb-2">
                        <strong>Estado de pago:</strong>
                        {{ ucfirst($invoice->payment_status) }}
                    </p>

                    <hr class="my-4">

                    <p class="mb-2">
                        <strong>Cliente:</strong>
                        {{ $invoice->reservation?->customer?->name ?? 'Sin cliente' }}<br>
                        <strong>Habitación:</strong>
                        {{ $invoice->reservation?->room?->number ?? 'N/A' }}<br>
                        <strong>Fechas:</strong>
                        {{ $invoice->reservation?->check_in_date }}
                        →
                        {{ $invoice->reservation?->check_out_date }}
                    </p>

                    <hr class="my-4">

                    <p class="mb-2">
                        <strong>Alojamiento:</strong>
                        {{ number_format($invoice->reservation->base_price, 2) }} €
                    </p>

                    @if($invoice->reservation->services->count())
                        <div class="mb-2">
                            <strong>Servicios:</strong>
                            <ul class="list-disc pl-5 mt-1 text-sm">
                                @foreach ($invoice->reservation->services as $service)
                                    <li>
                                        {{ $service->name }}
                                        ({{ $service->pivot->quantity ?? 1 }} ×
                                        {{ number_format($service->price, 2) }} €)
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @else
                        <p class="mb-2 text-sm text-gray-500">
                            No hay servicios asociados a esta reserva.
                        </p>
                    @endif

                    <hr class="my-4">

                    <p class="text-lg">
                        <strong>Total:</strong>
                        {{ number_format($invoice->total_amount, 2) }} €
                    </p>
                </div>
            </div>

            @if (session('success'))
                <div class="mb-4 text-sm text-green-600">
                    {{ session('success') }}
                </div>
            @endif

            <div class="mt-6 flex items-center gap-4">
                @if ($invoice->payment_status !== 'paid')
                    <form method="POST" action="{{ route('invoices.pay', $invoice) }}">
                        @csrf
                            <button type="submit"
                                class="px-4 py-2 bg-green-600 text-white text-sm font-semibold rounded-md hover:bg-green-700">
                                Pagar ahora (simulado)
                            </button>
                    </form>
                @else
                    <p class="text-sm text-green-700 font-semibold">
                        Factura pagada
                        @php
                            $lastPayment = $invoice->payments->sortByDesc('paid_at')->first();
                        @endphp
                        @if ($lastPayment && $lastPayment->paid_at)
                            el {{ $lastPayment->paid_at }}
                        @endif
                    </p>
                @endif
            </div>

            <div class="flex justify-end">
                <a href="{{ route('invoices.index') }}"
                   class="px-4 py-2 rounded-md text-sm font-medium
                        bg-gray-100 text-gray-700
                        hover:bg-gray-200 hover:text-gray-900
                        border border-gray-300">
                    ← Volver al listado
                </a>
            </div>
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Mis facturas') }}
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
                    @if ($invoices->isEmpty())
                        <p class="text-gray-500">No tienes facturas todavía.</p>
                    @else
                        <table class="min-w-full text-left text-sm">
                            <thead>
                                <tr>
                                    <th class="px-4 py-2">Nº factura</th>
                                    <th class="px-4 py-2">Reserva</th>
                                    <th class="px-4 py-2">Importe</th>
                                    <th class="px-4 py-2">Fecha</th>
                                    <th class="px-4 py-2">Estado</th>
                                    <th class="px-4 py-2">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($invoices as $invoice)
                                    <tr class="border-t">
                                        <td class="px-4 py-2">{{ $invoice->invoice_number }}</td>
                                        <td class="px-4 py-2">
                                            #{{ $invoice->reservation_id }}
                                            – Hab. {{ $invoice->reservation?->room?->number ?? 'N/A' }}
                                        </td>
                                        <td class="px-4 py-2">
                                            {{ number_format($invoice->total_amount, 2) }} €
                                        </td>
                                        <td class="px-4 py-2">
                                            {{ $invoice->issued_at }}
                                        </td>
                                        <td class="px-4 py-2">
                                            {{ ucfirst($invoice->payment_status) }}
                                        </td>
                                        <td class="px-4 py-2">
                                            @if ($invoice->payment_status !== 'paid')
                                                <form method="POST"
                                                      action="{{ route('payments.store', $invoice) }}">
                                                    @csrf
                                                    <button type="submit"
                                                            class="px-3 py-1 bg-green-600 text-white text-xs font-semibold rounded hover:bg-green-700">
                                                        Pagar
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-sm text-green-700">Pagada</span>
                                            @endif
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

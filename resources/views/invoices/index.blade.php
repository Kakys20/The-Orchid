<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Facturas') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto">
            @if (session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('info'))
                <div class="mb-4 p-3 bg-blue-100 text-blue-800 rounded">
                    {{ session('info') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <table class="min-w-full text-sm">
                        <thead>
                            <tr class="border-b">
                                <th class="px-4 py-2 text-left">Nº Factura</th>
                                <th class="px-4 py-2 text-left">Reserva</th>
                                <th class="px-4 py-2 text-left">Cliente</th>
                                <th class="px-4 py-2 text-left">Importe</th>
                                <th class="px-4 py-2 text-left">Estado pago</th>
                                <th class="px-4 py-2 text-left">Fecha emisión</th>
                                <th class="px-4 py-2"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($invoices as $invoice)
                                <tr class="border-b">
                                    <td class="px-4 py-2">
                                        {{ $invoice->invoice_number }}
                                    </td>
                                    <td class="px-4 py-2">
                                        #{{ $invoice->reservation?->id ?? 'N/A' }}
                                        – Habitación {{ $invoice->reservation?->room?->number ?? 'N/A' }}
                                    </td>
                                    <td class="px-4 py-2">
                                        {{ $invoice->reservation?->customer?->name ?? 'Sin cliente' }}
                                    </td>
                                    <td class="px-4 py-2">
                                        {{ number_format($invoice->total_amount, 2) }} €
                                    </td>
                                    <td class="px-4 py-2">
                                        {{ ucfirst($invoice->payment_status) }}
                                    </td>
                                    <td class="px-4 py-2">
                                        {{ optional($invoice->issued_at)->format('Y-m-d H:i') }}
                                    </td>
                                    <td class="px-4 py-2 text-right">
                                        <a href="{{ route('invoices.show', $invoice) }}"
                                           class="text-blue-600 hover:underline text-sm">
                                            Ver
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-3 text-center text-gray-500">
                                        No hay facturas todavía.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="mt-4">
                        {{ $invoices->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

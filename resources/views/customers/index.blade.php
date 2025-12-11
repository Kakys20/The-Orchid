<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Clientes</h2>
    </x-slot>

    <div class="p-6">
        <a href="{{ route('customers.create') }}" 
           class="px-4 py-2 bg-blue-600 text-white rounded">
           Nuevo cliente
        </a>

        <div class="mt-6 bg-white p-4 shadow rounded">
            <table class="w-full">
                <thead>
                    <tr class="border-b">
                        <th class="py-2 text-left">Nombre</th>
                        <th class="py-2 text-left">Email</th>
                        <th class="py-2 text-left">Teléfono</th>
                        <th class="py-2 text-left">Documento</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($customers as $customer)
                        <tr class="border-b">
                            <td class="py-2">{{ $customer->name }}</td>
                            <td>{{ $customer->email }}</td>
                            <td>{{ $customer->phone }}</td>
                            <td>{{ $customer->document_id }}</td>
                            <td>
                                <a href="{{ route('customers.edit', $customer) }}" 
                                   class="text-blue-600">Editar</a>
                                |
                                <form action="{{ route('customers.destroy', $customer) }}" 
                                      method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-red-600">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-4 text-center">No hay clientes registrados.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>

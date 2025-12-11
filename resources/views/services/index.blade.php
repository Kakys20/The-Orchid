<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Servicios') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 text-sm text-green-700 bg-green-100 px-4 py-2 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="flex justify-end mb-4">
                <a href="{{ route('services.create') }}"
                   class="px-4 py-2 bg-blue-600 text-white text-sm font-semibold rounded-md hover:bg-blue-700">
                    + Nuevo servicio
                </a>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @forelse ($services as $service)
                        <div class="border-b py-3 flex justify-between items-center">
                            <div>
                                <p class="font-semibold">
                                    {{ $service->name }}
                                    @if (! $service->active)
                                        <span class="ml-2 text-xs px-2 py-1 bg-gray-200 rounded">
                                            Inactivo
                                        </span>
                                    @endif
                                </p>
                                <p class="text-sm text-gray-600">
                                    {{ $service->description ?? 'Sin descripción' }}
                                </p>
                                <p class="text-sm text-gray-800 mt-1">
                                    Precio: {{ number_format($service->price, 2) }} €
                                </p>
                            </div>

                            <div class="flex gap-2">
                                <a href="{{ route('services.edit', $service) }}"
                                   class="px-3 py-1 border rounded text-sm">
                                    Editar
                                </a>

                                <form method="POST" action="{{ route('services.destroy', $service) }}"
                                      onsubmit="return confirm('¿Seguro que quieres eliminar este servicio?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="px-3 py-1 bg-red-600 text-white text-sm rounded">
                                        Eliminar
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500">No hay servicios registrados todavía.</p>
                    @endforelse

                    <div class="mt-4">
                        {{ $services->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Crear reserva') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg max-w-xl mx-auto">
            <div class="p-6 text-gray-900">
                <form method="POST" action="{{ route('reservations.store') }}">
                    @include('reservations._form')
                    
                    <div class="flex justify-end mt-4">
                        <button class="px-4 py-2 bg-blue-600 text-white rounded-md">
                            Guardar reserva
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

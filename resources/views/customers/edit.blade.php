<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Editar cliente</h2>
    </x-slot>

    <div class="p-6 max-w-xl mx-auto bg-white rounded shadow">
        <form method="POST" action="{{ route('customers.update', $customer) }}">
            @csrf
            @method('PUT')

            @include('customers.form')

            <button class="px-4 py-2 bg-blue-600 text-white rounded">Actualizar</button>
        </form>
    </div>
</x-app-layout>

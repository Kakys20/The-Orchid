@csrf

<div class="mb-4">
    <label class="block text-sm font-medium text-gray-700">
        Nombre
    </label>
    <input type="text"
           name="name"
           value="{{ old('name', $service->name ?? '') }}"
           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
    @error('name')
        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
    @enderror
</div>

<div class="mb-4">
    <label class="block text-sm font-medium text-gray-700">
        Descripción
    </label>
    <textarea name="description"
              class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
              rows="3">{{ old('description', $service->description ?? '') }}</textarea>
    @error('description')
        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
    @enderror
</div>

<div class="mb-4">
    <label class="block text-sm font-medium text-gray-700">
        Precio (€)
    </label>
    <input type="number"
           step="0.01"
           min="0"
           name="price"
           value="{{ old('price', $service->price ?? '') }}"
           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
    @error('price')
        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
    @enderror
</div>

<div class="mb-6 flex items-center">
    <input type="checkbox"
           name="active"
           id="active"
           value="1"
           class="rounded border-gray-300"
           {{ old('active', $service->active ?? true) ? 'checked' : '' }}>
    <label for="active" class="ml-2 text-sm text-gray-700">
        Servicio activo
    </label>
</div>

<div class="flex justify-end gap-2">
    <a href="{{ route('services.index') }}"
       class="px-4 py-2 border rounded-md text-sm">
        Cancelar
    </a>

    <button type="submit"
            class="px-4 py-2 bg-blue-600 text-white text-sm font-semibold rounded-md hover:bg-blue-700">
        Guardar
    </button>
</div>

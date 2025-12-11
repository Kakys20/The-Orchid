<div class="mb-4">
    <label class="font-medium">Nombre</label>
    <input type="text" name="name" value="{{ old('name', $customer->name ?? '') }}" class="w-full border rounded">
    @error('name') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>

<div class="mb-4">
    <label class="font-medium">Email</label>
    <input type="email" name="email" value="{{ old('email', $customer->email ?? '') }}" class="w-full border rounded">
</div>

<div class="mb-4">
    <label class="font-medium">Teléfono</label>
    <input type="text" name="phone" value="{{ old('phone', $customer->phone ?? '') }}" class="w-full border rounded">
</div>

<div class="mb-4">
    <label class="font-medium">Documento (DNI/Pasaporte)</label>
    <input type="text" name="document_id" value="{{ old('document_id', $customer->document_id ?? '') }}" class="w-full border rounded">
</div>

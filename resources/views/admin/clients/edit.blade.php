<x-app-layout>
    <x-slot name="header">
        <h4 class="mb-0 text-white">Editar Client: {{ $client->user->name }}</h4>
    </x-slot>

    <a href="{{ route('admin.clients.index') }}" class="btn btn-secondary mb-3">← Tornar</a>

    {{-- @method('PATCH') porque HTML solo soporta GET y POST, Laravel simula PATCH con un campo oculto --}}
    <form action="{{ route('admin.clients.update', $client) }}" method="POST" style="max-width:400px;">
        @csrf
        @method('PATCH')

        <div class="mb-3">
            <label class="form-label">DNI</label>
            {{-- old('dni', $client->dni) → muestra el valor antiguo si hay error, o el actual si no --}}
            <input type="text" name="dni" class="form-control @error('dni') is-invalid @enderror"
                value="{{ old('dni', $client->dni) }}" maxlength="9" required>
            @error('dni')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Data de Naixement</label>
            <input type="date" name="data_naixement" class="form-control @error('data_naixement') is-invalid @enderror"
                value="{{ old('data_naixement', $client->data_naixement) }}" required>
            @error('data_naixement')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Telèfon</label>
            <input type="text" name="telefon" class="form-control @error('telefon') is-invalid @enderror"
                value="{{ old('telefon', $client->telefon) }}" maxlength="15" required>
            @error('telefon')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <button type="submit" class="btn text-white" style="background-color:#1b4332;">Desar</button>
    </form>
</x-app-layout>

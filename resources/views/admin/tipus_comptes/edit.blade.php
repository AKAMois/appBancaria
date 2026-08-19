<x-app-layout>
    <x-slot name="header">
        <h4 class="mb-0 text-white">Editar Tipus: {{ $tipusCompte->nom }}</h4>
    </x-slot>

    <a href="{{ route('admin.tipus-comptes.index') }}" class="btn btn-secondary mb-3">← Tornar</a>

    <form action="{{ route('admin.tipus-comptes.update', $tipusCompte) }}" method="POST" style="max-width:400px;">
        @csrf
        @method('PATCH')

        <div class="mb-3">
            <label class="form-label">Nom</label>
            {{-- old('nom', $tipusCompte->nom) → si hay error de validación usa el valor enviado, si no el guardado --}}
            <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror"
                value="{{ old('nom', $tipusCompte->nom) }}" required>
            @error('nom')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Descripció</label>
            <textarea name="descripcio" class="form-control" rows="3">{{ old('descripcio', $tipusCompte->descripcio) }}</textarea>
        </div>

        <button type="submit" class="btn text-white" style="background-color:#1b4332;">Desar</button>
    </form>
</x-app-layout>

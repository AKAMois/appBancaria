<x-app-layout>
    <x-slot name="header">
        <h4 class="mb-0 text-white">Crear nou compte bancari</h4>
    </x-slot>

    <a href="{{ route('dashboard') }}" class="btn btn-secondary mb-3">← Tornar</a>

    <div class="alert alert-info mb-4">
        <strong>Com funciona?</strong><br>
        L'IBAN es generarà automàticament. El saldo inicial serà de <strong>0,00 €</strong>.
        Tria el tipus de compte i, si vols, posa-li un àlies per reconèixer-lo fàcilment.
    </div>

    <form action="{{ route('comptes.store') }}" method="POST" style="max-width: 400px;">
        {{-- @csrf protege el formulario contra ataques CSRF (peticiones falsas desde otros sitios) --}}
        @csrf

        {{-- Selector de tipo de cuenta --}}
        <div class="mb-3">
            <label class="form-label">Tipus de compte</label>
            <select name="tipus_compte_id" class="form-select @error('tipus_compte_id') is-invalid @enderror" required>
                <option value="">Selecciona un tipus...</option>
                @foreach($tipusComptes as $tipus)
                    {{-- old('tipus_compte_id') mantiene la opción seleccionada si hay un error de validación --}}
                    <option value="{{ $tipus->id }}" {{ old('tipus_compte_id') == $tipus->id ? 'selected' : '' }}>
                        {{ $tipus->nom }}
                    </option>
                @endforeach
            </select>
            {{-- @error muestra el mensaje de error de validación si el campo falla --}}
            @error('tipus_compte_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        {{-- Campo alias (opcional) --}}
        <div class="mb-3">
            <label class="form-label">Àlies <span class="text-muted">(opcional)</span></label>
            <input type="text" name="alias" class="form-control @error('alias') is-invalid @enderror"
                placeholder="Ex: Nòmina, Estalvis, Vacances..."
                value="{{ old('alias') }}" maxlength="100">
            <div class="form-text">Un nom per identificar el compte fàcilment.</div>
            @error('alias')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <button type="submit" class="btn text-white" style="background-color:#1b4332;">
            Crear compte
        </button>
    </form>

</x-app-layout>

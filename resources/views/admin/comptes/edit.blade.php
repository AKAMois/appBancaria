<x-app-layout>
    <x-slot name="header">
        <h4 class="mb-0 text-white">Editar Compte</h4>
    </x-slot>

    <a href="{{ route('admin.comptes.index') }}" class="btn btn-secondary mb-3">← Tornar</a>

    <form action="{{ route('admin.comptes.update', $compte) }}" method="POST" style="max-width:400px;">
        @csrf
        @method('PATCH')

        {{-- El IBAN no se puede editar, lo mostramos deshabilitado solo de lectura --}}
        <div class="mb-3">
            <label class="form-label">IBAN (no editable)</label>
            <input type="text" class="form-control" value="{{ $compte->iban }}" disabled>
        </div>

        <div class="mb-3">
            <label class="form-label">Àlies</label>
            {{-- old('alias', $compte->alias) → si hay error de validación usa el valor enviado, si no el actual --}}
            <input type="text" name="alias" class="form-control @error('alias') is-invalid @enderror"
                value="{{ old('alias', $compte->alias) }}" maxlength="100">
            @error('alias')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Saldo (€)</label>
            <input type="number" name="saldo" step="0.01" min="0"
                class="form-control @error('saldo') is-invalid @enderror"
                value="{{ old('saldo', $compte->saldo) }}" required>
            @error('saldo')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Tipus de Compte</label>
            <select name="tipus_compte_id" class="form-select @error('tipus_compte_id') is-invalid @enderror" required>
                @foreach($tipusComptes as $tipus)
                    {{-- Marcamos como selected el tipo que tiene actualmente la cuenta --}}
                    <option value="{{ $tipus->id }}" {{ $compte->tipus_compte_id == $tipus->id ? 'selected' : '' }}>
                        {{ $tipus->nom }}
                    </option>
                @endforeach
            </select>
            @error('tipus_compte_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <button type="submit" class="btn text-white" style="background-color:#1b4332;">Desar</button>
    </form>
</x-app-layout>

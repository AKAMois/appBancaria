<x-app-layout>
    <x-slot name="header">
        <h4 class="mb-0 text-white">Operativa Bizum</h4>
    </x-slot>

    <a href="{{ route('dashboard') }}" class="btn btn-secondary mb-3">← Tornar</a>

    {{-- Mensaje de éxito o errores de validación --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4">

        {{-- Formulario para enviar un bizum --}}
        <div class="col-md-5">
            <h5>Enviar Bizum</h5>
            <form action="{{ route('bizum.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Compte origen</label>
                    {{-- Mostramos las cuentas del cliente con su saldo actual --}}
                    <select name="compte_origen_id" class="form-select" required>
                        <option value="">Selecciona...</option>
                        @foreach($comptes as $compte)
                            {{-- old() mantiene la opción seleccionada si hay un error de validación --}}
                            <option value="{{ $compte->id }}" {{ old('compte_origen_id') == $compte->id ? 'selected' : '' }}>
                                {{ $compte->alias ?? $compte->tipusCompte->nom }} — {{ number_format($compte->saldo, 2) }} €
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">IBAN destí</label>
                    <input type="text" name="iban_desti" class="form-control"
                        placeholder="ES00 0000 0000 0000 0000 0000"
                        value="{{ old('iban_desti') }}" required maxlength="34">
                </div>

                <div class="mb-3">
                    <label class="form-label">Quantitat (€)</label>
                    <input type="number" name="quantitat" step="0.01" min="0.01"
                        class="form-control" placeholder="0.00"
                        value="{{ old('quantitat') }}" required>
                </div>

                <button type="submit" class="btn text-white" style="background-color:#1b4332;">
                    Enviar
                </button>
            </form>
        </div>

        {{-- Últimos 10 movimientos del cliente --}}
        <div class="col-md-7">
            <h5>Últims 10 moviments</h5>
            <table class="table table-bordered table-hover bg-white">
                <thead style="background-color:#1b4332; color:white;">
                    <tr><th>Tipus</th><th>Amb qui</th><th>Quantitat</th><th>Data</th></tr>
                </thead>
                <tbody>
                    {{-- Sacamos los IDs de las cuentas del cliente para saber si cada bizum es enviado o recibido --}}
                    @php $idComptes = $comptes->pluck('id'); @endphp
                    @forelse($bizums as $bizum)
                    @php $esEnviat = $idComptes->contains($bizum->idCompteOrigen); @endphp
                    <tr>
                        <td>{{ $esEnviat ? 'Enviat' : 'Rebut' }}</td>
                        <td>
                            {{ $esEnviat
                                ? ($bizum->compteDesti->client->user->name ?? '-')
                                : ($bizum->CompteOrigen->client->user->name ?? '-') }}
                        </td>
                        <td style="color: {{ $esEnviat ? 'red' : 'green' }}">
                            {{ $esEnviat ? '-' : '+' }}{{ number_format($bizum->quantitat, 2) }} €
                        </td>
                        <td class="small">{{ \Carbon\Carbon::parse($bizum->dataBizum)->format('d/m/Y H:i') }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-muted">Cap moviment encara.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</x-app-layout>

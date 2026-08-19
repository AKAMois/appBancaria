<x-app-layout>
    <x-slot name="header">
        <h4 class="mb-0 text-white">Detall Compte: {{ $compte->alias ?? $compte->iban }}</h4>
    </x-slot>

    <a href="{{ route('dashboard') }}" class="btn btn-secondary mb-3">← Tornar</a>

    {{-- Mensajes flash --}}
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- Datos de la cuenta --}}
    <h5 class="mb-2">Dades del compte</h5>
    <table class="table table-bordered bg-white" style="max-width:500px;">
        <tr><th>IBAN</th><td><code>{{ $compte->iban }}</code></td></tr>
        <tr><th>Àlies</th><td>{{ $compte->alias ?? '-' }}</td></tr>
        <tr><th>Tipus</th><td>{{ $compte->tipusCompte->nom }}</td></tr>
        <tr>
            <th>Saldo</th>
            <td><strong>{{ number_format($compte->saldo, 2) }} €</strong></td>
        </tr>
    </table>

    {{-- Botones de acción --}}
    <div class="d-flex gap-2 mb-4">
        <a href="{{ route('bizum.index') }}" class="btn text-white" style="background-color:#1b4332;">
            Fer un Bizum
        </a>

        {{-- Usamos un formulario porque HTML no soporta DELETE desde un enlace normal --}}
        {{-- @method('DELETE') añade un campo oculto _method=DELETE para que Laravel lo entienda --}}
        <form action="{{ route('comptes.destroy', $compte) }}" method="POST"
            onsubmit="return confirm('Segur? Per eliminar el compte ha de tenir saldo 0 €.')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Eliminar compte</button>
        </form>
    </div>

    {{-- Historial de movimientos de esta cuenta --}}
    <h5 class="mb-2">Historial de moviments</h5>
    <table class="table table-bordered table-hover bg-white">
        <thead style="background-color:#1b4332; color:white;">
            <tr><th>Tipus</th><th>Amb qui</th><th>Quantitat</th><th>Data</th></tr>
        </thead>
        <tbody>
            @forelse($bizums as $bizum)
                {{-- Comparamos el ID de la cuenta origen con esta cuenta para saber la dirección --}}
                @php $esEnviat = $bizum->idCompteOrigen === $compte->id; @endphp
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
                <td>{{ \Carbon\Carbon::parse($bizum->dataBizum)->format('d/m/Y H:i') }}</td>
            </tr>
            @empty
            <tr><td colspan="4" class="text-muted text-center">No hi ha moviments per aquest compte.</td></tr>
            @endforelse
        </tbody>
    </table>

</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <h4 class="mb-0 text-white">Detall Compte</h4>
    </x-slot>

    <a href="{{ route('admin.comptes.index') }}" class="btn btn-secondary mb-3">← Tornar</a>

    {{-- Datos de la cuenta --}}
    <h5>Dades del compte</h5>
    <table class="table table-bordered bg-white" style="max-width:500px;">
        <tr><th>IBAN</th><td><code>{{ $compte->iban }}</code></td></tr>
        <tr><th>Àlies</th><td>{{ $compte->alias ?? '-' }}</td></tr>
        <tr><th>Tipus</th><td>{{ $compte->tipusCompte->nom }}</td></tr>
        <tr><th>Saldo</th><td>{{ number_format($compte->saldo, 2) }} €</td></tr>
        <tr><th>Client</th><td>{{ $compte->client->user->name }}</td></tr>
    </table>

    {{-- Movimientos de la cuenta --}}
    <h5 class="mt-4">Moviments</h5>
    <table class="table table-bordered bg-white">
        <thead style="background-color:#1b4332; color:white;">
            <tr><th>Origen</th><th>Destí</th><th>Quantitat</th><th>Data</th></tr>
        </thead>
        <tbody>
            @forelse($bizums as $bizum)
            <tr>
                <td>{{ $bizum->CompteOrigen->client->user->name ?? '-' }}</td>
                <td>{{ $bizum->compteDesti->client->user->name ?? '-' }}</td>
                {{-- Si esta cuenta es el destino, pone + (recibió dinero); si es el origen, pone - --}}
                <td>{{ $bizum->idCompteDesti == $compte->id ? '+' : '-' }}{{ number_format($bizum->quantitat, 2) }} €</td>
                <td>{{ \Carbon\Carbon::parse($bizum->dataBizum)->format('d/m/Y H:i') }}</td>
            </tr>
            @empty
            <tr><td colspan="4" class="text-muted">Sense moviments.</td></tr>
            @endforelse
        </tbody>
    </table>
</x-app-layout>

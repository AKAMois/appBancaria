<x-app-layout>
    <x-slot name="header">
        <h4 class="mb-0 text-white">Detall Tipus: {{ $tipusCompte->nom }}</h4>
    </x-slot>

    <a href="{{ route('admin.tipus-comptes.index') }}" class="btn btn-secondary mb-3">← Tornar</a>

    {{-- Datos del tipo de cuenta --}}
    <table class="table table-bordered bg-white" style="max-width:400px;">
        <tr><th>Nom</th><td>{{ $tipusCompte->nom }}</td></tr>
        <tr><th>Descripció</th><td>{{ $tipusCompte->descripcio ?? '-' }}</td></tr>
        <tr><th>Comptes</th><td>{{ $tipusCompte->comptes->count() }}</td></tr>
    </table>

    {{-- Cuentas que usan este tipo --}}
    <h5 class="mt-4">Comptes d'aquest tipus</h5>
    <table class="table table-bordered bg-white">
        <thead style="background-color:#1b4332; color:white;">
            <tr><th>IBAN</th><th>Àlies</th><th>Client</th><th>Saldo</th></tr>
        </thead>
        <tbody>
            @forelse($tipusCompte->comptes as $compte)
            <tr>
                <td><code>{{ $compte->iban }}</code></td>
                <td>{{ $compte->alias ?? '-' }}</td>
                <td>{{ $compte->client->user->name }}</td>
                <td>{{ number_format($compte->saldo, 2) }} €</td>
            </tr>
            @empty
            <tr><td colspan="4" class="text-muted">Sense comptes.</td></tr>
            @endforelse
        </tbody>
    </table>
</x-app-layout>

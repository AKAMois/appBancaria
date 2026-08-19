<x-app-layout>
    <x-slot name="header">
        <h4 class="mb-0 text-white">Detall Client</h4>
    </x-slot>

    <a href="{{ route('admin.clients.index') }}" class="btn btn-secondary mb-3">← Tornar</a>

    {{-- Datos personales del cliente --}}
    <h5>Dades personals</h5>
    <table class="table table-bordered bg-white" style="max-width:500px;">
        <tr><th>Nom</th><td>{{ $client->user->name }}</td></tr>
        <tr><th>Email</th><td>{{ $client->user->email }}</td></tr>
        <tr><th>DNI</th><td>{{ $client->dni }}</td></tr>
        <tr><th>Data Naix.</th><td>{{ \Carbon\Carbon::parse($client->data_naixement)->format('d/m/Y') }}</td></tr>
        <tr><th>Telèfon</th><td>{{ $client->telefon }}</td></tr>
    </table>

    {{-- Cuentas bancarias del cliente --}}
    <h5 class="mt-4">Comptes bancaris</h5>
    <table class="table table-bordered bg-white">
        <thead style="background-color:#1b4332; color:white;">
            <tr><th>IBAN</th><th>Àlies</th><th>Tipus</th><th>Saldo</th></tr>
        </thead>
        <tbody>
            @forelse($client->comptes as $compte)
            <tr>
                <td><code>{{ $compte->iban }}</code></td>
                <td>{{ $compte->alias ?? '-' }}</td>
                <td>{{ $compte->tipusCompte->nom }}</td>
                <td>{{ number_format($compte->saldo, 2) }} €</td>
            </tr>
            @empty
            <tr><td colspan="4" class="text-muted">Sense comptes.</td></tr>
            @endforelse
        </tbody>
    </table>
</x-app-layout>

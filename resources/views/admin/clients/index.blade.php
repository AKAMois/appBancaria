<x-app-layout>
    <x-slot name="header">
        <h4 class="mb-0 text-white">Clients</h4>
    </x-slot>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary mb-3">← Tornar</a>

    <table class="table table-bordered table-hover bg-white">
        <thead style="background-color:#1b4332; color:white;">
            <tr>
                <th>Nom</th><th>Email</th><th>DNI</th><th>Data Naix.</th><th>Telèfon</th><th>Accions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($clients as $client)
            <tr>
                <td>{{ $client->user->name }}</td>
                <td>{{ $client->user->email }}</td>
                <td>{{ $client->dni }}</td>
                {{-- Carbon::parse() convierte la fecha a un objeto para formatearla bien --}}
                <td>{{ \Carbon\Carbon::parse($client->data_naixement)->format('d/m/Y') }}</td>
                <td>{{ $client->telefon }}</td>
                <td>
                    <a href="{{ route('admin.clients.show', $client) }}" class="btn btn-sm btn-secondary">Detall</a>
                    <a href="{{ route('admin.clients.edit', $client) }}" class="btn btn-sm btn-warning">Editar</a>
                    <form action="{{ route('admin.clients.destroy', $client) }}" method="POST" class="d-inline"
                        onsubmit="return confirm('Segur?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Eliminar</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-muted">No hi ha clients.</td></tr>
            @endforelse
        </tbody>
    </table>
</x-app-layout>

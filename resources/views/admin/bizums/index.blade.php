<x-app-layout>
    <x-slot name="header">
        <h4 class="mb-0 text-white">Registre de Bizums</h4>
    </x-slot>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary mb-3">← Tornar</a>

    <table class="table table-bordered table-hover bg-white">
        <thead style="background-color:#1b4332; color:white;">
            <tr>
                <th>Origen</th><th>IBAN Origen</th>
                <th>Destí</th><th>IBAN Destí</th>
                <th>Quantitat</th><th>Data</th><th>Accions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($bizums as $bizum)
            <tr>
                {{-- Navegamos por las relaciones para obtener el nombre del cliente --}}
                <td>{{ $bizum->CompteOrigen->client->user->name ?? '-' }}</td>
                <td><code class="small">{{ $bizum->CompteOrigen->iban ?? '-' }}</code></td>
                <td>{{ $bizum->compteDesti->client->user->name ?? '-' }}</td>
                <td><code class="small">{{ $bizum->compteDesti->iban ?? '-' }}</code></td>
                <td>{{ number_format($bizum->quantitat, 2) }} €</td>
                <td>{{ \Carbon\Carbon::parse($bizum->dataBizum)->format('d/m/Y H:i') }}</td>
                <td>
                    {{-- Eliminar solo borra el registro, no revierte el dinero --}}
                    <form action="{{ route('admin.bizums.destroy', $bizum) }}" method="POST" class="d-inline"
                        onsubmit="return confirm('Segur?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Eliminar</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="text-muted">No hi ha bizums.</td></tr>
            @endforelse
        </tbody>
    </table>
</x-app-layout>

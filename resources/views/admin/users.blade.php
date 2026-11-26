@extends('layouts.admin')

@section('title', 'Table des utilisateurs — Admin')

@section('admin_content')
<div class="card">
    <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:12px;margin-bottom:18px;">
        <div>
            <h1 style="margin:0 0 4px;color:var(--navy);font-size:1.4rem;">👥 Table des utilisateurs</h1>
            <p style="margin:0;color:var(--muted);">Consultez les comptes inscrits et bloquez ou débloquez un utilisateur si nécessaire.</p>
        </div>

        <form method="GET" action="{{ route('admin.users') }}" style="display:flex;gap:8px;">
            <input type="text" name="q" class="form-control" value="{{ request('q') }}" placeholder="Nom, email, téléphone...">
            <button type="submit" class="btn btn-primary btn-sm">Rechercher</button>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Nom &amp; Prénom</th>
                    <th>Téléphone</th>
                    <th>Email</th>
                    <th>Adresse</th>
                    <th>Rôle</th>
                    <th>Activité</th>
                    <th>Statut</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $u)
                    <tr>
                        <td>
                            <strong>{{ $u->display_name }}</strong>
                            <div style="font-size:0.78rem;color:var(--muted);">Inscrit le {{ $u->created_at->format('d/m/Y') }}</div>
                        </td>
                        <td>{{ $u->telephone ?: '—' }}</td>
                        <td>{{ $u->email }}</td>
                        <td>{{ $u->adresse ?: '—' }}</td>
                        <td><span class="badge badge-info">{{ $u->role }}</span></td>
                        <td style="font-size:0.82rem;">
                            Cmd: {{ $u->orders_count }} | Rép: {{ $u->repair_appointments_count }} | Gar: {{ $u->warranty_claims_count }}
                        </td>
                        <td>
                            @if($u->is_blocked)
                                <span class="badge badge-danger">Bloqué</span>
                            @else
                                <span class="badge badge-success">Actif</span>
                            @endif
                        </td>
                        <td>
                            @if(! $u->isSuperAdmin() && $u->id !== auth()->id() && (! $u->isAdmin() || auth()->user()->isSuperAdmin()))
                                <form action="{{ route('admin.users.toggleBlock', $u) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm {{ $u->is_blocked ? 'btn-success' : 'btn-danger' }}">
                                        {{ $u->is_blocked ? 'Débloquer' : 'Bloquer' }}
                                    </button>
                                </form>
                            @else
                                <span style="color:var(--muted);font-size:0.8rem;">Protégé</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" style="text-align:center;color:var(--muted);">Aucun utilisateur trouvé.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top:16px;">{{ $users->links() }}</div>
</div>
@endsection

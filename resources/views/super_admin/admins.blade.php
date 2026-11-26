@extends('layouts.admin')

@section('title', 'Gestion des Admins — Super Admin')

@section('admin_content')
<div class="card" style="margin-bottom:24px;">
    <h1 style="margin:0 0 6px;color:var(--navy);font-size:1.4rem;">🔑 Créer un compte Admin</h1>
    <p style="margin:0 0 18px;color:var(--muted);">En tant que Super Admin, vous pouvez créer de nouveaux administrateurs ou modifier les rôles.</p>

    <form action="{{ route('super-admin.admins.store') }}" method="POST">
        @csrf
        <div class="grid-3">
            <div class="form-group">
                <label class="form-label">Nom</label>
                <input type="text" name="nom" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Prénom</label>
                <input type="text" name="prenom" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Téléphone</label>
                <input type="text" name="telephone" class="form-control" required>
            </div>
        </div>
        <div class="grid-3">
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Adresse</label>
                <input type="text" name="adresse" class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label">Mot de passe</label>
                <input type="password" name="password" class="form-control" required>
            </div>
        </div>
        <button type="submit" class="btn btn-primary">+ Créer l'Admin</button>
    </form>
</div>

<div class="card" style="margin-bottom:24px;">
    <h2 style="margin:0 0 14px;font-size:1.25rem;">Équipe d'administration actuelle</h2>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Téléphone</th>
                    <th>Rôle</th>
                    <th>Statut</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($staff as $member)
                    <tr>
                        <td><strong>{{ $member->display_name }}</strong></td>
                        <td>{{ $member->email }}</td>
                        <td>{{ $member->telephone ?: '—' }}</td>
                        <td><span class="badge badge-info">{{ $member->role }}</span></td>
                        <td><span class="badge {{ $member->is_blocked ? 'badge-danger' : 'badge-success' }}">{{ $member->is_blocked ? 'Bloqué' : 'Actif' }}</span></td>
                        <td>
                            @if(! $member->isSuperAdmin())
                                <form action="{{ route('super-admin.users.role', $member) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="role" value="user">
                                    <button type="submit" class="btn btn-outline btn-sm">Rétrograder en Client</button>
                                </form>
                            @else
                                <span style="color:var(--muted);font-size:0.82rem;">Super Admin principal</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <h2 style="margin:0 0 14px;font-size:1.25rem;">Promouvoir un client en Admin</h2>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Client</th>
                    <th>Email</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($clients as $c)
                    <tr>
                        <td>{{ $c->display_name }}</td>
                        <td>{{ $c->email }}</td>
                        <td>
                            <form action="{{ route('super-admin.users.role', $c) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="role" value="admin">
                                <button type="submit" class="btn btn-primary btn-sm">Promouvoir Admin</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" style="color:var(--muted);">Aucun client à promouvoir.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

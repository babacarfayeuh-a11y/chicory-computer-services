@extends('layouts.admin')

@section('title', 'Rendez-vous de réparation — Admin')

@section('admin_content')
<div class="card">
    <h1 style="margin:0 0 6px;color:var(--navy);font-size:1.4rem;">🔧 Table des rendez-vous de réparation</h1>
    <p style="margin:0 0 18px;color:var(--muted);">
        Dès la confirmation, le client reçoit automatiquement : <em>« Bonjour [Nom], veuillez venir auprès de nos locaux pour qu'on puisse vous rendre service dans les meilleures conditions. »</em>
    </p>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Référence</th>
                    <th>Client</th>
                    <th>Machine &amp; Problème</th>
                    <th>Date de dépôt</th>
                    <th>Statut</th>
                    <th>Décision Admin</th>
                </tr>
            </thead>
            <tbody>
                @forelse($repairs as $repair)
                    <tr>
                        <td><strong>{{ $repair->reference }}</strong></td>
                        <td>
                            <strong>{{ $repair->user?->display_name }}</strong>
                            <div style="font-size:0.8rem;">📞 {{ $repair->user?->telephone ?: '—' }}</div>
                            <div style="font-size:0.78rem;color:var(--muted);">{{ $repair->user?->email }}</div>
                        </td>
                        <td style="max-width:280px;">
                            <strong>{{ $repair->machine_brand }} — {{ $repair->problem_title }}</strong>
                            <div style="font-size:0.82rem;color:var(--muted);margin-top:4px;">{{ $repair->problem_description }}</div>
                        </td>
                        <td>{{ $repair->drop_off_date->format('d/m/Y') }}</td>
                        <td>
                            <span class="badge badge-{{ $repair->status }}">{{ $repair->status_label }}</span>
                            @if($repair->handler)
                                <div style="font-size:0.76rem;color:var(--muted);margin-top:4px;">Par {{ $repair->handler->display_name }}</div>
                            @endif
                        </td>
                        <td style="min-width:220px;">
                            <form action="{{ route('admin.repairs.status', $repair) }}" method="POST" style="display:grid;gap:6px;">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="form-select" style="padding:6px 8px;font-size:0.84rem;">
                                    <option value="pending" {{ $repair->status === 'pending' ? 'selected' : '' }}>En attente</option>
                                    <option value="confirmed" {{ $repair->status === 'confirmed' ? 'selected' : '' }}>Confirmer (+ notif locaux)</option>
                                    <option value="completed" {{ $repair->status === 'completed' ? 'selected' : '' }}>Réparation terminée</option>
                                    <option value="rejected" {{ $repair->status === 'rejected' ? 'selected' : '' }}>Refuser</option>
                                </select>
                                <input type="text" name="admin_note" class="form-control" style="padding:6px 8px;font-size:0.82rem;" value="{{ $repair->admin_note }}" placeholder="Note complémentaire">
                                <button type="submit" class="btn btn-primary btn-sm">Enregistrer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="text-align:center;color:var(--muted);">Aucun rendez-vous de réparation.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top:16px;">{{ $repairs->links() }}</div>
</div>
@endsection

@extends('layouts.admin')

@section('title', 'Réclamations garantie — Admin')

@section('admin_content')
<div class="card">
    <h1 style="margin:0 0 6px;color:var(--navy);font-size:1.4rem;">🛡️ Réclamations en cas de garantie</h1>
    <p style="margin:0 0 18px;color:var(--muted);">
        Accepter envoie une notification de rendez-vous dans nos locaux ; refuser envoie : <em>« Désolé, mais ces informations ne nous conviennent pas. »</em>
    </p>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Référence</th>
                    <th>Client</th>
                    <th>Machine &amp; Specs</th>
                    <th>Date de vente</th>
                    <th>Facture</th>
                    <th>Statut</th>
                    <th>Décision Admin</th>
                </tr>
            </thead>
            <tbody>
                @forelse($warranties as $claim)
                    <tr>
                        <td><strong>{{ $claim->reference }}</strong></td>
                        <td>
                            <strong>{{ $claim->user?->display_name }}</strong>
                            <div style="font-size:0.8rem;">📞 {{ $claim->user?->telephone ?: '—' }}</div>
                        </td>
                        <td>
                            <strong>{{ $claim->machine_brand }}</strong>
                            <div style="font-size:0.82rem;color:var(--muted);">
                                CPU : {{ $claim->processor }}<br>
                                RAM : {{ $claim->ram }} | Disque : {{ $claim->storage_disk }}
                            </div>
                        </td>
                        <td>{{ $claim->sale_date->format('d/m/Y') }}</td>
                        <td>
                            <a href="{{ $claim->invoice_url }}" target="_blank" class="btn btn-outline btn-sm">Voir la facture</a>
                        </td>
                        <td>
                            <span class="badge badge-{{ $claim->status }}">{{ $claim->status_label }}</span>
                            @if($claim->handler)
                                <div style="font-size:0.76rem;color:var(--muted);margin-top:4px;">Par {{ $claim->handler->display_name }}</div>
                            @endif
                        </td>
                        <td style="min-width:220px;">
                            <form action="{{ route('admin.warranties.status', $claim) }}" method="POST" style="display:grid;gap:6px;">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="form-select" style="padding:6px 8px;font-size:0.84rem;">
                                    <option value="pending" {{ $claim->status === 'pending' ? 'selected' : '' }}>En attente</option>
                                    <option value="confirmed" {{ $claim->status === 'confirmed' ? 'selected' : '' }}>Accepter (RDV locaux)</option>
                                    <option value="rejected" {{ $claim->status === 'rejected' ? 'selected' : '' }}>Refuser (infos non conformes)</option>
                                </select>
                                <input type="text" name="admin_note" class="form-control" style="padding:6px 8px;font-size:0.82rem;" value="{{ $claim->admin_note }}" placeholder="Note / précision RDV">
                                <button type="submit" class="btn btn-primary btn-sm">Valider</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" style="text-align:center;color:var(--muted);">Aucune réclamation garantie.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top:16px;">{{ $warranties->links() }}</div>
</div>
@endsection

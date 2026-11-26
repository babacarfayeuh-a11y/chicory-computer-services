@extends('layouts.admin')

@section('title', 'Contrôle Super Admin — Chicory Computer Service')

@section('admin_content')
<div class="section-header" style="margin-bottom:20px;">
    <div>
        <h1 class="section-title">👑 Contrôle Super Admin</h1>
        <p class="section-subtitle">Supervision globale : toutes les réponses des admins, toutes les commandes et tous les messages des clients.</p>
    </div>
    <div style="display:flex;gap:8px;">
        <a href="{{ route('super-admin.admins') }}" class="btn btn-outline btn-sm">Gérer les Admins</a>
        <a href="{{ route('super-admin.settings') }}" class="btn btn-primary btn-sm">Localisation &amp; Paramètres</a>
    </div>
</div>

<!-- Journal des réponses des Admins -->
<div class="card" style="margin-bottom:24px;">
    <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:12px;margin-bottom:16px;">
        <div>
            <h2 style="margin:0;font-size:1.25rem;color:var(--navy);">📋 Réponses &amp; Actions des Admins</h2>
            <p style="margin:4px 0 0;color:var(--muted);font-size:0.88rem;">Chaque confirmation, refus ou réponse envoyée par un admin est enregistrée ici.</p>
        </div>

        <form method="GET" action="{{ route('super-admin.dashboard') }}" style="display:flex;gap:8px;align-items:center;">
            <select name="admin_id" class="form-select" style="width:auto;">
                <option value="">Tous les admins</option>
                @foreach($admins as $adm)
                    <option value="{{ $adm->id }}" {{ (string) request('admin_id') === (string) $adm->id ? 'selected' : '' }}>
                        {{ $adm->display_name }} ({{ $adm->role }})
                    </option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-primary btn-sm">Filtrer</button>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Admin responsable</th>
                    <th>Action</th>
                    <th>Détails</th>
                    <th>Réponse envoyée au client</th>
                </tr>
            </thead>
            <tbody>
                @forelse($adminLogs as $log)
                    <tr>
                        <td style="white-space:nowrap;">{{ $log->created_at->format('d/m/Y H:i') }}</td>
                        <td><strong>{{ $log->admin?->display_name ?? 'Système' }}</strong></td>
                        <td><span class="badge badge-info">{{ $log->action }}</span></td>
                        <td>{{ $log->details ?: '—' }}</td>
                        <td style="max-width:340px;">{{ $log->response_message ?: '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" style="text-align:center;color:var(--muted);">Aucune action admin enregistrée pour le moment.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top:12px;">{{ $adminLogs->links() }}</div>
</div>

<!-- Supervision de toutes les commandes -->
<div class="card" style="margin-bottom:24px;">
    <h2 style="margin:0 0 14px;font-size:1.25rem;color:var(--navy);">🛒 Supervision des Commandes</h2>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Référence</th>
                    <th>Client</th>
                    <th>Produit</th>
                    <th>Total</th>
                    <th>Statut</th>
                    <th>Traité par</th>
                    <th>Note Admin</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td><strong>{{ $order->reference }}</strong></td>
                        <td>{{ $order->customer_name }}<br><small style="color:var(--muted);">{{ $order->customer_phone }}</small></td>
                        <td>{{ $order->product_name }} (×{{ $order->quantity }})</td>
                        <td><strong>{{ number_format((float) $order->total_price, 0, ',', ' ') }} FCFA</strong></td>
                        <td><span class="badge badge-{{ $order->status }}">{{ $order->status_label }}</span></td>
                        <td>{{ $order->handler?->display_name ?? 'Non traité' }}</td>
                        <td>{{ $order->admin_note ?: '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" style="text-align:center;color:var(--muted);">Aucune commande.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top:12px;">{{ $orders->links() }}</div>
</div>

<!-- Supervision des messages clients et réponses admin -->
<div class="card" style="margin-bottom:24px;">
    <h2 style="margin:0 0 14px;font-size:1.25rem;color:var(--navy);">✉️ Messages des Clients &amp; Réponses Admin</h2>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Client</th>
                    <th>Sujet &amp; Message</th>
                    <th>Réponse Admin</th>
                    <th>Répondu par</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse($clientMessages as $msg)
                    <tr>
                        <td>
                            <strong>{{ $msg->sender_name }}</strong>
                            <div style="font-size:0.78rem;color:var(--muted);">{{ $msg->sender_email }}</div>
                        </td>
                        <td>
                            <strong>{{ $msg->subject }}</strong>
                            <div style="font-size:0.84rem;color:#334155;">{{ $msg->message }}</div>
                        </td>
                        <td>{{ $msg->admin_reply ?: 'En attente de réponse' }}</td>
                        <td>{{ $msg->replier?->display_name ?? '—' }}</td>
                        <td>{{ $msg->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" style="text-align:center;color:var(--muted);">Aucun message client.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top:12px;">{{ $clientMessages->links() }}</div>
</div>
@endsection

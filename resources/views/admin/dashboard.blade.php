@extends('layouts.admin')

@section('title', 'Tableau de bord Admin — Chicory Computer Service')

@section('admin_content')
<div class="section-header" style="margin-bottom:20px;">
    <div>
        <h1 class="section-title">Tableau de bord Administration</h1>
        <p class="section-subtitle">Gérez les visiteurs, utilisateurs, commandes, rendez-vous de réparation, réclamations et produits.</p>
    </div>
</div>

<div class="grid-4" style="margin-bottom:26px;">
    <div class="stat-card">
        <div class="stat-label">Visiteurs enregistrés</div>
        <div class="stat-value">{{ $stats['visitors_count'] }}</div>
        <a href="{{ route('admin.visitors') }}" style="font-size:0.82rem;color:var(--primary);font-weight:600;">Voir la table →</a>
    </div>
    <div class="stat-card">
        <div class="stat-label">Utilisateurs ({{ $stats['blocked_users_count'] }} bloqué(s))</div>
        <div class="stat-value">{{ $stats['users_count'] }}</div>
        <a href="{{ route('admin.users') }}" style="font-size:0.82rem;color:var(--primary);font-weight:600;">Gérer les comptes →</a>
    </div>
    <div class="stat-card">
        <div class="stat-label">Commandes en attente</div>
        <div class="stat-value">{{ $stats['orders_pending'] }}</div>
        <a href="{{ route('admin.orders') }}" style="font-size:0.82rem;color:var(--primary);font-weight:600;">Total : {{ $stats['orders_total'] }} →</a>
    </div>
    <div class="stat-card">
        <div class="stat-label">RDV Réparation / Garantie</div>
        <div class="stat-value">{{ $stats['repairs_pending'] + $stats['warranties_pending'] }}</div>
        <a href="{{ route('admin.repairs') }}" style="font-size:0.82rem;color:var(--primary);font-weight:600;">Traiter les demandes →</a>
    </div>
</div>

<div class="grid-2" style="margin-bottom:24px;">
    <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
            <h2 style="margin:0;font-size:1.15rem;">Dernières commandes</h2>
            <a href="{{ route('admin.orders') }}" class="btn btn-outline btn-sm">Tout voir</a>
        </div>
        @forelse($recentOrders as $order)
            <div style="padding:10px 0;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;gap:10px;">
                <div>
                    <strong>{{ $order->reference }}</strong> — {{ $order->product_name }}
                    <div style="font-size:0.82rem;color:var(--muted);">{{ $order->customer_name }} ({{ $order->customer_phone }})</div>
                </div>
                <span class="badge badge-{{ $order->status }}">{{ $order->status_label }}</span>
            </div>
        @empty
            <p style="color:var(--muted);">Aucune commande récente.</p>
        @endforelse
    </div>

    <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
            <h2 style="margin:0;font-size:1.15rem;">Derniers RDV Réparation</h2>
            <a href="{{ route('admin.repairs') }}" class="btn btn-outline btn-sm">Tout voir</a>
        </div>
        @forelse($recentRepairs as $repair)
            <div style="padding:10px 0;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;gap:10px;">
                <div>
                    <strong>{{ $repair->reference }}</strong> — {{ $repair->machine_brand }}
                    <div style="font-size:0.82rem;color:var(--muted);">{{ $repair->problem_title }} (Dépôt : {{ $repair->drop_off_date->format('d/m/Y') }})</div>
                </div>
                <span class="badge badge-{{ $repair->status }}">{{ $repair->status_label }}</span>
            </div>
        @empty
            <p style="color:var(--muted);">Aucun rendez-vous récent.</p>
        @endforelse
    </div>
</div>

<div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
        <h2 style="margin:0;font-size:1.15rem;">Dernières réclamations garantie</h2>
        <a href="{{ route('admin.warranties') }}" class="btn btn-outline btn-sm">Tout voir</a>
    </div>
    @forelse($recentWarranties as $claim)
        <div style="padding:10px 0;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;gap:10px;">
            <div>
                <strong>{{ $claim->reference }}</strong> — {{ $claim->machine_brand }} ({{ $claim->processor }}, {{ $claim->ram }})
                <div style="font-size:0.82rem;color:var(--muted);">Client : {{ $claim->user?->display_name }} • Vente le {{ $claim->sale_date->format('d/m/Y') }}</div>
            </div>
            <span class="badge badge-{{ $claim->status }}">{{ $claim->status_label }}</span>
        </div>
    @empty
        <p style="color:var(--muted);">Aucune réclamation récente.</p>
    @endforelse
</div>
@endsection

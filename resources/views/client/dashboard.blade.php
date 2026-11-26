@extends('layouts.app')

@section('title', 'Mon Espace Client — Chicory Computer Service')

@section('content')
<section class="section">
    <div class="container">
        <div class="section-header">
            <div>
                <h1 class="section-title">Bonjour, {{ $user->display_name }}</h1>
                <p class="section-subtitle">Suivez vos commandes, rendez-vous de réparation, réclamations garantie et notifications automatiques.</p>
            </div>
            <div style="display:flex;flex-wrap:wrap;gap:8px;">
                <a href="{{ route('products.index') }}" class="btn btn-primary btn-sm">+ Commander un produit</a>
                <a href="{{ route('repairs.create') }}" class="btn btn-outline btn-sm">+ RDV Réparation</a>
                <a href="{{ route('warranties.create') }}" class="btn btn-outline btn-sm">+ Réclamation Garantie</a>
            </div>
        </div>

        <!-- Notifications automatiques -->
        <div class="card" style="margin-bottom:26px;">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:14px;">
                <h2 style="margin:0;font-size:1.25rem;color:var(--navy);">🔔 Mes Notifications ({{ $notifications->where('is_read', false)->count() }} non lue(s))</h2>
                @if($notifications->where('is_read', false)->isNotEmpty())
                    <form action="{{ route('notifications.readAll') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline btn-sm">Tout marquer comme lu</button>
                    </form>
                @endif
            </div>

            @forelse($notifications as $notif)
                <div class="notif-item {{ $notif->is_read ? '' : 'unread' }}" style="display:flex;justify-content:space-between;align-items:flex-start;gap:14px;">
                    <div>
                        <strong>{{ $notif->title }}</strong>
                        <p style="margin:4px 0 4px;color:#1e293b;">{{ $notif->message }}</p>
                        <small style="color:var(--muted);">
                            Reçue le {{ $notif->created_at->format('d/m/Y à H:i') }}
                            @if($notif->sender) • Traitée par {{ $notif->sender->display_name }} @endif
                        </small>
                    </div>
                    @if(! $notif->is_read)
                        <form action="{{ route('notifications.read', $notif) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-primary btn-sm">Marquer lue</button>
                        </form>
                    @else
                        <span class="badge badge-neutral">Lue</span>
                    @endif
                </div>
            @empty
                <p style="color:var(--muted);margin:0;">Aucune notification reçue pour le moment. Dès qu'une commande, réparation ou réclamation est traitée, vous serez notifié(e) ici.</p>
            @endforelse
        </div>

        <!-- Mes commandes -->
        <div class="card" style="margin-bottom:26px;">
            <h2 style="margin:0 0 14px;font-size:1.25rem;color:var(--navy);">🛒 Mes Commandes (Vente)</h2>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Référence</th>
                            <th>Produit &amp; Information</th>
                            <th>Quantité / Total</th>
                            <th>Réception</th>
                            <th>Statut</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                            <tr>
                                <td><strong>{{ $order->reference }}</strong></td>
                                <td>
                                    <strong>{{ $order->product_name }}</strong>
                                    <div style="font-size:0.82rem;color:var(--muted);">{{ $order->product_info }}</div>
                                </td>
                                <td>{{ $order->quantity }} × {{ number_format((float) $order->unit_price, 0, ',', ' ') }} FCFA<br><strong>{{ number_format((float) $order->total_price, 0, ',', ' ') }} FCFA</strong></td>
                                <td>{{ $order->delivery_label }}<br><small style="color:var(--muted);">{{ $order->delivery_address }}</small></td>
                                <td><span class="badge badge-{{ $order->status }}">{{ $order->status_label }}</span></td>
                                <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" style="text-align:center;color:var(--muted);">Aucune commande passée pour le moment.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Mes rendez-vous de réparation -->
        <div class="card" style="margin-bottom:26px;">
            <h2 style="margin:0 0 14px;font-size:1.25rem;color:var(--navy);">🔧 Mes Rendez-vous de Réparation</h2>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Référence</th>
                            <th>Marque</th>
                            <th>Problème</th>
                            <th>Date de dépôt</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($repairs as $repair)
                            <tr>
                                <td><strong>{{ $repair->reference }}</strong></td>
                                <td>{{ $repair->machine_brand }}</td>
                                <td>
                                    <strong>{{ $repair->problem_title }}</strong>
                                    <div style="font-size:0.82rem;color:var(--muted);">{{ $repair->problem_description }}</div>
                                </td>
                                <td>{{ $repair->drop_off_date->format('d/m/Y') }}</td>
                                <td><span class="badge badge-{{ $repair->status }}">{{ $repair->status_label }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" style="text-align:center;color:var(--muted);">Aucun rendez-vous de réparation enregistré.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Mes réclamations garantie -->
        <div class="card" style="margin-bottom:26px;">
            <h2 style="margin:0 0 14px;font-size:1.25rem;color:var(--navy);">🛡️ Mes Réclamations sous Garantie</h2>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Référence</th>
                            <th>Machine</th>
                            <th>Configuration</th>
                            <th>Date de vente</th>
                            <th>Facture</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($warranties as $claim)
                            <tr>
                                <td><strong>{{ $claim->reference }}</strong></td>
                                <td>{{ $claim->machine_brand }}</td>
                                <td>CPU: {{ $claim->processor }} | RAM: {{ $claim->ram }} | Disque: {{ $claim->storage_disk }}</td>
                                <td>{{ $claim->sale_date->format('d/m/Y') }}</td>
                                <td><a href="{{ $claim->invoice_url }}" target="_blank" class="btn btn-outline btn-sm">Voir facture</a></td>
                                <td><span class="badge badge-{{ $claim->status }}">{{ $claim->status_label }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="6" style="text-align:center;color:var(--muted);">Aucune réclamation garantie déposée.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Mes messages -->
        <div class="card">
            <h2 style="margin:0 0 14px;font-size:1.25rem;color:var(--navy);">✉️ Mes Messages &amp; Réponses</h2>
            @forelse($messages as $msg)
                <div style="padding:12px;border:1px solid var(--border);border-radius:10px;margin-bottom:10px;">
                    <div style="display:flex;justify-content:space-between;gap:10px;">
                        <strong>{{ $msg->subject }}</strong>
                        <span class="badge {{ $msg->status === 'replied' ? 'badge-success' : 'badge-pending' }}">
                            {{ $msg->status === 'replied' ? 'Répondu' : 'En attente' }}
                        </span>
                    </div>
                    <p style="margin:6px 0;color:#334155;">{{ $msg->message }}</p>
                    @if($msg->admin_reply)
                        <div style="background:#eff6ff;border-left:3px solid var(--primary);padding:10px;border-radius:8px;margin-top:8px;">
                            <strong>Réponse {{ $msg->replier?->display_name ?? 'Admin' }} :</strong>
                            <p style="margin:4px 0 0;">{{ $msg->admin_reply }}</p>
                        </div>
                    @endif
                </div>
            @empty
                <p style="color:var(--muted);margin:0;">Vous n'avez pas encore envoyé de message.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection

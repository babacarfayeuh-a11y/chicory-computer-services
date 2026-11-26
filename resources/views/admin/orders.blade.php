@extends('layouts.admin')

@section('title', 'Table des commandes — Admin')

@section('admin_content')
<div class="card">
    <h1 style="margin:0 0 6px;color:var(--navy);font-size:1.4rem;">🛒 Table des commandes (Vente)</h1>
    <p style="margin:0 0 18px;color:var(--muted);">La confirmation d'une commande envoie automatiquement une notification au client.</p>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Référence</th>
                    <th>Client</th>
                    <th>Produit &amp; Information</th>
                    <th>Réception</th>
                    <th>Total</th>
                    <th>Statut</th>
                    <th>Traitement Admin</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td>
                            <strong>{{ $order->reference }}</strong>
                            <div style="font-size:0.78rem;color:var(--muted);">{{ $order->created_at->format('d/m/Y H:i') }}</div>
                        </td>
                        <td>
                            <strong>{{ $order->customer_name }}</strong>
                            <div style="font-size:0.82rem;">📞 {{ $order->customer_phone }}</div>
                            <div style="font-size:0.78rem;color:var(--muted);">{{ $order->user?->email }}</div>
                        </td>
                        <td style="max-width:260px;">
                            <strong>{{ $order->product_name }}</strong> (×{{ $order->quantity }})
                            <div style="font-size:0.78rem;color:var(--muted);">{{ $order->product_info }}</div>
                        </td>
                        <td>
                            <strong>{{ $order->delivery_label }}</strong>
                            <div style="font-size:0.8rem;color:var(--muted);">{{ $order->delivery_address }}</div>
                        </td>
                        <td><strong>{{ number_format((float) $order->total_price, 0, ',', ' ') }} FCFA</strong></td>
                        <td>
                            <span class="badge badge-{{ $order->status }}">{{ $order->status_label }}</span>
                            @if($order->handler)
                                <div style="font-size:0.76rem;color:var(--muted);margin-top:4px;">Par {{ $order->handler->display_name }}</div>
                            @endif
                        </td>
                        <td style="min-width:220px;">
                            <form action="{{ route('admin.orders.status', $order) }}" method="POST" style="display:grid;gap:6px;">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="form-select" style="padding:6px 8px;font-size:0.84rem;">
                                    <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>En attente</option>
                                    <option value="confirmed" {{ $order->status === 'confirmed' ? 'selected' : '' }}>Confirmer (+ notif client)</option>
                                    <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>Livrée / Clôturée</option>
                                    <option value="rejected" {{ $order->status === 'rejected' ? 'selected' : '' }}>Refuser</option>
                                </select>
                                <input type="text" name="admin_note" class="form-control" style="padding:6px 8px;font-size:0.82rem;" value="{{ $order->admin_note }}" placeholder="Note admin (optionnel)">
                                <button type="submit" class="btn btn-primary btn-sm">Valider</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" style="text-align:center;color:var(--muted);">Aucune commande enregistrée.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top:16px;">{{ $orders->links() }}</div>
</div>
@endsection

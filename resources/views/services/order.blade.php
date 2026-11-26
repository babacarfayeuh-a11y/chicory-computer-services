@extends('layouts.app')

@section('title', 'Commander ' . $product->name . ' — Chicory Computer Service')

@section('content')
<section class="section">
    <div class="container" style="max-width:860px;">
        <p style="margin:0 0 16px;"><a href="{{ route('products.show', $product) }}" style="color:var(--primary);font-weight:600;">← Retour à la fiche produit</a></p>

        <div class="card">
            <h1 style="margin:0 0 6px;color:var(--navy);">Commander un produit</h1>
            <p style="margin:0 0 22px;color:var(--muted);">Les informations du produit sélectionné ont été pré-remplies automatiquement.</p>

            <form action="{{ route('orders.store') }}" method="POST">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">

                <div class="form-group">
                    <label class="form-label" for="product_name_auto">Nom du produit et information (rempli automatiquement)</label>
                    <input type="text" id="product_name_auto" class="form-control" value="{{ $product->name }}" readonly>
                </div>

                <div class="form-group">
                    <label class="form-label" for="product_info_auto">Détails techniques &amp; prix unitaire</label>
                    <textarea id="product_info_auto" rows="3" class="form-control" readonly>{{ $product->order_summary }}</textarea>
                </div>

                <div class="grid-2">
                    <div class="form-group">
                        <label class="form-label" for="order_quantity">Quantité</label>
                        <input type="number" id="order_quantity" name="quantity" class="form-control" min="1" max="{{ max(1, $product->stock ?: 20) }}" value="{{ old('quantity', 1) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Total estimé</label>
                        <div id="orderUnitPrice" data-price="{{ (float) $product->price }}" style="display:none;"></div>
                        <div id="orderTotalDisplay" class="form-control" style="font-weight:800;color:var(--primary);background:#eff6ff;">
                            {{ number_format((float) $product->price, 0, ',', ' ') }} FCFA
                        </div>
                    </div>
                </div>

                <div class="grid-2">
                    <div class="form-group">
                        <label class="form-label" for="customer_name">Nom et prénom du client</label>
                        <input type="text" id="customer_name" name="customer_name" class="form-control" value="{{ old('customer_name', $user->display_name) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="customer_phone">Téléphone</label>
                        <input type="text" id="customer_phone" name="customer_phone" class="form-control" value="{{ old('customer_phone', $user->telephone) }}" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="delivery_mode">Choix de réception</label>
                    <select id="delivery_mode" name="delivery_mode" class="form-select" required>
                        <option value="livraison" {{ old('delivery_mode') === 'livraison' ? 'selected' : '' }}>Adresse de livraison (livraison à domicile)</option>
                        <option value="sur_place" {{ old('delivery_mode') === 'sur_place' ? 'selected' : '' }}>Récupérer sur place (dans nos locaux)</option>
                    </select>
                </div>

                <div class="form-group" id="deliveryAddressWrap">
                    <label class="form-label" for="delivery_address">Adresse de livraison</label>
                    <input type="text" id="delivery_address" name="delivery_address" class="form-control" value="{{ old('delivery_address', $user->adresse) }}" placeholder="Quartier, rue, point de repère">
                </div>

                <div class="form-group">
                    <label class="form-label" for="notes">Instructions complémentaires (optionnel)</label>
                    <textarea id="notes" name="notes" rows="2" class="form-control" placeholder="Créneau souhaité ou précision...">{{ old('notes') }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary">Confirmer la commande</button>
            </form>
        </div>
    </div>
</section>
@endsection

@extends('layouts.app')

@section('title', $product->name . ' — Chicory Computer Service')

@section('content')
@php
    $waDigits = preg_replace('/\D+/', '', (string) ($siteSettings->whatsapp_number ?? '221770000000'));
    $telHref = 'tel:' . preg_replace('/\s+/', '', (string) ($siteSettings->phone_call ?? '+221770000000'));
@endphp
<section class="section">
    <div class="container">
        <p style="margin:0 0 18px;"><a href="{{ route('products.index') }}" style="color:var(--primary);font-weight:600;">← Retour au catalogue</a></p>

        <div class="grid-2" style="align-items:start;">
            <div class="card" style="padding:14px;">
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" style="width:100%;border-radius:12px;max-height:420px;object-fit:cover;">
            </div>

            <div class="card">
                <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;margin-bottom:10px;">
                    <span class="product-cat">{{ $product->category }} @if($product->brand) • {{ $product->brand }} @endif</span>
                    <span class="badge {{ $product->stock > 0 ? 'badge-success' : 'badge-danger' }}">
                        {{ $product->stock > 0 ? "En stock ({$product->stock})" : 'Rupture de stock' }}
                    </span>
                </div>

                <h1 style="margin:0 0 12px;color:var(--navy);">{{ $product->name }}</h1>
                <div style="font-size:1.9rem;font-weight:800;color:var(--primary);margin-bottom:14px;">
                    {{ number_format((float) $product->price, 0, ',', ' ') }} FCFA
                </div>

                <p style="color:#334155;">{{ $product->short_description }}</p>

                <div style="background:var(--surface-soft);border:1px solid var(--border);border-radius:12px;padding:14px;margin:18px 0;">
                    <strong style="display:block;margin-bottom:6px;color:var(--navy);">Informations techniques &amp; Garantie</strong>
                    <p style="margin:0 0 6px;font-size:0.92rem;">{{ $product->specifications ?: 'Caractéristiques standards vérifiées en atelier.' }}</p>
                    <p style="margin:0;font-size:0.88rem;color:var(--success);font-weight:600;">🛡️ Garantie incluse : {{ $product->warranty_months }} mois</p>
                </div>

                <div style="display:flex;flex-wrap:wrap;gap:10px;">
                    <a href="{{ route('orders.create', $product) }}" class="btn btn-primary" style="flex:1;min-width:200px;">
                        🛒 Commander ce produit
                    </a>
                    <a href="https://wa.me/{{ $waDigits }}?text={{ urlencode('Bonjour Chicory Computer Service, je souhaite des informations sur : ' . $product->name) }}" target="_blank" rel="noopener" class="btn btn-whatsapp">
                        💬 WhatsApp
                    </a>
                    <a href="{{ $telHref }}" class="btn btn-outline">📞 Appeler</a>
                </div>

                @guest
                    <p style="font-size:0.85rem;color:var(--muted);margin:12px 0 0;">
                        🔒 Vous devez être connecté(e) avant de valider une commande. Cliquer sur « Commander » vous redirigera vers la connexion puis pré-remplira automatiquement ce produit.
                    </p>
                @endguest
            </div>
        </div>

        @if($relatedProducts->isNotEmpty())
            <div style="margin-top:46px;">
                <h2 class="section-title" style="font-size:1.4rem;margin-bottom:18px;">Produits similaires</h2>
                <div class="grid-4">
                    @foreach($relatedProducts as $rel)
                        <article class="product-card">
                            <div class="product-thumb" style="height:150px;">
                                <img src="{{ $rel->image_url }}" alt="{{ $rel->name }}">
                            </div>
                            <div class="product-body">
                                <h3 class="product-title" style="font-size:1rem;">{{ $rel->name }}</h3>
                                <div class="product-price" style="font-size:1rem;">{{ number_format((float) $rel->price, 0, ',', ' ') }} FCFA</div>
                                <a href="{{ route('products.show', $rel) }}" class="btn btn-outline btn-sm">Voir détail</a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
@endsection

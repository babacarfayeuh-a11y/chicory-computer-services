@extends('layouts.app')

@section('title', 'Catalogue Produits — Chicory Computer Service')

@section('content')
<section class="section">
    <div class="container">
        <div class="section-header">
            <div>
                <h1 class="section-title">Catalogue des produits</h1>
                <p class="section-subtitle">Consultez librement les fiches détaillées. Connectez-vous pour commander en 1 clic.</p>
            </div>
        </div>

        <form method="GET" action="{{ route('products.index') }}" class="card" style="margin-bottom:26px;">
            <div style="display:flex;flex-wrap:wrap;gap:12px;align-items:end;">
                <div style="flex:2;min-width:220px;">
                    <label class="form-label" for="q">Rechercher un produit</label>
                    <input type="text" id="q" name="q" class="form-control" value="{{ request('q') }}" placeholder="Nom, marque, processeur, SSD...">
                </div>
                <div style="flex:1;min-width:180px;">
                    <label class="form-label" for="category">Catégorie</label>
                    <select id="category" name="category" class="form-select">
                        <option value="">Toutes les catégories</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
                <div style="display:flex;gap:8px;">
                    <button type="submit" class="btn btn-primary">Filtrer</button>
                    <a href="{{ route('products.index') }}" class="btn btn-outline">Réinitialiser</a>
                </div>
            </div>
        </form>

        <div class="grid-3">
            @forelse($products as $product)
                <article class="product-card">
                    <div class="product-thumb">
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
                    </div>
                    <div class="product-body">
                        <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;">
                            <span class="product-cat">{{ $product->category }}</span>
                            <span class="badge {{ $product->stock > 0 ? 'badge-success' : 'badge-danger' }}">
                                {{ $product->stock > 0 ? "Stock : {$product->stock}" : 'Rupture' }}
                            </span>
                        </div>
                        <h3 class="product-title">{{ $product->name }}</h3>
                        <p style="color:var(--muted);font-size:0.9rem;margin:0 0 8px;">
                            {{ \Illuminate\Support\Str::limit($product->short_description, 100) }}
                        </p>
                        @if($product->specifications)
                            <p style="font-size:0.82rem;color:#475569;margin:0 0 8px;">{{ \Illuminate\Support\Str::limit($product->specifications, 85) }}</p>
                        @endif
                        <div class="product-price">{{ number_format((float) $product->price, 0, ',', ' ') }} FCFA</div>
                        <div class="product-footer">
                            <a href="{{ route('products.show', $product) }}" class="btn btn-outline btn-sm" style="flex:1;">Détails</a>
                            <a href="{{ route('orders.create', $product) }}" class="btn btn-primary btn-sm" style="flex:1;">Commander</a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="card">Aucun produit trouvé pour ces critères.</div>
            @endforelse
        </div>

        <div style="margin-top:26px;">
            {{ $products->links() }}
        </div>
    </div>
</section>
@endsection

@extends('layouts.admin')

@section('title', 'Gestion des produits — Admin')

@section('admin_content')
<div class="card" style="margin-bottom:24px;">
    <h1 style="margin:0 0 6px;color:var(--navy);font-size:1.4rem;">💻 Ajouter un produit</h1>
    <p style="margin:0 0 18px;color:var(--muted);">Ajoutez de nouveaux équipements au catalogue Chicory Computer Service.</p>

    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="grid-3">
            <div class="form-group">
                <label class="form-label" for="name">Nom du produit</label>
                <input type="text" id="name" name="name" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label" for="category">Catégorie</label>
                <input type="text" id="category" name="category" class="form-control" placeholder="Ordinateurs portables, PC Bureau..." required>
            </div>
            <div class="form-group">
                <label class="form-label" for="brand">Marque</label>
                <input type="text" id="brand" name="brand" class="form-control" placeholder="HP, Dell, Lenovo...">
            </div>
        </div>

        <div class="grid-3">
            <div class="form-group">
                <label class="form-label" for="price">Prix (FCFA)</label>
                <input type="number" id="price" name="price" class="form-control" min="0" step="100" required>
            </div>
            <div class="form-group">
                <label class="form-label" for="stock">Stock disponible</label>
                <input type="number" id="stock" name="stock" class="form-control" min="0" value="5" required>
            </div>
            <div class="form-group">
                <label class="form-label" for="warranty_months">Garantie (mois)</label>
                <input type="number" id="warranty_months" name="warranty_months" class="form-control" min="0" value="12" required>
            </div>
        </div>

        <div class="grid-2">
            <div class="form-group">
                <label class="form-label" for="short_description">Description</label>
                <textarea id="short_description" name="short_description" rows="2" class="form-control" required></textarea>
            </div>
            <div class="form-group">
                <label class="form-label" for="specifications">Spécifications techniques</label>
                <textarea id="specifications" name="specifications" rows="2" class="form-control" placeholder="Processeur • RAM • Disque • Écran"></textarea>
            </div>
        </div>

        <div class="grid-2">
            <div class="form-group">
                <label class="form-label" for="image_file">Image du produit (upload)</label>
                <input type="file" id="image_file" name="image_file" class="form-control" accept="image/*">
            </div>
            <div class="form-group">
                <label class="form-label" for="image_url">ou URL d'image</label>
                <input type="text" id="image_url" name="image_url" class="form-control" placeholder="https://... ou /images/products/laptop-pro.svg">
            </div>
        </div>

        <div style="display:flex;gap:18px;align-items:center;margin-bottom:14px;">
            <label style="display:flex;align-items:center;gap:6px;"><input type="checkbox" name="is_featured" value="1"> Mettre en avant sur l'accueil</label>
            <label style="display:flex;align-items:center;gap:6px;"><input type="checkbox" name="is_active" value="1" checked> Produit actif (visible)</label>
        </div>

        <button type="submit" class="btn btn-primary">+ Ajouter le produit</button>
    </form>
</div>

<div class="card">
    <h2 style="margin:0 0 14px;color:var(--navy);font-size:1.25rem;">Produits existants (Modifier ou Supprimer)</h2>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Catégorie</th>
                    <th>Prix</th>
                    <th>Stock</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td>
                            <div style="display:flex;gap:10px;align-items:center;">
                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" style="width:54px;height:40px;object-fit:cover;border-radius:8px;">
                                <div>
                                    <strong>{{ $product->name }}</strong>
                                    <div style="font-size:0.78rem;color:var(--muted);">{{ $product->brand ?: '—' }} • Garantie {{ $product->warranty_months }} mois</div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $product->category }}</td>
                        <td><strong>{{ number_format((float) $product->price, 0, ',', ' ') }} FCFA</strong></td>
                        <td>{{ $product->stock }}</td>
                        <td>
                            <span class="badge {{ $product->is_active ? 'badge-success' : 'badge-neutral' }}">
                                {{ $product->is_active ? 'Actif' : 'Masqué' }}
                            </span>
                        </td>
                        <td>
                            <div style="display:flex;gap:6px;flex-wrap:wrap;">
                                <button type="button" class="btn btn-outline btn-sm" data-modal-open="edit-product-{{ $product->id }}">Modifier</button>
                                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Supprimer ce produit ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                                </form>
                            </div>
                        </td>
                    </tr>

                    <!-- Modale édition produit -->
                    <div class="modal-backdrop" id="edit-product-{{ $product->id }}">
                        <div class="modal-card">
                            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
                                <h3 style="margin:0;">Modifier : {{ $product->name }}</h3>
                                <button type="button" class="btn btn-outline btn-sm" data-modal-close>✕</button>
                            </div>
                            <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="form-group">
                                    <label class="form-label">Nom</label>
                                    <input type="text" name="name" class="form-control" value="{{ $product->name }}" required>
                                </div>
                                <div class="grid-2">
                                    <div class="form-group">
                                        <label class="form-label">Catégorie</label>
                                        <input type="text" name="category" class="form-control" value="{{ $product->category }}" required>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Marque</label>
                                        <input type="text" name="brand" class="form-control" value="{{ $product->brand }}">
                                    </div>
                                </div>
                                <div class="grid-3">
                                    <div class="form-group">
                                        <label class="form-label">Prix</label>
                                        <input type="number" name="price" class="form-control" value="{{ (float) $product->price }}" min="0" required>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Stock</label>
                                        <input type="number" name="stock" class="form-control" value="{{ $product->stock }}" min="0" required>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Garantie (mois)</label>
                                        <input type="number" name="warranty_months" class="form-control" value="{{ $product->warranty_months }}" min="0" required>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Description</label>
                                    <textarea name="short_description" rows="2" class="form-control" required>{{ $product->short_description }}</textarea>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Spécifications</label>
                                    <textarea name="specifications" rows="2" class="form-control">{{ $product->specifications }}</textarea>
                                </div>
                                <div class="grid-2">
                                    <div class="form-group">
                                        <label class="form-label">Nouvelle image (upload)</label>
                                        <input type="file" name="image_file" class="form-control" accept="image/*">
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">ou URL image</label>
                                        <input type="text" name="image_url" class="form-control" value="{{ $product->image_path }}">
                                    </div>
                                </div>
                                <div style="display:flex;gap:18px;margin-bottom:14px;">
                                    <label><input type="checkbox" name="is_featured" value="1" {{ $product->is_featured ? 'checked' : '' }}> Mis en avant</label>
                                    <label><input type="checkbox" name="is_active" value="1" {{ $product->is_active ? 'checked' : '' }}> Actif</label>
                                </div>
                                <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <tr><td colspan="6" style="text-align:center;color:var(--muted);">Aucun produit enregistré.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top:16px;">{{ $products->links() }}</div>
</div>
@endsection

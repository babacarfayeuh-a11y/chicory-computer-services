@extends('layouts.app')

@section('title', 'Chicory Computer Service — Vente, Réparations & Garantie')

@section('content')
@php
    $waDigits = preg_replace('/\D+/', '', (string) ($siteSettings->whatsapp_number ?? '221770000000'));
    $telHref = 'tel:' . preg_replace('/\s+/', '', (string) ($siteSettings->phone_call ?? '+221770000000'));
@endphp

<!-- Hero -->
<section class="hero">
    <div class="container hero-grid">
        <div>
            <span class="hero-badge">💻 CCS — CHICORY COMPUTER SERVICES</span>
            <h1>Vente, Réparations &amp; Garantie informatique en toute confiance.</h1>
            <p>
                Découvrez notre catalogue d'ordinateurs et composants garantis, planifiez un rendez-vous de réparation avec suivi automatique par notification, ou soumettez votre réclamation sous garantie en ligne.
            </p>
            <div class="hero-actions">
                <a href="{{ route('products.index') }}" class="btn btn-primary">Voir les produits</a>
                <a href="{{ route('repairs.create') }}" class="btn btn-outline">Prendre RDV Réparation</a>
                <a href="https://wa.me/{{ $waDigits }}" target="_blank" rel="noopener" class="btn btn-whatsapp">💬 Contacter sur WhatsApp</a>
                <a href="{{ $telHref }}" class="btn btn-outline">📞 Appeler</a>
            </div>
        </div>

        <div class="hero-panel">
            <div class="hero-logo-showcase">
                <img src="{{ asset('images/ccs-logo.jpg') }}" alt="CCS — Chicory Computer Services">
            </div>
            <div class="service-mini-list">
                <a href="{{ route('products.index') }}" class="service-mini-card">
                    <strong>1. Vente de matériel informatique</strong>
                    <span>PC portables, postes de bureau, SSD, accessoires — commande avec livraison ou retrait sur place.</span>
                </a>
                <a href="{{ route('repairs.create') }}" class="service-mini-card">
                    <strong>2. Atelier de réparations</strong>
                    <span>Diagnostic matériel &amp; logiciel, prise de rendez-vous en ligne et notification dès confirmation.</span>
                </a>
                <a href="{{ route('warranties.create') }}" class="service-mini-card">
                    <strong>3. Réclamation sous garantie</strong>
                    <span>Déclaration rapide avec photo de facture et validation de rendez-vous dans nos locaux.</span>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Produits mis en avant -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <div>
                <h2 class="section-title">Nos produits disponibles</h2>
                <p class="section-subtitle">Consultez les détails techniques librement. Connectez-vous pour passer commande.</p>
            </div>
            <a href="{{ route('products.index') }}" class="btn btn-outline">Tout le catalogue →</a>
        </div>

        <div class="grid-3">
            @forelse($featuredProducts as $product)
                <article class="product-card">
                    <div class="product-thumb">
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
                    </div>
                    <div class="product-body">
                        <span class="product-cat">{{ $product->category }}</span>
                        <h3 class="product-title">{{ $product->name }}</h3>
                        <p style="color:var(--muted);font-size:0.9rem;margin:0 0 10px;">
                            {{ \Illuminate\Support\Str::limit($product->short_description, 95) }}
                        </p>
                        <div class="product-price">{{ number_format((float) $product->price, 0, ',', ' ') }} FCFA</div>
                        <div class="product-footer">
                            <a href="{{ route('products.show', $product) }}" class="btn btn-outline btn-sm" style="flex:1;">Voir détail</a>
                            <a href="{{ route('orders.create', $product) }}" class="btn btn-primary btn-sm" style="flex:1;">Commander</a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="card">Aucun produit disponible pour le moment.</div>
            @endforelse
        </div>
    </div>
</section>

<!-- 3 Services détaillés -->
<section class="section" style="background:#ffffff;border-top:1px solid var(--border);border-bottom:1px solid var(--border);">
    <div class="container">
        <div class="section-header">
            <div>
                <h2 class="section-title">Comment fonctionnent nos services ?</h2>
                <p class="section-subtitle">Un parcours simple, sécurisé et suivi en temps réel depuis votre espace client.</p>
            </div>
        </div>

        <div class="grid-3">
            <div class="card">
                <span class="badge badge-info">Service 01 — Vente</span>
                <h3 style="margin:12px 0 8px;">Commande intelligente</h3>
                <p style="color:var(--muted);">Sélectionnez votre équipement, cliquez sur <strong>Commander</strong> : les informations du produit sont automatiquement renseignées. Choisissez la livraison ou le retrait sur place.</p>
                <a href="{{ route('products.index') }}" class="btn btn-outline btn-sm">Parcourir la boutique</a>
            </div>
            <div class="card">
                <span class="badge badge-pending">Service 02 — Réparations</span>
                <h3 style="margin:12px 0 8px;">Rendez-vous atelier</h3>
                <p style="color:var(--muted);">Indiquez la marque, le problème et la date de dépôt souhaitée. Dès validation par notre équipe, vous recevez automatiquement une notification personnalisée.</p>
                <a href="{{ route('repairs.create') }}" class="btn btn-outline btn-sm">Prendre rendez-vous</a>
            </div>
            <div class="card">
                <span class="badge badge-success">Service 03 — Garantie</span>
                <h3 style="margin:12px 0 8px;">Réclamation sous garantie</h3>
                <p style="color:var(--muted);">Renseignez les caractéristiques (Processeur, RAM, Disque, date de vente) et joignez la photo de votre facture pour obtenir un rendez-vous dans nos locaux.</p>
                <a href="{{ route('warranties.create') }}" class="btn btn-outline btn-sm">Déposer une réclamation</a>
            </div>
        </div>
    </div>
</section>

<!-- Localisation & Contact / Message client -->
<section class="section" id="localisation">
    <div class="container">
        <div class="grid-2">
            <div class="card">
                <h2 class="section-title" style="font-size:1.45rem;">📍 Localisation de l'entreprise</h2>
                <p style="color:var(--muted);margin-top:8px;">
                    Venez nous rencontrer directement dans nos locaux pour récupérer vos commandes, déposer vos appareils ou effectuer un suivi de garantie.
                </p>

                <div style="background:var(--surface-soft);padding:16px;border-radius:12px;border:1px solid var(--border);margin:16px 0;">
                    <p style="margin:0 0 8px;"><strong>Entreprise :</strong> {{ $siteSettings->company_name ?? 'Chicory Computer Services' }}</p>
                    <p style="margin:0 0 8px;"><strong>Localisation :</strong> {{ $siteSettings->address ?? 'En face Djolof Chicken Keur Massar' }}</p>
                    <p style="margin:0 0 8px;"><strong>Horaires :</strong> {{ $siteSettings->opening_hours ?? 'Lundi - Samedi : 08h30 - 19h00' }}</p>
                    <p style="margin:0;"><strong>Téléphone :</strong> <a href="{{ $telHref }}" style="color:var(--primary);font-weight:700;">{{ $siteSettings->phone_call ?? '+221 77 000 00 00' }}</a></p>
                </div>

                @if(!empty($siteSettings->maps_embed_url))
                    <div style="border-radius:12px;overflow:hidden;border:1px solid var(--border);margin-bottom:16px;">
                        <iframe
                            src="{{ $siteSettings->maps_embed_url }}"
                            width="100%"
                            height="220"
                            style="border:0;display:block;"
                            loading="lazy"
                            title="Carte de localisation Chicory Computer Service">
                        </iframe>
                    </div>
                @endif

                <div style="display:flex;flex-wrap:wrap;gap:10px;">
                    <a href="{{ $siteSettings->maps_directions_url ?? 'https://maps.google.com' }}" target="_blank" rel="noopener" class="btn btn-primary btn-sm">🧭 Ouvrir l'itinéraire</a>
                    <a href="{{ $telHref }}" class="btn btn-outline btn-sm">📞 Appeler maintenant</a>
                    <a href="https://wa.me/{{ $waDigits }}" target="_blank" rel="noopener" class="btn btn-whatsapp btn-sm">💬 WhatsApp</a>
                    <a href="{{ $siteSettings->tiktok_url ?? '#' }}" target="_blank" rel="noopener" class="btn btn-outline btn-sm">🎵 TikTok</a>
                    <a href="{{ $siteSettings->facebook_url ?? '#' }}" target="_blank" rel="noopener" class="btn btn-outline btn-sm">📘 Facebook</a>
                </div>
            </div>

            <div class="card" id="contact">
                <h2 class="section-title" style="font-size:1.45rem;">✉️ Envoyer un message au service client</h2>
                <p style="color:var(--muted);margin-top:8px;">Une question sur un ordinateur, une réparation ou une garantie ? Écrivez-nous ici.</p>

                <form action="{{ route('messages.store') }}" method="POST" style="margin-top:16px;">
                    @csrf
                    @guest
                        <div class="grid-2">
                            <div class="form-group">
                                <label class="form-label" for="sender_name">Votre nom complet</label>
                                <input type="text" id="sender_name" name="sender_name" class="form-control" value="{{ old('sender_name') }}" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="sender_email">Votre email</label>
                                <input type="email" id="sender_email" name="sender_email" class="form-control" value="{{ old('sender_email') }}" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="sender_phone">Téléphone (optionnel)</label>
                            <input type="text" id="sender_phone" name="sender_phone" class="form-control" value="{{ old('sender_phone') }}">
                        </div>
                    @else
                        <div class="alert alert-info">
                            Connecté(e) en tant que <strong>{{ auth()->user()->display_name }}</strong> ({{ auth()->user()->email }}). La réponse sera visible dans votre espace client.
                        </div>
                    @endguest

                    <div class="form-group">
                        <label class="form-label" for="subject">Sujet</label>
                        <input type="text" id="subject" name="subject" class="form-control" value="{{ old('subject') }}" placeholder="Ex : Disponibilité PC portable / Suivi réparation" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="message">Message</label>
                        <textarea id="message" name="message" rows="4" class="form-control" required>{{ old('message') }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Envoyer le message</button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection

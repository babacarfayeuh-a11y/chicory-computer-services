@extends('layouts.admin')

@section('title', 'Localisation & Paramètres — Super Admin')

@section('admin_content')
<div class="card">
    <h1 style="margin:0 0 6px;color:var(--navy);font-size:1.4rem;">📍 Localisation, Contact &amp; Réseaux Sociaux</h1>
    <p style="margin:0 0 18px;color:var(--muted);">Ces informations s'affichent automatiquement sur tout le site (entête, section localisation, boutons d'appel, WhatsApp, TikTok et Facebook).</p>

    <form action="{{ route('super-admin.settings.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="grid-2">
            <div class="form-group">
                <label class="form-label">Nom de l'entreprise</label>
                <input type="text" name="company_name" class="form-control" value="{{ old('company_name', $settings->company_name) }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Ville / Pays</label>
                <input type="text" name="city_country" class="form-control" value="{{ old('city_country', $settings->city_country) }}" required>
            </div>
        </div>

        <div class="grid-2">
            <div class="form-group">
                <label class="form-label">Adresse physique (Localisation)</label>
                <input type="text" name="address" class="form-control" value="{{ old('address', $settings->address) }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Horaires d'ouverture</label>
                <input type="text" name="opening_hours" class="form-control" value="{{ old('opening_hours', $settings->opening_hours) }}" required>
            </div>
        </div>

        <div class="grid-3">
            <div class="form-group">
                <label class="form-label">Téléphone (Appel direct)</label>
                <input type="text" name="phone_call" class="form-control" value="{{ old('phone_call', $settings->phone_call) }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Numéro WhatsApp (format international sans +)</label>
                <input type="text" name="whatsapp_number" class="form-control" value="{{ old('whatsapp_number', $settings->whatsapp_number) }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Email de contact</label>
                <input type="email" name="contact_email" class="form-control" value="{{ old('contact_email', $settings->contact_email) }}" required>
            </div>
        </div>

        <div class="grid-2">
            <div class="form-group">
                <label class="form-label">Lien TikTok</label>
                <input type="url" name="tiktok_url" class="form-control" value="{{ old('tiktok_url', $settings->tiktok_url) }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Lien Facebook</label>
                <input type="url" name="facebook_url" class="form-control" value="{{ old('facebook_url', $settings->facebook_url) }}" required>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Lien itinéraire Google Maps</label>
            <input type="url" name="maps_directions_url" class="form-control" value="{{ old('maps_directions_url', $settings->maps_directions_url) }}" required>
        </div>

        <div class="form-group">
            <label class="form-label">URL Embed Carte (iframe OpenStreetMap / Google Maps)</label>
            <input type="text" name="maps_embed_url" class="form-control" value="{{ old('maps_embed_url', $settings->maps_embed_url) }}">
        </div>

        <button type="submit" class="btn btn-primary">Enregistrer les paramètres</button>
    </form>
</div>
@endsection

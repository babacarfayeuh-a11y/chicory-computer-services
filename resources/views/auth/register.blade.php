@extends('layouts.app')

@section('title', 'Inscription — Chicory Computer Service')

@section('content')
<div class="container">
    <div class="auth-box">
        <div style="text-align:center;margin-bottom:14px;">
            <img src="{{ asset('images/ccs-logo.jpg') }}" alt="CCS Chicory Computer Services" style="max-height:95px;margin:0 auto;">
        </div>
        <h1 style="margin:0 0 6px;color:var(--navy);">Créer un compte client</h1>
        <p style="margin:0 0 20px;color:var(--muted);">Inscrivez-vous pour commander un produit, prendre rendez-vous de réparation ou déposer une réclamation garantie.</p>

        <a href="{{ route('auth.google') }}" class="btn btn-google">
            <svg width="18" height="18" viewBox="0 0 24 24"><path fill="#EA4335" d="M12 10.2v3.9h5.5c-.2 1.3-1.5 3.9-5.5 3.9-3.3 0-6-2.7-6-6s2.7-6 6-6c1.9 0 3.1.8 3.8 1.5l2.6-2.5C16.7 3.5 14.6 2.5 12 2.5 6.8 2.5 2.5 6.8 2.5 12s4.3 9.5 9.5 9.5c5.5 0 9.1-3.8 9.1-9.2 0-.6-.1-1.1-.2-1.6H12z"/></svg>
            <span>Continuer avec Google</span>
        </a>

        <div class="divider">ou inscrivez-vous avec votre email</div>

        <form action="{{ route('register.post') }}" method="POST">
            @csrf
            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label" for="nom">Nom</label>
                    <input type="text" id="nom" name="nom" class="form-control" value="{{ old('nom') }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="prenom">Prénom</label>
                    <input type="text" id="prenom" name="prenom" class="form-control" value="{{ old('prenom') }}" required>
                </div>
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label" for="telephone">Téléphone</label>
                    <input type="text" id="telephone" name="telephone" class="form-control" value="{{ old('telephone') }}" placeholder="+221 77 ..." required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="email">Email</label>
                    <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" required>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="adresse">Adresse</label>
                <input type="text" id="adresse" name="adresse" class="form-control" value="{{ old('adresse') }}" placeholder="Votre quartier, rue, ville" required>
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label" for="password">Mot de passe</label>
                    <input type="password" id="password" name="password" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="password_confirmation">Confirmer le mot de passe</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
                </div>
            </div>

            <button type="submit" class="btn btn-primary" style="width:100%;margin-top:6px;">Créer mon compte</button>
        </form>

        <p style="text-align:center;margin:18px 0 0;color:var(--muted);font-size:0.9rem;">
            Déjà inscrit(e) ? <a href="{{ route('login') }}" style="color:var(--primary);font-weight:700;">Se connecter</a>
        </p>
    </div>
</div>
@endsection

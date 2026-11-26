@extends('layouts.app')

@section('title', 'Rendez-vous pour Réparations — Chicory Computer Service')

@section('content')
<section class="section">
    <div class="container" style="max-width:780px;">
        <div class="card">
            <span class="badge badge-pending">Service Atelier</span>
            <h1 style="margin:10px 0 6px;color:var(--navy);">Prendre rendez-vous pour réparations</h1>
            <p style="margin:0 0 22px;color:var(--muted);">
                Connecté(e) en tant que <strong>{{ $user->display_name }}</strong>. Dès que notre équipe confirmera votre demande, vous recevrez automatiquement une notification vous invitant à passer dans nos locaux.
            </p>

            <form action="{{ route('repairs.store') }}" method="POST">
                @csrf
                <div class="grid-2">
                    <div class="form-group">
                        <label class="form-label" for="machine_brand">Marque de la machine</label>
                        <input type="text" id="machine_brand" name="machine_brand" class="form-control" value="{{ old('machine_brand') }}" placeholder="Ex : HP, Dell, Lenovo, Apple, Asus..." required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="drop_off_date">Date de dépôt de réparations</label>
                        <input type="date" id="drop_off_date" name="drop_off_date" class="form-control" min="{{ now()->toDateString() }}" value="{{ old('drop_off_date', now()->toDateString()) }}" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="problem_title">Problème de la machine</label>
                    <input type="text" id="problem_title" name="problem_title" class="form-control" value="{{ old('problem_title') }}" placeholder="Ex : Écran noir, surchauffe, batterie ne charge plus, lenteur..." required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="problem_description">Description du problème à réparer</label>
                    <textarea id="problem_description" name="problem_description" rows="5" class="form-control" placeholder="Décrivez précisément les symptômes constatés, depuis quand ils apparaissent..." required>{{ old('problem_description') }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary">Envoyer la demande de rendez-vous</button>
            </form>
        </div>
    </div>
</section>
@endsection

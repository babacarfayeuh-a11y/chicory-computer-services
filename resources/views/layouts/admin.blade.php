@extends('layouts.app')

@section('content')
<div class="container">
    <div class="admin-shell">
        <aside class="admin-sidebar">
            <h3>Espace Admin</h3>
            <nav class="admin-nav">
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">📊 Vue d'ensemble</a>
                <a href="{{ route('admin.visitors') }}" class="{{ request()->routeIs('admin.visitors') ? 'active' : '' }}">👁️ Table des visiteurs</a>
                <a href="{{ route('admin.users') }}" class="{{ request()->routeIs('admin.users') ? 'active' : '' }}">👥 Table des utilisateurs</a>
                <a href="{{ route('admin.orders') }}" class="{{ request()->routeIs('admin.orders') ? 'active' : '' }}">🛒 Commandes (Vente)</a>
                <a href="{{ route('admin.repairs') }}" class="{{ request()->routeIs('admin.repairs') ? 'active' : '' }}">🔧 Rendez-vous Réparation</a>
                <a href="{{ route('admin.warranties') }}" class="{{ request()->routeIs('admin.warranties') ? 'active' : '' }}">🛡️ Réclamations Garantie</a>
                <a href="{{ route('admin.products') }}" class="{{ request()->routeIs('admin.products') ? 'active' : '' }}">💻 Gestion Produits</a>
                <a href="{{ route('admin.messages') }}" class="{{ request()->routeIs('admin.messages') ? 'active' : '' }}">✉️ Messages Clients</a>
            </nav>

            @if(auth()->user()->isSuperAdmin())
                <h3 style="margin-top:22px;">Super Admin</h3>
                <nav class="admin-nav">
                    <a href="{{ route('super-admin.dashboard') }}" class="{{ request()->routeIs('super-admin.dashboard') ? 'active' : '' }}">👑 Contrôle Total</a>
                    <a href="{{ route('super-admin.admins') }}" class="{{ request()->routeIs('super-admin.admins') ? 'active' : '' }}">🔑 Comptes Admins</a>
                    <a href="{{ route('super-admin.settings') }}" class="{{ request()->routeIs('super-admin.settings') ? 'active' : '' }}">📍 Localisation &amp; Infos</a>
                </nav>
            @endif
        </aside>

        <section>
            @yield('admin_content')
        </section>
    </div>
</div>
@endsection

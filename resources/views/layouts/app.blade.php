@php
    $waDigits = preg_replace('/\D+/', '', (string) ($siteSettings->whatsapp_number ?? '221770000000'));
    $telHref = 'tel:' . preg_replace('/\s+/', '', (string) ($siteSettings->phone_call ?? '+221770000000'));
@endphp
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#1557c0">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="CCS">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('icons/icon-180.png') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('icons/icon-192.png') }}">
    <title>@yield('title', 'Chicory Computer Service — Vente, Réparation & Garantie')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <!-- Topbar localisation, contact direct & réseaux sociaux -->
    <div class="topbar">
        <div class="container topbar-inner">
            <div class="topbar-left">
                <a href="{{ route('home') }}#localisation" class="topbar-pill" title="Voir notre localisation">
                    <span>📍</span>
                    <span>{{ $siteSettings->address ?? 'En face Djolof Chicken Keur Massar' }}</span>
                </a>
                <span class="topbar-pill">🕒 {{ $siteSettings->opening_hours ?? 'Lun - Sam : 9h30 - 19h00' }}</span>
            </div>
            <div class="topbar-right">
                <a href="{{ $telHref }}" class="topbar-pill" title="Appeler directement">
                    <span>📞</span>
                    <strong>{{ $siteSettings->phone_call ?? '+221 77 545 05 32' }}</strong>
                </a>
                <a href="https://wa.me/{{ $waDigits }}" target="_blank" rel="noopener" class="topbar-pill" title="Contacter sur WhatsApp">
                    <span>💬</span>
                    <span>WhatsApp Direct</span>
                </a>
                <div class="social-links" aria-label="Réseaux sociaux">
                    <a href="{{ $siteSettings->tiktok_url ?? 'https://www.tiktok.com' }}" target="_blank" rel="noopener" class="social-icon tiktok" title="TikTok Chicory Computer Service" aria-label="TikTok">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-2.88 2.5 2.89 2.89 0 0 1-2.89-2.89 2.89 2.89 0 0 1 2.89-2.89c.28 0 .54.04.79.1v-3.5a6.37 6.37 0 0 0-.79-.05A6.34 6.34 0 0 0 3.15 15a6.34 6.34 0 0 0 6.34 6.34 6.34 6.34 0 0 0 6.34-6.34V8.8a8.28 8.28 0 0 0 4.76 1.5v-3.4a4.85 4.85 0 0 1-1-.21z"/></svg>
                    </a>
                    <a href="{{ $siteSettings->facebook_url ?? 'https://www.facebook.com' }}" target="_blank" rel="noopener" class="social-icon facebook" title="Facebook Chicory Computer Service" aria-label="Facebook">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5z"/></svg>
                    </a>
                    <a href="https://wa.me/{{ $waDigits }}" target="_blank" rel="noopener" class="social-icon whatsapp" title="WhatsApp Chicory Computer Service" aria-label="WhatsApp">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M20.52 3.48A11.86 11.86 0 0 0 12.06 0C5.49 0 .16 5.33.16 11.9c0 2.1.55 4.15 1.59 5.95L0 24l6.33-1.66a11.86 11.86 0 0 0 5.73 1.46h.01c6.57 0 11.9-5.33 11.9-11.9 0-3.18-1.24-6.17-3.45-8.42zM12.07 21.8h-.01a9.86 9.86 0 0 1-5.03-1.38l-.36-.21-3.76.98 1-3.66-.24-.37a9.87 9.87 0 0 1-1.51-5.26c0-5.45 4.44-9.89 9.9-9.89 2.64 0 5.13 1.03 7 2.9a9.83 9.83 0 0 1 2.9 7c0 5.45-4.44 9.89-9.89 9.89zm5.42-7.4c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.95 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.08-.8.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.07 2.88 1.22 3.08.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.22 1.36.19 1.87.12.57-.09 1.76-.72 2.01-1.41.25-.7.25-1.3.17-1.42-.07-.12-.27-.2-.57-.35z"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Navigation principale -->
    <header class="navbar">
        <div class="container navbar-inner">
            <a href="{{ route('home') }}" class="brand">
                <img src="{{ asset('images/ccs-logo.jpg') }}" alt="CCS Chicory Computer Services" class="brand-logo">
                <div>
                    <span>CCS</span>
                    <span class="brand-sub">Chicory Computer Services</span>
                </div>
            </a>

            <button type="button" class="mobile-toggle" id="mobileNavToggle">☰ Menu</button>

            <nav class="nav-links" id="mainNavLinks">
                <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Accueil</a>
                <a href="{{ route('products.index') }}" class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}">Vente &amp; Produits</a>
                <a href="{{ route('repairs.create') }}" class="nav-link {{ request()->routeIs('repairs.*') ? 'active' : '' }}">Réparations</a>
                <a href="{{ route('warranties.create') }}" class="nav-link {{ request()->routeIs('warranties.*') ? 'active' : '' }}">Réclamation Garantie</a>
                <a href="{{ route('home') }}#localisation" class="nav-link">Localisation &amp; Contact</a>
                @auth
                    <a href="{{ route('client.dashboard') }}" class="nav-link {{ request()->routeIs('client.dashboard') ? 'active' : '' }}">Mon Espace</a>
                    @if(auth()->user()->isStaff())
                        <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}">Admin</a>
                    @endif
                    @if(auth()->user()->isSuperAdmin())
                        <a href="{{ route('super-admin.dashboard') }}" class="nav-link {{ request()->routeIs('super-admin.*') ? 'active' : '' }}">Super Admin</a>
                    @endif
                @endauth
            </nav>

            <div class="nav-actions">
                @auth
                    <div class="notif-wrapper">
                        <button type="button" class="notif-btn" id="notifBellToggle" title="Mes notifications">
                            <span>🔔</span>
                            @if($unreadNotificationsCount > 0)
                                <span class="notif-badge">{{ $unreadNotificationsCount }}</span>
                            @endif
                        </button>
                        <div class="notif-dropdown" id="notifDropdown">
                            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
                                <strong>Notifications ({{ $unreadNotificationsCount }} non lue(s))</strong>
                                <a href="{{ route('client.dashboard') }}" style="color:var(--primary);font-size:0.82rem;font-weight:600;">Tout voir</a>
                            </div>
                            @forelse($headerNotifications as $notif)
                                <div class="notif-item {{ $notif->is_read ? '' : 'unread' }}">
                                    <strong>{{ $notif->title }}</strong>
                                    <div style="color:#475569;margin-top:3px;">{{ $notif->message }}</div>
                                    <div style="color:#94a3b8;font-size:0.75rem;margin-top:4px;">{{ $notif->created_at->diffForHumans() }}</div>
                                </div>
                            @empty
                                <p style="color:var(--muted);font-size:0.85rem;margin:8px 0;">Aucune notification pour le moment.</p>
                            @endforelse
                        </div>
                    </div>

                    <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                        @csrf
                        <button type="submit" class="btn btn-outline btn-sm">Déconnexion</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline btn-sm">Se connecter</a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Inscription</a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Alertes globales -->
    @if(session('success') || session('warning') || $errors->any())
        <div class="container" style="padding-top:20px;">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('warning'))
                <div class="alert alert-warning">{{ session('warning') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Veuillez vérifier les informations saisies :</strong>
                    <ul style="margin:6px 0 0 18px;padding:0;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    @endif

    <main>
        @yield('content')
    </main>

    <!-- Boutons flottants Appel & WhatsApp -->
    <div class="floating-contact">
        <a href="{{ $telHref }}" class="float-btn call" title="Appeler Chicory Computer Service">📞</a>
        <a href="https://wa.me/{{ $waDigits }}" target="_blank" rel="noopener" class="float-btn wa" title="Discuter sur WhatsApp">💬</a>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="grid-3">
                <div>
                    <h4>{{ $siteSettings->company_name ?? 'Chicory Computer Service' }}</h4>
                    <p>Votre partenaire informatique de confiance : vente de matériels performants, atelier de réparation certifié et suivi rapide des réclamations sous garantie.</p>
                </div>
                <div>
                    <h4>Nos 3 Services</h4>
                    <ul style="list-style:none;padding:0;margin:0;display:grid;gap:6px;">
                        <li><a href="{{ route('products.index') }}">• Vente de matériel informatique</a></li>
                        <li><a href="{{ route('repairs.create') }}">• Rendez-vous de réparations</a></li>
                        <li><a href="{{ route('warranties.create') }}">• Service de réclamation garantie</a></li>
                    </ul>
                </div>
                <div>
                    <h4>Localisation &amp; Réseaux</h4>
                    <p style="margin:0 0 8px;">📍 {{ $siteSettings->address ?? 'En face Djolof Chicken Keur Massar' }}</p>
                    <p style="margin:0 0 12px;">📞 <a href="{{ $telHref }}">{{ $siteSettings->phone_call ?? '+221 77 000 00 00' }}</a></p>
                    <div class="social-links">
                        <a href="{{ $siteSettings->tiktok_url ?? '#' }}" target="_blank" rel="noopener" class="social-icon tiktok" title="TikTok">TT</a>
                        <a href="{{ $siteSettings->facebook_url ?? '#' }}" target="_blank" rel="noopener" class="social-icon facebook" title="Facebook">FB</a>
                        <a href="https://wa.me/{{ $waDigits }}" target="_blank" rel="noopener" class="social-icon whatsapp" title="WhatsApp">WA</a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <span>&copy; {{ date('Y') }} {{ $siteSettings->company_name ?? 'Chicory Computer Service' }}. Tous droits réservés.</span>
                <span>Vente • Réparations • Garantie</span>
            </div>
        </div>
    </footer>

    <!-- Bannière installation application mobile (Android / iOS) -->
    <div id="pwaInstallBanner" class="pwa-install-banner" hidden>
        <div class="pwa-install-info">
            <img src="{{ asset('icons/icon-192.png') }}" alt="CCS" class="pwa-install-icon">
            <div>
                <strong>Installer l'application CCS</strong>
                <div id="pwaInstallText" class="pwa-install-sub">Accès rapide comme une app Android &amp; iPhone</div>
            </div>
        </div>
        <div class="pwa-install-actions">
            <button type="button" id="pwaInstallBtn" class="btn btn-primary btn-sm">Installer</button>
            <button type="button" id="pwaDismissBtn" class="pwa-dismiss-btn" aria-label="Fermer">✕</button>
        </div>
    </div>

    <!-- Barre de navigation type application mobile (Android / iOS) -->
    <nav class="mobile-app-bar" aria-label="Navigation mobile">
        <a href="{{ route('home') }}" class="mobile-tab {{ request()->routeIs('home') ? 'active' : '' }}">
            <span class="mobile-tab-ico">🏠</span>
            <span>Accueil</span>
        </a>
        <a href="{{ route('products.index') }}" class="mobile-tab {{ request()->routeIs('products.*') ? 'active' : '' }}">
            <span class="mobile-tab-ico">🛒</span>
            <span>Produits</span>
        </a>
        <a href="{{ route('repairs.create') }}" class="mobile-tab {{ request()->routeIs('repairs.*') ? 'active' : '' }}">
            <span class="mobile-tab-ico">🔧</span>
            <span>Réparer</span>
        </a>
        <a href="{{ route('warranties.create') }}" class="mobile-tab {{ request()->routeIs('warranties.*') ? 'active' : '' }}">
            <span class="mobile-tab-ico">🛡️</span>
            <span>Garantie</span>
        </a>
        @auth
            <a href="{{ auth()->user()->isStaff() ? route('admin.dashboard') : route('client.dashboard') }}" class="mobile-tab {{ request()->routeIs('client.*', 'admin.*', 'super-admin.*') ? 'active' : '' }}">
                <span class="mobile-tab-ico">👤</span>
                <span>{{ auth()->user()->isStaff() ? 'Admin' : 'Espace' }}</span>
            </a>
        @else
            <a href="{{ route('login') }}" class="mobile-tab {{ request()->routeIs('login', 'register') ? 'active' : '' }}">
                <span class="mobile-tab-ico">👤</span>
                <span>Compte</span>
            </a>
        @endauth
    </nav>

    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>

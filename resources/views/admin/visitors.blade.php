@extends('layouts.admin')

@section('title', 'Table des visiteurs — Admin')

@section('admin_content')
<div class="card">
    <h1 style="margin:0 0 6px;color:var(--navy);font-size:1.4rem;">👁️ Table des visiteurs</h1>
    <p style="margin:0 0 18px;color:var(--muted);">Historique des visites sur la plateforme Chicory Computer Service.</p>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Adresse IP</th>
                    <th>Utilisateur</th>
                    <th>Page visitée</th>
                    <th>Navigateur (User Agent)</th>
                    <th>Date &amp; Heure</th>
                </tr>
            </thead>
            <tbody>
                @forelse($visitors as $visitor)
                    <tr>
                        <td>{{ $visitor->id }}</td>
                        <td><code>{{ $visitor->ip_address }}</code></td>
                        <td>
                            @if($visitor->user)
                                <strong>{{ $visitor->user->display_name }}</strong>
                                <div style="font-size:0.78rem;color:var(--muted);">{{ $visitor->user->email }}</div>
                            @else
                                <span class="badge badge-neutral">Visiteur anonyme</span>
                            @endif
                        </td>
                        <td><code>{{ $visitor->page_url }}</code></td>
                        <td style="max-width:280px;word-break:break-word;font-size:0.8rem;color:var(--muted);">{{ $visitor->user_agent }}</td>
                        <td>{{ $visitor->visited_at->format('d/m/Y H:i:s') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="text-align:center;color:var(--muted);">Aucun visiteur enregistré.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top:16px;">{{ $visitors->links() }}</div>
</div>
@endsection

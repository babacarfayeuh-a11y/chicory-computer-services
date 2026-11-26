@extends('layouts.admin')

@section('title', 'Messages clients — Admin')

@section('admin_content')
<div class="card">
    <h1 style="margin:0 0 6px;color:var(--navy);font-size:1.4rem;">✉️ Messages des clients</h1>
    <p style="margin:0 0 18px;color:var(--muted);">Consultez les messages reçus et répondez directement aux clients (toutes les réponses sont visibles par le Super Admin).</p>

    @forelse($messages as $msg)
        <div style="border:1px solid var(--border);border-radius:12px;padding:16px;margin-bottom:14px;">
            <div style="display:flex;flex-wrap:wrap;justify-content:space-between;gap:10px;margin-bottom:8px;">
                <div>
                    <strong>{{ $msg->subject }}</strong>
                    <div style="font-size:0.84rem;color:var(--muted);">
                        De : <strong>{{ $msg->sender_name }}</strong> ({{ $msg->sender_email }}@if($msg->sender_phone) • {{ $msg->sender_phone }}@endif)
                        • {{ $msg->created_at->format('d/m/Y H:i') }}
                    </div>
                </div>
                <span class="badge {{ $msg->status === 'replied' ? 'badge-success' : 'badge-pending' }}">
                    {{ $msg->status === 'replied' ? 'Répondu' : 'En attente' }}
                </span>
            </div>

            <p style="margin:0 0 12px;background:var(--surface-soft);padding:12px;border-radius:8px;">{{ $msg->message }}</p>

            @if($msg->admin_reply)
                <div style="background:#ecfdf5;border-left:3px solid var(--success);padding:10px 12px;border-radius:8px;margin-bottom:10px;">
                    <strong>Réponse de {{ $msg->replier?->display_name ?? 'Admin' }} ({{ $msg->replied_at?->format('d/m/Y H:i') }}) :</strong>
                    <p style="margin:4px 0 0;">{{ $msg->admin_reply }}</p>
                </div>
            @endif

            <form action="{{ route('admin.messages.reply', $msg) }}" method="POST" style="display:flex;gap:8px;flex-wrap:wrap;">
                @csrf
                <input type="text" name="admin_reply" class="form-control" style="flex:1;min-width:240px;" placeholder="Écrire ou mettre à jour la réponse..." value="{{ $msg->admin_reply }}" required>
                <button type="submit" class="btn btn-primary btn-sm">Envoyer la réponse</button>
            </form>
        </div>
    @empty
        <p style="color:var(--muted);">Aucun message client reçu.</p>
    @endforelse

    <div style="margin-top:16px;">{{ $messages->links() }}</div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Service de Réclamation Garantie — Chicory Computer Service')

@section('content')
<section class="section">
    <div class="container" style="max-width:820px;">
        <div class="card">
            <span class="badge badge-success">Garantie Matériel</span>
            <h1 style="margin:10px 0 6px;color:var(--navy);">Service de réclamation en cas de garantie</h1>
            <p style="margin:0 0 22px;color:var(--muted);">
                Veuillez renseigner les informations exactes de votre machine et joindre une photo lisible de la facture d'achat. Vous recevrez une notification de rendez-vous dans nos locaux (ou une réponse en cas de dossier non conforme).
            </p>

            <form action="{{ route('warranties.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="grid-2">
                    <div class="form-group">
                        <label class="form-label" for="machine_brand">Marque de la machine</label>
                        <input type="text" id="machine_brand" name="machine_brand" class="form-control" value="{{ old('machine_brand') }}" placeholder="Ex : HP EliteBook, Dell Latitude..." required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="processor">Processeur</label>
                        <input type="text" id="processor" name="processor" class="form-control" value="{{ old('processor') }}" placeholder="Ex : Intel Core i7-1255U / Ryzen 5" required>
                    </div>
                </div>

                <div class="grid-3">
                    <div class="form-group">
                        <label class="form-label" for="ram">RAM</label>
                        <input type="text" id="ram" name="ram" class="form-control" value="{{ old('ram') }}" placeholder="Ex : 16 Go DDR5" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="storage_disk">Disque</label>
                        <input type="text" id="storage_disk" name="storage_disk" class="form-control" value="{{ old('storage_disk') }}" placeholder="Ex : SSD 512 Go NVMe" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="sale_date">Date de vente</label>
                        <input type="date" id="sale_date" name="sale_date" class="form-control" max="{{ now()->toDateString() }}" value="{{ old('sale_date') }}" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="invoice_photo">Photo de la facture (JPG, PNG, WEBP ou PDF — max 5 Mo)</label>
                    <input type="file" id="invoice_photo" name="invoice_photo" class="form-control" accept=".jpg,.jpeg,.png,.webp,.pdf" required>
                    <div id="invoicePreview"></div>
                </div>

                <button type="submit" class="btn btn-primary">Soumettre la réclamation garantie</button>
            </form>
        </div>
    </div>
</section>
@endsection

@extends('admin.layouts.app')

@section('title', 'Paramètres du Site')

@section('content')
<div class="card stat-card">
    <div class="card-header bg-white border-0 pt-3 pb-0">
        <h5 class="fw-bold mb-0">Paramètres Généraux</h5>
    </div>
    <div class="card-body p-4">
        <form action="{{ route('admin.settings.update') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Numéro de téléphone</label>
                    <input type="text" name="phone" class="form-control" value="{{ \App\Models\Setting::get('phone', '+223 83 68 03 19') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Numéro WhatsApp (sans +)</label>
                    <input type="text" name="whatsapp" class="form-control" value="{{ \App\Models\Setting::get('whatsapp', '22352229523') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Adresse Email</label>
                    <input type="email" name="email" class="form-control" value="{{ \App\Models\Setting::get('email', 'contact@univers-ds.ml') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Adresse physique</label>
                    <input type="text" name="address" class="form-control" value="{{ \App\Models\Setting::get('address', 'Bamako, Mali') }}">
                </div>
                <div class="col-12 mt-4">
                    <button type="submit" class="btn btn-brand-green px-4 py-2">Enregistrer les modifications</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
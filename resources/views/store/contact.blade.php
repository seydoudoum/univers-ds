
@extends('layouts.store')

@section('title', 'Contact — Univers DS')

@section('meta_description', 'Contactez l’équipe Univers DS pour toute question ou demande d’information.')

@section('content')
<section class="py-5 bg-light">
    <div class="container py-4">
        <div class="text-center mb-5">
            <span class="badge bg-success-subtle text-success mb-3">NOUS CONTACTER</span>
            <h1 class="fw-bold display-5">Parlons de votre projet</h1>
            <p class="text-secondary mx-auto" style="max-width: 650px;">
                Une question, une demande d'information ou besoin d'assistance ?
                Notre équipe est à votre écoute.
            </p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4 p-md-5">

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <strong>Veuillez corriger les erreurs suivantes :</strong>
                                <ul class="mb-0 mt-2">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('contact.store') }}">
                            @csrf

                            <div style="position:absolute;left:-9999px;" aria-hidden="true">
                                <label for="website">Ne pas remplir ce champ</label>
                                <input type="text" name="website" id="website"
                                    tabindex="-1" autocomplete="off">
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="name" class="form-label fw-semibold">
                                        Nom complet *
                                    </label>
                                    <input type="text" name="name" id="name"
                                        class="form-control form-control-lg"
                                        value="{{ old('name') }}" maxlength="120"
                                        autocomplete="name" required>
                                </div>

                                <div class="col-md-6">
                                    <label for="email" class="form-label fw-semibold">
                                        Adresse e-mail *
                                    </label>
                                    <input type="email" name="email" id="email"
                                        class="form-control form-control-lg"
                                        value="{{ old('email') }}" maxlength="255"
                                        autocomplete="email" required>
                                </div>

                                <div class="col-md-6">
                                    <label for="phone" class="form-label fw-semibold">
                                        Téléphone
                                    </label>
                                    <input type="tel" name="phone" id="phone"
                                        class="form-control form-control-lg"
                                        value="{{ old('phone') }}" maxlength="30"
                                        autocomplete="tel">
                                </div>

                                <div class="col-md-6">
                                    <label for="subject" class="form-label fw-semibold">
                                        Sujet *
                                    </label>
                                    <input type="text" name="subject" id="subject"
                                        class="form-control form-control-lg"
                                        value="{{ old('subject') }}" maxlength="150"
                                        required>
                                </div>

                                <div class="col-12">
                                    <label for="message" class="form-label fw-semibold">
                                        Votre message *
                                    </label>
                                    <textarea name="message" id="message"
                                        class="form-control" rows="6"
                                        minlength="10" maxlength="5000"
                                        required>{{ old('message') }}</textarea>
                                </div>

                                <div class="col-12">
                                    <button type="submit"
                                        class="btn btn-success btn-lg rounded-pill px-5">
                                        <i class="bi bi-send me-2"></i>
                                        Envoyer le message
                                    </button>
                                </div>

                                <div class="col-12">
                                    <small class="text-secondary">
                                        * Champs obligatoires. Vos informations sont
                                        utilisées pour répondre à votre demande.
                                    </small>
                                </div>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

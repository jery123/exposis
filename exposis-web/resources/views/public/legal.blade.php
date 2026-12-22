@extends('layouts.public')
@section('title', __('Mentions légales | EXPOSIS'))
@section('description', __('Mentions légales et données personnelles d’EXPOSIS.'))
@section('content')
    <section class="portal">
        <div class="portal__inner">
            <header class="portal__heading"><span class="portal__eyebrow">EXPOSIS</span><h1>{{ __('Mentions légales.') }}</h1></header>
            <section class="portal__card">
                <ul>
                    <li><strong>{{ __('Forme juridique :') }}</strong> [{{ __('À compléter') }}]</li>
                    <li><strong>{{ __('Adresse du siège :') }}</strong> [{{ __('À compléter') }}]</li>
                    <li><strong>{{ __('Directeur de la publication :') }}</strong> [{{ __('À compléter') }}]</li>
                    <li><strong>{{ __('N° d’enregistrement :') }}</strong> [{{ __('À compléter') }}]</li>
                    <li><strong>{{ __('Contact :') }}</strong> <a class="portal__link" href="mailto:contact-lab@exposis.net">contact-lab@exposis.net</a></li>
                    <li><strong>{{ __('Données personnelles :') }}</strong> {{ __('les données servent uniquement à traiter votre demande, conformément à la loi ivoirienne n° 2013-450 et sous le contrôle de l’ARTCI. Durée de conservation : [À compléter]. Droits d’accès, de rectification et d’opposition : [À compléter].') }}</li>
                    <li><strong>{{ __('Propriété intellectuelle :') }}</strong> {{ __('Soumettre un projet ne transfère aucun droit.') }}</li>
                </ul>
            </section>
        </div>
    </section>
@endsection

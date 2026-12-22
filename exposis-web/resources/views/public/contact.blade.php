@extends('layouts.public')
@section('title', __('Contacter EXPOSIS | Recherche et innovation numérique'))
@section('description', __('Contactez le laboratoire EXPOSIS en Côte d’Ivoire pour échanger sur un projet, une étude de faisabilité ou une collaboration de recherche.'))
@section('content')
    <section class="portal">
        <div class="portal__inner">
            <header class="portal__heading"><span class="portal__eyebrow">{{ __('EXPOSIS · Contact') }}</span><h1>{{ __('Parlons de votre idée.') }}</h1><p>{{ __('Soumettre un projet ne transfère aucun droit. Un accord ou un NDA précède tout travail approfondi.') }}</p></header>
            <div class="portal__grid">
                <section class="portal__card"><h2>{{ __('Soumettre un projet') }}</h2><p>{{ __('Créez un compte pour déposer votre projet et suivre son évaluation de faisabilité.') }}</p><a class="portal__button portal__button--accent" href="{{ route('public.submissions.create') }}">{{ __('Soumettre un projet') }}</a></section>
                <section class="portal__card"><h2>{{ __('Coordonnées') }}</h2><p><a class="portal__link" href="mailto:contact-lab@exposis.net">contact-lab@exposis.net</a></p><p>{{ __('Côte d’Ivoire') }}</p></section>
            </div>
        </div>
    </section>
@endsection

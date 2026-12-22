@extends('layouts.public')
@section('title', __('Recherche, expérimentation et projets numériques | EXPOSIS'))
@section('description', __('Explorez les domaines d’EXPOSIS : recherche appliquée, étude de faisabilité, prototypage et formation numérique en Côte d’Ivoire.'))
@section('content')
    <section class="portal">
        <div class="portal__inner">
            <header class="portal__heading"><span class="portal__eyebrow">{{ __('EXPOSIS · Services') }}</span><h1>{{ __('De l’idée au prototype.') }}</h1><p>{{ __('Quatre façons de travailler avec le laboratoire.') }}</p></header>
            <div class="portal__grid">
                <article class="portal__card"><h2>{{ __('Étude de faisabilité') }}</h2><p>{{ __('Évaluer les contraintes techniques, les risques et les pistes de mise en œuvre.') }}</p></article>
                <article class="portal__card"><h2>{{ __('Prototype MVP') }}</h2><p>{{ __('Construire et tester une première version utile de votre solution.') }}</p></article>
                <article class="portal__card"><h2>{{ __('Collaboration de recherche') }}</h2><p>{{ __('Explorer une question avec une démarche expérimentale et documentée.') }}</p></article>
                <article class="portal__card"><h2>{{ __('Formation') }}</h2><p>{{ __('Développer les compétences numériques par la pratique et le partage.') }}</p></article>
            </div>
            <section class="portal__card" style="margin-top:1rem">
                <h2>{{ __('Comment ça marche') }}</h2>
                <ol><li>{{ __('Vous décrivez votre idée.') }}</li><li>{{ __('Nous évaluons sa faisabilité.') }}</li><li>{{ __('Nous construisons un prototype.') }}</li><li>{{ __('Nous partageons les résultats.') }}</li></ol>
                <p>{{ __('Soumettre un projet ne transfère aucun droit. Un accord ou un NDA précède tout travail approfondi.') }}</p>
                <h2>{{ __('Questions fréquentes') }}</h2>
                <details><summary>{{ __('Est-ce que je perds des droits sur mon idée ?') }}</summary><p>{{ __('Non. Soumettre un projet ne transfère aucun droit de propriété intellectuelle.') }}</p></details>
                <details><summary>{{ __('Y a-t-il un accord de confidentialité ?') }}</summary><p>{{ __('Oui. Un accord ou un NDA précède tout travail approfondi. Vous pouvez aussi indiquer que votre projet est confidentiel.') }}</p></details>
                <details><summary>{{ __('Quels types de projets acceptez-vous ?') }}</summary><p>{{ __('Études de faisabilité, prototypes MVP et collaborations de recherche en cybersécurité, intelligence artificielle, logiciel et open source, réseaux, cloud et edge, et formation.') }}</p></details>
                <details><summary>{{ __('Que se passe-t-il après ma demande ?') }}</summary><p>{{ __('Nous la lisons et vous répondons par e-mail. Précisez votre délai et votre budget indicatif : cela nous aide à cadrer la suite.') }}</p></details>
                <a class="portal__button portal__button--accent" href="{{ route('public.submissions.create') }}">{{ __('Soumettre un projet') }}</a>
            </section>
        </div>
    </section>
@endsection

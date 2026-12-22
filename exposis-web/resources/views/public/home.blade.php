@extends('layouts.public')
@section('title', __('Laboratoire d’innovation numérique en Côte d’Ivoire | EXPOSIS'))
@section('description', __('EXPOSIS est un laboratoire indépendant de recherche appliquée et d’innovation numérique en Côte d’Ivoire. Nous expérimentons et partageons des solutions utiles.'))
@section('content')
    <section class="hero">
        <div class="hero-grid">
            <div class="hero-copy">
                <p class="eyebrow"><span class="status-dot"></span> {{ __('Laboratoire indépendant · Côte d’Ivoire') }}</p>
                <h1>{{ __('Les idées ne changent rien.') }} <em>{{ __('Ce qu’on en fait, si.') }}</em></h1>
                <p class="hero-intro">{{ __('EXPOSIS est un laboratoire indépendant de recherche appliquée, d’expérimentation et d’innovation numérique en Côte d’Ivoire. Nous réunissons des talents autour de projets utiles.') }}</p>
                <div class="hero-actions">
                    <a class="button button-orange" href="{{ route('public.submissions.create') }}">{{ __('Soumettre un projet') }} <span aria-hidden="true">↗</span></a>
                    <a class="button button-outline" href="{{ route('public.projects.index') }}">{{ __('Découvrir les projets') }} <span aria-hidden="true">↓</span></a>
                </div>
                <div class="hero-caption"><span class="caption-line"></span><span>{{ __('La recherche prend vie quand elle se partage.') }}</span></div>
            </div>
            <div class="hero-art" role="img" aria-label="{{ __('Les étapes d’un projet EXPOSIS') }}">
                <div class="art-orbit orbit-one"></div>
                <div class="art-orbit orbit-two"></div>
                <div class="art-center"><span class="art-mark">E.</span><span>{{ __('une idée') }}<br>{{ __('en mouvement') }}</span></div>
                <div class="orbit-note note-one"><span>01</span> {{ __('Imaginer') }}</div>
                <div class="orbit-note note-two"><span>02</span> {{ __('Explorer') }}</div>
                <div class="orbit-note note-three"><span>03</span> {{ __('Prototyper') }}</div>
                <div class="orbit-note note-four"><span>04</span> {{ __('Partager') }}</div>
            </div>
        </div>
        <div class="hero-meta">
            <span>01 / 03 <i></i></span>
            <span>{{ __('Faire émerger le potentiel local.') }}</span>
            <span>{{ __('Abidjan · Afrique de l’Ouest') }}</span>
        </div>
    </section>

    <section class="manifesto section-wrap" id="approche">
        <div class="section-kicker"><span>01</span> {{ __('Notre raison d’être') }}</div>
        <div class="manifesto-main">
            <h2>{{ __('Un terrain de jeu pour les esprits') }} <em>{{ __('qui veulent bâtir.') }}</em></h2>
            <div class="manifesto-note">
                <p>{{ __('Nous croyons qu’une communauté forte se construit en partageant les savoirs et en donnant aux idées l’espace d’être testées.') }}</p>
                <a class="underlined-link" href="#communaute">{{ __('Ce qui nous rassemble') }} <span aria-hidden="true">↗</span></a>
            </div>
        </div>
        <div class="principle-grid">
            <article class="principle-card"><span class="principle-number">01</span><h3>{{ __('Apprendre en faisant') }}</h3><p>{{ __('Des projets concrets pour transformer la curiosité en compétences et en expérience.') }}</p><span class="principle-arrow" aria-hidden="true">↗</span></article>
            <article class="principle-card"><span class="principle-number">02</span><h3>{{ __('Chercher ensemble') }}</h3><p>{{ __('Des jeunes diplômés, chercheurs et partenaires qui croisent leurs savoirs.') }}</p><span class="principle-arrow" aria-hidden="true">↗</span></article>
            <article class="principle-card"><span class="principle-number">03</span><h3>{{ __('Construire utile') }}</h3><p>{{ __('Des solutions pensées pour les réalités de la Côte d’Ivoire et du continent.') }}</p><span class="principle-arrow" aria-hidden="true">↗</span></article>
        </div>
    </section>

    <section class="focus-section">
        <div class="focus-inner">
            <div>
                <div class="section-kicker section-kicker-light"><span>02</span> {{ __('Terrains d’exploration') }}</div>
                <h2>{{ __('La technologie comme outil.') }}<br><em>{{ __('Le progrès comme boussole.') }}</em></h2>
            </div>
            <p>{{ __('De la cybersécurité à la formation, nous expérimentons là où le numérique peut ouvrir de nouvelles possibilités.') }}</p>
            <div class="focus-tags"><span>{{ __('Cybersécurité') }}</span><span>{{ __('Intelligence artificielle') }}</span><span>{{ __('Logiciel libre') }}</span><span>{{ __('Réseaux &amp; cloud') }}</span><span>{{ __('Formation') }}</span></div>
            <a class="underlined-link" href="{{ route('services') }}">{{ __('Découvrir nos domaines d’exploration') }} <span aria-hidden="true">↗</span></a>
            <div class="focus-aside"><span>EX / 01</span><span>{{ __('Explorer sans frontières.') }}</span></div>
        </div>
    </section>

    <section class="projects-section section-wrap">
        <div class="section-heading">
            <div><div class="section-kicker"><span>03</span> {{ __('Le travail en mouvement') }}</div><h2>{{ __('Des idées qui') }} <em>{{ __('prennent forme.') }}</em></h2></div>
            <a class="underlined-link" href="{{ route('public.projects.index') }}">{{ __('Tous les projets') }} <span aria-hidden="true">↗</span></a>
        </div>
        @if ($featuredProjects->isNotEmpty())
            <div class="project-preview-grid">
                @foreach ($featuredProjects as $index => $project)
                    <a class="project-preview project-preview-{{ $index + 1 }}" href="{{ route('public.projects.show', $project) }}">
                        <span class="preview-index">0{{ $index + 1 }} / {{ __($project->pole) }}</span>
                        <span class="preview-title">{{ $project->title }}</span>
                        <span class="preview-summary">{{ $project->summary }}</span>
                        <span class="preview-arrow" aria-hidden="true">↗</span>
                    </a>
                @endforeach
            </div>
        @else
            <div class="empty-projects">
                <div class="empty-mark" aria-hidden="true">∞</div>
                <div><span class="eyebrow">{{ __('Le premier chapitre reste à écrire') }}</span><h3>{{ __('Les projets de la communauté arrivent ici.') }}</h3><p>{{ __('Rejoignez EXPOSIS et partagez ce que vous êtes en train de construire.') }}</p></div>
                <a class="button button-dark button-small" href="{{ route('register') }}">{{ __('Rejoindre la communauté') }} <span aria-hidden="true">↗</span></a>
            </div>
        @endif
    </section>

    <section class="community-section" id="communaute">
        <div class="community-inner">
            <div><div class="section-kicker"><span>04</span> {{ __('À plusieurs, autrement') }}</div><h2>{{ __('On ne construit pas') }}<br>{{ __('l’avenir') }} <em>{{ __('en solo.') }}</em></h2></div>
            <div class="community-copy">
                <p>{{ __('Membres, chercheurs, institutions ou porteurs d’idées : chacun peut contribuer à faire avancer un projet.') }}</p>
                <div class="community-actions">
                    <a class="button button-orange" href="{{ route('register') }}">{{ __('Rejoindre EXPOSIS') }} <span aria-hidden="true">↗</span></a>
                    <a class="button button-light-outline" href="{{ route('public.submissions.create') }}">{{ __('Proposer une idée') }} <span aria-hidden="true">↗</span></a>
                </div>
                <a class="member-link" href="{{ route('community.projects.create') }}">{{ __('Déjà membre ? Présentez votre projet et ses participants') }} <span aria-hidden="true">↗</span></a>
            </div>
        </div>
    </section>

    <section class="closing-cta"><p>{{ __('La prochaine idée utile peut commencer ici.') }}</p><a href="{{ route('public.submissions.create') }}">{{ __('Racontez-nous la vôtre') }} <span aria-hidden="true">↗</span></a></section>
@endsection

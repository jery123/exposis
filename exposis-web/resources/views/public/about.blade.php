@extends('layouts.public')
@section('title', __('À propos | EXPOSIS'))
@section('description', __('Découvrez EXPOSIS, sa mission et l’équipe qui fait avancer la recherche, l’expérimentation et l’innovation informatique en Côte d’Ivoire.'))
@section('content')
    <div class="about-page">
        <section class="about-hero" aria-labelledby="about-title">
            <div class="about-hero-inner">
                <p class="about-eyebrow"><span aria-hidden="true"></span> {{ __('Laboratoire indépendant · Côte d’Ivoire') }}</p>
                <h1 id="about-title">{{ __('Explorer pour') }} <em>{{ __('faire avancer.') }}</em></h1>
                <p class="about-hero-copy">{{ __('Nous transformons les idées innovantes en recherches, prototypes et solutions concrètes.') }}</p>
            </div>
        </section>

        <section class="about-mission" aria-labelledby="about-intro-title">
            <div class="about-inner about-mission-grid">
                <div class="about-section-kicker"><span>01</span> {{ __('À propos d’EXPOSIS') }}</div>
                <div class="about-mission-copy">
                    <h2 id="about-intro-title">{{ __('Un laboratoire pour faire émerger') }} <em>{{ __('l’innovation utile.') }}</em></h2>
                    <p class="about-lead"><strong>{{ __('EXPOSIS est un laboratoire indépendant') }}</strong> {{ __('de recherche, d’expérimentation et d’innovation dans le domaine des technologies de l’information (IT).') }}</p>
                    <p>{{ __('Notre mission est d’explorer les nouvelles technologies, d’expérimenter des idées innovantes et de transformer des concepts en solutions informatiques concrètes.') }}</p>
                    <p>{{ __('Nous ne nous limitons pas à la théorie. Nous passons de l’idée à la pratique en réalisant des recherches, des tests, des prototypes et des preuves de concept (PoC). Chaque expérimentation vise à vérifier la faisabilité d’une idée, à évaluer son intérêt et à apporter des réponses à des problématiques réelles.') }}</p>
                </div>
            </div>
        </section>

        <section class="about-capabilities" aria-labelledby="capabilities-title">
            <div class="about-inner">
                <div class="about-section-heading">
                    <div class="about-section-kicker"><span>02</span> {{ __('Ce que nous faisons') }}</div>
                    <h2 id="capabilities-title">{{ __('Du questionnement à') }} <em>{{ __('la preuve.') }}</em></h2>
                </div>
                <div class="about-capability-grid">
                    <article class="about-capability-card">
                        <span class="about-card-number">01</span>
                        <h3>{{ __('Recherche et exploration technologique') }}</h3>
                        <p>{{ __('Nous identifions et étudions les nouvelles technologies, les tendances informatiques et les idées susceptibles d’apporter de nouvelles perspectives dans le domaine de l’IT.') }}</p>
                        <ul class="about-domain-list" aria-label="{{ __('Domaines explorés') }}">
                            <li>{{ __('Réseaux') }}</li>
                            <li>{{ __('Cybersécurité') }}</li>
                            <li>{{ __('Cloud computing') }}</li>
                            <li>{{ __('Intelligence artificielle') }}</li>
                            <li>{{ __('Infrastructures IT') }}</li>
                        </ul>
                    </article>
                    <article class="about-capability-card">
                        <span class="about-card-number">02</span>
                        <h3>{{ __('Prototypes et preuves de concept') }}</h3>
                        <p>{{ __('Nous transformons les idées en réalisations concrètes. À partir de nos propres initiatives ou des besoins qui nous sont soumis, nous concevons et développons des prototypes et des PoC.') }}</p>
                        <p>{{ __('Chaque réalisation permet de tester une solution avant son éventuelle mise en œuvre à plus grande échelle.') }}</p>
                    </article>
                    <article class="about-capability-card">
                        <span class="about-card-number">03</span>
                        <h3>{{ __('Documentation et partage') }}</h3>
                        <p>{{ __('Chaque projet fait l’objet d’une documentation structurée présentant les objectifs, l’environnement technique, les étapes, les configurations, les résultats et les captures nécessaires.') }}</p>
                        <p>{{ __('Notre objectif : permettre à un tiers de comprendre la démarche et de reproduire l’expérimentation dans des conditions similaires.') }}</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="about-process" aria-labelledby="process-title" id="approche">
            <div class="about-inner">
                <div class="about-process-heading">
                    <div class="about-section-kicker about-section-kicker-light"><span>03</span> {{ __('Notre approche') }}</div>
                    <h2 id="process-title">{{ __('Une démarche pratique') }} <em>{{ __('et méthodique.') }}</em></h2>
                </div>
                <ol class="about-process-grid">
                    <li><span>01</span><strong>{{ __('Explorer') }}</strong><p>{{ __('Identifier une idée, une technologie ou une problématique.') }}</p></li>
                    <li><span>02</span><strong>{{ __('Rechercher') }}</strong><p>{{ __('Étudier les possibilités et définir une approche technique.') }}</p></li>
                    <li><span>03</span><strong>{{ __('Expérimenter') }}</strong><p>{{ __('Mettre en place un environnement de test et réaliser les essais.') }}</p></li>
                    <li><span>04</span><strong>{{ __('Valider') }}</strong><p>{{ __('Analyser les résultats et évaluer la faisabilité de la solution.') }}</p></li>
                    <li><span>05</span><strong>{{ __('Documenter') }}</strong><p>{{ __('Formaliser les travaux pour faciliter leur compréhension et leur reproduction.') }}</p></li>
                </ol>
            </div>
        </section>

        <section class="about-team" id="equipe" aria-labelledby="team-title">
            <div class="about-inner">
                <div class="about-team-heading">
                    <div class="about-section-kicker"><span>04</span> {{ __('Notre équipe') }}</div>
                    <h2 id="team-title">{{ __('Les personnes qui font vivre') }} <em>{{ __('l’innovation chez EXPOSIS.') }}</em></h2>
                </div>
                <div class="about-team-grid">
                    <article class="about-member">
                        <div class="about-member-top">
                            <img class="about-portrait" src="{{ asset('images/team/1.jpeg') }}" alt="{{ __('Portrait de :name', ['name' => 'Issouf D. Dayo']) }}" loading="lazy">
                            <div><h3>Issouf D. Dayo</h3><p class="about-member-role">{{ __('Président') }} | INP-HB | IT engineer | IT specialist</p></div>
                        </div>
                    </article>
                    <article class="about-member">
                        <div class="about-member-top">
                            <img class="about-portrait" src="{{ asset('images/team/2.png') }}" alt="{{ __('Portrait de :name', ['name' => 'IVES TAHOU']) }}" loading="lazy">
                            <div><h3>IVES TAHOU</h3><p class="about-member-role">{{ __('Élève en fin de cycle ingénieur en télécommunications et réseaux.') }}</p></div>
                        </div>
                    </article>
                    <article class="about-member">
                        <div class="about-member-top">
                            <img class="about-portrait" src="{{ asset('images/team/3.jpeg') }}" alt="{{ __('Portrait de :name', ['name' => 'Jery Foto']) }}" loading="lazy">
                            <div><h3>Jery Foto</h3><p class="about-member-role">Network Consultant Intern | Computer Engineer | Cloud &amp; Cybersecurity | DevOps | AI/IoT Research Enthusiast</p></div>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <section class="about-collaboration" aria-labelledby="collaboration-title">
            <div class="about-inner about-collaboration-inner">
                <div>
                    <p class="about-collaboration-kicker">{{ __('Collaborons sur vos idées') }}</p>
                    <h2 id="collaboration-title">{{ __('Une idée mérite d’être explorée.') }}<br><em>{{ __('Une innovation mérite d’être expérimentée.') }}</em></h2>
                </div>
                <div class="about-collaboration-copy">
                    <p>{{ __('Vous avez une idée innovante, un projet informatique ou une problématique technique que vous souhaitez explorer ? EXPOSIS peut vous accompagner dans l’étude de votre idée, la réalisation d’un prototype ou le développement d’une preuve de concept adaptée à vos besoins.') }}</p>
                    <a class="button button-orange" href="{{ route('public.submissions.create') }}">{{ __('Proposer une idée') }} <span aria-hidden="true">↗</span></a>
                </div>
            </div>
        </section>

        <section class="about-independence">
            <div class="about-inner">
                <p>{{ __('EXPOSIS est une organisation indépendante de toute affiliation politique ou religieuse, engagée dans le développement des compétences, la recherche appliquée et la promotion de l’innovation informatique en Côte d’Ivoire et en Afrique.') }}</p>
            </div>
        </section>
    </div>
@endsection

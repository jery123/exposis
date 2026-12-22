@extends('layouts.public')
@section('title', $project->title . ' | EXPOSIS')
@section('description', \Illuminate\Support\Str::limit($project->summary, 155))
@section('og_type', 'article')
@if ($project->images->isNotEmpty())
    @section('og_image', rtrim(config('seo.site_url'), '/').'/api/public/projects/'.rawurlencode($project->slug).'/images/'.$project->images->first()->id)
    @section('og_image_alt', __('Illustration du projet :title', ['title' => $project->title]))
@endif
@section('content')
    <article class="project-detail section-wrap">
        <a class="back-link" href="{{ route('public.projects.index') }}"><span aria-hidden="true">←</span> {{ __('Retour au catalogue') }}</a>
        <header class="project-detail-header">
            <div class="project-detail-tags"><span class="catalog-pole">{{ __($project->pole) }}</span><span class="catalog-status"><i aria-hidden="true"></i>{{ __($project->status) }}</span></div>
            <h1>{{ $project->title }}</h1>
            <p class="project-lead">{{ $project->summary }}</p>
            @if ($project->team_members)<span class="project-detail-team-count">{{ count($project->team_members) }} {{ __(count($project->team_members) === 1 ? 'membre dans l’équipe' : 'membres dans l’équipe') }}</span>@endif
        </header>
        <div class="project-detail-grid">
            <div class="project-detail-main">
                @if ($project->images->isNotEmpty())
                    <section class="project-gallery" aria-label="{{ __('Images du projet :title', ['title' => $project->title]) }}">
                        @foreach ($project->images as $index => $image)
                            <a class="project-gallery-image" href="{{ url("/api/public/projects/{$project->slug}/images/{$image->id}") }}" target="_blank" rel="noreferrer" aria-label="{{ __('Ouvrir l’image :index du projet :title', ['index' => $index + 1, 'title' => $project->title]) }}">
                                <img src="{{ url("/api/public/projects/{$project->slug}/images/{$image->id}") }}" alt="{{ $project->title }} — {{ __('image :index', ['index' => $index + 1]) }}" loading="lazy">
                            </a>
                        @endforeach
                    </section>
                @endif
                @if ($project->body)
                    <section class="project-body-section"><span class="section-kicker"><span>01</span> {{ __('À propos') }}</span><h2>{{ __('Une idée, une démarche, un impact.') }}</h2><div class="project-body">{!! \App\Support\ProjectBody::render($project->body) !!}</div></section>
                @endif
                @if ($project->team_members)
                    <section class="team-section"><span class="section-kicker"><span>02</span> {{ __('La communauté') }}</span><h2>{{ __('Celles et ceux qui le font avancer') }}</h2><ul>@foreach ($project->team_members as $member)<li>{{ $member }}</li>@endforeach</ul></section>
                @endif
            </div>
            <aside class="project-detail-aside" aria-label="{{ __('Informations sur le projet') }}">
                <span class="project-aside-kicker">{{ __('Fiche projet') }}</span>
                <div class="project-aside-row"><span>{{ __('Domaine') }}</span><strong>{{ __($project->pole) }}</strong></div>
                <div class="project-aside-row"><span>{{ __('État') }}</span><strong class="project-aside-status"><i aria-hidden="true"></i>{{ __($project->status) }}</strong></div>
                <div class="project-aside-row"><span>{{ __('Équipe') }}</span><strong>{{ count($project->team_members ?? []) ? count($project->team_members) . ' ' . __(count($project->team_members) === 1 ? 'membre' : 'membres') : __('Communauté EXPOSIS') }}</strong></div>
                @if ($project->report?->approved_at && $project->report->approved_at->isPast())
                    <a class="button button-orange project-external-link" href="{{ route('public.projects.report.preview', $project) }}">@auth {{ __('Consulter le rapport complet') }} @else {{ __('Lire l’aperçu du rapport') }} @endauth <span aria-hidden="true">↗</span></a>
                @endif
                @if ($project->repo_url)
                    <a class="button {{ $project->report?->approved_at ? 'button-outline' : 'button-orange' }} project-external-link" href="{{ $project->repo_url }}" target="_blank" rel="noreferrer">{{ __('Découvrir le projet') }} <span aria-hidden="true">↗</span></a>
                @else
                    @if(!       Auth::user())
                        <a class="button {{ $project->report?->approved_at ? 'button-outline' : 'button-dark' }} project-external-link" href="{{ route('register') }}">{{ __('Rejoindre la communauté') }}<span aria-hidden="true">↗</span></a>
                    @endif
                @endif
            </aside>
        </div>
    </article>
@endsection

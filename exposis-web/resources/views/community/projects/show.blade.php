<x-app-layout>
  <main class="project-submit-page community-submissions">
    <div class="project-submit-page__container">
      <a class="community-project-detail__back" href="{{ route('community.projects.index') }}">← {{ __('Retour à mes projets') }}</a>
      <header class="project-submit-page__hero">
        <span class="project-submit-page__eyebrow"><span aria-hidden="true"></span> {{ __($project->pole) }} · {{ __($project->status) }}</span>
        <h1>{{ $project->title }}</h1>
        <p>{{ $project->summary }}</p>
        @if ($project->published_at)
          <a class="community-project-detail__public-link" href="{{ route('public.projects.show', $project) }}">{{ __('Voir la page publique du projet') }} <span aria-hidden="true">↗</span></a>
        @else
          <p class="community-project-detail__notice" role="status">{{ __('Ce projet reste privé pendant sa validation.') }}</p>
        @endif
      </header>

      <article class="community-project-detail">
        <section aria-labelledby="project-description-heading">
          <h2 id="project-description-heading">{{ __('Description du projet') }}</h2>
          <div class="community-project-detail__body">{!! \App\Support\ProjectBody::render($project->body) !!}</div>
        </section>

        @if ($project->team_members)
          <section aria-labelledby="project-team-heading">
            <h2 id="project-team-heading">{{ __('L’équipe du projet') }}</h2>
            <ul class="community-project-detail__team">
              @foreach ($project->team_members as $member)
                <li>{{ $member }}</li>
              @endforeach
            </ul>
          </section>
        @endif

        @if ($project->repo_url)
          <section aria-labelledby="project-link-heading">
            <h2 id="project-link-heading">{{ __('Lien du projet') }}</h2>
            <a href="{{ $project->repo_url }}" rel="noopener noreferrer" target="_blank">{{ $project->repo_url }} <span aria-hidden="true">↗</span></a>
          </section>
        @endif

        @if ($project->images->isNotEmpty())
          <section aria-labelledby="project-images-heading">
            <h2 id="project-images-heading">{{ __('Images du projet') }}</h2>
            <div class="community-project-detail__gallery">
              @foreach ($project->images as $index => $image)
                <a href="{{ route('community.projects.images.show', [$project, $image]) }}" target="_blank" rel="noopener noreferrer">
                  <img src="{{ route('community.projects.images.show', [$project, $image]) }}" alt="{{ __('Image :index du projet :title', ['index' => $index + 1, 'title' => $project->title]) }}">
                </a>
              @endforeach
            </div>
          </section>
        @endif

        <section aria-labelledby="project-report-heading">
          <h2 id="project-report-heading">{{ __('Rapport du projet') }}</h2>
          @if ($project->report)
            <p>{{ $project->report->original_name }} · {{ __($project->report->approved_at ? 'Validé pour le public' : 'En attente de validation') }}</p>
            <a class="community-project-detail__public-link" href="{{ route('community.projects.report.download', $project) }}">{{ __('Télécharger mon rapport') }} <span aria-hidden="true">↓</span></a>
          @else
            <p>{{ __('Aucun rapport transmis pour le moment.') }}</p>
          @endif
        </section>
      </article>
    </div>
  </main>
</x-app-layout>

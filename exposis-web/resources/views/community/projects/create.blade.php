<x-app-layout>
  <main class="project-submit-page">
    <div class="project-submit-page__container">
      <header class="project-submit-page__hero">
        <span class="project-submit-page__eyebrow"><span aria-hidden="true"></span> {{ __('Espace membre') }} · {{ __('La communauté') }}</span>
        <h1>{{ __('Votre travail mérite') }}<br><em>{{ __('d’être partagé.') }}</em></h1>
        <p>{{ __('Documentez un projet mené par la communauté. Après validation du projet et de son rapport, chacun pourra le découvrir et consulter librement sa documentation.') }}</p>
      </header>

      <div class="project-submit-page__layout">
        <aside class="project-submit-page__aside">
          <span class="project-submit-page__aside-label">{{ __('Du dépôt au partage') }}</span>
          <ol>
            <li><span>01</span><div><strong>{{ __('Documentez votre projet') }}</strong><p>{{ __('Décrivez l’objectif, la démarche et les résultats obtenus.') }}</p></div></li>
            <li><span>02</span><div><strong>{{ __('Ajoutez le rapport') }}</strong><p>{{ __('Joignez un rapport PDF ou DOCX pour partager le travail réalisé.') }}</p></div></li>
            <li><span>03</span><div><strong>{{ __('Attendez la validation') }}</strong><p>{{ __('Le projet et le rapport restent privés pendant leur examen.') }}</p></div></li>
            <li><span>04</span><div><strong>{{ __('Ouvrez l’accès à tous') }}</strong><p>{{ __('Une fois validés, le projet et son rapport sont accessibles aux visiteurs.') }}</p></div></li>
          </ol>
          <div class="project-submit-page__note">
            <span aria-hidden="true">∞</span>
            <p>{{ __('Vous devez avoir l’accord des participants et le droit de diffuser le contenu. Ne joignez aucun document confidentiel ou personnel.') }}</p>
          </div>
        </aside>

        <form method="POST" enctype="multipart/form-data" action="{{ route('community.projects.store') }}" class="project-submit-form">
          @csrf
          <div class="project-submit-form__heading">
            <span>{{ __('Votre contribution') }}</span>
            <h2>{{ __('Documentez le projet') }}</h2>
            <p>{{ __('Les champs marqués d’un * sont obligatoires.') }}</p>
          </div>

          <div class="project-submit-form__section"><span>01</span><h3>{{ __('Le projet') }}</h3></div>
          <div class="project-submit-form__field">
            <x-input-label for="title" :value="__('Titre du projet *')"/>
            <input id="title" name="title" maxlength="150" value="{{ old('title') }}" required>
            <x-input-error :messages="$errors->get('title')"/>
          </div>
          <div class="project-submit-form__two-fields">
            <div class="project-submit-form__field">
              <x-input-label for="pole" :value="__('Domaine') . ' *'"/>
              <select id="pole" name="pole" required>
                <option value="">Choisir un domaine…</option>
                @foreach (\App\Models\PublicProject::POLES as $pole)
                  <option value="{{ $pole }}" @selected(old('pole') === $pole)>{{ __($pole) }}</option>
                @endforeach
              </select>
              <x-input-error :messages="$errors->get('pole')"/>
            </div>
            <div class="project-submit-form__field">
              <x-input-label for="status" :value="__('Avancement') . ' *'"/>
              <select id="status" name="status" required>
                @foreach (['Recherche', 'Prototype', 'MVP', 'Terminé'] as $status)
                  <option value="{{ $status }}" @selected(old('status', 'Prototype') === $status)>{{ __($status) }}</option>
                @endforeach
              </select>
              <x-input-error :messages="$errors->get('status')"/>
            </div>
          </div>
          <div class="project-submit-form__field">
            <x-input-label for="summary" :value="__('Résumé') . ' *'"/>
            <textarea id="summary" name="summary" rows="3" maxlength="400" required>{{ old('summary') }}</textarea>
            <span class="project-submit-form__hint">{{ __('Présentez le projet en quelques phrases. (400 caractères maximum)') }}</span>
            <x-input-error :messages="$errors->get('summary')"/>
          </div>
          <div class="project-submit-form__field" data-rich-text>
            <x-input-label for="body" :value="__('Description du projet') . ' *'"/>
            <div class="project-rich-text__toolbar" data-rich-text-toolbar role="toolbar" aria-label="{{ __('Mise en forme de la description') }}" hidden>
              <button type="button" data-command="bold" title="{{ __('Gras') }}"><strong>G</strong></button>
              <button type="button" data-command="italic" title="{{ __('Italique') }}"><em>I</em></button>
              <button type="button" data-command="underline" title="{{ __('Souligné') }}"><u>S</u></button>
              <button type="button" data-command="formatBlock" data-value="h2" title="{{ __('Titre de section') }}">{{ __('Titre de section') }}</button>
              <button type="button" data-command="insertUnorderedList" title="{{ __('Liste à puces') }}">{{ __('• Liste') }}</button>
              <button type="button" data-command="insertOrderedList" title="{{ __('Liste numérotée') }}">{{ __('1. Liste') }}</button>
            </div>
            <div class="project-rich-text__editor" data-rich-text-editor contenteditable="true" role="textbox" aria-multiline="true" aria-label="{{ __('Description du projet') }}" aria-required="true" hidden>{!! \App\Support\ProjectBody::render(old('body', '')) !!}</div>
            <textarea id="body" name="body" rows="7" maxlength="50000" data-rich-text-source required>{{ old('body') }}</textarea>
            <span class="project-submit-form__hint">{{ __('Expliquez le contexte, la démarche, les résultats ou les prochaines étapes. Utilisez la barre d’outils pour mettre en forme votre texte.') }}</span>
            <x-input-error :messages="$errors->get('body')"/>
          </div>

          <div class="project-submit-form__section"><span>02</span><h3>{{ __('Équipe et ressources') }}</h3></div>
          <div class="project-submit-form__field">
            <x-input-label for="team_members" :value="__('Participants')"/>
            <textarea id="team_members" name="team_members" rows="3" maxlength="2000" placeholder="{{ __('Un nom par ligne') }}">{{ old('team_members') }}</textarea>
            <span class="project-submit-form__hint">{{ __('Jusqu’à 20 noms. Ajoutez uniquement les personnes ayant accepté leur mention.') }}</span>
            <x-input-error :messages="$errors->get('team_members')"/>
          </div>
          <div class="project-submit-form__field">
            <x-input-label for="repo_url" :value="__('Lien du projet (facultatif)')"/>
            <input id="repo_url" type="url" name="repo_url" value="{{ old('repo_url') }}" placeholder="https://…">
            <span class="project-submit-form__hint">{{ __('Site, démonstration, dépôt ou documentation.') }}</span>
            <x-input-error :messages="$errors->get('repo_url')"/>
          </div>

          <div class="project-submit-form__section"><span>03</span><h3>{{ __('Documents du projet') }}</h3></div>
          <div class="project-submit-form__field">
            <x-input-label for="images" :value="__('Images du projet (facultatif)')"/>
            <input id="images" type="file" name="images[]" accept="image/jpeg,image/png,image/webp" multiple>
            <span class="project-submit-form__hint">{{ __('JPG, PNG ou WebP · 5 images maximum · 5 Mo par image. Elles restent privées pendant la validation.') }}</span>
            <x-input-error :messages="$errors->get('images')"/>
            @foreach ($errors->get('images.*') as $messages)
              <x-input-error :messages="$messages"/>
            @endforeach
          </div>
          <div class="project-submit-form__field project-submit-form__upload">
            <x-input-label for="report" :value="__('Rapport du projet (facultatif)')"/>
            <input id="report" type="file" name="report" accept=".pdf,.docx,application/pdf,application/vnd.openxmlformats-officedocument.wordprocessingml.document">
            <span class="project-submit-form__hint">{{ __('PDF ou DOCX · 20 Mo maximum. Le rapport reste privé jusqu’à sa validation distincte par EXPOSIS.') }}</span>
            <x-input-error :messages="$errors->get('report')"/>
          </div>

          <label class="project-submit-form__check"><input type="checkbox" name="participant_consent" value="1" @checked(old('participant_consent')) required> <span>{{ __('J’ai l’accord des participants et le droit de partager ce projet et son rapport publiquement après validation. Aucun renseignement confidentiel n’y figure. *') }}</span></label>
          <x-input-error :messages="$errors->get('participant_consent')"/>
          <button class="project-submit-form__submit">{{ __('Envoyer pour validation') }} <span aria-hidden="true">↗</span></button>
          <p class="project-submit-form__privacy">{{ __('Le projet, ses images et son rapport restent privés pendant l’examen. Un rapport remplacé doit être validé à nouveau avant toute diffusion publique.') }}</p>
        </form>
      </div>
    </div>
  </main>
</x-app-layout>

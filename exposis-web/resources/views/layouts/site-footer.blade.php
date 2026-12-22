<footer class="site-footer">
    <div class="footer-main">
        <div class="footer-brand">
            <a class="brand" href="{{ route('home') }}" aria-label="{{ __('EXPOSIS, accueil') }}">
                <img src="{{ asset('images/exposis-logo-white.png') }}" alt="EXPOSIS" width="118" height="67">
            </a>
            <p>{{ __('Un laboratoire vivant pour apprendre, explorer et bâtir des solutions utiles.') }}</p>
        </div>
        <div>
            <p class="footer-label">{{ __('Explorer') }}</p>
            <a href="{{ route('about') }}">{{ __('À propos d’EXPOSIS') }}</a>
            <a href="{{ route('services') }}">{{ __('Domaines et services') }}</a>
            <a href="{{ route('public.projects.index') }}">{{ __('Projets de la communauté') }}</a>
            <a href="{{ route('about') }}#approche">{{ __('Notre approche') }}</a>
        </div>
        <div>
            <p class="footer-label">{{ __('Participer') }}</p>
            <a href="{{ route('community.projects.create') }}">{{ __('Proposer un projet membre') }}</a>
            <a href="{{ route('public.submissions.create') }}">{{ __('Soumettre une idée') }}</a>
            <a href="{{ route('contact') }}">{{ __('Nous contacter') }}</a>
            <a href="{{ route('legal') }}">{{ __('Mentions légales') }}</a>
        </div>
    </div>
    <div class="footer-bottom">
        <span>© {{ date('Y') }} EXPOSIS · {{ __('Côte d’Ivoire') }}</span>
        <span>{{ __('Recherche · Expérimentation · Innovation') }}</span>
    </div>
</footer>

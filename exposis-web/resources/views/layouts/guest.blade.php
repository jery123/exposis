<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Espace membre | EXPOSIS')</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">

    <link rel="stylesheet" href="/css/auth.css">
</head>
<body>
    <a class="auth-skip" href="#auth-main">{{ __('Aller au formulaire') }}</a>
    <header class="auth-header">
        <a class="auth-brand" href="/" aria-label="{{ __('EXPOSIS, accueil') }}">
            <img src="/images/exposis-logo-orange.png" alt="EXPOSIS">
        </a>
        <x-language-switcher />
        <a class="auth-back" href="/">{{ __('Retour au site') }} <span aria-hidden="true">↗</span></a>
    </header>
    <main class="auth-main" id="auth-main">
        <aside class="auth-aside">
            <span class="auth-kicker"><i></i> {{ __('Recherche · Expérimentation · Innovation') }}</span>
            <h1>{{ __('Les idées avancent') }}<br />{{ __('mieux') }} <em>{{ __('ensemble.') }}</em></h1>
            <p>{{ __('Un espace pour les membres qui apprennent, partagent et construisent des projets utiles avec EXPOSIS.') }}</p>
            <div class="auth-aside-note"><span>EX / CI</span><span>{{ __('Communauté de recherche · Côte d’Ivoire') }}</span></div>
        </aside>
        <section class="auth-panel" aria-label="{{ __('Espace membre') }}">
            <a class="auth-panel-logo" href="/" aria-label="{{ __('EXPOSIS, accueil') }}">
                <img src="/images/exposis-logo-orange.png" alt="EXPOSIS">
            </a>
            {{ $slot }}
        </section>
    </main>
    <footer class="auth-footer">
        <span>© {{ date('Y') }} EXPOSIS · Côte d’Ivoire</span>
        <span>{{ __('Votre espace pour bâtir ensemble.') }}</span>
    </footer>
</body>
</html>

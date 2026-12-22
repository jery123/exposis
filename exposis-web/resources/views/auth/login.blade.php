@extends('layouts.public')
@section('title', __('Connexion membre | EXPOSIS'))
@section('description', __('Connectez-vous à votre espace membre EXPOSIS.'))
@section('robots', 'noindex, nofollow')
@section('content')
    <section class="auth-page">
        <div class="auth-content">
            <aside class="auth-aside">
                <span class="auth-kicker"><i></i> {{ __('Recherche · Expérimentation · Innovation') }}</span>
                <span aria-hidden="true" class="auth-infinity">∞</span>
                <h1>{{ __('Les idées avancent') }}<br>{{ __('mieux') }} <em>{{ __('ensemble.') }}</em></h1>
                <p>{{ __('Un espace pour les membres qui apprennent, partagent et construisent des projets utiles avec EXPOSIS.') }}</p>
                <div class="auth-aside-note"><span>EX / CI</span><span>{{ __('Communauté de recherche · Côte d’Ivoire') }}</span></div>
            </aside>
            <section aria-labelledby="auth-title" class="auth-panel">
                <span aria-hidden="true" class="auth-panel-mark">∞</span>
                <div class="auth-heading"><span class="auth-step">{{ __('Espace membre · 01') }}</span><h2 id="auth-title">{{ __('Bon retour parmi nous.') }}</h2><p>{{ __('Connectez-vous pour retrouver vos projets et la communauté.') }}</p></div>
                @if (session('status'))<p class="auth-message" role="status">{{ __(session('status')) }}</p>@endif
                @if (session('unverified_email'))
                    <p class="auth-message auth-message-error" role="alert">
                        {{ __('Votre compte n’est pas encore validé.') }}
                        <a href="{{ route('verification.otp', ['email' => session('unverified_email')], absolute: false) }}">{{ __('Valider mon compte avec un code') }}</a>
                    </p>
                @elseif ($errors->any())
                    <p class="auth-message auth-message-error" role="alert">{{ __('Vérifiez les champs signalés puis réessayez.') }}</p>
                @endif
                <form action="{{ route('login', absolute: false) }}" class="auth-form" method="POST">
                    @csrf
                    <div class="auth-field"><label for="email">{{ __('Adresse e-mail') }}</label><input aria-describedby="@error('email') email-error @enderror" autocomplete="username" autofocus id="email" name="email" required type="email" value="{{ old('email') }}">@error('email')<p class="auth-error" id="email-error">{{ __($message) }}</p>@enderror</div>
                    <div class="auth-field"><label for="password">{{ __('Mot de passe') }}</label><input aria-describedby="@error('password') password-error @enderror" autocomplete="current-password" id="password" name="password" required type="password">@error('password')<p class="auth-error" id="password-error">{{ __($message) }}</p>@enderror</div>
                    <label class="auth-check" for="remember"><input id="remember" name="remember" type="checkbox"><span>{{ __('Se souvenir de moi') }}</span></label>
                    <button class="auth-submit" type="submit">{{ __('Se connecter') }} <span aria-hidden="true">↗</span></button>
                </form>
                <div class="auth-links">
                    <a href="{{ route('password.request', absolute: false) }}">{{ __('Mot de passe oublié ?') }}</a>
                    <p>{{ __('Pas encore membre ?') }} <a href="{{ route('register', absolute: false) }}">{{ __('Créer un compte') }}</a></p>
                </div>
            </section>
        </div>
    </section>
@endsection

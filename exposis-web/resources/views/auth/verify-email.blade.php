@extends('layouts.public')
@section('title', __('Vérifier votre adresse e-mail | EXPOSIS'))
@section('description', __('Confirmez votre adresse e-mail avec votre code de vérification EXPOSIS.'))
@section('robots', 'noindex, nofollow')
@section('content')
    <section class="auth-page">
        <div class="auth-content">
            <aside class="auth-aside">
                <span class="auth-kicker"><i></i> {{ __('Recherche · Expérimentation · Innovation') }}</span>
                <span aria-hidden="true" class="auth-infinity">∞</span>
                <h1>{{ __('Les idées avancent') }}<br>{{ __('mieux') }} <em>{{ __('ensemble.') }}</em></h1>
                <p>{{ __('Votre adresse e-mail confirme votre identité et protège l’accès à votre espace membre.') }}</p>
                <div class="auth-aside-note"><span>EX / CI</span><span>{{ __('Communauté de recherche · Côte d’Ivoire') }}</span></div>
            </aside>
            <section aria-labelledby="auth-title" class="auth-panel">
                <span aria-hidden="true" class="auth-panel-mark">∞</span>
                  <div class="auth-heading">
                    <span class="auth-step">{{ __('Sécurité du compte · 03') }}</span>
                    <h2 id="auth-title">{{ __('Vérifiez votre adresse e-mail.') }}</h2>
                    <p>{{ __('Entrez le code à 6 chiffres envoyé à votre adresse. Il expire dans 10 minutes.') }}</p>
                </div>
                @if (session('status') === 'verification-code-sent')
                    <p class="auth-message" role="status">{{ __('Un nouveau code vient d’être envoyé si cette adresse correspond à un compte non validé.') }}</p>
                @elseif (session('status'))
                    <p class="auth-message" role="status">{{ __(session('status')) }}</p>
                @endif
                @if ($errors->any())<p class="auth-message auth-message-error" role="alert">{{ __('Le code n’a pas pu être vérifié. Contrôlez les champs et réessayez.') }}</p>@endif
                <form action="{{ route('verification.otp.store', absolute: false) }}" class="auth-form" method="POST">
                    @csrf
                    <div class="auth-field">
                        <label for="email">{{ __('Adresse e-mail') }}</label>
                        <input aria-describedby="@error('email') email-error @enderror" autocomplete="email" autofocus id="email" name="email" required type="email" value="{{ $email }}">
                        @error('email')<p class="auth-error" id="email-error">{{ __($message) }}</p>@enderror
                    </div>
                    <div class="auth-field">
                        <label for="code">{{ __('Code de vérification') }}</label>
                        <input aria-describedby="@error('code') code-error @enderror" autocomplete="one-time-code" inputmode="numeric" id="code" maxlength="6" name="code" pattern="[0-9]{6}" required type="text">
                        @error('code')<p class="auth-error" id="code-error">{{ __($message) }}</p>@enderror
                    </div>
                    <button class="auth-submit" type="submit">{{ __('Vérifier mon adresse') }} <span aria-hidden="true">↗</span></button>
                    <button class="auth-submit auth-submit-secondary" formaction="{{ route('verification.otp.resend', absolute: false) }}" formnovalidate type="submit">{{ __('Renvoyer un code') }} <span aria-hidden="true">↗</span></button>
                </form>
                <div class="auth-links">
                    <a href="{{ route('login', absolute: false) }}">{{ __('Retour à la connexion') }}</a>
                    @auth
                        <form action="{{ route('logout', absolute: false) }}" method="POST">@csrf<button class="auth-link-button" type="submit">{{ __('Se déconnecter') }}</button></form>
                    @endauth
                </div>
            </section>
        </div>
    </section>
@endsection

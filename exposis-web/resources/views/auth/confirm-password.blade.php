@extends('layouts.public')
@section('title', __('Confirmer votre identité | EXPOSIS'))
@section('robots', 'noindex, nofollow')
@section('content')
    <section class="portal"><div class="portal__inner">
        <header class="portal__heading"><span class="portal__eyebrow">{{ __('Espace membre') }}</span><h1>{{ __('Confirmer votre identité.') }}</h1><p>{{ __('Saisissez votre mot de passe pour continuer.') }}</p></header>
        @if ($errors->any())<p class="portal-message portal-message--error" role="alert">{{ $errors->first() }}</p>@endif
        <form action="{{ route('password.confirm') }}" class="portal__form" method="POST">
            @csrf
            <label class="portal__field"><span class="portal__label">{{ __('Mot de passe') }}</span><input autocomplete="current-password" name="password" required type="password">@error('password')<span class="portal__error">{{ __($message) }}</span>@enderror</label>
            <button class="portal__button portal__button--accent" type="submit">{{ __('Confirmer') }}</button>
        </form>
    </div></section>
@endsection

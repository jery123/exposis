<form action="{{ route('locale.update') }}" method="POST" class="language-switcher">
    @csrf
    <input type="hidden" name="locale" value="{{ app()->isLocale('fr') ? 'en' : 'fr' }}">
    <button type="submit" aria-label="{{ app()->isLocale('fr') ? __('Passer en anglais') : __('Passer en français') }}">
        {{ app()->isLocale('fr') ? 'English' : 'Français' }}
    </button>
</form>
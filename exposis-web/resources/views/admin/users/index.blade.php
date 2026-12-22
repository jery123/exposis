<x-admin-layout :title="__('Comptes membres')">
  @if (session('status'))<p class="admin-alert admin-alert--success" role="status">{{ __(session('status')) }}</p>@endif
  <section class="admin-page-heading">
    <div><span class="admin-eyebrow">{{ __('Accès et équipe') }}</span><h2>{{ __('Comptes membres') }}</h2><p>{{ __('Attribuez un rôle à chaque compte. Les permissions du rôle déterminent ensuite les accès disponibles.') }}</p></div>
    <span class="admin-count">{{ $users->total() }} {{ __('compte(s)') }}</span>
  </section>
  <form class="admin-search-form admin-user-filters" method="GET" action="{{ route('admin.users.index') }}">
    <label class="sr-only" for="user-search">{{ __('Rechercher un membre') }}</label>
    <input id="user-search" name="q" value="{{ request('q') }}" placeholder="{{ __('Nom, e-mail, organisation ou téléphone') }}">
    <label class="sr-only" for="user-role">{{ __('Filtrer par rôle') }}</label>
    <select id="user-role" name="role_id">
      <option value="">{{ __('Tous les rôles') }}</option>
      @foreach ($roles as $role)
        <option value="{{ $role->id }}" @selected((string) request('role_id') === (string) $role->id)>{{ $role->name }}</option>
      @endforeach
    </select>
    <button class="admin-button admin-button--dark" type="submit">{{ __('Filtrer les comptes') }} <span aria-hidden="true">⌕</span></button>
    @if (request()->filled('q') || request()->filled('role_id'))
      <a class="admin-button admin-button--secondary" href="{{ route('admin.users.index') }}">{{ __('Effacer les filtres') }}</a>
    @endif
    <a class="admin-button admin-button--primary" href="{{ route('admin.users.export', request()->query()) }}">{{ __('Exporter les résultats') }} <span aria-hidden="true">↓</span></a>
  </form>
  <div class="admin-table-wrap">
    <table class="admin-table">
      <thead><tr><th>{{ __('Membre') }}</th><th>{{ __('Rôle actuel') }}</th><th>{{ __('Attribuer un rôle') }}</th></tr></thead>
      <tbody>
        @forelse ($users as $user)
          <tr>
            <td><strong>{{ $user->name }}</strong><small>{{ $user->email }}</small></td>
            <td><span class="admin-pill {{ $user->hasPermissionTo('admin.access') ? 'admin-pill--accent' : '' }}">{{ $user->roleLabel() }}</span></td>
            <td>
              <form class="admin-role-assignment" method="POST" action="{{ route('admin.users.role.update', $user) }}">
                @csrf @method('PATCH')
                <label class="sr-only" for="role-{{ $user->id }}">{{ __('Rôle de :name', ['name' => $user->name]) }}</label>
                <select id="role-{{ $user->id }}" name="role_id" @disabled(Auth::user()->is($user))>
                  @foreach ($roles as $role)
                    <option value="{{ $role->id }}" @selected($user->role_id === $role->id)>{{ $role->name }}</option>
                  @endforeach
                </select>
                <button class="admin-button admin-button--small" type="submit" @disabled(Auth::user()->is($user))>{{ __('Enregistrer') }}</button>
              </form>
              @if ($user->is(Auth::user()))<small class="admin-muted">{{ __('Votre propre rôle ne peut pas être modifié ici.') }}</small>@endif
            </td>
          </tr>
        @empty
          <tr><td colspan="3" class="admin-empty">{{ __('Aucun compte ne correspond à cette recherche.') }}</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <div class="admin-pagination">{{ $users->links() }}</div>
</x-admin-layout>

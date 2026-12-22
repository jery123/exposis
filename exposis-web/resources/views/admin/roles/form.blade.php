<x-admin-layout :title="$role->exists ? __('Modifier un rôle') : __('Créer un rôle')">
  <a class="admin-back-link" href="{{ route('admin.roles.index') }}">← {{ __('Retour aux rôles') }}</a>
  <section class="admin-page-heading">
    <div><span class="admin-eyebrow">{{ __('Accès et équipe') }}</span><h2>{{ $role->exists ? __('Modifier « :name »', ['name' => $role->name]) : __('Créer un rôle') }}</h2><p>{{ __('Choisissez les permissions nécessaires, en appliquant le principe du moindre privilège.') }}</p></div>
  </section>
  <form class="admin-form-card" method="POST" action="{{ $role->exists ? route('admin.roles.update', $role) : route('admin.roles.store') }}">
    @csrf
    @if ($role->exists) @method('PUT') @endif
    <div class="admin-form-field">
      <label for="name">{{ __('Nom du rôle') }}</label>
      <input id="name" name="name" maxlength="80" value="{{ old('name', $role->name) }}" required>
      @error('name')<span class="admin-field-error">{{ __($message) }}</span>@enderror
    </div>
    <div class="admin-form-field">
      <label for="description">Description</label>
      <textarea id="description" name="description" rows="3" maxlength="500">{{ old('description', $role->description) }}</textarea>
      @error('description')<span class="admin-field-error">{{ __($message) }}</span>@enderror
    </div>
    <fieldset class="admin-permission-fieldset">
      <legend>{{ __('Permissions administratives') }}</legend>
      @error('permission_ids')<span class="admin-field-error">{{ __($message) }}</span>@enderror
      @foreach ($permissions as $category => $items)
        <div class="admin-permission-group">
          <h3>{{ $category }}</h3>
          @foreach ($items as $permission)
            <label class="admin-permission-option">
              <input type="checkbox" name="permission_ids[]" value="{{ $permission->id }}"
                @checked(in_array($permission->id, array_map('intval', old('permission_ids', $role->permissions->modelKeys())), true))>
              <span><strong>{{ $permission->name }}</strong><small>{{ $permission->slug }}</small></span>
            </label>
          @endforeach
        </div>
      @endforeach
      @error('permission_ids.*')<span class="admin-field-error">{{ __($message) }}</span>@enderror
    </fieldset>
    <div class="admin-form-actions">
          <a class="admin-button admin-button--secondary" href="{{ route('admin.roles.index') }}">{{ __('Annuler') }}</a>
      <button class="admin-button admin-button--primary" type="submit">{{ $role->exists ? __('Enregistrer les changements') : __('Créer le rôle') }} <span aria-hidden="true">↗</span></button>
    </div>
  </form>
</x-admin-layout>

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RoleController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $roles = Role::with('permissions')->withCount('users')->orderBy('name')->get();

        if ($request->expectsJson()) {
            return response()->json([
                'roles' => $roles->map(fn (Role $role) => [
                    'id' => $role->id,
                    'name' => $role->name,
                    'slug' => $role->slug,
                    'description' => $role->description,
                    'is_system' => $role->is_system,
                    'users_count' => $role->users_count,
                    'permissions' => $role->permissions->map(fn (Permission $permission) => [
                        'id' => $permission->id,
                        'name' => $permission->name,
                        'slug' => $permission->slug,
                    ])->values(),
                    'status_message' => session('status'),
                    'errors' => session('errors')?->getBag('default')->messages() ?? [],
                    'old' => $this->oldInput(),
                ])->values(),
            ]);
        }

        return view('admin.roles.index', [
            'roles' => $roles,
        ]);
    }

    public function create(Request $request): View|JsonResponse
    {
        $permissions = Permission::orderBy('category')->orderBy('name')->get()->groupBy('category');

        if ($request->expectsJson()) {
            return response()->json([
                'role' => ['name' => '', 'description' => '', 'permission_ids' => []],
                'permissions' => $this->permissionsData($permissions),
                'errors' => session('errors')?->getBag('default')->messages() ?? [],
                'old' => $this->oldInput(),
            ]);
        }

        return view('admin.roles.form', [
            'role' => new Role,
            'permissions' => $permissions,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $slug = Str::slug($data['name']) ?: 'role-'.Str::lower(Str::random(8));

        if (Role::where('slug', $slug)->exists()) {
            return back()->withInput()->withErrors(['name' => __('Un rôle portant ce nom existe déjà.')]);
        }

        $role = Role::create([
            'name' => $data['name'],
            'slug' => $slug,
            'description' => $data['description'] ?? null,
        ]);
        $role->permissions()->sync($data['permission_ids'] ?? []);

        return redirect()->route('admin.roles.index')->with('status', __('Rôle créé.'));
    }

    public function edit(Request $request, Role $role): View|JsonResponse
    {
        abort_if($role->is_system, 403);

        $role->load('permissions');
        $permissions = Permission::orderBy('category')->orderBy('name')->get()->groupBy('category');

        if ($request->expectsJson()) {
            return response()->json([
                'role' => [
                    'id' => $role->id,
                    'name' => $role->name,
                    'description' => $role->description,
                    'permission_ids' => $role->permissions->modelKeys(),
                ],
                'permissions' => $this->permissionsData($permissions),
                'errors' => session('errors')?->getBag('default')->messages() ?? [],
                'old' => $this->oldInput(),
            ]);
        }

        return view('admin.roles.form', [
            'role' => $role,
            'permissions' => $permissions,
        ]);
    }

    public function update(Request $request, Role $role): RedirectResponse
    {
        abort_if($role->is_system, 403);

        $data = $this->validatedData($request);
        $permissionIds = $data['permission_ids'] ?? [];
        $roleHasAdminAccess = $role->permissions()->where('slug', 'admin.access')->exists();
        $willHaveAdminAccess = Permission::whereIn('id', $permissionIds)
            ->where('slug', 'admin.access')
            ->exists();
        $otherAdminCount = User::where(fn ($users) => $users->whereNull('role_id')->orWhere('role_id', '!=', $role->id))
            ->where(fn ($users) => $users
                ->whereHas('accessRole.permissions', fn ($query) => $query->where('slug', 'admin.access'))
                ->orWhere(fn ($legacy) => $legacy->whereNull('role_id')->where('role', 'admin')))
            ->count();

        if ($roleHasAdminAccess && ! $willHaveAdminAccess && $otherAdminCount === 0 && $role->users()->exists()) {
            throw ValidationException::withMessages([
                'permission_ids' => __('Au moins un rôle actif doit conserver des permissions d’administration.'),
            ]);
        }

        $role->update([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
        ]);
        $role->permissions()->sync($permissionIds);

        return redirect()->route('admin.roles.index')->with('status', __('Rôle mis à jour.'));
    }

    public function destroy(Role $role): RedirectResponse
    {
        abort_if($role->is_system, 403);

        if ($role->users()->exists()) {
            return back()->withErrors(['role' => __('Ce rôle est attribué à des comptes. Réattribuez-les avant de le supprimer.')]);
        }

        $role->delete();

        return redirect()->route('admin.roles.index')->with('status', __('Rôle supprimé.'));
    }

    /**
     * @return array{name: string, description?: string|null, permission_ids?: array<int>}
     */
    private function validatedData(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:80', Rule::unique('roles', 'name')->ignore($request->route('role')?->id)],
            'description' => ['nullable', 'string', 'max:500'],
            'permission_ids' => ['nullable', 'array'],
            'permission_ids.*' => ['required', 'integer', 'distinct', 'exists:permissions,id'],
        ]);
    }

    private function permissionsData($permissions): array
    {
        return $permissions->map(fn ($items) => $items->map(fn (Permission $permission) => [
            'id' => $permission->id,
            'name' => $permission->name,
            'slug' => $permission->slug,
        ])->values())->all();
    }

    private function oldInput(): array
    {
        return [
            'name' => old('name'),
            'description' => old('description'),
            'permission_ids' => old('permission_ids'),
        ];
    }
}

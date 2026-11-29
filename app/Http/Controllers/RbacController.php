<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RbacController extends Controller
{
    public function index(): View
    {
        $roles = Role::withCount(['users', 'permissions'])
            ->orderBy('id')
            ->get();

        $totalPermissions = Permission::count();

        return view('rbac.index', compact('roles', 'totalPermissions'));
    }

    public function create(): View
    {
        return view('rbac.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:50', 'unique:roles,name'],
            'description' => ['nullable', 'string', 'max:255'],
        ], [
            'name.required' => 'Nama role wajib diisi.',
            'name.unique' => 'Nama role sudah digunakan.',
            'name.max' => 'Nama role maksimal 50 karakter.',
        ]);

        $role = Role::create($validated);

        return redirect()
            ->route('rbac.permissions', $role)
            ->with('success', "Role \"{$role->name}\" berhasil dibuat. Silakan atur hak aksesnya di bawah ini.");
    }

    public function edit(Role $role): View
    {
        return view('rbac.edit', compact('role'));
    }

    public function update(Request $request, Role $role): RedirectResponse
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:50',
                Rule::unique('roles', 'name')->ignore($role->id),
            ],
            'description' => ['nullable', 'string', 'max:255'],
        ], [
            'name.required' => 'Nama role wajib diisi.',
            'name.unique' => 'Nama role sudah digunakan.',
        ]);

        // Proteksi: nama role Super Admin tidak boleh diubah agar lockout protection tetap konsisten
        if ($role->isSuperAdmin() && strtolower($validated['name']) !== 'super admin') {
            return back()
                ->withInput()
                ->with('error', 'Nama role Super Admin dilindungi dan tidak boleh diubah.');
        }

        $role->update($validated);

        return redirect()
            ->route('rbac.index')
            ->with('success', "Role \"{$role->name}\" berhasil diperbarui.");
    }

    public function destroy(Role $role): RedirectResponse
    {
        if ($role->isSuperAdmin()) {
            return redirect()
                ->route('rbac.index')
                ->with('error', 'Role Super Admin dilindungi dan tidak boleh dihapus.');
        }

        $userCount = $role->users()->count();
        if ($userCount > 0) {
            return redirect()
                ->route('rbac.index')
                ->with('error', "Role \"{$role->name}\" tidak dapat dihapus karena masih dipakai oleh {$userCount} pengguna.");
        }

        $roleName = $role->name;
        $role->delete();

        return redirect()
            ->route('rbac.index')
            ->with('success', "Role \"{$roleName}\" berhasil dihapus.");
    }

    public function permissions(Role $role): View
    {
        $roles = Role::withCount('permissions')->orderBy('id')->get();
        $permissionsByModule = Permission::orderBy('id')->get()->groupBy('module');
        $assignedPermissionIds = $role->permissions()->pluck('permissions.id')->all();

        return view('rbac.permissions', compact(
            'role',
            'roles',
            'permissionsByModule',
            'assignedPermissionIds'
        ));
    }

    public function syncPermissions(Request $request, Role $role): RedirectResponse
    {
        $validated = $request->validate([
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['integer', 'exists:permissions,id'],
        ]);

        $permissionIds = array_map('intval', $validated['permissions'] ?? []);
        $lockoutNotice = '';

        // Proteksi Lockout: izin rbac.manage milik Super Admin tidak boleh dicabut
        if ($role->isSuperAdmin()) {
            $rbacManage = Permission::where('slug', 'rbac.manage')->first();
            if ($rbacManage && ! in_array($rbacManage->id, $permissionIds, true)) {
                $permissionIds[] = $rbacManage->id;
                $lockoutNotice = ' (Catatan: izin rbac.manage pada Super Admin tetap dipertahankan demi proteksi lockout.)';
            }
        }

        $role->permissions()->sync($permissionIds);

        return redirect()
            ->route('rbac.permissions', $role)
            ->with('success', "Hak akses untuk role \"{$role->name}\" berhasil disimpan." . $lockoutNotice);
    }
}

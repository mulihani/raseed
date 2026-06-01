<?php

namespace App\Http\Controllers;

use App\Http\Requests\RoleRequest;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    private const SUPER_ADMIN_ROLE = 'Super Admin';

    public function index() { return view('roles.index', ['roles' => Role::with('permissions')->paginate(15)]); }
    public function create() { return view('roles.form', ['permissions' => Permission::orderBy('name')->get()]); }
    public function store(RoleRequest $request) { $role = Role::create(['name' => $request->name]); $role->syncPermissions($request->permissions ?? []); return redirect()->route('roles.index')->with('success', __('messages.saved')); }
    public function edit(Role $role) { return view('roles.form', ['role' => $role, 'permissions' => Permission::orderBy('name')->get()]); }
    public function update(RoleRequest $request, Role $role)
    {
        if ($role->name === self::SUPER_ADMIN_ROLE) {
            return back()->withErrors(__('messages.super_admin_role_protected'));
        }

        $role->update(['name' => $request->name]);
        $role->syncPermissions($request->permissions ?? []);

        return redirect()->route('roles.index')->with('success', __('messages.saved'));
    }

    public function destroy(Role $role)
    {
        if ($role->name === self::SUPER_ADMIN_ROLE) {
            return back()->withErrors(__('messages.super_admin_role_protected'));
        }

        if ($role->users()->exists()) {
            return back()->withErrors(__('messages.role_has_users'));
        }

        $role->delete();

        return back()->with('success', __('messages.deleted'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index() { return view('users.index', ['users' => User::with('roles')->paginate(15)]); }
    public function create() { return view('users.form', ['roles' => Role::orderBy('name')->get()]); }
    public function store(UserRequest $request) { $data = $request->validated(); $roles = $data['roles'] ?? []; unset($data['roles']); $data['password'] = Hash::make($data['password']); $user = User::create($data); $user->syncRoles($roles); return redirect()->route('users.index')->with('success', __('messages.saved')); }
    public function edit(User $user) { return view('users.form', ['user' => $user, 'roles' => Role::orderBy('name')->get()]); }
    public function update(UserRequest $request, User $user) { $data = $request->validated(); $roles = $data['roles'] ?? []; unset($data['roles']); if (empty($data['password'])) { unset($data['password']); } else { $data['password'] = Hash::make($data['password']); } $user->update($data); $user->syncRoles($roles); return redirect()->route('users.index')->with('success', __('messages.saved')); }
    public function destroy(User $user, AuditService $audit)
    {
        if ($user->id === auth()->id()) {
            return back()->withErrors(__('messages.cannot_delete_current_user'));
        }

        if ($user->hasRole('Super Admin') && ! User::role('Super Admin')->whereKeyNot($user->id)->exists()) {
            return back()->withErrors(__('messages.cannot_delete_last_super_admin'));
        }

        $old = $user->load('roles')->toArray();
        $audit->log('user_delete', $user, $old, null);
        $user->delete();

        return back()->with('success', __('messages.deleted'));
    }
}
